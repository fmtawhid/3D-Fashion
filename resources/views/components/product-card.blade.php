@props([
    'product',
    'badge' => null,
    'showRating' => false,
])

@php
    $image = $product->images->firstWhere('is_primary', true) ?? $product->images->first();
    $currentPrice = (float) $product->currentPrice();
    $regularPrice = (float) $product->regular_price;
    $discountPercent = $regularPrice > $currentPrice
        ? (int) round((($regularPrice - $currentPrice) / $regularPrice) * 100)
        : null;
    $rating = $product->approved_reviews_avg_rating ?? $product->reviews_avg_rating;
    $ratingCount = $product->approved_reviews_count ?? $product->reviews_count;
@endphp

<article class="product-card fashion-product-card">
  <div class="product-photo product-card-media">
    @if ($badge)
      <span class="product-card-badge">{{ $badge }}</span>
    @elseif ($discountPercent)
      <span class="product-card-badge product-card-badge-sale">{{ $discountPercent }}% OFF</span>
    @elseif ($product->is_featured)
      <span class="product-card-badge">FEATURED</span>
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
    ><i class="fa-regular fa-heart" aria-hidden="true"></i></button>
    <a class="product-card-image" href="{{ route('products.show', $product->slug) }}">
      <img
        src="{{ $image ? Illuminate\Support\Facades\Storage::disk('public')->url($image->path) : asset('assets/img/front.png') }}"
        alt="{{ $product->name }}"
        loading="lazy"
      >
    </a>
  </div>

  <div class="product-meta product-card-meta">
    <div class="product-card-description">
      <p class="product-card-brand">{{ $product->brand ?: ($product->category?->title ?? 'OriLove') }}</p>
      <h3><a href="{{ route('products.show', $product->slug) }}">{{ $product->name }}</a></h3>
      @if ($showRating && $rating !== null)
        <p class="product-card-rating">
          <i class="fa-solid fa-star" aria-hidden="true"></i>
          {{ number_format((float) $rating, 1) }}
          @if ($ratingCount !== null)<span>({{ number_format((int) $ratingCount) }})</span>@endif
        </p>
      @endif
    </div>
    <div class="product-card-price">
      <strong>৳{{ number_format($currentPrice, 2) }}</strong>
      @if ($discountPercent)
        <del>৳{{ number_format($regularPrice, 2) }}</del>
      @endif
    </div>
  </div>

  <div class="product-card-actions">
    <a class="product-card-details" href="{{ route('products.show', $product->slug) }}">
      VIEW DETAILS <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i>
    </a>
    @if ($product->attributeValues->isNotEmpty())
      <a class="product-card-primary" href="{{ route('products.show', $product->slug) }}">
        CHOOSE OPTIONS <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
      </a>
    @else
      <form action="{{ route('cart.items.store', $product) }}" method="POST">
        @csrf
        <input type="hidden" name="quantity" value="1">
        <button class="product-card-primary" type="submit" aria-label="Add {{ $product->name }} to cart">
          ADD TO BAG <i class="fa-solid fa-bag-shopping" aria-hidden="true"></i>
        </button>
      </form>
    @endif
  </div>
</article>
