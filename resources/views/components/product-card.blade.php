@props([
    'product',
    'badge' => null,
    'showRating' => false,
])

@php($image = $product->images->firstWhere('is_primary', true) ?? $product->images->first())

<article class="product-card">
  <div class="product-photo bg-[#e9e5dc]">
    @if ($badge || $product->is_featured)
      <span class="product-tag">{{ $badge ?? 'FEATURED' }}</span>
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
      <img src="{{ $image ? Illuminate\Support\Facades\Storage::disk('public')->url($image->path) : asset('assets/img/front.png') }}" alt="{{ $product->name }}" loading="lazy">
    </a>
  </div>
  <div class="product-meta">
    <div>
      <h3><a href="{{ route('products.show', $product->slug) }}">{{ $product->name }}</a></h3>
      <p>{{ $product->brand ?: ($product->category?->title ?? 'OriLove') }}</p>
      @if ($showRating)
        <p>★ {{ number_format((float) $product->reviews_avg_rating, 1) }} ({{ $product->reviews_count }})</p>
      @endif
    </div>
    <b>৳{{ number_format((float) $product->currentPrice(), 2) }}</b>
  </div>
  <div class="grid grid-cols-2 gap-2 pb-4">
    <a class="flex min-h-[44px] items-center justify-center gap-2 border border-black/20 px-2 py-3 text-center text-[9px] font-semibold tracking-widest transition hover:bg-black hover:text-white focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-black" href="{{ route('products.show', $product->slug) }}">
      VIEW DETAILS <span aria-hidden="true">↗</span>
    </a>
    @if ($product->attributeValues->isNotEmpty())
      <a class="flex min-h-[44px] items-center justify-center border border-[#d8ff76] bg-[#d8ff76] px-2 py-3 text-center text-[9px] font-semibold tracking-widest transition hover:border-black hover:bg-black hover:text-white focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-black" href="{{ route('products.show', $product->slug) }}">
        CHOOSE OPTIONS
      </a>
    @else
      <form action="{{ route('cart.items.store', $product) }}" method="POST" class="h-full">
        @csrf
        <input type="hidden" name="quantity" value="1">
        <button class="flex h-full min-h-[44px] w-full items-center justify-center border border-[#d8ff76] bg-[#d8ff76] px-2 py-3 text-center text-[9px] font-semibold tracking-widest transition hover:border-black hover:bg-black hover:text-white focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-black" type="submit" aria-label="Add {{ $product->name }} to cart">
          ADD TO CART
        </button>
      </form>
    @endif
  </div>
</article>
