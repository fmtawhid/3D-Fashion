<?php

namespace App\Services;

use App\Models\Article;
use App\Models\Category;
use App\Models\MediaAsset;
use App\Models\ProductImage;
use App\Models\ProductReview;
use App\Models\Rack;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use RuntimeException;

class MediaLibraryService
{
    /**
     * @return array<int, array{path: string, name: string, url: string, managed: bool, in_use: bool}>
     */
    public function images(): array
    {
        $disk = Storage::disk('public');
        $images = [];
        $referencedPaths = array_fill_keys($this->referencedPaths(), true);

        foreach (MediaAsset::query()->latest()->get() as $asset) {
            $images[$asset->path] = [
                'path' => $asset->path,
                'name' => $asset->name,
                'managed' => true,
            ];
        }

        foreach ($this->referencedPaths() as $path) {
            if (is_string($path) && ! isset($images[$path])) {
                $images[$path] = [
                    'path' => $path,
                    'name' => basename($path),
                    'managed' => false,
                ];
            }
        }

        return collect($images)
            ->filter(function (array $image) use ($disk): bool {
                $extension = strtolower(pathinfo($image['path'], PATHINFO_EXTENSION));

                return in_array($extension, ['jpg', 'jpeg', 'png', 'webp', 'gif', 'ico'], true)
                    && $disk->exists($image['path']);
            })
            ->map(function (array $image) use ($disk, $referencedPaths): array {
                $image['url'] = $disk->url($image['path']);
                $image['in_use'] = isset($referencedPaths[$image['path']]);

                return $image;
            })
            ->sortBy(fn (array $image): string => strtolower($image['name']))
            ->values()
            ->all();
    }

    /**
     * @param  array<int, string>  $paths
     * @return array<int, string>
     */
    public function validatePaths(array $paths, string $field): array
    {
        $availablePaths = array_column($this->images(), 'path');

        foreach ($paths as $path) {
            if (! is_string($path) || $path === '' || ! in_array($path, $availablePaths, true)) {
                throw ValidationException::withMessages([
                    $field => 'Choose an image from the Media library.',
                ]);
            }
        }

        if (count($paths) !== count(array_unique($paths))) {
            throw ValidationException::withMessages([
                $field => 'The same image cannot be selected more than once.',
            ]);
        }

        return $paths;
    }

    public function validatePath(?string $path, string $field): ?string
    {
        if ($path === null || $path === '') {
            return null;
        }

        return $this->validatePaths([$path], $field)[0];
    }

    public function store(UploadedFile $file): MediaAsset
    {
        $contents = $file->get();

        if ($contents === false) {
            throw new RuntimeException('The uploaded image could not be fingerprinted.');
        }

        $checksum = hash('sha256', $contents);
        $existingAsset = MediaAsset::query()->where('checksum', $checksum)->first();

        if ($existingAsset !== null) {
            return $existingAsset;
        }

        $extension = strtolower($file->guessExtension() ?? '');

        if (! in_array($extension, ['jpg', 'jpeg', 'png', 'webp', 'gif', 'ico'], true)) {
            throw ValidationException::withMessages([
                'images' => 'The uploaded file is not a supported image.',
            ]);
        }

        $path = 'media/'.$checksum.'.'.$extension;
        $disk = Storage::disk('public');

        if (! $disk->exists($path)) {
            if (! $disk->put($path, $contents, 'public')) {
                throw new RuntimeException('The uploaded image could not be stored in the Media library.');
            }
        }

        $name = trim($file->getClientOriginalName());
        $mimeType = $file->getMimeType();
        $size = $file->getSize();

        if ($name === '' || $mimeType === null || $size === false) {
            throw new RuntimeException('The uploaded image metadata could not be read.');
        }

        try {
            return MediaAsset::query()->create([
                'name' => mb_substr($name, 0, 255),
                'path' => $path,
                'checksum' => $checksum,
                'mime_type' => $mimeType,
                'size_bytes' => $size,
            ]);
        } catch (UniqueConstraintViolationException $exception) {
            $existingAsset = MediaAsset::query()->where('checksum', $checksum)->first();

            if ($existingAsset !== null) {
                return $existingAsset;
            }

            throw $exception;
        }
    }

    public function isReferenced(string $path): bool
    {
        return Article::query()->where('image', $path)->exists()
            || ProductImage::query()->where('path', $path)->exists()
            || DB::table('attribute_value_product')->where('image_path', $path)->exists()
            || Category::query()->where('image', $path)->exists()
            || ProductReview::query()->where('image_path', $path)->exists()
            || Rack::query()->where('image_one', $path)->orWhere('image_two', $path)->exists()
            || User::query()->where('image', $path)->exists()
            || Setting::query()->where('logo', $path)->orWhere('favicon', $path)->exists();
    }

    public function delete(string $path): void
    {
        $asset = MediaAsset::query()->where('path', $path)->firstOrFail();

        if ($this->isReferenced($path)) {
            throw ValidationException::withMessages([
                'path' => 'This image is in use. Remove it from every article, product, review, rack, category, customer, and store setting before deleting it.',
            ]);
        }

        if (! Storage::disk('public')->delete($asset->path)) {
            throw new RuntimeException('The image could not be deleted from the Media library.');
        }

        $asset->delete();
    }

    public function deleteUnmanagedIfUnreferenced(?string $path): void
    {
        if ($path === null || $path === '' || MediaAsset::query()->where('path', $path)->exists() || $this->isReferenced($path)) {
            return;
        }

        $disk = Storage::disk('public');

        if ($disk->exists($path) && ! $disk->delete($path)) {
            throw new RuntimeException('An unused legacy image could not be deleted from storage.');
        }
    }

    /**
     * @return array<int, string>
     */
    private function referencedPaths(): array
    {
        return array_values(array_unique(array_filter(array_merge(
            ProductImage::query()->distinct()->pluck('path')->all(),
            Article::query()->whereNotNull('image')->distinct()->pluck('image')->all(),
            DB::table('attribute_value_product')->whereNotNull('image_path')->distinct()->pluck('image_path')->all(),
            Category::query()->whereNotNull('image')->distinct()->pluck('image')->all(),
            ProductReview::query()->whereNotNull('image_path')->distinct()->pluck('image_path')->all(),
            Rack::query()->whereNotNull('image_one')->distinct()->pluck('image_one')->all(),
            Rack::query()->whereNotNull('image_two')->distinct()->pluck('image_two')->all(),
            User::query()->whereNotNull('image')->distinct()->pluck('image')->all(),
            Setting::query()->whereNotNull('logo')->distinct()->pluck('logo')->all(),
            Setting::query()->whereNotNull('favicon')->distinct()->pluck('favicon')->all(),
        ))));
    }
}
