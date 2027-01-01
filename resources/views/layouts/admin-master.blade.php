<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>{{ $siteSetting?->name ?? config('app.name') }} — @yield('title', 'Dashboard')</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" />
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <script>
    (() => {
      const isRackPage = {{ Illuminate\Support\Js::from(request()->routeIs('admin.racks.*')) }};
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
      const colors = {
        ink: isRackPage ? '#25262b' : '#1b0d4f',
        muted: '#737783',
        line: isRackPage ? '#e9e9ed' : '#dce4ff',
        brand: isRackPage ? '#3e9d52' : '#1b0d4f',
      };

      if (!isRackPage) {
        ['blue', 'cyan', 'emerald', 'fuchsia', 'green', 'indigo', 'lime', 'orange', 'pink', 'purple', 'red', 'rose', 'sky', 'teal', 'violet', 'yellow', 'amber'].forEach((name) => {
          colors[name] = fashionBlue;
        });
      }

      tailwind.config = {
        theme: {
          extend: {
            fontFamily: { sans: ['Inter', 'ui-sans-serif', 'system-ui'] },
            colors,
            boxShadow: { soft: '0 2px 8px rgba(20,20,30,.045)', float: '0 10px 25px rgba(25,25,35,.12)' }
          }
        }
      };
    })();
  </script>
  <style>
    * { box-sizing: border-box; }
    body { font-family: Inter, sans-serif; background: #f7f7f8; color: #25262b; }
    .nav-link { transition: .2s ease; }
    .nav-link:hover { background: #f3f4f6; color: #25262b; }
    .nav-link.active { background: linear-gradient(135deg,#36373e,#24252a); color: white; box-shadow: inset 3px 0 #45a45a, 0 5px 12px rgba(20,20,25,.14); }
    body.admin-theme .nav-link.active { background: linear-gradient(135deg,#1b0d4f,#466ce1); box-shadow: inset 3px 0 #eaf0ff, 0 5px 12px rgba(27,13,79,.18); }
    body.admin-theme { background: #f4f6ff; color: #1b0d4f; }
    .nav-link.active i { color: white; }
    .nav-group > summary { list-style: none; cursor: pointer; }
    .nav-group > summary::-webkit-details-marker { display: none; }
    .nav-group[open] .nav-chevron { transform: rotate(180deg); }
    .nav-chevron { transition: transform .28s ease; }
    .nav-group > .nav-submenu {
      display: grid;
      grid-template-rows: 0fr;
      opacity: 0;
      transition: grid-template-rows .28s ease, opacity .2s ease;
    }
    .nav-group[open] > .nav-submenu { grid-template-rows: 1fr; opacity: 1; }
    .nav-submenu > div { min-height: 0; overflow: hidden; }
    @media (prefers-reduced-motion: reduce) {
      .nav-group > .nav-submenu, .nav-chevron { transition: none; }
    }
    .notification-menu { scrollbar-width: thin; }
    .chart-wrap { position: relative; height: 205px; width: 100%; }
    .icon-tile { box-shadow: 0 7px 14px rgba(0,0,0,.18); }
    @media (max-width: 1023px) { .sidebar { transform: translateX(-100%); transition: transform .25s ease; } .sidebar.open { transform: translateX(0); } .scrim.show { display:block; } }
  </style>
  <link rel="stylesheet" href="{{ asset('assets/css/theme.css') }}?v={{ filemtime(public_path('assets/css/theme.css')) }}" />
</head>
<body class="min-h-screen {{ request()->routeIs('admin.racks.*') ? 'rack-theme-exempt' : 'admin-theme' }}">
  <div id="scrim" class="scrim hidden fixed inset-0 z-30 bg-black/35 lg:hidden" onclick="toggleSidebar()"></div>

  <!-- Sidebar -->
  <aside id="sidebar" class="sidebar fixed inset-y-0 left-0 z-40 flex w-[264px] flex-col border-r border-[#e7e7ea] bg-white px-[15px] py-5 lg:translate-x-0">
    <a href="#dashboard" class="flex h-14 items-center gap-3 border-b border-[#f0f0f2] px-3 pb-5">
      <span class="grid h-9 w-9 place-items-center rounded-xl border-2 border-emerald-600 bg-emerald-50 text-emerald-700">
        <i class="fa-solid fa-layer-group" aria-hidden="true"></i>
      </span>
      <span class="text-[16px] font-semibold tracking-tight">{{ $siteSetting?->name ?? config('app.name') }}</span>
    </a>

    <nav class="mt-7 flex-1 space-y-1 overflow-y-auto" aria-label="Main navigation">
      @can('dashboard.view')
        <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }} flex items-center gap-3 rounded-xl px-4 py-3 text-[14px] font-semibold">
          <i class="fa-solid fa-table-columns w-[18px] text-center text-indigo-500" aria-hidden="true"></i>Dashboard
        </a>
      @endcan
      @can('media.view')
        <a href="{{ route('admin.media.index') }}" class="nav-link {{ request()->routeIs('admin.media.*') ? 'active' : '' }} flex items-center gap-3 rounded-xl px-4 py-3 text-[14px] font-medium text-[#34353a]"><i class="fa-solid fa-photo-film w-[18px] text-center text-violet-500" aria-hidden="true"></i>Media library</a>
      @endcan
      @can('articles.view')
        <a href="{{ route('admin.articles.index') }}" class="nav-link {{ request()->routeIs('admin.articles.*') ? 'active' : '' }} flex items-center gap-3 rounded-xl px-4 py-3 text-[14px] font-medium text-[#34353a]"><i class="fa-solid fa-newspaper w-[18px] text-center text-blue-700" aria-hidden="true"></i>Articles</a>
      @endcan
      @can('contact_messages.view')
        <a href="{{ route('admin.contact-messages.index') }}" class="nav-link {{ request()->routeIs('admin.contact-messages.*') ? 'active' : '' }} flex items-center gap-3 rounded-xl px-4 py-3 text-[14px] font-medium text-[#34353a]"><i class="fa-solid fa-envelope-open-text w-[18px] text-center text-emerald-600" aria-hidden="true"></i>Contact messages</a>
      @endcan
      @if (auth()->user()->can('products.view') || auth()->user()->can('racks.view') || auth()->user()->can('reviews.view') || auth()->user()->can('categories.view') || auth()->user()->can('attributes.view'))
      <details class="nav-group" @if (request()->routeIs('admin.products.*') || request()->routeIs('admin.racks.*') || request()->routeIs('admin.reviews.*') || request()->routeIs('admin.categories.*') || request()->routeIs('admin.attributes.*')) open @endif>
        <summary class="nav-link {{ request()->routeIs('admin.products.*') || request()->routeIs('admin.racks.*') || request()->routeIs('admin.reviews.*') || request()->routeIs('admin.categories.*') || request()->routeIs('admin.attributes.*') ? 'active' : '' }} flex items-center gap-3 rounded-xl px-4 py-3 text-[14px] font-medium">
          <i class="fa-solid fa-box-open w-[18px] text-center text-sky-600" aria-hidden="true"></i>
          <span class="flex-1">Products</span>
          <i class="nav-chevron fa-solid fa-chevron-down text-xs text-[#92949b]" aria-hidden="true"></i>
        </summary>
        <div class="nav-submenu">
          <div class="ml-5 mt-1 space-y-1 border-l border-[#e7e7ea] pl-3">
            @can('products.view')
              <a href="{{ route('admin.products.index') }}" class="nav-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }} flex items-center gap-3 rounded-xl px-3 py-2.5 text-[13px] font-medium text-[#34353a]"><i class="fa-solid fa-list w-[17px] text-center text-sky-600" aria-hidden="true"></i>Product list</a>
            @endcan
            @can('racks.view')
              <a href="{{ route('admin.racks.index') }}" class="nav-link {{ request()->routeIs('admin.racks.*') ? 'active' : '' }} flex items-center gap-3 rounded-xl px-3 py-2.5 text-[13px] font-medium text-[#34353a]"><i class="fa-solid fa-boxes-stacked w-[17px] text-center text-orange-500" aria-hidden="true"></i>Racks</a>
            @endcan
            @can('reviews.view')
              <a href="{{ route('admin.reviews.index') }}" class="nav-link {{ request()->routeIs('admin.reviews.*') ? 'active' : '' }} flex items-center gap-3 rounded-xl px-3 py-2.5 text-[13px] font-medium text-[#34353a]"><i class="fa-solid fa-star w-[17px] text-center text-amber-500" aria-hidden="true"></i>Product reviews</a>
            @endcan
            @can('categories.view')
              <a href="{{ route('admin.categories.index') }}" class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }} flex items-center gap-3 rounded-xl px-3 py-2.5 text-[13px] font-medium text-[#34353a]"><i class="fa-solid fa-layer-group w-[17px] text-center text-violet-500" aria-hidden="true"></i>Categories</a>
            @endcan
            @can('attributes.view')
              <a href="{{ route('admin.attributes.index') }}" class="nav-link {{ request()->routeIs('admin.attributes.*') ? 'active' : '' }} flex items-center gap-3 rounded-xl px-3 py-2.5 text-[13px] font-medium text-[#34353a]"><i class="fa-solid fa-tags w-[17px] text-center text-cyan-600" aria-hidden="true"></i>Attributes</a>
            @endcan
          </div>
        </div>
      </details>
      @endif
      @if (auth()->user()->can('customers.view') || auth()->user()->can('suppliers.view'))
      <details class="nav-group" @if (request()->routeIs('admin.customers.*') || request()->routeIs('admin.suppliers.*')) open @endif>
        <summary class="nav-link {{ request()->routeIs('admin.customers.*') || request()->routeIs('admin.suppliers.*') ? 'active' : '' }} flex items-center gap-3 rounded-xl px-4 py-3 text-[14px] font-medium">
          <i class="fa-solid fa-user-gear w-[18px] text-center text-amber-600" aria-hidden="true"></i>
          <span class="flex-1">People</span>
          <i class="nav-chevron fa-solid fa-chevron-down text-xs text-[#92949b]" aria-hidden="true"></i>
        </summary>
        <div class="nav-submenu">
          <div class="ml-5 mt-1 space-y-1 border-l border-[#e7e7ea] pl-3">
            @can('customers.view')
              <a href="{{ route('admin.customers.index') }}" class="nav-link {{ request()->routeIs('admin.customers.*') ? 'active' : '' }} flex items-center gap-3 rounded-xl px-3 py-2.5 text-[13px] font-medium text-[#34353a]"><i class="fa-solid fa-user w-[17px] text-center text-cyan-600" aria-hidden="true"></i>Customers</a>
            @endcan
            @can('suppliers.view')
              <a href="{{ route('admin.suppliers.index') }}" class="nav-link {{ request()->routeIs('admin.suppliers.*') ? 'active' : '' }} flex items-center gap-3 rounded-xl px-3 py-2.5 text-[13px] font-medium text-[#34353a]"><i class="fa-solid fa-truck-field w-[17px] text-center text-orange-500" aria-hidden="true"></i>Suppliers</a>
            @endcan
          </div>
        </div>
      </details>
      @endif

      @if (auth()->user()->can('users.view') || auth()->user()->can('roles.view'))
        <details class="nav-group" @if (request()->routeIs('admin.users.*') || request()->routeIs('admin.roles.*')) open @endif>
          <summary class="nav-link {{ request()->routeIs('admin.users.*') || request()->routeIs('admin.roles.*') ? 'active' : '' }} flex items-center gap-3 rounded-xl px-4 py-3 text-[14px] font-medium">
            <i class="fa-solid fa-users w-[18px] text-center text-amber-600" aria-hidden="true"></i>
            <span class="flex-1">Administration</span>
            <i class="nav-chevron fa-solid fa-chevron-down text-xs text-[#92949b]" aria-hidden="true"></i>
          </summary>
          <div class="nav-submenu">
            <div class="ml-5 mt-1 space-y-1 border-l border-[#e7e7ea] pl-3">
              @can('users.view')
                <a href="{{ route('admin.users.index') }}" class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }} flex items-center gap-3 rounded-xl px-3 py-2.5 text-[13px] font-medium text-[#34353a]"><i class="fa-solid fa-user-shield w-[17px] text-center text-cyan-600" aria-hidden="true"></i>Admin User</a>
              @endcan
              @can('roles.view')
                <a href="{{ route('admin.roles.index') }}" class="nav-link {{ request()->routeIs('admin.roles.*') ? 'active' : '' }} flex items-center gap-3 rounded-xl px-3 py-2.5 text-[13px] font-medium text-[#34353a]"><i class="fa-solid fa-shield-halved w-[17px] text-center text-orange-500" aria-hidden="true"></i>Role Permissions</a>
              @endcan
            </div>
          </div>
        </details>
      @endif
      
      @can('reports.view')
        <a href="{{ route('admin.reports.index') }}" class="nav-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }} flex items-center gap-3 rounded-xl px-4 py-3 text-[14px] font-medium text-[#34353a]"><i class="fa-solid fa-chart-pie w-[18px] text-center text-emerald-600" aria-hidden="true"></i>Reports</a>
      @endcan
      @can('orders.view')
      <a href="{{ route('admin.orders.index') }}" class="nav-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }} flex items-center gap-3 rounded-xl px-4 py-3 text-[14px] font-medium text-[#34353a]"><i class="fa-solid fa-receipt w-[18px] text-center text-sky-600" aria-hidden="true"></i>Orders</a>
      @endcan
      @can('reviews.view')
      <a href="{{ route('admin.reviews.index') }}" class="nav-link {{ request()->routeIs('admin.reviews.*') ? 'active' : '' }} flex items-center gap-3 rounded-xl px-4 py-3 text-[14px] font-medium text-[#34353a]"><i class="fa-solid fa-star w-[18px] text-center text-amber-500" aria-hidden="true"></i>Reviews</a>
      @endcan
      @can('notifications.view')
      <a href="{{ route('admin.notifications.index') }}" class="nav-link {{ request()->routeIs('admin.notifications.*') ? 'active' : '' }} flex items-center gap-3 rounded-xl px-4 py-3 text-[14px] font-medium text-[#34353a]"><i class="fa-solid fa-bell w-[18px] text-center text-blue-700" aria-hidden="true"></i>Notifications</a>
      @endcan
      @can('coupons.view')
      <a href="{{ route('admin.coupons.index') }}" class="nav-link {{ request()->routeIs('admin.coupons.*') ? 'active' : '' }} flex items-center gap-3 rounded-xl px-4 py-3 text-[14px] font-medium text-[#34353a]"><i class="fa-solid fa-ticket w-[18px] text-center text-blue-700" aria-hidden="true"></i>Coupons</a>
      @endcan
      @can('pos.view')
      <a href="{{ route('admin.pos.index') }}" class="nav-link {{ request()->routeIs('admin.pos.*') ? 'active' : '' }} flex items-center gap-3 rounded-xl px-4 py-3 text-[14px] font-medium text-[#34353a]"><i class="fa-solid fa-cash-register w-[18px] text-center text-blue-700" aria-hidden="true"></i>Point of sale</a>
      @endcan
      @if (auth()->user()->can('inventory.view') || auth()->user()->can('warehouses.view') || auth()->user()->can('purchases.view'))
      <details class="nav-group" @if (request()->routeIs('admin.inventory.*') || request()->routeIs('admin.warehouses.*') || request()->routeIs('admin.purchases.*')) open @endif>
        <summary class="nav-link {{ request()->routeIs('admin.inventory.*') || request()->routeIs('admin.warehouses.*') || request()->routeIs('admin.purchases.*') ? 'active' : '' }} flex items-center gap-3 rounded-xl px-4 py-3 text-[14px] font-medium">
          <i class="fa-solid fa-boxes-stacked w-[18px] text-center text-orange-500" aria-hidden="true"></i>
          <span class="flex-1">Inventory</span>
          <i class="nav-chevron fa-solid fa-chevron-down text-xs text-[#92949b]" aria-hidden="true"></i>
        </summary>
        <div class="nav-submenu">
          <div class="ml-5 mt-1 space-y-1 border-l border-[#e7e7ea] pl-3">
            @can('inventory.view')
              <a href="{{ route('admin.inventory.index') }}" class="nav-link {{ request()->routeIs('admin.inventory.*') ? 'active' : '' }} flex items-center gap-3 rounded-xl px-3 py-2.5 text-[13px] font-medium text-[#34353a]"><i class="fa-solid fa-boxes-stacked w-[17px] text-center text-orange-500" aria-hidden="true"></i>Stock</a>
            @endcan
            @can('warehouses.view')
              <a href="{{ route('admin.warehouses.index') }}" class="nav-link {{ request()->routeIs('admin.warehouses.*') ? 'active' : '' }} flex items-center gap-3 rounded-xl px-3 py-2.5 text-[13px] font-medium text-[#34353a]"><i class="fa-solid fa-warehouse w-[17px] text-center text-cyan-600" aria-hidden="true"></i>Warehouses</a>
            @endcan
            @can('purchases.view')
              <a href="{{ route('admin.purchases.index') }}" class="nav-link {{ request()->routeIs('admin.purchases.*') ? 'active' : '' }} flex items-center gap-3 rounded-xl px-3 py-2.5 text-[13px] font-medium text-[#34353a]"><i class="fa-solid fa-truck-ramp-box w-[17px] text-center text-violet-500" aria-hidden="true"></i>Purchases</a>
            @endcan
          </div>
        </div>
      </details>
      @endif
      <a href="{{ route('profile.edit') }}" class="nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }} flex items-center gap-3 rounded-xl px-4 py-3 text-[14px] font-medium"><i class="fa-solid fa-user-gear w-[18px] text-center text-slate-500" aria-hidden="true"></i>Profile</a>
      
    </nav>

    <div class="mt-auto space-y-3 px-1 pt-8">
      @can('settings.view')
        <a href="{{ route('admin.settings.edit') }}" class="flex h-12 items-center justify-center gap-2 rounded-xl border border-[#303137] bg-white text-[14px] font-medium hover:bg-gray-50"><i class="fa-solid fa-gear text-[#92949b]" aria-hidden="true"></i>Settings</a>
      @endcan
    </div>
  </aside>

  <!-- Main content -->
  <main id="dashboard" class="min-h-screen lg:ml-[264px]">
    <header class="sticky top-0 z-20 flex h-[74px] items-center justify-between border-b border-[#ededf0] bg-[#f7f7f8]/95 px-5 backdrop-blur md:px-8 xl:px-10">
      <div class="flex items-center gap-3">
        <button onclick="toggleSidebar()" class="grid h-10 w-10 place-items-center rounded-xl border border-[#e5e5e8] bg-white lg:hidden" aria-label="Open menu"><i class="fa-solid fa-bars" aria-hidden="true"></i></button>
        <div class="text-[13px] text-[#9a9ba1]">Pages <span class="px-2 text-[#c1c2c7]">/</span> <span class="font-semibold text-[#34353a]">@yield('title', 'Dashboard')</span></div>
      </div>
      <div class="flex items-center gap-3 md:gap-5">
        <label class="hidden items-center gap-2 rounded-lg border border-[#dedee2] bg-white px-3 md:flex md:w-[235px]">
          <i class="fa-solid fa-magnifying-glass text-[#a1a2a8]" aria-hidden="true"></i>
          <input id="searchInput" type="search" placeholder="Type here..." class="h-10 w-full bg-transparent text-[13px] outline-none placeholder:text-[#a1a2a8]" />
        </label>
        @can('pos.view')
          <a class="rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-2.5 text-[12px] font-semibold text-emerald-800 transition hover:bg-emerald-100" href="{{ route('admin.pos.index') }}">POS view</a>
        @endcan
        @can('settings.view')
          <a href="{{ route('admin.settings.edit') }}" class="hidden text-[#777981] hover:text-[#25262b] sm:block" aria-label="Settings"><i class="fa-solid fa-gear" aria-hidden="true"></i></a>
        @endcan
        @can('notifications.view')
        <div class="relative" id="admin-notifications">
          <button
            id="notification-toggle"
            class="relative grid h-10 w-10 place-items-center rounded-lg text-[#777981] hover:bg-white hover:text-[#25262b]"
            type="button"
            aria-label="Notifications"
            aria-expanded="false"
            aria-controls="notification-menu"
          >
            <i class="fa-solid fa-bell" aria-hidden="true"></i>
            @if ($adminUnreadNotificationCount > 0)
              <span class="absolute -right-1 -top-1 min-w-5 rounded-full bg-[#1e3a8a] px-1 text-center text-[10px] font-bold leading-5 text-white" aria-label="{{ $adminUnreadNotificationCount }} unread notifications">{{ $adminUnreadNotificationCount > 99 ? '99+' : $adminUnreadNotificationCount }}</span>
            @endif
          </button>
          <section id="notification-menu" class="notification-menu absolute right-0 top-full z-50 mt-2 hidden w-80 max-w-[calc(100vw-2rem)] overflow-hidden rounded-xl border border-[#e7e7ea] bg-white shadow-float" aria-label="Recent notifications">
            <div class="flex items-center justify-between border-b border-[#ededf0] px-4 py-3">
              <h2 class="text-sm font-semibold">Notifications</h2>
              <a href="{{ route('admin.notifications.index') }}" class="text-xs font-semibold text-[#737783] underline-offset-4 hover:underline">View all · {{ $adminUnreadNotificationCount }} unread</a>
            </div>
            @endcan
            <div class="max-h-80 overflow-y-auto">
              @forelse ($adminNotifications as $notification)
                <form method="POST" action="{{ route('admin.notifications.read', $notification->id) }}">
                  @csrf
                  <button type="submit" class="block w-full border-b border-[#f0f0f2] px-4 py-3 text-left transition hover:bg-[#f7f7f8]">
                    <p class="text-sm font-semibold text-[#25262b]">{{ $notification->data['title'] ?? 'Notification' }}</p>
                    <p class="mt-1 text-xs leading-5 text-[#737783]">{{ $notification->data['message'] ?? '' }}</p>
                    <time class="mt-1 block text-[11px] text-[#9a9ba1]" datetime="{{ $notification->created_at->toIso8601String() }}">{{ $notification->created_at->diffForHumans() }}</time>
                  </button>
                </form>
              @empty
                <p class="px-4 py-6 text-center text-sm text-[#737783]">No notifications yet.</p>
              @endforelse
            </div>
          </section>
        </div>
        <div class="relative" id="admin-account">
          <button
            id="account-toggle"
            class="flex h-10 items-center gap-2 rounded-lg border border-[#dedee2] bg-white px-3 text-sm font-semibold text-[#55565d] transition hover:border-[#bfc0c6] hover:text-[#25262b]"
            type="button"
            aria-label="Open account menu"
            aria-expanded="false"
            aria-controls="account-menu"
          >
            <i class="fa-solid fa-circle-user text-lg" aria-hidden="true"></i>
            <span class="hidden max-w-32 truncate sm:block">{{ auth()->user()->name }}</span>
            <i class="fa-solid fa-chevron-down text-[10px]" aria-hidden="true"></i>
          </button>
          <section id="account-menu" class="absolute right-0 top-full z-50 mt-2 hidden w-64 overflow-hidden rounded-xl border border-[#e7e7ea] bg-white shadow-float" aria-label="Account menu">
            <div class="border-b border-[#f0f0f2] px-4 py-3">
              <p class="truncate text-sm font-semibold text-[#25262b]">{{ auth()->user()->name }}</p>
              <p class="truncate text-xs text-[#85868d]">{{ auth()->user()->email }}</p>
            </div>
            <nav class="grid gap-1 p-2" aria-label="Account links">
              <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm text-[#55565d] hover:bg-[#f7f7f8] hover:text-[#25262b]">
                <i class="fa-solid fa-user-gear w-4 text-center text-[#85868d]" aria-hidden="true"></i>Profile
              </a>
              @can('notifications.view')
                <a href="{{ route('admin.notifications.index') }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm text-[#55565d] hover:bg-[#f7f7f8] hover:text-[#25262b]">
                  <i class="fa-solid fa-bell w-4 text-center text-[#85868d]" aria-hidden="true"></i>Notifications
                  @if ($adminUnreadNotificationCount > 0)
                    <span class="ml-auto rounded-full bg-[#eff6ff] px-2 py-0.5 text-xs font-semibold text-[#1e3a8a]">{{ $adminUnreadNotificationCount > 99 ? '99+' : $adminUnreadNotificationCount }}</span>
                  @endif
                </a>
              @endcan
              @can('orders.view')
                <a href="{{ route('admin.orders.index') }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm text-[#55565d] hover:bg-[#f7f7f8] hover:text-[#25262b]">
                  <i class="fa-solid fa-receipt w-4 text-center text-[#85868d]" aria-hidden="true"></i>Orders
                </a>
              @endcan
              @can('settings.view')
                <a href="{{ route('admin.settings.edit') }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm text-[#55565d] hover:bg-[#f7f7f8] hover:text-[#25262b]">
                  <i class="fa-solid fa-gear w-4 text-center text-[#85868d]" aria-hidden="true"></i>Settings
                </a>
              @endcan
            </nav>
            <form method="POST" action="{{ route('logout') }}" class="border-t border-[#f0f0f2] p-2">
              @csrf
              <button type="submit" class="flex w-full items-center gap-3 rounded-lg px-3 py-2.5 text-left text-sm font-semibold text-[#1e3a8a] hover:bg-blue-50">
                <i class="fa-solid fa-right-from-bracket w-4 text-center" aria-hidden="true"></i>Log out
              </button>
            </form>
          </section>
        </div>
      </div>
    </header>
    @yield('content')
     </main>

  <script>
    function toggleSidebar() {
      document.getElementById('sidebar').classList.toggle('open');
      document.getElementById('scrim').classList.toggle('show');
    }

    const notificationToggle = document.getElementById('notification-toggle');
    const notificationMenu = document.getElementById('notification-menu');
    const notificationContainer = document.getElementById('admin-notifications');
    if (notificationToggle && notificationMenu && notificationContainer) {
      notificationToggle.addEventListener('click', () => {
        const isExpanded = notificationToggle.getAttribute('aria-expanded') === 'true';
        notificationToggle.setAttribute('aria-expanded', String(!isExpanded));
        notificationMenu.classList.toggle('hidden', isExpanded);
      });

      document.addEventListener('click', (event) => {
        if (!notificationContainer.contains(event.target)) {
          notificationToggle.setAttribute('aria-expanded', 'false');
          notificationMenu.classList.add('hidden');
        }
      });

      document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
          notificationToggle.setAttribute('aria-expanded', 'false');
          notificationMenu.classList.add('hidden');
        }
      });
    }

    const accountToggle = document.getElementById('account-toggle');
    const accountMenu = document.getElementById('account-menu');
    const accountContainer = document.getElementById('admin-account');
    if (accountToggle && accountMenu && accountContainer) {
      accountToggle.addEventListener('click', () => {
        const isExpanded = accountToggle.getAttribute('aria-expanded') === 'true';
        accountToggle.setAttribute('aria-expanded', String(!isExpanded));
        accountMenu.classList.toggle('hidden', isExpanded);
      });

      document.addEventListener('click', (event) => {
        if (!accountContainer.contains(event.target)) {
          accountToggle.setAttribute('aria-expanded', 'false');
          accountMenu.classList.add('hidden');
        }
      });

      document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
          accountToggle.setAttribute('aria-expanded', 'false');
          accountMenu.classList.add('hidden');
        }
      });
    }

    const green = '#45a45a';
    const commonOptions = {
      responsive: true,
      maintainAspectRatio: false,
      plugins: { legend: { display: false }, tooltip: { backgroundColor: '#25262b', padding: 10, displayColors: false, titleFont: { family: 'Inter' }, bodyFont: { family: 'Inter' } } },
      scales: {
        x: { grid: { display: false }, border: { display: false }, ticks: { color: '#85868d', font: { family: 'Inter', size: 11 } } },
        y: { beginAtZero: true, grid: { color: '#ededf0', drawBorder: false }, border: { display: false }, ticks: { color: '#85868d', padding: 8, font: { family: 'Inter', size: 11 }, maxTicksLimit: 5 } }
      }
    };

    const viewsCanvas = document.getElementById('viewsChart');
    if (viewsCanvas) {
      new Chart(viewsCanvas, {
        type: 'bar',
        data: { labels: ['M', 'T', 'W', 'T', 'F', 'S', 'S'], datasets: [{ data: [50, 45, 22, 28, 50, 60, 76], backgroundColor: green, borderRadius: 5, borderSkipped: false, barPercentage: .72, categoryPercentage: .78 }] },
        options: { ...commonOptions, scales: { ...commonOptions.scales, y: { ...commonOptions.scales.y, max: 100, ticks: { ...commonOptions.scales.y.ticks, stepSize: 50 } } } }
      });
    }

    const lineData = (labels, values, max) => ({
      type: 'line',
      data: { labels, datasets: [{ data: values, borderColor: green, backgroundColor: green, borderWidth: 2, pointRadius: 3, pointHoverRadius: 5, pointBackgroundColor: green, pointBorderColor: green, tension: 0, fill: false }] },
      options: { ...commonOptions, scales: { ...commonOptions.scales, y: { ...commonOptions.scales.y, ...(max ? { max } : {}) } } }
    });
    const salesCanvas = document.getElementById('salesChart');
    if (salesCanvas) {
      new Chart(salesCanvas, lineData(['J','F','M','A','M','J','J','A','S','O','N','D'], [125,230,135,445,245,365,275,185,95,300,315,220], 600));
    }

    const tasksCanvas = document.getElementById('tasksChart');
    if (tasksCanvas) {
      new Chart(tasksCanvas, lineData(['Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'], [55,45,300,220,500,250,400,230,500], 600));
    }

    // Lightweight search: highlights matching text in the dashboard without a backend.
    document.getElementById('searchInput')?.addEventListener('keydown', (event) => {
      if (event.key === 'Enter') {
        const term = event.target.value.trim().toLowerCase();
        const cards = [...document.querySelectorAll('main article')];
        cards.forEach(card => {
          card.classList.toggle('ring-2', !!term && card.innerText.toLowerCase().includes(term));
          card.classList.toggle('ring-green-400', !!term && card.innerText.toLowerCase().includes(term));
        });
      }
    });
  </script>
  @stack('scripts')
</body>
</html>
