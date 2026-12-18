<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>OriLove Team — @yield('title', 'Dashboard')</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: { sans: ['Inter', 'ui-sans-serif', 'system-ui'] },
          colors: { ink: '#25262b', muted: '#737783', line: '#e9e9ed', brand: '#3e9d52' },
          boxShadow: { soft: '0 2px 8px rgba(20,20,30,.045)', float: '0 10px 25px rgba(25,25,35,.12)' }
        }
      }
    }
  </script>
  <style>
    * { box-sizing: border-box; }
    body { font-family: Inter, sans-serif; background: #f7f7f8; color: #25262b; }
    .nav-link { transition: .2s ease; }
    .nav-link:hover { background: #f0f0f2; }
    .nav-link.active { background: linear-gradient(135deg,#33343a,#202126); color: white; box-shadow: 0 5px 12px rgba(20,20,25,.14); }
    .nav-link.active svg { color: white; }
    .chart-wrap { position: relative; height: 205px; width: 100%; }
    .icon-tile { box-shadow: 0 7px 14px rgba(0,0,0,.18); }
    @media (max-width: 1023px) { .sidebar { transform: translateX(-100%); transition: transform .25s ease; } .sidebar.open { transform: translateX(0); } .scrim.show { display:block; } }
  </style>
</head>
<body class="min-h-screen">
  <div id="scrim" class="scrim hidden fixed inset-0 z-30 bg-black/35 lg:hidden" onclick="toggleSidebar()"></div>

  <!-- Sidebar -->
  <aside id="sidebar" class="sidebar fixed inset-y-0 left-0 z-40 flex w-[264px] flex-col border-r border-[#e7e7ea] bg-white px-[15px] py-5 lg:translate-x-0">
    <a href="#dashboard" class="flex h-14 items-center gap-3 border-b border-[#f0f0f2] px-3 pb-5">
      <span class="grid h-9 w-9 place-items-center rounded-xl border-2 border-[#33343a] text-[#33343a]">
        <svg viewBox="0 0 24 24" class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M3 4h8v7H3zM13 4h8v7h-8zM8 13v7m8-7v7M4.5 17.5 8 21l3.5-3.5M12.5 17.5 16 21l3.5-3.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
      </span>
      <span class="text-[16px] font-semibold tracking-tight">OriLove Team</span>
    </a>

    <nav class="mt-7 flex-1 space-y-1 overflow-y-auto" aria-label="Main navigation">
      <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }} flex items-center gap-3 rounded-xl px-4 py-3 text-[14px] font-semibold">
        <svg class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="3" width="8" height="8" rx="1.5"/><rect x="13" y="3" width="8" height="5" rx="1.5"/><rect x="13" y="10" width="8" height="11" rx="1.5"/><rect x="3" y="13" width="8" height="8" rx="1.5"/></svg>Dashboard
      </a>
      <a href="{{ route('admin.products.index') }}" class="nav-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }} flex items-center gap-3 rounded-xl px-4 py-3 text-[14px] font-medium text-[#34353a]">Products</a>
      <a href="{{ route('admin.attributes.index') }}" class="nav-link {{ request()->routeIs('admin.attributes.*') ? 'active' : '' }} flex items-center gap-3 rounded-xl px-4 py-3 text-[14px] font-medium text-[#34353a]">Attributes</a>
      <a href="{{ route('admin.categories.index') }}" class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }} flex items-center gap-3 rounded-xl px-4 py-3 text-[14px] font-medium text-[#34353a]"><svg class="h-[18px] w-[18px] text-[#92949b]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="M3 10h18M9 4v16m6-16v16"/></svg>Categories</a>
      <a href="{{ route('admin.customers.index') }}" class="nav-link {{ request()->routeIs('admin.customers.*') ? 'active' : '' }} flex items-center gap-3 rounded-xl px-4 py-3 text-[14px] font-medium text-[#34353a]"><svg class="h-[18px] w-[18px] text-[#92949b]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="M3 10h18M9 4v16m6-16v16"/></svg>Customers</a>
      <a href="{{ route('admin.orders.index') }}" class="nav-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }} flex items-center gap-3 rounded-xl px-4 py-3 text-[14px] font-medium text-[#34353a]">Orders</a>
      <a href="{{ route('admin.pos.index') }}" class="nav-link {{ request()->routeIs('admin.pos.*') ? 'active' : '' }} flex items-center gap-3 rounded-xl px-4 py-3 text-[14px] font-medium text-[#34353a]">Point of sale</a>
      <a href="{{ route('admin.inventory.index') }}" class="nav-link {{ request()->routeIs('admin.inventory.*') ? 'active' : '' }} flex items-center gap-3 rounded-xl px-4 py-3 text-[14px] font-medium text-[#34353a]">Inventory</a>
      <a href="{{ route('admin.purchases.index') }}" class="nav-link {{ request()->routeIs('admin.purchases.*') ? 'active' : '' }} flex items-center gap-3 rounded-xl px-4 py-3 text-[14px] font-medium text-[#34353a]">Purchases</a>
      <a href="{{ route('admin.suppliers.index') }}" class="nav-link {{ request()->routeIs('admin.suppliers.*') ? 'active' : '' }} flex items-center gap-3 rounded-xl px-4 py-3 text-[14px] font-medium text-[#34353a]">Suppliers</a>
      <a href="{{ route('admin.warehouses.index') }}" class="nav-link {{ request()->routeIs('admin.warehouses.*') ? 'active' : '' }} flex items-center gap-3 rounded-xl px-4 py-3 text-[14px] font-medium text-[#34353a]">Warehouses</a>
    </nav>

    <p class="mb-3 mt-8 px-4 text-[11px] font-bold uppercase tracking-[.06em] text-[#a0a1a7]">Account pages</p>
    <nav class="space-y-2">
      <a href="{{ route('profile.edit') }}" class="nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }} flex items-center gap-3 rounded-xl px-4 py-3 text-[14px] font-medium"><svg class="h-[18px] w-[18px] text-[#92949b]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="8" r="3.5"/><path d="M4 20c.8-3.4 3.5-5 8-5s7.2 1.6 8 5" stroke-linecap="round"/></svg>Profile</a>
      <a href="#signin" class="nav-link flex items-center gap-3 rounded-xl px-4 py-3 text-[14px] font-medium"><svg class="h-[18px] w-[18px] text-[#92949b]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M10 17 15 12 10 7M15 12H3M13 3h6a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-6" stroke-linecap="round" stroke-linejoin="round"/></svg>Sign In</a>
      <a href="#signup" class="nav-link flex items-center gap-3 rounded-xl px-4 py-3 text-[14px] font-medium"><svg class="h-[18px] w-[18px] text-[#92949b]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="4" y="3" width="16" height="18" rx="2"/><path d="M8 8h8M8 12h8M8 16h5" stroke-linecap="round"/></svg>Sign Up</a>
    </nav>

    <div class="mt-auto space-y-3 px-1 pt-8">
      <a href="{{ route('admin.settings.edit') }}" class="flex h-12 items-center justify-center rounded-xl border border-[#303137] bg-white text-[14px] font-medium hover:bg-gray-50">Settings</a>
      <a href="#upgrade" class="flex h-12 items-center justify-center rounded-xl bg-gradient-to-r from-[#37383e] to-[#222329] text-[14px] font-semibold text-white shadow-soft hover:opacity-95">Upgrade to pro</a>
    </div>
  </aside>

  <!-- Main content -->
  <main id="dashboard" class="min-h-screen lg:ml-[264px]">
    <header class="sticky top-0 z-20 flex h-[74px] items-center justify-between border-b border-[#ededf0] bg-[#f7f7f8]/95 px-5 backdrop-blur md:px-8 xl:px-10">
      <div class="flex items-center gap-3">
        <button onclick="toggleSidebar()" class="grid h-10 w-10 place-items-center rounded-xl border border-[#e5e5e8] bg-white lg:hidden" aria-label="Open menu"><svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 6h16M4 12h16M4 18h16" stroke-linecap="round"/></svg></button>
        <div class="text-[13px] text-[#9a9ba1]">Pages <span class="px-2 text-[#c1c2c7]">/</span> <span class="font-semibold text-[#34353a]">@yield('title', 'Dashboard')</span></div>
      </div>
      <div class="flex items-center gap-3 md:gap-5">
        <label class="hidden items-center gap-2 rounded-lg border border-[#dedee2] bg-white px-3 md:flex md:w-[235px]">
          <svg class="h-4 w-4 text-[#a1a2a8]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="11" cy="11" r="7"/><path d="m16 16 4 4" stroke-linecap="round"/></svg>
          <input id="searchInput" type="search" placeholder="Type here..." class="h-10 w-full bg-transparent text-[13px] outline-none placeholder:text-[#a1a2a8]" />
        </label>
        <button class="rounded-lg border border-[#df4775] bg-white px-4 py-2.5 text-[12px] font-semibold text-[#d83e70] transition hover:bg-pink-50">Online Builder</button>
        <button class="hidden items-center gap-2 rounded-lg border border-[#dedee2] bg-white px-3 py-2 text-[12px] font-semibold sm:flex"><svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="m12 3 2.7 5.5 6.1.9-4.4 4.3 1 6.1-5.4-2.9-5.4 2.9 1-6.1-4.4-4.3 6.1-.9L12 3Z" stroke-linejoin="round"/></svg>Star <span class="border-l border-[#e5e5e8] pl-2 font-medium">12,184</span></button>
        <button class="hidden text-[#777981] hover:text-[#25262b] sm:block" aria-label="Settings"><svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="3"/><path d="m19.4 15 .1.1 1.4 1.1-1.4 2.4-1.7-.6a8 8 0 0 1-1.5.9l-.3 1.8h-2.8l-.3-1.8a8 8 0 0 1-1.5-.9l-1.7.6-1.4-2.4 1.4-1.1a7 7 0 0 1 0-1.8l-1.4-1.1 1.4-2.4 1.7.6a8 8 0 0 1 1.5-.9l.3-1.8h2.8l.3 1.8a8 8 0 0 1 1.5.9l1.7-.6 1.4 2.4-1.4 1.1a7 7 0 0 1 0 1.8Z" stroke-linejoin="round"/></svg></button>
        <button class="relative text-[#777981] hover:text-[#25262b]" aria-label="Notifications"><svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M18 9a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9ZM10 21h4" stroke-linecap="round"/></svg><span class="absolute right-0 top-0 h-1.5 w-1.5 rounded-full bg-[#e34b6d]"></span></button>
        <form method="POST" action="{{ route('logout') }}">
          @csrf
          <button type="submit" class="flex items-center gap-2 rounded-lg border border-[#dedee2] bg-white px-3 py-2 text-[12px] font-semibold text-[#777981] transition hover:border-[#df4775] hover:text-[#d83e70] focus:outline-none focus:ring-2 focus:ring-[#df4775]/30">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M10 17 15 12 10 7M15 12H3M13 3h6a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-6" stroke-linecap="round" stroke-linejoin="round"/></svg>
            <span>Log out</span>
          </button>
        </form>
      </div>
    </header>
    @yield('content')
     </main>

  <script>
    function toggleSidebar() {
      document.getElementById('sidebar').classList.toggle('open');
      document.getElementById('scrim').classList.toggle('show');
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
</body>
</html>
