<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Creative Tim — Dashboard</title>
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
      <span class="text-[16px] font-semibold tracking-tight">Creative Tim</span>
    </a>

    <nav class="mt-7 space-y-2" aria-label="Main navigation">
      <a href="#dashboard" class="nav-link active flex items-center gap-3 rounded-xl px-4 py-3 text-[14px] font-semibold">
        <svg class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="3" width="8" height="8" rx="1.5"/><rect x="13" y="3" width="8" height="5" rx="1.5"/><rect x="13" y="10" width="8" height="11" rx="1.5"/><rect x="3" y="13" width="8" height="8" rx="1.5"/></svg>Dashboard
      </a>
      <a href="#tables" class="nav-link flex items-center gap-3 rounded-xl px-4 py-3 text-[14px] font-medium text-[#34353a]"><svg class="h-[18px] w-[18px] text-[#92949b]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="M3 10h18M9 4v16m6-16v16"/></svg>Tables</a>
      <a href="#billing" class="nav-link flex items-center gap-3 rounded-xl px-4 py-3 text-[14px] font-medium text-[#34353a]"><svg class="h-[18px] w-[18px] text-[#92949b]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 10h18M7 15h4"/></svg>Billing</a>
      <a href="#virtual-reality" class="nav-link flex items-center gap-3 rounded-xl px-4 py-3 text-[14px] font-medium text-[#34353a]"><svg class="h-[18px] w-[18px] text-[#92949b]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 3 4 7v10l8 4 8-4V7l-8-4Z"/><path d="m4 7 8 4 8-4M12 11v10M8 5l8 4"/></svg>Virtual Reality</a>
      <a href="#rtl" class="nav-link flex items-center gap-3 rounded-xl px-4 py-3 text-[14px] font-medium text-[#34353a]"><svg class="h-[18px] w-[18px] text-[#92949b]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 5h16M8 5v14m8-14v8M5 19h6M14 13h5" stroke-linecap="round"/><path d="m6 8 2 2 2-2"/></svg>RTL</a>
      <a href="#notifications" class="nav-link flex items-center gap-3 rounded-xl px-4 py-3 text-[14px] font-medium text-[#34353a]"><svg class="h-[18px] w-[18px] text-[#92949b]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M18 9a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9ZM10 21h4" stroke-linecap="round"/></svg>Notifications</a>
    </nav>

    <p class="mb-3 mt-8 px-4 text-[11px] font-bold uppercase tracking-[.06em] text-[#a0a1a7]">Account pages</p>
    <nav class="space-y-2">
      <a href="#profile" class="nav-link flex items-center gap-3 rounded-xl px-4 py-3 text-[14px] font-medium"><svg class="h-[18px] w-[18px] text-[#92949b]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="8" r="3.5"/><path d="M4 20c.8-3.4 3.5-5 8-5s7.2 1.6 8 5" stroke-linecap="round"/></svg>Profile</a>
      <a href="#signin" class="nav-link flex items-center gap-3 rounded-xl px-4 py-3 text-[14px] font-medium"><svg class="h-[18px] w-[18px] text-[#92949b]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M10 17 15 12 10 7M15 12H3M13 3h6a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-6" stroke-linecap="round" stroke-linejoin="round"/></svg>Sign In</a>
      <a href="#signup" class="nav-link flex items-center gap-3 rounded-xl px-4 py-3 text-[14px] font-medium"><svg class="h-[18px] w-[18px] text-[#92949b]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="4" y="3" width="16" height="18" rx="2"/><path d="M8 8h8M8 12h8M8 16h5" stroke-linecap="round"/></svg>Sign Up</a>
    </nav>

    <div class="mt-auto space-y-3 px-1 pt-8">
      <a href="#documentation" class="flex h-12 items-center justify-center rounded-xl border border-[#303137] bg-white text-[14px] font-medium hover:bg-gray-50">Documentation</a>
      <a href="#upgrade" class="flex h-12 items-center justify-center rounded-xl bg-gradient-to-r from-[#37383e] to-[#222329] text-[14px] font-semibold text-white shadow-soft hover:opacity-95">Upgrade to pro</a>
    </div>
  </aside>

  <!-- Main content -->
  <main id="dashboard" class="min-h-screen lg:ml-[264px]">
    <header class="sticky top-0 z-20 flex h-[74px] items-center justify-between border-b border-[#ededf0] bg-[#f7f7f8]/95 px-5 backdrop-blur md:px-8 xl:px-10">
      <div class="flex items-center gap-3">
        <button onclick="toggleSidebar()" class="grid h-10 w-10 place-items-center rounded-xl border border-[#e5e5e8] bg-white lg:hidden" aria-label="Open menu"><svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 6h16M4 12h16M4 18h16" stroke-linecap="round"/></svg></button>
        <div class="text-[13px] text-[#9a9ba1]">Pages <span class="px-2 text-[#c1c2c7]">/</span> <span class="font-semibold text-[#34353a]">Dashboard</span></div>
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

    <div class="px-5 pb-10 pt-7 md:px-8 xl:px-10">
      <div class="mb-7">
        <h1 class="text-[27px] font-bold tracking-tight text-[#25262b]">Dashboard</h1>
        <p class="mt-1 text-[15px] text-[#85868d]">Check the sales, value and bounce rate by country.</p>
      </div>

      <!-- Stat cards -->
      <section class="grid grid-cols-1 gap-5 sm:grid-cols-2 2xl:grid-cols-4" aria-label="Key metrics">
        <article class="relative rounded-xl border border-[#e8e8eb] bg-white px-5 pb-4 pt-4 shadow-soft">
          <div class="text-[14px] text-[#85868d]">Today's Money</div><div class="mt-1 text-[29px] font-bold tracking-tight">$53k</div>
          <div class="mt-2 text-[13px]"><span class="font-bold text-[#45a45a]">+55%</span><span class="ml-1 text-[#888990]">than last week</span></div>
          <div class="icon-tile absolute right-4 top-3 grid h-[56px] w-[56px] place-items-center rounded-xl bg-gradient-to-br from-[#3b3c42] to-[#202126] text-white"><svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="8" width="18" height="12" rx="2"/><path d="M7 8V5h10v3M9 14h6" stroke-linecap="round"/></svg></div>
        </article>
        <article class="relative rounded-xl border border-[#e8e8eb] bg-white px-5 pb-4 pt-4 shadow-soft">
          <div class="text-[14px] text-[#85868d]">Today's Users</div><div class="mt-1 text-[29px] font-bold tracking-tight">2,300</div>
          <div class="mt-2 text-[13px]"><span class="font-bold text-[#45a45a]">+3%</span><span class="ml-1 text-[#888990]">than last month</span></div>
          <div class="icon-tile absolute right-4 top-3 grid h-[56px] w-[56px] place-items-center rounded-xl bg-gradient-to-br from-[#3b3c42] to-[#202126] text-white"><svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="8" r="3"/><path d="M5 19c.7-3 3-4.5 7-4.5s6.3 1.5 7 4.5H5Z" stroke-linejoin="round"/></svg></div>
        </article>
        <article class="relative rounded-xl border border-[#e8e8eb] bg-white px-5 pb-4 pt-4 shadow-soft">
          <div class="text-[14px] text-[#85868d]">Ads Views</div><div class="mt-1 text-[29px] font-bold tracking-tight">3,462</div>
          <div class="mt-2 text-[13px]"><span class="font-bold text-[#e14d48]">-2%</span><span class="ml-1 text-[#888990]">than yesterday</span></div>
          <div class="icon-tile absolute right-4 top-3 grid h-[56px] w-[56px] place-items-center rounded-xl bg-gradient-to-br from-[#3b3c42] to-[#202126] text-white"><svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 20V11h4v9M10 20V5h4v15M16 20v-7h4v7" stroke-linejoin="round"/></svg></div>
        </article>
        <article class="relative rounded-xl border border-[#e8e8eb] bg-white px-5 pb-4 pt-4 shadow-soft">
          <div class="text-[14px] text-[#85868d]">Sales</div><div class="mt-1 text-[29px] font-bold tracking-tight">$103,430</div>
          <div class="mt-2 text-[13px]"><span class="font-bold text-[#45a45a]">+5%</span><span class="ml-1 text-[#888990]">than yesterday</span></div>
          <div class="icon-tile absolute right-4 top-3 grid h-[56px] w-[56px] place-items-center rounded-xl bg-gradient-to-br from-[#3b3c42] to-[#202126] text-white"><svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="8" width="18" height="12" rx="2"/><path d="M7 8V5h10v3M9 14h6" stroke-linecap="round"/></svg></div>
        </article>
      </section>

      <!-- Charts -->
      <section class="mt-7 grid grid-cols-1 gap-5 xl:grid-cols-3">
        <article class="rounded-xl border border-[#e8e8eb] bg-white p-5 shadow-soft">
          <h2 class="text-[17px] font-semibold">Website Views</h2><p class="mt-1 text-[13px] text-[#898a91]">Last Campaign Performance</p>
          <div class="chart-wrap mt-6"><canvas id="viewsChart"></canvas></div>
          <div class="mt-5 flex items-center gap-2 border-t border-[#f0f0f2] pt-4 text-[13px] text-[#8b8c92]"><svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2" stroke-linecap="round"/></svg>campaign sent 2 days ago</div>
        </article>
        <article class="rounded-xl border border-[#e8e8eb] bg-white p-5 shadow-soft">
          <h2 class="text-[17px] font-semibold">Daily Sales</h2><p class="mt-1 text-[13px] text-[#898a91]"><span class="font-medium">(+15%)</span> increase in today sales.</p>
          <div class="chart-wrap mt-6"><canvas id="salesChart"></canvas></div>
          <div class="mt-5 flex items-center gap-2 border-t border-[#f0f0f2] pt-4 text-[13px] text-[#8b8c92]"><svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2" stroke-linecap="round"/></svg>updated 4 min ago</div>
        </article>
        <article class="rounded-xl border border-[#e8e8eb] bg-white p-5 shadow-soft">
          <h2 class="text-[17px] font-semibold">Completed Tasks</h2><p class="mt-1 text-[13px] text-[#898a91]">Last Campaign Performance</p>
          <div class="chart-wrap mt-6"><canvas id="tasksChart"></canvas></div>
          <div class="mt-5 flex items-center gap-2 border-t border-[#f0f0f2] pt-4 text-[13px] text-[#8b8c92]"><svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2" stroke-linecap="round"/></svg>just updated</div>
        </article>
      </section>

      <!-- Lower dashboard content -->
      <section class="mt-7 grid grid-cols-1 gap-5 xl:grid-cols-[1.5fr_1fr]">
        <article class="rounded-xl border border-[#e8e8eb] bg-white p-5 shadow-soft">
          <div class="flex items-center justify-between"><div><h2 class="text-[17px] font-semibold">Projects</h2><p class="mt-1 text-[13px] text-[#898a91]">Your team's active projects</p></div><button class="rounded-lg border border-[#e8e8eb] px-3 py-2 text-[12px] font-semibold text-[#686970] hover:bg-gray-50">View all</button></div>
          <div class="mt-5 overflow-x-auto"><table class="w-full min-w-[520px] text-left text-[13px]"><thead class="text-[10px] font-bold uppercase tracking-wider text-[#a0a1a7]"><tr><th class="pb-3">Project</th><th class="pb-3">Members</th><th class="pb-3">Budget</th><th class="pb-3">Progress</th></tr></thead><tbody class="divide-y divide-[#f0f0f2]"><tr><td class="py-4 font-semibold">Website Redesign</td><td class="py-4 text-[#85868d]">5 members</td><td class="py-4 font-medium">$14,000</td><td class="py-4"><div class="flex items-center gap-3"><div class="h-1.5 w-20 overflow-hidden rounded-full bg-[#ededf0]"><div class="h-full w-[70%] rounded-full bg-[#45a45a]"></div></div><span class="text-[#85868d]">70%</span></div></td></tr><tr><td class="py-4 font-semibold">Mobile App</td><td class="py-4 text-[#85868d]">8 members</td><td class="py-4 font-medium">$24,500</td><td class="py-4"><div class="flex items-center gap-3"><div class="h-1.5 w-20 overflow-hidden rounded-full bg-[#ededf0]"><div class="h-full w-[45%] rounded-full bg-[#45a45a]"></div></div><span class="text-[#85868d]">45%</span></div></td></tr><tr><td class="py-4 font-semibold">Brand Campaign</td><td class="py-4 text-[#85868d]">3 members</td><td class="py-4 font-medium">$8,200</td><td class="py-4"><div class="flex items-center gap-3"><div class="h-1.5 w-20 overflow-hidden rounded-full bg-[#ededf0]"><div class="h-full w-[90%] rounded-full bg-[#45a45a]"></div></div><span class="text-[#85868d]">90%</span></div></td></tr></tbody></table></div>
        </article>
        <article class="rounded-xl border border-[#e8e8eb] bg-white p-5 shadow-soft">
          <div class="flex items-center justify-between"><div><h2 class="text-[17px] font-semibold">Orders Overview</h2><p class="mt-1 text-[13px] text-[#898a91]">Latest order activity</p></div><span class="rounded-full bg-[#eaf6ed] px-2.5 py-1 text-[11px] font-semibold text-[#419653]">+12% this month</span></div>
          <div class="mt-5 space-y-5">
            <div class="flex gap-3"><span class="grid h-9 w-9 shrink-0 place-items-center rounded-xl bg-[#f0f7f1] text-[#45a45a]"><svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 7h16l-1.5 13h-13L4 7Z"/><path d="M9 9V6a3 3 0 0 1 6 0v3"/></svg></span><div class="min-w-0 flex-1"><div class="flex justify-between gap-2 text-[13px]"><span class="font-semibold">New order #2389</span><span class="text-[#a0a1a7]">2 min ago</span></div><p class="mt-1 text-[12px] text-[#8b8c92]">A new order has been placed.</p></div></div>
            <div class="flex gap-3"><span class="grid h-9 w-9 shrink-0 place-items-center rounded-xl bg-[#f1f3fb] text-[#6876ba]"><svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M5 12h14M13 6l6 6-6 6" stroke-linecap="round" stroke-linejoin="round"/></svg></span><div class="min-w-0 flex-1"><div class="flex justify-between gap-2 text-[13px]"><span class="font-semibold">Order shipped #2381</span><span class="text-[#a0a1a7]">1 hour ago</span></div><p class="mt-1 text-[12px] text-[#8b8c92]">The package is on its way.</p></div></div>
            <div class="flex gap-3"><span class="grid h-9 w-9 shrink-0 place-items-center rounded-xl bg-[#fff5e9] text-[#d9953b]"><svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2" stroke-linecap="round"/></svg></span><div class="min-w-0 flex-1"><div class="flex justify-between gap-2 text-[13px]"><span class="font-semibold">Payment pending #2378</span><span class="text-[#a0a1a7]">3 hours ago</span></div><p class="mt-1 text-[12px] text-[#8b8c92]">Waiting for payment confirmation.</p></div></div>
          </div>
        </article>
      </section>

      <footer class="mt-9 flex flex-col items-center justify-between gap-3 border-t border-[#e9e9ed] pt-5 text-[12px] text-[#9a9ba1] sm:flex-row"><span>© 2026, made with care by Creative Tim.</span><div class="flex gap-5"><a href="#about" class="hover:text-[#4b4c52]">About</a><a href="#blog" class="hover:text-[#4b4c52]">Blog</a><a href="#license" class="hover:text-[#4b4c52]">License</a></div></footer>
    </div>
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

    new Chart(document.getElementById('viewsChart'), {
      type: 'bar',
      data: { labels: ['M', 'T', 'W', 'T', 'F', 'S', 'S'], datasets: [{ data: [50, 45, 22, 28, 50, 60, 76], backgroundColor: green, borderRadius: 5, borderSkipped: false, barPercentage: .72, categoryPercentage: .78 }] },
      options: { ...commonOptions, scales: { ...commonOptions.scales, y: { ...commonOptions.scales.y, max: 100, ticks: { ...commonOptions.scales.y.ticks, stepSize: 50 } } } }
    });

    const lineData = (labels, values, max) => ({
      type: 'line',
      data: { labels, datasets: [{ data: values, borderColor: green, backgroundColor: green, borderWidth: 2, pointRadius: 3, pointHoverRadius: 5, pointBackgroundColor: green, pointBorderColor: green, tension: 0, fill: false }] },
      options: { ...commonOptions, scales: { ...commonOptions.scales, y: { ...commonOptions.scales.y, ...(max ? { max } : {}) } } }
    });
    new Chart(document.getElementById('salesChart'), lineData(['J','F','M','A','M','J','J','A','S','O','N','D'], [125,230,135,445,245,365,275,185,95,300,315,220], 600));
    new Chart(document.getElementById('tasksChart'), lineData(['Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'], [55,45,300,220,500,250,400,230,500], 600));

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
