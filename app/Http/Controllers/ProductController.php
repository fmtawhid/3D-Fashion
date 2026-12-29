<?php

namespace App\Http\Controllers;

use App\Models\AttributeValue;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\Warehouse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function show(string $slug): View
    {
        $product = Product::query()
            ->where('slug', $slug)
            ->where('status', 'active')
            ->with(['category', 'images', 'attributeValues.attribute'])
            ->firstOrFail();
        $approvedReviews = $product->reviews()
            ->where('status', 'approved')
            ->with('user')
            ->latest()
            ->paginate(10);
        $ratingAverage = $product->reviews()
            ->where('status', 'approved')
            ->whereNotNull('rating')
            ->avg('rating');
        $ratingCount = $product->reviews()
            ->where('status', 'approved')
            ->whereNotNull('rating')
            ->count();
        $currentReview = auth()->user()
            ? $product->reviews()->where('user_id', auth()->id())->first()
            : null;
        $warehouse = Warehouse::default();
        $stock = $product->warehouses()
            ->whereKey($warehouse->id)
            ->first()
            ?->pivot
            ?->quantity ?? 0;
        $attributeGroups = $product->attributeValues->groupBy('attribute_id');
        $productGalleryImages = $product->images
            ->sortByDesc('is_primary')
            ->map(fn (ProductImage $image): string => Storage::disk('public')->url($image->path))
            ->values();

        if ($productGalleryImages->isEmpty()) {
            $productGalleryImages->push(asset('assets/img/front.png'));
        }

        $variantImages = $product->attributeValues
            ->filter(fn (AttributeValue $value): bool => filled($value->pivot->image_path))
            ->map(fn (AttributeValue $value): string => Storage::disk('public')->url($value->pivot->image_path));
        $galleryImages = $productGalleryImages->toBase()
            ->concat($variantImages->toBase())
            ->unique()
            ->values()
            ->all();

        return view('templates.product-details', compact(
            'product',
            'stock',
            'attributeGroups',
            'galleryImages',
            'approvedReviews',
            'ratingAverage',
            'ratingCount',
            'currentReview',
        ));
    }
}
