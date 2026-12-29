<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProductReview;
use App\Services\MediaLibraryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProductReviewController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status', 'pending');

        if (! \in_array($status, ['pending', 'approved'], true)) {
            $status = 'pending';
        }

        $reviews = ProductReview::query()
            ->with(['product', 'user'])
            ->where('status', $status)
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.reviews.index', compact('reviews', 'status'));
    }

    public function updateStatus(Request $request, ProductReview $review): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(['pending', 'approved'])],
        ]);

        $review->update(['status' => $validated['status']]);

        return to_route('admin.reviews.index', ['status' => $validated['status']])
            ->with('success', 'Review status updated.');
    }

    public function destroy(ProductReview $review, MediaLibraryService $media): RedirectResponse
    {
        $image = $review->image_path;
        $review->delete();
        $media->deleteUnmanagedIfUnreferenced($image);

        return to_route('admin.reviews.index')
            ->with('success', 'Review deleted.');
    }
}
