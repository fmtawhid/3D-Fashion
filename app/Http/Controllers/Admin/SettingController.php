<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Services\MediaLibraryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function edit(MediaLibraryService $media): View
    {
        $setting = Setting::query()
            ->with('socialLinks')
            ->first() ?? new Setting;

        return view('admin.settings.edit', [
            'setting' => $setting,
            'mediaImages' => $media->images(),
        ]);
    }

    public function update(Request $request, MediaLibraryService $media): RedirectResponse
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
            'coin_earning_purchase_amount' => ['required', 'numeric', 'min:0.01', 'max:10000000'],
            'coin_earning_coins' => ['required', 'integer', 'min:1', 'max:1000000'],
            'coin_redemption_coins' => ['required', 'integer', 'min:1', 'max:1000000'],
            'coin_redemption_amount' => ['required', 'numeric', 'min:0.01', 'max:10000000'],
            'logo' => ['nullable', 'string', 'max:255'],
            'favicon' => ['nullable', 'string', 'max:255'],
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
            'coin_earning_purchase_amount',
            'coin_earning_coins',
            'coin_redemption_coins',
            'coin_redemption_amount',
        ]);
        $attributes['logo'] = $media->validatePath($validated['logo'] ?? null, 'logo');
        $attributes['favicon'] = $media->validatePath($validated['favicon'] ?? null, 'favicon');

        DB::transaction(function () use ($setting, $attributes, $socialLinks): void {
            $setting->fill($attributes);
            $setting->save();
            $setting->socialLinks()->delete();

            if ($socialLinks !== []) {
                $setting->socialLinks()->createMany($socialLinks);
            }
        });

        $media->deleteUnmanagedIfUnreferenced($previousLogo);
        $media->deleteUnmanagedIfUnreferenced($previousFavicon);

        return to_route('admin.settings.edit')->with('success', 'Store settings updated successfully.');
    }
}
