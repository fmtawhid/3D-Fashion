<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Rack;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class PageController extends Controller
{
    public function index(): View
    {
        $productRelations = ['category', 'images', 'attributeValues'];
        $salesStatuses = ['confirmed', 'processing', 'shipped', 'delivered'];
        $hasCompletedSale = fn ($query) => $query->whereHas(
            'order',
            fn ($orders) => $orders->whereIn('status', $salesStatuses),
        );

        $bestSellingProducts = Product::query()
            ->where('status', 'active')
            ->whereHas('orderItems', $hasCompletedSale)
            ->with($productRelations)
            ->withSum(['orderItems as sales_quantity' => $hasCompletedSale], 'quantity')
            ->orderByDesc('sales_quantity')
            ->latest()
            ->limit(8)
            ->get();

        $recentProducts = Product::query()
            ->where('status', 'active')
            ->with($productRelations)
            ->latest()
            ->limit(8)
            ->get();

        $hasApprovedRating = fn ($query) => $query
            ->where('status', 'approved')
            ->whereNotNull('rating');
        $topRatedProducts = Product::query()
            ->where('status', 'active')
            ->whereHas('reviews', $hasApprovedRating)
            ->with($productRelations)
            ->withAvg(['reviews as reviews_avg_rating' => $hasApprovedRating], 'rating')
            ->withCount(['reviews as reviews_count' => $hasApprovedRating])
            ->orderByDesc('reviews_avg_rating')
            ->orderByDesc('reviews_count')
            ->latest()
            ->limit(8)
            ->get();

        $categories = Category::query()
            ->whereHas('products', fn ($query) => $query->where('status', 'active'))
            ->orderBy('title')
            ->get();

        $rack = Rack::query()
            ->with('product')
            ->whereHas('product', fn ($query) => $query->where('status', 'active'))
            ->orderBy('name')
            ->get();
        return view('templates.index', compact(
            'bestSellingProducts',
            'categories',
            'rack',
            'recentProducts',
            'topRatedProducts',
        ));
    }

    public function shop(Request $request): View
    {
        $productsQuery = Product::query()
            ->where('status', 'active')
            ->with(['category', 'images', 'attributeValues']);

        if ($request->filled('q')) {
            $term = '%'.$request->string('q')->trim()->toString().'%';
            $productsQuery->where(function ($query) use ($term): void {
                $query->where('name', 'like', $term)
                    ->orWhere('sku', 'like', $term)
                    ->orWhere('brand', 'like', $term);
            });
        }

        if ($request->filled('category')) {
            $categorySlug = $request->string('category')->toString();
            $productsQuery->whereHas('category', fn ($query) => $query->where('slug', $categorySlug));
        }

        match ($request->query('sort')) {
            'price-asc' => $productsQuery->orderByRaw('COALESCE(sale_price, regular_price) asc'),
            'price-desc' => $productsQuery->orderByRaw('COALESCE(sale_price, regular_price) desc'),
            default => $productsQuery->latest(),
        };

        return view('templates.shop', [
            'products' => $productsQuery->paginate(12)->withQueryString(),
            'categories' => Category::query()->whereHas('products', fn ($query) => $query->where('status', 'active'))->orderBy('title')->get(),
            'filters' => $request->only(['q', 'category', 'sort']),
        ]);
    }

    

    public function about(): View
    {
        return view('templates.about');
    }

    public function contact(): View
    {
        return view('templates.contact');
    }

    public function account(): View
    {
        return view('templates.account');
    }

    public function wishlist(): View
    {
        return view('templates.wishlist');
    }

    public function notFound(): Response
    {
        return response()->view('templates.404', status: 404);
    }
}
