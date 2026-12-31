@extends('layouts.master')
@section('title', 'Shop — OriLove')
@section('body-class', '')
@section('content')
  <main class="shop-page">
    <header class="shop-page-heading">
      <h1>All Product</h1>
      <nav aria-label="Breadcrumb">
        <a href="{{ route('home') }}">Home</a><span>/</span><span aria-current="page">Shop</span>
      </nav>
    </header>

    <div class="shop-layout">
      <aside class="shop-sidebar" aria-label="Shop filters">
        <div class="shop-sidebar-heading">
          <h2>Filter Options</h2>
          @if (request()->query())
            <a href="{{ route('shop') }}">Clean All</a>
          @endif
        </div>
        <form class="shop-filter-form" action="{{ route('shop') }}" method="GET">
          <label class="shop-search-label" for="shop-search">Search products</label>
          <div class="shop-filter-search">
            <input id="shop-search" name="q" type="search" value="{{ $filters['q'] }}" placeholder="Name, brand, or SKU">
            <button type="submit" aria-label="Search products"><i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i></button>
          </div>

          <fieldset class="shop-filter-section">
            <legend>Category</legend>
            <div class="shop-filter-options">
              @foreach ($categories as $category)
                <label class="shop-check-option">
                  <input type="checkbox" name="category[]" value="{{ $category->slug }}" @checked(in_array($category->slug, $filters['category'], true))>
                  <span>{{ $category->title }}</span>
                </label>
              @endforeach
            </div>
          </fieldset>

          <fieldset class="shop-filter-section">
            <legend>Price</legend>
            <div class="shop-price-inputs">
              <label>
                <span>Min ৳</span>
                <input name="min_price" type="number" min="0" max="{{ $priceBounds->max_price ?? 0 }}" step="1" value="{{ $filters['min_price'] ?? '' }}" placeholder="{{ number_format((float) ($priceBounds->min_price ?? 0), 0) }}">
              </label>
              <span aria-hidden="true">–</span>
              <label>
                <span>Max ৳</span>
                <input name="max_price" type="number" min="0" max="{{ $priceBounds->max_price ?? 0 }}" step="1" value="{{ $filters['max_price'] ?? '' }}" placeholder="{{ number_format((float) ($priceBounds->max_price ?? 0), 0) }}">
              </label>
            </div>
          </fieldset>

          @foreach ($filterAttributes as $attribute)
            <fieldset class="shop-filter-section">
              <legend>{{ $attribute->name }}</legend>
              <div class="{{ $attribute->slug === 'color' ? 'shop-color-options' : 'shop-filter-options' }}">
                @foreach ($attribute->values as $value)
                  <label class="{{ $attribute->slug === 'color' ? 'shop-color-option' : 'shop-check-option' }}">
                    <input type="checkbox" name="{{ $attribute->slug }}[]" value="{{ $value->slug }}" @checked(in_array($value->slug, $filters[$attribute->slug] ?? [], true))>
                    @if ($attribute->slug === 'color')
                      <span class="shop-color-swatch" style="--swatch-color: {{ $value->swatch_color ?: '#d4d4d4' }}"></span>
                    @endif
                    <span>{{ $value->value }}</span>
                  </label>
                @endforeach
              </div>
            </fieldset>
          @endforeach

          <button class="shop-apply-filters" type="submit">Apply filters</button>
        </form>

        <a class="shop-track-card" href="{{ route('orders.track') }}">
          <strong>Track your order</strong>
          <span>See the latest delivery status.</span>
          <svg class="shop-track-map" viewBox="0 0 280 88" aria-hidden="true">
            <path d="M0 22h52l18 19h48l19-24h42l18 20h83M-5 72h56l22-18h43l22 16h52l27-23h73M32 0l17 25-8 21 20 24-5 22M170-5l-13 22 17 20-10 18 12 27M242-5l-11 20 15 18-13 19 14 21" fill="none" stroke="#d7dce5" stroke-width="3"/>
            <path d="M35 64c35-3 32-32 73-25s37 23 68 13 40-28 73-14" fill="none" stroke="#7296ed" stroke-linecap="round" stroke-width="4"/>
            <circle cx="35" cy="64" r="6" fill="#466ce1"/><circle cx="249" cy="38" r="6" fill="#466ce1"/>
          </svg>
          <span class="shop-track-link">Track order <span aria-hidden="true">↗</span></span>
        </a>
      </aside>

      <section class="shop-results" id="best-sellers" aria-label="Products">
        <div class="shop-results-toolbar">
          <p>Showing {{ $products->firstItem() ?? 0 }}–{{ $products->lastItem() ?? 0 }} of {{ $products->total() }} results</p>
          <form action="{{ route('shop') }}" method="GET" class="shop-sort-form">
            @if ($filters['q'] !== '')
              <input type="hidden" name="q" value="{{ $filters['q'] }}">
            @endif
            @foreach ($filters['category'] as $categorySlug)
              <input type="hidden" name="category[]" value="{{ $categorySlug }}">
            @endforeach
            @foreach ($filterAttributes as $attribute)
              @foreach ($filters[$attribute->slug] ?? [] as $valueSlug)
                <input type="hidden" name="{{ $attribute->slug }}[]" value="{{ $valueSlug }}">
              @endforeach
            @endforeach
            @if ($filters['min_price'] !== null)
              <input type="hidden" name="min_price" value="{{ $filters['min_price'] }}">
            @endif
            @if ($filters['max_price'] !== null)
              <input type="hidden" name="max_price" value="{{ $filters['max_price'] }}">
            @endif
            <label for="shop-sort">Sort by:</label>
            <select id="shop-sort" name="sort">
              <option value="" @selected($filters['sort'] === '')>Newest</option>
              <option value="price-asc" @selected($filters['sort'] === 'price-asc')>Price: low to high</option>
              <option value="price-desc" @selected($filters['sort'] === 'price-desc')>Price: high to low</option>
            </select>
            <button type="submit">Sort</button>
          </form>
        </div>

        @if ($filters['category'] !== [] || $filters['min_price'] !== null || $filters['max_price'] !== null || collect($filterAttributes)->contains(fn ($attribute) => ($filters[$attribute->slug] ?? []) !== []))
          <div class="shop-active-filters">
            <span class="shop-active-label">Active filters</span>
            @foreach ($categories->whereIn('slug', $filters['category']) as $category)
              @php($remainingQuery = request()->except(['category', 'page']))
              @php($remainingCategories = array_values(array_diff($filters['category'], [$category->slug])))
              @if ($remainingCategories !== [])
                @php($remainingQuery['category'] = $remainingCategories)
              @endif
              <a class="shop-filter-chip" href="{{ route('shop', $remainingQuery) }}">{{ $category->title }} <span aria-hidden="true">×</span></a>
            @endforeach
            @foreach ($filterAttributes as $attribute)
              @foreach ($attribute->values->whereIn('slug', $filters[$attribute->slug] ?? []) as $value)
                @php($remainingQuery = request()->except([$attribute->slug, 'page']))
                @php($remainingValues = array_values(array_diff($filters[$attribute->slug], [$value->slug])))
                @if ($remainingValues !== [])
                  @php($remainingQuery[$attribute->slug] = $remainingValues)
                @endif
                <a class="shop-filter-chip" href="{{ route('shop', $remainingQuery) }}">{{ $value->value }} <span aria-hidden="true">×</span></a>
              @endforeach
            @endforeach
            @if ($filters['min_price'] !== null || $filters['max_price'] !== null)
              @php($remainingQuery = request()->except(['min_price', 'max_price', 'page']))
              <a class="shop-filter-chip" href="{{ route('shop', $remainingQuery) }}">৳{{ number_format((float) ($filters['min_price'] ?? $priceBounds->min_price ?? 0), 0) }}–৳{{ number_format((float) ($filters['max_price'] ?? $priceBounds->max_price ?? 0), 0) }} <span aria-hidden="true">×</span></a>
            @endif
            <a class="shop-clear-filters" href="{{ route('shop') }}">Clean All</a>
          </div>
        @endif

        @if ($products->isEmpty())
          <div class="shop-empty-state">
            <h2>No products found</h2>
            <p>Try adjusting your filters or search for something else.</p>
            <a href="{{ route('shop') }}">Clear filters</a>
          </div>
        @else
          <div class="product-grid shop-product-grid" id="new-arrivals">
            @foreach ($products as $product)
              @php($image = $product->images->firstWhere('is_primary', true) ?? $product->images->first())
              <article class="product-card shop-product-card">
                <div class="product-photo shop-product-photo">
                  @if ($product->sale_price !== null && (float) $product->regular_price > 0)
                    @php($discountPercent = (int) round((((float) $product->regular_price - (float) $product->sale_price) / (float) $product->regular_price) * 100))
                    @if ($discountPercent > 0)<span class="shop-discount-badge">{{ $discountPercent }}% OFF</span>@endif
                  @elseif ($product->is_featured)
                    <span class="shop-discount-badge shop-featured-badge">FEATURED</span>
                  @endif
                  <button
                    class="wishlist-toggle"
                    type="button"
                    aria-label="Add {{ $product->name }} to wishlist"
                    aria-pressed="false"
                    data-wishlist-toggle="{{ $product->slug }}"
                    data-wishlist-name="{{ $product->name }}"
                    data-wishlist-url="{{ route('products.show', $product->slug) }}"
                    data-wishlist-image="{{ $image ? Illuminate\Support\Facades\Storage::disk('public')->url($image->path) : asset('assets/img/front.png') }}"
                    data-wishlist-price="{{ $product->currentPrice() }}"
                  >♡</button>
                  <a href="{{ route('products.show', $product->slug) }}">
                    <img
                      class="!object-contain !mix-blend-normal"
                      src="{{ $image ? Illuminate\Support\Facades\Storage::disk('public')->url($image->path) : asset('assets/img/front.png') }}"
                      alt="{{ $product->name }}"
                      loading="lazy"
                    >
                  </a>
                </div>
                <div class="shop-product-meta">
                  <div class="shop-product-category">{{ $product->category->title }}</div>
                  <div class="shop-product-title-row">
                    <h2><a href="{{ route('products.show', $product->slug) }}">{{ $product->name }}</a></h2>
                    @if ($product->approved_reviews_avg_rating !== null)
                      <span class="shop-product-rating"><i class="fa-solid fa-star" aria-hidden="true"></i> {{ number_format((float) $product->approved_reviews_avg_rating, 1) }}</span>
                    @endif
                  </div>
                  <div class="shop-product-price">
                    <strong>৳{{ number_format((float) $product->currentPrice(), 2) }}</strong>
                    @if ($product->sale_price !== null)<del>৳{{ number_format((float) $product->regular_price, 2) }}</del>@endif
                  </div>
                </div>
                <div class="shop-product-actions">
                  <a href="{{ route('products.show', $product->slug) }}">View details</a>
                  @if ($product->attributeValues->isNotEmpty())
                    <a class="shop-product-primary" href="{{ route('products.show', $product->slug) }}">Choose options</a>
                  @else
                    <form action="{{ route('cart.items.store', $product) }}" method="POST">
                      @csrf
                      <input type="hidden" name="quantity" value="1">
                      <button class="shop-product-primary" type="submit" aria-label="Add {{ $product->name }} to cart">Add to bag</button>
                    </form>
                  @endif
                </div>
              </article>
            @endforeach
          </div>
          <div class="shop-pagination">{{ $products->links() }}</div>
        @endif
      </section>
    </div>
  </main>
@endsection
