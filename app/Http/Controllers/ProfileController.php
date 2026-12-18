<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use RuntimeException;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = $request->user();
        $data = $request->validated();
        unset($data['image']);

        $user->fill($data);

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $previousImage = $user->image;

        $image = $this->uploadedImage($request);

        if ($image !== null) {
            $user->image = $this->storeImage($image);
        }

        $user->save();

        if ($previousImage !== null && $previousImage !== $user->image) {
            $disk = Storage::disk('public');

            if ($disk->exists($previousImage) && ! $disk->delete($previousImage)) {
                throw new RuntimeException('The previous profile image could not be deleted.');
            }
        }

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    private function uploadedImage(Request $request): ?UploadedFile
    {
        $image = $request->file('image');

        if (! ($image instanceof UploadedFile) || $image->getError() === UPLOAD_ERR_NO_FILE) {
            return null;
        }

        if ($image->getError() !== UPLOAD_ERR_OK) {
            throw ValidationException::withMessages([
                'image' => $image->getErrorMessage() ?: 'The profile image upload failed. Please try again.',
            ]);
        }

        return $image;
    }

    private function storeImage(UploadedFile $image): string
    {
        $temporaryPath = $image->getPathname();

        if ($temporaryPath === '' || ! is_file($temporaryPath) || ! is_readable($temporaryPath)) {
            throw ValidationException::withMessages([
                'image' => 'The uploaded profile image temporary file could not be read. Please choose it again.',
            ]);
        }

        $path = 'users/'.$image->hashName();
        $stream = fopen($temporaryPath, 'rb');

        if ($stream === false) {
            throw ValidationException::withMessages([
                'image' => 'The uploaded profile image could not be opened. Please choose it again.',
            ]);
        }

        try {
            if (! Storage::disk('public')->put($path, $stream)) {
                throw new RuntimeException('The profile image could not be stored.');
            }
        } finally {
            fclose($stream);
        }

        return $path;
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
