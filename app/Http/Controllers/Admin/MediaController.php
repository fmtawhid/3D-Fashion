<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\MediaLibraryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\View\View;
use RuntimeException;

class MediaController extends Controller
{
    public function index(MediaLibraryService $media): View
    {
        return view('admin.media.index', [
            'images' => $media->images(),
        ]);
    }

    public function store(Request $request, MediaLibraryService $media): RedirectResponse
    {
        $validated = $request->validate([
            'images' => ['required', 'array', 'min:1', 'max:20'],
            'images.*' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,gif,ico', 'max:5120'],
        ]);

        foreach ($validated['images'] as $image) {
            if (! $image instanceof UploadedFile) {
                throw new RuntimeException('An uploaded Media library item was not a valid file.');
            }

            $media->store($image);
        }

        return to_route('admin.media.index')->with('success', 'Media library updated. Duplicate images reuse the existing file.');
    }

    public function destroy(Request $request, MediaLibraryService $media): RedirectResponse
    {
        $validated = $request->validate([
            'path' => ['required', 'string', 'max:255'],
        ]);

        $media->delete($validated['path']);

        return to_route('admin.media.index')->with('success', 'Image deleted from the Media library.');
    }
}
