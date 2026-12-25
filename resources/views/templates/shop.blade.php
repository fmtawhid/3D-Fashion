@extends('layouts.master')
@section('title', 'Shop — OriLove')
@section('body-class', '')
@section('content')
  <main>
    <section class="page-wrap">
      <p class="eyebrow">THE LINEUP / ORILOVE</p>
      <h1 class="page-heading">Layers for<br><em>wherever.</em></h1>
      <p class="page-lead">Thoughtful pieces, practical details, and comfort that goes wherever you do.</p>
      <form class="mt-10 grid gap-3 border-y border-black/15 py-5 sm:grid-cols-[1fr_auto_auto_auto]" action="{{ route('shop') }}" method="GET">
        <label class="sr-only" for="shop-search">Search products</label>
        <input class="min-w-0 border-b border-black/20 bg-transparent px-2 py-3 text-sm outline-none sm:border-0" id="shop-search" name="q" type="search" value="{{ $filters['q'] ?? '' }}" placeholder="Search products, brand, or SKU">
        <label class="sr-only" for="category-filter">Filter by category</label>
        <select class="border border-black/15 bg-transparent px-4 py-3 text-sm" id="category-filter" name="category">
          <option value="">All categories</option>
          @foreach ($categories as $category)
            <option value="{{ $category->slug }}" @selected(($filters['category'] ?? '') === $category->slug)>{{ $category->title }}</option>
          @endforeach
        </select>
        <label class="sr-only" for="sort-products">Sort products</label>
        <select class="border border-black/15 bg-transparent px-4 py-3 text-sm" id="sort-products" name="sort">
          <option value="">Newest</option>
          <option value="price-asc" @selected(($filters['sort'] ?? '') === 'price-asc')>Price: low to high</option>
          <option value="price-desc" @selected(($filters['sort'] ?? '') === 'price-desc')>Price: high to low</option>
        </select>
        <button class="border border-black px-5 py-3 text-xs font-semibold tracking-widest hover:bg-black hover:text-white" type="submit">FILTER</button>
      </form>

      <section id="new-arrivals" class="pt-12">
        <div class="mb-7 flex flex-wrap items-end justify-between gap-4">
          <div><p class="eyebrow">THE COLLECTION</p><h2 class="mt-3 text-3xl font-medium tracking-tight sm:text-4xl">Find your next favorite.</h2></div>
          <p class="text-xs text-stone-600">{{ $products->total() }} products</p>
        </div>
        @if ($products->isEmpty())
          <div class="rounded-2xl bg-white/50 p-8 text-sm text-stone-600">No products match your search. Try another term or category.</div>
        @else
          <div class="product-grid">
            @foreach ($products as $product)
              @php($image = $product->images->firstWhere('is_primary', true) ?? $product->images->first())
              <article class="product-card">
                <div class="product-photo bg-[#e9e5dc]">
                  @if ($product->is_featured)<span class="product-tag">FEATURED</span>@endif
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
                <div class="product-meta">
                  <div>
                    <h3><a href="{{ route('products.show', $product->slug) }}">{{ $product->name }}</a></h3>
                    <p>{{ $product->brand ?: $product->category->title }}</p>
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
            @endforeach
          </div>
          <div class="mt-10">{{ $products->links() }}</div>
        @endif
      </section>
      <section id="best-sellers" class="mt-20 border-t border-black/15 pt-8">
        <p class="eyebrow">GOOD FOR THE LONG HAUL</p>
        <p class="mt-3 max-w-xl text-sm leading-7 text-stone-600">Every OriLove piece is designed for repeat wear: easy to style, comfortable to move in, and ready for the long way home.</p>
      </section>
    </section>
  </main>
@endsection
