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
            <button class="jacket" type="button" aria-label="Jacket 1: hover or focus to view the front">
              <span class="jacket-flip"><span class="jacket-face jacket-side"><img src="assets/img/side.png" alt=""></span><span class="jacket-face jacket-front"><img src="assets/img/front.png" alt=""></span></span>
            </button>
            <button class="jacket" type="button" aria-label="Jacket 2: hover or focus to view the front">
              <span class="jacket-flip"><span class="jacket-face jacket-side"><img src="assets/img/side.png" alt=""></span><span class="jacket-face jacket-front"><img src="assets/img/front.png" alt=""></span></span>
            </button>
            <button class="jacket" type="button" aria-label="Jacket 3: hover or focus to view the front">
              <span class="jacket-flip"><span class="jacket-face jacket-side"><img src="assets/img/side.png" alt=""></span><span class="jacket-face jacket-front"><img src="assets/img/front.png" alt=""></span></span>
            </button>
            <button class="jacket" type="button" aria-label="Jacket 4: hover or focus to view the front">
              <span class="jacket-flip"><span class="jacket-face jacket-side"><img src="assets/img/side.png" alt=""></span><span class="jacket-face jacket-front"><img src="assets/img/front.png" alt=""></span></span>
            </button>
            <button class="jacket" type="button" aria-label="Jacket 5: hover or focus to view the front">
              <span class="jacket-flip"><span class="jacket-face jacket-side"><img src="assets/img/side.png" alt=""></span><span class="jacket-face jacket-front"><img src="assets/img/front.png" alt=""></span></span>
            </button>
            <button class="jacket" type="button" aria-label="Jacket 6: hover or focus to view the front">
              <span class="jacket-flip"><span class="jacket-face jacket-side"><img src="assets/img/side.png" alt=""></span><span class="jacket-face jacket-front"><img src="assets/img/front.png" alt=""></span></span>
            </button>
            <button class="jacket" type="button" aria-label="Jacket 7: hover or focus to view the front">
              <span class="jacket-flip"><span class="jacket-face jacket-side"><img src="assets/img/side.png" alt=""></span><span class="jacket-face jacket-front"><img src="assets/img/front.png" alt=""></span></span>
            </button>
            <button class="jacket" type="button" aria-label="Jacket 8: hover or focus to view the front">
              <span class="jacket-flip"><span class="jacket-face jacket-side"><img src="assets/img/side.png" alt=""></span><span class="jacket-face jacket-front"><img src="assets/img/front.png" alt=""></span></span>
            </button>
            <button class="jacket" type="button" aria-label="Jacket 9: hover or focus to view the front">
              <span class="jacket-flip"><span class="jacket-face jacket-side"><img src="assets/img/side.png" alt=""></span><span class="jacket-face jacket-front"><img src="assets/img/front.png" alt=""></span></span>
            </button>
            <button class="jacket" type="button" aria-label="Jacket 10: hover or focus to view the front">
              <span class="jacket-flip"><span class="jacket-face jacket-side"><img src="assets/img/side.png" alt=""></span><span class="jacket-face jacket-front"><img src="assets/img/front.png" alt=""></span></span>
            </button>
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
      <a href="#collection"><span>01</span><strong>FREE SHIPPING</strong><small>On orders over $150</small><b>↗</b></a>
      <a href="#collection"><span>02</span><strong>MADE FOR COLD</strong><small>Meet your winter uniform</small><b>↗</b></a>
      <a href="#story"><span>03</span><strong>BETTER MATERIALS</strong><small>Thoughtful by nature</small><b>↗</b></a>
    </section>

    <section class="intro" id="story">
      <p class="eyebrow">NOT JUST ANOTHER LAYER</p>
      <h2>Big comfort.<br><em>Zero compromise.</em></h2>
      <p>Thoughtful insulation, considered details and a silhouette made to move. Meet your new cold-weather uniform.</p>
    </section>

    <section class="categories" id="categories">
      <div class="section-head"><div><p class="eyebrow">START WITH THE RIGHT LAYER</p><h2>Shop by <em>feeling.</em></h2></div><p>Made for every forecast.<br>Find the one that feels like you.</p></div>
      <div class="category-grid">
        <a class="category-card category-light" href="#collection">
          <img src="assets/img/front.png" alt="The Cloud puffer jacket, front view">
          <span>01 / LIGHT & EASY</span><strong>The everyday layer</strong><b>SHOP THE CLOUD ↗</b>
        </a>
        <a class="category-card category-ready" href="#collection">
          <img src="assets/img/side.png" alt="The Alpine puffer jacket, side view">
          <span>02 / WEATHER READY</span><strong>For colder days</strong><b>SHOP THE ALPINE ↗</b>
        </a>
        <a class="category-card category-outside" href="#collection">
          <img src="assets/img/back.jpg" alt="Puffer jacket, back view">
          <span>03 / BUILT TO ROAM</span><strong>Made to move</strong><b>SHOP THE FIELD ↗</b>
        </a>
      </div>
    </section>

    <section class="collection" id="collection">
      <div class="section-head"><div><p class="eyebrow">NEW ARRIVALS / 2026</p><h2>Find your <em>forecast.</em></h2></div><p>Four forms. One feeling.<br>Choose your layer.</p></div>
      <div class="product-grid">
        <article class="product-card" data-color="cream">
          <div class="product-photo photo-cream"><span class="product-tag">BESTSELLER</span><button class="wishlist-toggle" type="button" aria-label="Add The Cloud to wishlist" aria-pressed="false" data-wishlist-toggle="cloud">♡</button><a href="product.html?id=cloud"><img src="https://images.unsplash.com/photo-1544923246-77307dd654cb?auto=format&fit=crop&w=900&q=85" alt="Cloud cream puffer jacket"></a><button class="quick-add" data-add-to-cart="cloud">QUICK ADD +</button></div>
          <div class="product-meta"><div><h3><a href="product.html?id=cloud">The Cloud</a></h3><p>Oat / Recycled down</p></div><b>$189</b></div>
        </article>
        <article class="product-card" data-color="blue">
          <div class="product-photo photo-blue"><span class="product-tag">NEW COLOR</span><button class="wishlist-toggle" type="button" aria-label="Add The Alpine to wishlist" aria-pressed="false" data-wishlist-toggle="alpine">♡</button><a href="product.html?id=alpine"><img src="https://images.unsplash.com/photo-1544923246-77307dd654cb?auto=format&fit=crop&w=900&q=85" alt="Blue puffer jacket"></a><button class="quick-add" data-add-to-cart="alpine">QUICK ADD +</button></div>
          <div class="product-meta"><div><h3><a href="product.html?id=alpine">The Alpine</a></h3><p>Midnight / Storm shell</p></div><b>$210</b></div>
        </article>
        <article class="product-card" data-color="olive">
          <div class="product-photo photo-olive"><span class="product-tag">EVERYDAY ICON</span><button class="wishlist-toggle" type="button" aria-label="Add The Field to wishlist" aria-pressed="false" data-wishlist-toggle="field">♡</button><a href="product.html?id=field"><img src="https://images.unsplash.com/photo-1544923246-77307dd654cb?auto=format&fit=crop&w=900&q=85" alt="Olive puffer jacket"></a><button class="quick-add" data-add-to-cart="field">QUICK ADD +</button></div>
          <div class="product-meta"><div><h3><a href="product.html?id=field">The Field</a></h3><p>Moss / Weatherproof</p></div><b>$198</b></div>
        </article>
      </div>
    </section>

   


    <section class="offer-banner">
      <div><p class="eyebrow">A LITTLE EXTRA WARMTH</p><h2>Your next layer.<br><em>10% off.</em></h2><p>Get 10% off your first order when you join the OriLove list.</p><a href="#newsletter" class="shop-cta">GET THE GOOD STUFF <span>↗</span></a></div>
      <span class="offer-mark" aria-hidden="true">OriLove<br>STUDIO</span>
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
