@extends('layouts.master')
@section('title', 'Shop Winter Jackets — OriLove')
@section('body-class', '')

@section('content')
  <main>
    <section class="page-wrap">
      <p class="eyebrow">THE LINEUP / 2026</p>
      <h1 class="page-heading">Layers for<br><em>wherever.</em></h1>
      <p class="page-lead">Thoughtful insulation, practical details, and comfort that goes wherever the forecast takes you.</p>
      <form class="mt-10 grid gap-3 border-y border-black/15 py-5 sm:grid-cols-[1fr_auto_auto]" action="{{ route('shop') }}" method="get">
        <label class="sr-only" for="shop-search">Search jackets</label>
        <input class="min-w-0 border-b border-black/20 bg-transparent px-2 py-3 text-sm outline-none sm:border-0" id="shop-search" name="q" type="search" placeholder="Search the collection">
        <label class="sr-only" for="category-filter">Filter by category</label>
        <select class="border border-black/15 bg-transparent px-4 py-3 text-sm" id="category-filter">
          <option value="all">All layers</option><option value="winter">Everyday warmth</option><option value="shell">Weather shell</option><option value="everyday">Everyday icon</option>
        </select>
        <label class="sr-only" for="sort-products">Sort products</label>
        <select class="border border-black/15 bg-transparent px-4 py-3 text-sm" id="sort-products">
          <option value="price-asc">Price: low to high</option><option value="price-desc">Price: high to low</option>
        </select>
      </form>

      <section id="new-arrivals" class="pt-12">
        <div class="mb-7 flex flex-wrap items-end justify-between gap-4">
          <div><p class="eyebrow">NEW ARRIVALS</p><h2 class="mt-3 text-3xl font-medium tracking-tight sm:text-4xl">Meet the collection.</h2></div>
          <p class="text-xs text-stone-600">Three considered layers. Ready for the everyday.</p>
        </div>
        <div class="product-grid" data-shop-grid>
          <article id="cloud" class="product-card" data-product-name="the cloud oat everyday warmth" data-category="winter" data-price="189">
            <div class="product-photo photo-cream"><span class="product-tag">BESTSELLER</span><button class="wishlist-toggle" type="button" aria-label="Add The Cloud to wishlist" aria-pressed="false" data-wishlist-toggle="cloud">♡</button><a href="product.html?id=cloud"><img src="{{ asset('assets/img/front.png') }}" alt="The Cloud puffer jacket in Oat"></a><button class="quick-add" data-add-to-cart="cloud">QUICK ADD +</button></div>
            <div class="product-meta"><div><h3><a href="product.html?id=cloud">The Cloud</a></h3><p>Oat / Recycled down</p></div><b>$189</b></div>
          </article>
          <article id="alpine" class="product-card" data-product-name="the alpine midnight storm shell" data-category="shell" data-price="210">
            <div class="product-photo photo-blue"><span class="product-tag">NEW COLOR</span><button class="wishlist-toggle" type="button" aria-label="Add The Alpine to wishlist" aria-pressed="false" data-wishlist-toggle="alpine">♡</button><a href="product.html?id=alpine"><img src="{{ asset('assets/img/side.png') }}" alt="The Alpine puffer jacket in Midnight"></a><button class="quick-add" data-add-to-cart="alpine">QUICK ADD +</button></div>
            <div class="product-meta"><div><h3><a href="product.html?id=alpine">The Alpine</a></h3><p>Midnight / Storm shell</p></div><b>$210</b></div>
          </article>
          <article id="field" class="product-card" data-product-name="the field moss weatherproof" data-category="everyday" data-price="198">
            <div class="product-photo photo-olive"><span class="product-tag">EVERYDAY ICON</span><button class="wishlist-toggle" type="button" aria-label="Add The Field to wishlist" aria-pressed="false" data-wishlist-toggle="field">♡</button><a href="product.html?id=field"><img src="{{ asset('assets/img/back.jpg') }}" alt="The Field puffer jacket in Moss"></a><button class="quick-add" data-add-to-cart="field">QUICK ADD +</button></div>
            <div class="product-meta"><div><h3><a href="product.html?id=field">The Field</a></h3><p>Moss / Weatherproof</p></div><b>$198</b></div>
          </article>
        </div>
        <p id="shop-no-results" class="mt-10 text-sm text-stone-600" hidden>No jackets matched your search. Try another term or category.</p>
      </section>
      <section id="best-sellers" class="mt-20 border-t border-black/15 pt-8">
        <p class="eyebrow">GOOD FOR THE LONG HAUL</p>
        <p class="mt-3 max-w-xl text-sm leading-7 text-stone-600">Every OriLove layer is designed for repeat wear: easy to style, comfortable to move in, and ready for the long way home.</p>
      </section>
    </section>
  </main>
@endsection
