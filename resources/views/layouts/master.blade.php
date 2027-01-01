<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="theme-color" content="#1b0d4f" />
  <title>@yield('title', 'OriLove — Winter Essentials')</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" />
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    (() => {
      const fashionBlue = {
        50: '#eaf0ff',
        100: '#eaf0ff',
        200: '#eaf0ff',
        300: '#466ce1',
        400: '#466ce1',
        500: '#466ce1',
        600: '#1b0d4f',
        700: '#1b0d4f',
        800: '#1b0d4f',
        900: '#1b0d4f',
        950: '#1b0d4f',
      };
      const colors = {};

      ['blue', 'cyan', 'emerald', 'fuchsia', 'green', 'indigo', 'lime', 'orange', 'pink', 'purple', 'red', 'rose', 'sky', 'teal', 'violet', 'yellow', 'amber'].forEach((name) => {
        colors[name] = fashionBlue;
      });

      tailwind.config = { theme: { extend: { colors } } };
    })();
  </script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>
  <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}?v={{ filemtime(public_path('assets/css/style.css')) }}" />
  <link rel="stylesheet" href="{{ asset('assets/css/hero-rack.css') }}?v={{ filemtime(public_path('assets/css/hero-rack.css')) }}" />
  <link rel="stylesheet" href="{{ asset('assets/css/theme.css') }}?v={{ filemtime(public_path('assets/css/theme.css')) }}" />
</head>
<body class="storefront-theme @yield('body-class', 'home-page')">
  <div class="announcement">
    <span class="announcement-message"><i class="fa-solid fa-truck-fast" aria-hidden="true"></i> Free Shipping on orders over <strong>৳2000</strong></span>
    <div class="announcement-links">
      @guest
        <a href="{{ route('login') }}">Login</a><span aria-hidden="true">/</span><a href="{{ route('register') }}">Register</a>
      @else
        <a href="{{ route('dashboard') }}">My Account</a>
      @endguest
      <span class="announcement-divider" aria-hidden="true">|</span>
      <a href="{{ route('orders.track') }}">Track Order</a>
    </div>
  </div>
  <header class="site-header">
    <a class="logo site-logo" href="{{ route('home') }}" aria-label="OriLove home">
      <i class="fa-solid fa-shirt logo-hanger" aria-hidden="true"></i><span>OriLove</span>
    </a>
    <form class="nav-search" role="search" action="{{ route('shop') }}" method="get">
      <input type="search" name="q" placeholder="Search for products..." aria-label="Search products">
      <button type="submit" aria-label="Search">
        <i class="fa-solid fa-magnifying-glass fa-icon" aria-hidden="true"></i>
      </button>
    </form>
    <nav class="desktop-nav" id="primary-navigation" aria-label="Main navigation">
      <a href="{{ route('home') }}" @if (request()->routeIs('home')) aria-current="page" @endif>Home</a>
      <a class="nav-sale" href="{{ route('shop') }}">Shop <span aria-hidden="true">Sale</span></a>
      <a href="{{ route('about') }}" @if (request()->routeIs('about')) aria-current="page" @endif>About</a>
      <a href="{{ route('articles.index') }}" @if (request()->routeIs('articles.*')) aria-current="page" @endif>Articles</a>
      <a href="{{ route('contact') }}" @if (request()->routeIs('contact')) aria-current="page" @endif>Contact</a>
    </nav>
    <div class="nav-actions">
      <a class="nav-action nav-wishlist" href="{{ route('wishlist') }}" aria-label="Wishlist">
        <i class="fa-solid fa-heart fa-icon" aria-hidden="true"></i><span class="nav-action-label">Wishlist</span>
      </a>
      <a class="nav-action" href="{{ route('cart') }}" aria-label="Shopping bag">
        <i class="fa-solid fa-cart-shopping fa-icon" aria-hidden="true"></i><span class="nav-action-label">Bag</span><span class="cart-count">{{ collect(session('cart', []))->sum('quantity') }}</span>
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
          <li><a href="{{ route('articles.index') }}">Articles</a></li>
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