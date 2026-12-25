<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="theme-color" content="#e9e5dc" />
  <title>@yield('title', 'OriLove — Winter Essentials')</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" />
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>
  <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}" />
  <link rel="stylesheet" href="{{ asset('assets/css/hero-rack.css') }}" />
</head>
<body class="@yield('body-class', 'home-page')">
  <div class="announcement">FREE SHIPPING ON ORDERS OVER $150 <span>✳</span> WINTER 2026 COLLECTION</div>
  <header class="site-header">
    <a class="logo" href="{{ route('home') }}#top">OriLove</a>
    <nav class="desktop-nav" id="primary-navigation" aria-label="Main navigation">
      <a href="{{ route('home') }}#top" @if (request()->routeIs('home')) aria-current="page" @endif>Home</a>
      <a href="{{ route('shop') }}" @if (request()->routeIs('shop')) aria-current="page" @endif>Shop</a>
      <a href="{{ route('about') }}" @if (request()->routeIs('about')) aria-current="page" @endif>Our story</a>
      <a href="{{ route('contact') }}" @if (request()->routeIs('contact')) aria-current="page" @endif>Contact</a>
    </nav>
    <div class="nav-actions">
      <form class="nav-search" role="search" action="{{ route('shop') }}" method="get">
        <button type="submit" aria-label="Search">
          <i class="fa-solid fa-magnifying-glass fa-icon" aria-hidden="true"></i>
        </button>
        <input type="search" name="q" placeholder="Search" aria-label="Search products">
      </form>
      <a class="nav-action nav-wishlist" href="{{ route('wishlist') }}" aria-label="Wishlist">
        <i class="fa-solid fa-heart fa-icon" aria-hidden="true"></i><span class="nav-action-label">Wishlist</span>
      </a>
      <a class="nav-action" href="{{ route('user.dashboard') }}" aria-label="Account">
        <i class="fa-solid fa-user fa-icon" aria-hidden="true"></i><span class="nav-action-label">Account</span>
      </a>
      <a class="nav-action" href="{{ route('cart') }}" aria-label="Shopping bag">
        <i class="fa-solid fa-bag-shopping fa-icon" aria-hidden="true"></i><span class="nav-action-label">Bag</span><span>{{ collect(session('cart', []))->sum('quantity') }}</span>
      </a>
      <button class="menu-btn" type="button" aria-label="Open menu" aria-controls="primary-navigation" aria-expanded="false">
        <i class="fa-solid fa-bars fa-icon" aria-hidden="true"></i>
      </button>
    </div>
  </header>

  @yield('content')
  <footer class="site-footer">
    <div class="footer-grid">
      <div class="footer-brand">
        <a class="logo" href="{{ route('home') }}#top">OriLove</a>
        <p>Thoughtful warmth for the everyday out there. Made to move, made to last.</p>
      </div>
      <section class="footer-column" aria-labelledby="footer-shop">
        <h2 id="footer-shop">SHOP</h2>
        <ul>
          <li><a href="{{ route('shop') }}">All jackets</a></li>
          <li><a href="{{ route('shop') }}#new-arrivals">New arrivals</a></li>
          <li><a href="{{ route('shop') }}#best-sellers">Best sellers</a></li>
          <li><a href="{{ route('shop') }}#cloud">The Cloud</a></li>
          <li><a href="{{ route('shop') }}#alpine">The Alpine &amp; Field</a></li>
        </ul>
      </section>
      <section class="footer-column" aria-labelledby="footer-help">
        <h2 id="footer-help">HELP &amp; SUPPORT</h2>
        <ul>
          <li><a href="help.html#faq">FAQs</a></li>
          <li><a href="help.html#shipping">Shipping information</a></li>
          <li><a href="help.html#returns">Returns &amp; exchanges</a></li>
          <li><a href="{{ route('orders.track') }}">Track an order</a></li>
          <li><a href="{{ route('contact') }}">Contact us</a></li>
        </ul>
      </section>
      <section class="footer-column" aria-labelledby="footer-company">
        <h2 id="footer-company">THE ORILOVE STUDIO</h2>
        <ul>
          <li><a href="{{ route('about') }}#story">Our story</a></li>
          <li><a href="{{ route('about') }}#materials">Materials</a></li>
          <li><a href="{{ route('about') }}#sustainability">Responsibility</a></li>
          <li><a href="{{ route('about') }}#journal">Field notes</a></li>
          <li><a href="policies.html#privacy">Privacy &amp; terms</a></li>
        </ul>
      </section>
    </div>
    <div class="footer-meta">
      <span>© 2026 ORILOVE STUDIO</span>
      <span>DESIGNED FOR THE EVERYDAY OUT THERE</span>
      <a href="{{ route('home') }}#top">BACK TO TOP ↑</a>
    </div>
  </footer>

  <script src="{{ asset('assets/js/store.js') }}"></script>
  <script src="{{ asset('assets/js/script.js') }}"></script>
</body>
</html>