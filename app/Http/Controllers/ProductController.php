<?php

namespace App\Http\Controllers;

use App\Models\Product;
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
            ->with(['category', 'images', 'attributeValues.attribute', 'attributeValues.images'])
            ->firstOrFail();
        $warehouse = Warehouse::default();
        $stock = $product->warehouses()
            ->whereKey($warehouse->id)
            ->first()
            ?->pivot
            ?->quantity ?? 0;
        $attributeGroups = $product->attributeValues->groupBy('attribute_id');
        $galleryImages = $product->images
            ->map(fn ($image): string => Storage::disk('public')->url($image->path))
            ->all();

        if ($galleryImages === []) {
            $galleryImages[] = asset('assets/img/front.png');
        }

        return view('templates.product-details', compact('product', 'stock', 'attributeGroups', 'galleryImages'));
    }
}
