@extends('layouts.master')
@section('content')



  <main>
    <section class="hero" id="top">
      <div class="hero-sky"></div>
      <div class="hero-copy">
        <p class="eyebrow">WINTER ESSENTIALS — 2026</p>
        <h1>OriLove</h1>
        <p class="hero-sub">Warmth, with a little more altitude.</p>
      </div>
      <div class="hero-stage">
        <div class="orbit orbit-one"></div><div class="orbit orbit-two"></div>
        <div class="hero-product" id="hero-product">
          <div class="rack-rail" aria-hidden="true"></div>
          <div class="rack-window" id="rack-window" tabindex="0" role="region" aria-label="Jacket rack carousel">
            <div class="rack-jackets" aria-label="Puffer jackets displayed on a rail">
              @foreach ($rack as $item)
                <button class="jacket" type="button" aria-label="Jacket 1: hover or focus to view the front">
                  <span class="jacket-flip"><span class="jacket-face jacket-side"><img src="{{ $item->image_one ? Illuminate\Support\Facades\Storage::disk('public')->url($item->image_one) : asset('assets/img/side.png') }}" alt=""></span><span class="jacket-face jacket-front"><img src="{{ $item->image_two ? Illuminate\Support\Facades\Storage::disk('public')->url($item->image_two) : asset('assets/img/front.png') }}" alt=""></span></span>
                </button>
              @endforeach


            </div>
          </div>
          <button class="rack-control rack-prev" type="button" aria-label="Previous jackets" aria-controls="rack-window">‹</button>
          <button class="rack-control rack-next" type="button" aria-label="Next jackets" aria-controls="rack-window">›</button>
        </div>
        <div class="product-label label-left"><span>01 / THE CLOUD</span><b>LIGHT AS AIR</b></div>
        <div class="product-label label-right"><span>02 / THE SHELL</span><b>BUILT FOR COLD</b></div>
        <a class="shop-cta" href="#collection">SHOP THE DROP <span>↗</span></a>
      </div>
      <div class="hero-bottom"><span>DESIGNED FOR THE EVERYDAY OUT THERE</span><span>01 — 04</span></div>
      <div class="hero-glow"></div>
    </section>

    <section class="promo-banners" aria-label="Shop benefits">
      <a href="#collection"><span>01</span><strong>FREE SHIPPING</strong><small>On orders over ৳150</small><b>↗</b></a>
      <a href="#collection"><span>02</span><strong>MADE FOR COLD</strong><small>Meet your winter uniform</small><b>↗</b></a>
      <a href="#story"><span>03</span><strong>BETTER MATERIALS</strong><small>Thoughtful by nature</small><b>↗</b></a>
      <a href="#story"><span>03</span><strong>BETTER MATERIALS</strong><small>Thoughtful by nature</small><b>↗</b></a>
    </section>



    <section class="categories" id="categories">
      <div class="section-head"><div><p class="eyebrow">START WITH THE RIGHT LAYER</p><h2>Category by <em>feeling.</em></h2></div><p>Made for every forecast.<br>Find the one that feels like you.</p></div>
      <div class="category-grid">
        @foreach ($categories->take(5) as $category)
          <a class="category-card {{ ['category-light', 'category-ready', 'category-outside'][$loop->index % 3] }}" href="{{ route('shop', ['category' => $category->slug]) }}">
            <img src="{{ $category->image ? Illuminate\Support\Facades\Storage::disk('public')->url($category->image) : asset('assets/img/front.png') }}" alt="{{ $category->title }}">
            <span>{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }} / {{ Illuminate\Support\Str::upper($category->title) }}</span>
            <strong>{{ $category->note ?: $category->title }}</strong>
            <b>SHOP {{ Illuminate\Support\Str::upper($category->title) }} ↗</b>
          </a>
        @endforeach
      </div>
    </section>

    <section class="collection" id="best-sellers">
      <div class="section-head"><div><p class="eyebrow">MOST LOVED</p><h2>Best <em>sellers.</em></h2></div><a href="{{ route('shop') }}">SHOP ALL ↗</a></div>
      @if ($bestSellingProducts->isEmpty())
        <p class="text-sm text-stone-600">Our best sellers will appear after completed orders are placed.</p>
      @else
        <div class="product-grid">
          @foreach ($bestSellingProducts as $product)
            <x-product-card :product="$product" badge="BEST SELLER" />
          @endforeach
        </div>
      @endif
    </section>

    <section class="collection" id="collection">
      <div class="section-head"><div><p class="eyebrow">JUST LANDED</p><h2>Recent <em>arrivals.</em></h2></div><a href="{{ route('shop') }}">SHOP ALL ↗</a></div>
      @if ($recentProducts->isEmpty())
        <p class="text-sm text-stone-600">New layers are on their way. Explore the shop soon.</p>
      @else
        <div class="product-grid">
          @foreach ($recentProducts as $product)
            <x-product-card :product="$product" />
          @endforeach
        </div>
      @endif
    </section>

   


    <section class="offer-banner">
      <div><p class="eyebrow">A LITTLE EXTRA WARMTH</p><h2>Your next layer.<br><em>10% off.</em></h2><p>Get 10% off your first order when you join the OriLove list.</p><a href="#newsletter" class="shop-cta">GET THE GOOD STUFF <span>↗</span></a></div>
      <span class="offer-mark" aria-hidden="true">OriLove<br>STUDIO</span>
    </section>

    <section class="collection" id="top-rated">
      <div class="section-head"><div><p class="eyebrow">CUSTOMER FAVORITES</p><h2>Top <em>rated.</em></h2></div><a href="{{ route('shop') }}">SHOP ALL ↗</a></div>
      @if ($topRatedProducts->isEmpty())
        <p class="text-sm text-stone-600">Top-rated products will appear as reviews are approved.</p>
      @else
        <div class="product-grid">
          @foreach ($topRatedProducts as $product)
            <x-product-card :product="$product" badge="TOP RATED" :show-rating="true" />
          @endforeach
        </div>
      @endif
    </section>



    <section class="reviews">
      <div class="section-head"><div><p class="eyebrow">GOOD WORDS, WARM PEOPLE</p><h2>Out there, <em>together.</em></h2></div><p>★★★★★<br>4.9 / 5 average customer rating</p></div>
      <div class="review-grid">
        <article><span>★★★★★</span><blockquote>“The first jacket I reach for when the temperature drops. Warm without feeling bulky.”</blockquote><p>JAMIE R. <b>VERIFIED CUSTOMER</b></p></article>
        <article><span>★★★★★</span><blockquote>“Thoughtful details, great fit, and it actually keeps out the wind. Already planning my next one.”</blockquote><p>MORGAN L. <b>VERIFIED CUSTOMER</b></p></article>
        <article><span>★★★★★</span><blockquote>“Feels like wearing a duvet, but in the best possible way. The Cloud is a keeper.”</blockquote><p>ALEX T. <b>VERIFIED CUSTOMER</b></p></article>
      </div>
    </section>

    <section class="newsletter" id="newsletter">
      <div><p class="eyebrow">NOTES FROM THE COLD SIDE</p><h2>Stay in the <em>warm.</em></h2><p>New layers, field notes, and 10% off your first order. No noise.</p></div>
      <form class="newsletter-form">
        <label class="sr-only" for="newsletter-email">Email address</label>
        <input id="newsletter-email" name="email" type="email" placeholder="Your email address" autocomplete="email" required>
        <button type="submit" aria-label="Subscribe to newsletter">JOIN THE LIST <span>↗</span></button>
        <p class="newsletter-status" role="status" aria-live="polite"></p>
      </form>
    </section>
  </main>
@endsection
