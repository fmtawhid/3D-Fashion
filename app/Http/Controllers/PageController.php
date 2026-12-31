<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Attribute;
use App\Models\Category;
use App\Models\Product;
use App\Models\Rack;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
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
            ->with(['category', 'images', 'attributeValues'])
            ->withAvg([
                'reviews as approved_reviews_avg_rating' => fn ($query) => $query
                    ->where('status', 'approved')
                    ->whereNotNull('rating'),
            ], 'rating');

        $search = $request->query('q');
        $search = \is_string($search) ? trim($search) : '';
        if ($search !== '') {
            $term = '%'.$search.'%';
            $productsQuery->where(function ($query) use ($term): void {
                $query->where('name', 'like', $term)
                    ->orWhere('sku', 'like', $term)
                    ->orWhere('brand', 'like', $term);
            });
        }

        $selectedCategories = array_values(array_filter(
            Arr::wrap($request->query('category')),
            static fn ($value) => is_string($value) && $value !== '',
        ));
        if ($selectedCategories !== []) {
            $productsQuery->whereHas('category', fn ($query) => $query->whereIn('slug', $selectedCategories));
        }

        $minPrice = $this->shopPriceFilter($request->query('min_price'));
        $maxPrice = $this->shopPriceFilter($request->query('max_price'));
        if ($minPrice !== null) {
            $productsQuery->where(fn ($query) => $query
                ->where(fn ($priceQuery) => $priceQuery
                    ->whereNotNull('sale_price')
                    ->where('sale_price', '>=', $minPrice))
                ->orWhere(fn ($priceQuery) => $priceQuery
                    ->whereNull('sale_price')
                    ->where('regular_price', '>=', $minPrice)));
        }
        if ($maxPrice !== null) {
            $productsQuery->where(fn ($query) => $query
                ->where(fn ($priceQuery) => $priceQuery
                    ->whereNotNull('sale_price')
                    ->where('sale_price', '<=', $maxPrice))
                ->orWhere(fn ($priceQuery) => $priceQuery
                    ->whereNull('sale_price')
                    ->where('regular_price', '<=', $maxPrice)));
        }

        $filterAttributes = Attribute::query()
            ->where('is_filterable', true)
            ->whereHas('values', fn ($values) => $values->whereHas(
                'products',
                fn ($products) => $products->where('status', 'active'),
            ))
            ->with(['values' => fn ($values) => $values
                ->whereHas('products', fn ($products) => $products->where('status', 'active'))
                ->orderBy('value')])
            ->orderBy('name')
            ->get();

        $selectedAttributeValues = [];
        foreach ($filterAttributes as $attribute) {
            $selectedValues = array_values(array_filter(
                Arr::wrap($request->query($attribute->slug)),
                static fn ($value) => is_string($value) && $value !== '',
            ));
            $selectedAttributeValues[$attribute->slug] = $selectedValues;

            if ($selectedValues !== []) {
                $productsQuery->whereHas('attributeValues', fn ($query) => $query
                    ->where('attribute_id', $attribute->id)
                    ->whereIn('slug', $selectedValues));
            }
        }

        $sort = $request->query('sort');
        match (is_string($sort) ? $sort : '') {
            'price-asc' => $productsQuery->orderByRaw('COALESCE(sale_price, regular_price) asc'),
            'price-desc' => $productsQuery->orderByRaw('COALESCE(sale_price, regular_price) desc'),
            default => $productsQuery->latest(),
        };

        return view('templates.shop', [
            'products' => $productsQuery->paginate(12)->withQueryString(),
            'categories' => Category::query()->whereHas('products', fn ($query) => $query->where('status', 'active'))->orderBy('title')->get(),
            'filterAttributes' => $filterAttributes,
            'priceBounds' => Product::query()
                ->where('status', 'active')
                ->selectRaw('MIN(COALESCE(sale_price, regular_price)) as min_price, MAX(COALESCE(sale_price, regular_price)) as max_price')
                ->first(),
            'filters' => [
                'q' => $search,
                'category' => $selectedCategories,
                'sort' => is_string($sort) ? $sort : '',
                'min_price' => $minPrice,
                'max_price' => $maxPrice,
            ] + $selectedAttributeValues,
        ]);
    }

    private function shopPriceFilter(mixed $value): ?float
    {
        if (! is_scalar($value) || ! is_numeric((string) $value)) {
            return null;
        }

        $price = (float) $value;

        return is_finite($price) && $price >= 0 ? $price : null;
    }

    public function articles(Request $request): View
    {
        $search = $request->query('q');
        $search = is_string($search) ? trim($search) : '';

        $articles = Article::query()
            ->when($search !== '', function ($query) use ($search): void {
                $term = '%'.$search.'%';
                $query->where(function ($query) use ($term): void {
                    $query->where('title', 'like', $term)
                        ->orWhere('slug', 'like', $term)
                        ->orWhere('description', 'like', $term);
                });
            })
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return view('templates.articles', compact('articles', 'search'));
    }

    public function article(Article $article): View
    {
        $relatedArticles = Article::query()
            ->where('id', '!=', $article->getKey())
            ->latest()
            ->limit(3)
            ->get();

        return view('templates.article-details', compact('article', 'relatedArticles'));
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
