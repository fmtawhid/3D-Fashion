<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductReviewRequest;
use App\Models\Product;
use App\Models\ProductReview;
use App\Models\User;
use App\Notifications\ProductReviewSubmittedNotification;
use App\Services\MediaLibraryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Validation\ValidationException;
use RuntimeException;

class ProductReviewController extends Controller
{
    public function store(ProductReviewRequest $request, Product $product): RedirectResponse
    {
        $data = $request->validated();
        $this->ensureReviewHasContent($data, $request);

        if ($product->reviews()->where('user_id', $request->user()->id)->exists()) {
            return to_route('products.show', $product->slug)
                ->with('error', 'You already reviewed this product. Edit your existing review instead.');
        }

        $imagePath = $this->storeImage($request->file('image'));

        $review = $product->reviews()->create([
            'user_id' => $request->user()->id,
            'rating' => $data['rating'] ?? null,
            'note' => $data['note'] ?? null,
            'image_path' => $imagePath,
            'status' => 'pending',
        ]);
        $this->notifyAdmins($review);

        return to_route('products.show', $product->slug)
            ->with('success', 'Your review was submitted and is waiting for admin approval.');
    }

    public function update(
        ProductReviewRequest $request,
        Product $product,
        ProductReview $review,
        MediaLibraryService $media,
    ): RedirectResponse {
        abort_unless(
            $review->product_id === $product->id && $review->user_id === $request->user()->id,
            404,
        );

        $data = $request->validated();
        $this->ensureReviewHasContent($data, $request);

        $previousImage = $review->image_path;
        $imagePath = $request->hasFile('image')
            ? $this->storeImage($request->file('image'))
            : ($request->boolean('remove_image') ? null : $previousImage);

        $review->update([
            'rating' => $data['rating'] ?? null,
            'note' => $data['note'] ?? null,
            'image_path' => $imagePath,
            'status' => 'pending',
        ]);
        $this->notifyAdmins($review, true);

        if ($previousImage !== $imagePath) {
            $media->deleteUnmanagedIfUnreferenced($previousImage);
        }

        return to_route('products.show', $product->slug)
            ->with('success', 'Your review was updated and is waiting for admin approval.');
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function ensureReviewHasContent(array $data, Request $request): void
    {
        if (blank($data['note'] ?? null) && blank($data['rating'] ?? null) && ! $request->hasFile('image')) {
            throw ValidationException::withMessages([
                'note' => 'Add a note, choose a star rating, or attach an image before submitting.',
            ]);
        }
    }

    private function storeImage(?UploadedFile $image): ?string
    {
        if ($image === null) {
            return null;
        }

        $path = $image->store('product-reviews', 'public');

        if (! \is_string($path) || $path === '') {
            throw new RuntimeException('The review image could not be stored.');
        }

        return $path;
    }

    private function notifyAdmins(ProductReview $review, bool $isUpdate = false): void
    {
        $review->loadMissing(['product', 'user']);

        User::query()
            ->where('role', 'admin')
            ->get()
            ->each(fn (User $admin) => $admin->notify(
                new ProductReviewSubmittedNotification($review, $isUpdate),
            ));
    }
}
