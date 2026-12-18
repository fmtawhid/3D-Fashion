<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use RuntimeException;

class SettingController extends Controller
{
    public function edit(): View
    {
        $setting = Setting::query()
            ->with('socialLinks')
            ->first() ?? new Setting;

        return view('admin.settings.edit', compact('setting'));
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'tagline' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:10000'],
            'phone' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:255'],
            'whatsapp' => ['nullable', 'string', 'max:50'],
            'address' => ['nullable', 'string', 'max:2000'],
            'google_maps_url' => ['nullable', 'url:http,https', 'max:2048'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'favicon' => ['nullable', 'file', 'mimes:ico,jpg,jpeg,png,webp', 'max:1024'],
            'social_links' => ['nullable', 'array'],
            'social_links.*' => ['array'],
            'social_links.*.name' => ['nullable', 'string', 'max:255'],
            'social_links.*.icon' => ['nullable', 'string', 'max:255'],
            'social_links.*.link' => ['nullable', 'url:http,https', 'max:2048'],
        ]);

        $socialLinks = collect($validated['social_links'] ?? [])
            ->map(fn (array $socialLink): array => Arr::only($socialLink, ['name', 'icon', 'link']))
            ->filter(fn (array $socialLink): bool => collect($socialLink)->contains(
                fn (mixed $value): bool => filled($value)
            ))
            ->all();

        $socialLinks = Validator::make(['social_links' => $socialLinks], [
            'social_links.*.name' => ['required', 'string', 'max:255'],
            'social_links.*.icon' => ['required', 'string', 'max:255'],
            'social_links.*.link' => ['required', 'url:http,https', 'max:2048'],
        ])->validate()['social_links'] ?? [];

        $setting = Setting::query()->first() ?? new Setting;
        $previousLogo = $setting->logo;
        $previousFavicon = $setting->favicon;
        $attributes = Arr::only($validated, [
            'name',
            'tagline',
            'description',
            'phone',
            'email',
            'whatsapp',
            'address',
            'google_maps_url',
        ]);

        if ($request->file('logo') instanceof UploadedFile) {
            $attributes['logo'] = $this->storeImage($request->file('logo'), 'logo');
        }

        if ($request->file('favicon') instanceof UploadedFile) {
            $attributes['favicon'] = $this->storeImage($request->file('favicon'), 'favicon');
        }

        DB::transaction(function () use ($setting, $attributes, $socialLinks): void {
            $setting->fill($attributes);
            $setting->save();
            $setting->socialLinks()->delete();

            if ($socialLinks !== []) {
                $setting->socialLinks()->createMany($socialLinks);
            }
        });

        if ($previousLogo !== $setting->logo) {
            $this->deleteImage($previousLogo);
        }

        if ($previousFavicon !== $setting->favicon) {
            $this->deleteImage($previousFavicon);
        }

        return to_route('admin.settings.edit')->with('success', 'Store settings updated successfully.');
    }

    private function storeImage(UploadedFile $image, string $field): string
    {
        $temporaryPath = $image->getPathname();

        if ($temporaryPath === '' || ! is_file($temporaryPath) || ! is_readable($temporaryPath)) {
            throw ValidationException::withMessages([
                $field => 'The uploaded file could not be read. Please choose it again.',
            ]);
        }

        $path = 'settings/'.$field.'/'.$image->hashName();
        $stream = fopen($temporaryPath, 'rb');

        if ($stream === false) {
            throw ValidationException::withMessages([
                $field => 'The uploaded file could not be opened. Please choose it again.',
            ]);
        }

        try {
            if (! Storage::disk('public')->put($path, $stream)) {
                throw new RuntimeException('The store settings image could not be stored.');
            }
        } finally {
            fclose($stream);
        }

        return $path;
    }

    private function deleteImage(?string $path): void
    {
        $disk = Storage::disk('public');

        if ($path !== null && $disk->exists($path) && ! $disk->delete($path)) {
            throw new RuntimeException('The previous store settings image could not be deleted.');
        }
    }
}
