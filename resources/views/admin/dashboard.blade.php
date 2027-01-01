@extends('layouts.admin-master')
@section('title', 'Dashboard')
@section('content')
  <div class="px-5 pb-10 pt-7 md:px-8 xl:px-10">
    <div class="mb-7 flex flex-col gap-5 xl:flex-row xl:items-end xl:justify-between">
      <div>
        <h1 class="text-[27px] font-bold tracking-tight text-[#25262b]">Dashboard</h1>
        <p class="mt-1 text-[15px] text-[#85868d]">Your store activity and inventory at a glance.</p>
      </div>

      <form method="GET" action="{{ route('admin.dashboard') }}" class="flex flex-wrap items-end gap-3 rounded-2xl border border-slate-200 bg-white p-3 shadow-soft">
        <label for="dashboard-period" class="grid gap-1.5 text-xs font-semibold text-slate-600">
          Date range
          <select id="dashboard-period" name="period" class="h-10 min-w-40 rounded-lg border border-slate-200 bg-slate-50 px-3 text-sm font-medium text-slate-800 outline-none transition focus:border-sky-400 focus:ring-2 focus:ring-sky-100">
            <option value="today" @selected($period === 'today')>Today</option>
            <option value="7days" @selected($period === '7days')>Last 7 days</option>
            <option value="month" @selected($period === 'month')>Last month</option>
            <option value="year" @selected($period === 'year')>Last year</option>
            <option value="custom" @selected($period === 'custom')>Custom range</option>
          </select>
        </label>
        <div id="custom-date-fields" class="{{ $period === 'custom' ? 'flex' : 'hidden' }} flex-wrap items-end gap-3">
          <label for="dashboard-start-date" class="grid gap-1.5 text-xs font-semibold text-slate-600">
            From
            <input id="dashboard-start-date" type="date" name="start_date" value="{{ old('start_date', $startDate->format('Y-m-d')) }}" class="h-10 rounded-lg border border-slate-200 bg-slate-50 px-3 text-sm font-medium text-slate-800 outline-none focus:border-sky-400 focus:ring-2 focus:ring-sky-100">
          </label>
          <label for="dashboard-end-date" class="grid gap-1.5 text-xs font-semibold text-slate-600">
            To
            <input id="dashboard-end-date" type="date" name="end_date" value="{{ old('end_date', $endDate->format('Y-m-d')) }}" class="h-10 rounded-lg border border-slate-200 bg-slate-50 px-3 text-sm font-medium text-slate-800 outline-none focus:border-sky-400 focus:ring-2 focus:ring-sky-100">
          </label>
        </div>
        <button type="submit" class="inline-flex h-10 items-center gap-2 rounded-lg bg-slate-900 px-4 text-sm font-semibold text-white transition hover:bg-slate-700">
          <i class="fa-solid fa-filter text-xs" aria-hidden="true"></i>Apply
        </button>
        @error('start_date')<p class="w-full text-xs font-medium text-blue-800">{{ $message }}</p>@enderror
        @error('end_date')<p class="w-full text-xs font-medium text-blue-800">{{ $message }}</p>@enderror
      </form>
    </div>

    <section class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4" aria-label="Store metrics">
      <x-admin.metric-card
        label="Sales"
        value="৳{{ number_format($periodSales, 2) }}"
        icon="fa-chart-line"
        tone="emerald"
        :href="route('admin.orders.index')"
        permission="orders.view"
        :detail="$rangeLabel"
      />
      <x-admin.metric-card
        label="Orders"
        :value="number_format($periodOrders)"
        icon="fa-receipt"
        tone="sky"
        :href="route('admin.orders.index')"
        permission="orders.view"
        :detail="$rangeLabel"
      />
      <x-admin.metric-card
        label="Pending orders"
        :value="number_format($pendingOrders)"
        icon="fa-clock"
        tone="amber"
        :href="route('admin.orders.index', ['status' => 'pending'])"
        permission="orders.view"
        detail="Awaiting action now"
      />
      <x-admin.metric-card
        label="Active products"
        :value="number_format($activeProducts)"
        icon="fa-box-open"
        tone="violet"
        :href="route('admin.products.index')"
        permission="products.view"
        detail="Currently active"
      />
      <x-admin.metric-card
        label="Stock units"
        :value="number_format($stockUnits)"
        icon="fa-boxes-stacked"
        tone="cyan"
        :href="route('admin.inventory.index')"
        permission="inventory.view"
        detail="Positive on-hand quantities"
      />
      <x-admin.metric-card
        label="Stock retail value"
        value="৳{{ number_format($stockValue, 2) }}"
        icon="fa-sack-dollar"
        tone="blue"
        :href="route('admin.inventory.index')"
        permission="inventory.view"
        detail="Stock × current selling price"
      />
      <x-admin.metric-card
        label="Customers"
        :value="number_format($totalCustomers)"
        icon="fa-users"
        tone="sky"
        :href="route('admin.customers.index')"
        permission="customers.view"
        detail="Registered customers"
      />
      <x-admin.metric-card
        label="Low stock"
        :value="number_format($lowStockCount)"
        icon="fa-triangle-exclamation"
        tone="orange"
        :href="route('admin.inventory.index')"
        permission="inventory.view"
        detail="At or below reorder level"
      />
    </section>

    <section class="mt-7 overflow-hidden rounded-2xl border border-emerald-100 bg-white shadow-soft" aria-labelledby="profit-summary-title">
      <div class="border-b border-emerald-100 bg-gradient-to-r from-emerald-50 to-white px-5 py-4">
        <div class="flex items-center gap-3">
          <span class="grid h-10 w-10 place-items-center rounded-xl bg-emerald-100 text-emerald-700"><i class="fa-solid fa-scale-balanced" aria-hidden="true"></i></span>
          <div>
            <h2 id="profit-summary-title" class="text-base font-semibold text-emerald-950">Profit summary</h2>
            <p class="mt-1 text-sm text-slate-500">{{ $rangeLabel }} · after product and order discounts</p>
          </div>
        </div>
      </div>
      <div class="grid gap-4 p-5 sm:grid-cols-3">
        <div class="rounded-xl bg-slate-50 p-4">
          <p class="text-sm font-medium text-slate-500">Sales with recorded buy cost</p>
          <p class="mt-2 text-2xl font-bold tracking-tight text-slate-900">৳{{ number_format($periodProfitSales, 2) }}</p>
        </div>
        <div class="rounded-xl bg-amber-50 p-4">
          <p class="text-sm font-medium text-amber-800">Cost of goods sold (COGS)</p>
          <p class="mt-2 text-2xl font-bold tracking-tight text-amber-950">৳{{ number_format($periodCostOfGoods, 2) }}</p>
        </div>
        <div class="rounded-xl bg-emerald-50 p-4">
          <p class="text-sm font-medium text-emerald-800">Estimated gross profit</p>
          <p class="mt-2 text-2xl font-bold tracking-tight {{ $periodGrossProfit < 0 ? 'text-blue-900' : 'text-emerald-950' }}">৳{{ number_format($periodGrossProfit, 2) }}</p>
        </div>
      </div>
      <p class="px-5 pb-5 text-xs leading-6 text-slate-500">
        Formula: discounted product sales − COGS. Buy cost is the weighted average of confirmed purchases up to {{ $endDate->format('M j, Y') }}, including purchase discounts. Tax, shipping, operating expenses, and pending, cancelled or refunded orders are excluded.
      </p>
      @if ($profitUncostedUnits > 0)
        <p class="mx-5 mb-5 rounded-lg border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-900" role="status">
          {{ number_format($profitUncostedUnits) }} sold {{ $profitUncostedUnits === 1 ? 'unit has' : 'units have' }} no confirmed purchase cost recorded, so {{ $profitUncostedUnits === 1 ? 'it is' : 'they are' }} excluded from the profit totals.
        </p>
      @endif
    </section>

    <section class="mt-5 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-soft" aria-labelledby="product-profit-title">
      <div class="border-b border-slate-200 px-5 py-4">
        <h2 id="product-profit-title" class="text-base font-semibold text-slate-900">Sale price vs buy cost by product</h2>
        <p class="mt-1 text-sm text-slate-500">Average sale price reflects item and order discounts for the selected period.</p>
      </div>
      @if ($productProfitRows->isEmpty())
        <p class="px-5 py-10 text-center text-sm text-slate-500">No confirmed or fulfilled product sales in this date range.</p>
      @else
        <div class="overflow-x-auto">
          <table class="w-full min-w-[720px] text-left text-sm">
            <thead class="bg-slate-50 text-xs font-bold uppercase tracking-wide text-slate-500">
              <tr>
                <th scope="col" class="px-5 py-3">Product</th>
                <th scope="col" class="px-5 py-3 text-right">Units sold</th>
                <th scope="col" class="px-5 py-3 text-right">Avg. sale price</th>
                <th scope="col" class="px-5 py-3 text-right">Avg. buy cost</th>
                <th scope="col" class="px-5 py-3 text-right">Gross profit</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
              @foreach ($productProfitRows as $row)
                @php
                  $soldUnits = (int) $row->costed_units + (int) $row->uncosted_units;
                  $averageSalePrice = $soldUnits > 0 ? (float) $row->total_sales / $soldUnits : null;
                  $rowGrossProfit = (float) $row->net_sales - (float) $row->cost_of_goods;
                @endphp
                <tr class="hover:bg-slate-50/70">
                  <td class="px-5 py-3">
                    <span class="font-semibold text-slate-800">{{ $row->product_name }}</span>
                    <span class="mt-0.5 block text-xs text-slate-500">{{ $row->product_sku }}</span>
                  </td>
                  <td class="px-5 py-3 text-right text-slate-700">{{ number_format($soldUnits) }}</td>
                  <td class="px-5 py-3 text-right text-slate-700">{{ $averageSalePrice === null ? '—' : '৳'.number_format($averageSalePrice, 2) }}</td>
                  <td class="px-5 py-3 text-right text-slate-700">{{ $row->average_buy_price === null ? 'Not recorded' : '৳'.number_format((float) $row->average_buy_price, 2) }}</td>
                  <td class="px-5 py-3 text-right font-semibold {{ $row->average_buy_price === null ? 'text-amber-700' : ($rowGrossProfit < 0 ? 'text-blue-900' : 'text-emerald-700') }}">
                    {{ $row->average_buy_price === null ? 'Unavailable' : '৳'.number_format($rowGrossProfit, 2) }}
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      @endif
    </section>

    <section class="mt-7 grid grid-cols-1 gap-5 xl:grid-cols-2" aria-label="Store charts">
      <article class="overflow-hidden rounded-2xl border border-emerald-100 bg-white shadow-soft">
        <div class="flex items-center gap-3 border-b border-emerald-100 bg-gradient-to-r from-emerald-50 to-white px-5 py-4">
          <span class="grid h-10 w-10 place-items-center rounded-xl bg-emerald-100 text-emerald-700"><i class="fa-solid fa-chart-area" aria-hidden="true"></i></span>
          <div><h2 class="text-base font-semibold text-emerald-950">Sales trend</h2><p class="mt-1 text-sm text-slate-500">{{ $rangeLabel }} · excludes cancelled and refunded orders</p></div>
        </div>
        <div class="relative h-72 p-4 sm:p-5"><canvas id="revenueTrendChart" role="img" aria-label="Sales trend chart"></canvas></div>
      </article>

      <article class="overflow-hidden rounded-2xl border border-sky-100 bg-white shadow-soft">
        <div class="flex items-center gap-3 border-b border-sky-100 bg-gradient-to-r from-sky-50 to-white px-5 py-4">
          <span class="grid h-10 w-10 place-items-center rounded-xl bg-sky-100 text-sky-700"><i class="fa-solid fa-chart-column" aria-hidden="true"></i></span>
          <div><h2 class="text-base font-semibold text-sky-950">Order activity</h2><p class="mt-1 text-sm text-slate-500">{{ $rangeLabel }} · all order statuses</p></div>
        </div>
        <div class="relative h-72 p-4 sm:p-5"><canvas id="orderActivityChart" role="img" aria-label="Orders over time chart"></canvas></div>
      </article>

      <article class="overflow-hidden rounded-2xl border border-violet-100 bg-white shadow-soft">
        <div class="flex items-center gap-3 border-b border-violet-100 bg-gradient-to-r from-violet-50 to-white px-5 py-4">
          <span class="grid h-10 w-10 place-items-center rounded-xl bg-violet-100 text-violet-700"><i class="fa-solid fa-chart-pie" aria-hidden="true"></i></span>
          <div><h2 class="text-base font-semibold text-violet-950">Order status</h2><p class="mt-1 text-sm text-slate-500">Orders in the selected date range</p></div>
        </div>
        <div class="relative flex h-72 items-center justify-center p-5">
          @if (count($orderStatusChart['values']))
            <canvas id="orderStatusChart" role="img" aria-label="Order status distribution chart"></canvas>
          @else
            <p class="text-center text-sm text-slate-500">No orders in this date range.</p>
          @endif
        </div>
      </article>

      <article class="overflow-hidden rounded-2xl border border-amber-100 bg-white shadow-soft">
        <div class="flex items-center gap-3 border-b border-amber-100 bg-gradient-to-r from-amber-50 to-white px-5 py-4">
          <span class="grid h-10 w-10 place-items-center rounded-xl bg-amber-100 text-amber-700"><i class="fa-solid fa-boxes-stacked" aria-hidden="true"></i></span>
          <div><h2 class="text-base font-semibold text-amber-950">Inventory value by category</h2><p class="mt-1 text-sm text-slate-500">Top stocked categories at current selling price</p></div>
        </div>
        <div class="relative h-72 p-4 sm:p-5">
          @if ($stockByCategory->isNotEmpty())
            <canvas id="stockCategoryChart" role="img" aria-label="Inventory value by category chart"></canvas>
          @else
            <p class="pt-24 text-center text-sm text-slate-500">No positive stock on hand.</p>
          @endif
        </div>
      </article>
    </section>

    <section class="mt-7 grid grid-cols-1 gap-5 xl:grid-cols-2">
      <article class="overflow-hidden rounded-2xl border border-sky-100 bg-white shadow-soft">
        <div class="flex items-center justify-between border-b border-sky-100 bg-gradient-to-r from-sky-50 to-white px-5 py-4">
          <div class="flex items-center gap-3"><span class="grid h-10 w-10 place-items-center rounded-xl bg-sky-100 text-sky-700"><i class="fa-solid fa-receipt" aria-hidden="true"></i></span><div><h2 class="text-base font-semibold text-sky-950">Recent orders</h2><p class="mt-1 text-sm text-[#85868d]">{{ $rangeLabel }}</p></div></div>
          @can('orders.view')<a href="{{ route('admin.orders.index') }}" class="rounded-lg px-3 py-2 text-sm font-semibold text-sky-700 transition hover:bg-sky-100">All orders <i class="fa-solid fa-arrow-right ml-1 text-xs" aria-hidden="true"></i></a>@endcan
        </div>
        @if ($latestOrders->isEmpty())
          <p class="px-5 py-10 text-center text-sm text-[#85868d]"><i class="fa-regular fa-clipboard mb-2 block text-2xl text-sky-300" aria-hidden="true"></i>No orders in this date range.</p>
        @else
          <div class="overflow-x-auto">
            <table class="w-full min-w-[520px] text-left text-sm">
              <thead class="bg-slate-50/80 text-xs uppercase tracking-wide text-slate-500"><tr><th class="px-5 py-3">Order</th><th class="px-5 py-3">Channel</th><th class="px-5 py-3">Status</th><th class="px-5 py-3 text-right">Total</th></tr></thead>
              <tbody class="divide-y divide-[#f0f0f2]">
                @foreach ($latestOrders as $order)
                  @php
                    $statusColor = match ($order->status) {
                      'pending' => 'bg-amber-50 text-amber-700 ring-amber-200',
                      'confirmed', 'processing' => 'bg-sky-50 text-sky-700 ring-sky-200',
                      'shipped' => 'bg-violet-50 text-violet-700 ring-violet-200',
                      'delivered' => 'bg-emerald-50 text-emerald-700 ring-emerald-200',
                      'cancelled', 'refunded' => 'bg-blue-50 text-blue-900 ring-blue-200',
                      default => 'bg-slate-50 text-slate-600 ring-slate-200',
                    };
                  @endphp
                  <tr>
                    <td class="px-5 py-3">
                      @can('orders.view')<a class="font-semibold text-sky-800 underline-offset-4 hover:underline" href="{{ route('admin.orders.show', $order) }}">{{ $order->order_number }}</a>@else<span class="font-semibold">{{ $order->order_number }}</span>@endcan
                      <span class="ml-2 text-xs text-[#85868d]">{{ $order->items_count }} items</span>
                    </td>
                    <td class="px-5 py-3"><span class="inline-flex rounded-md px-2 py-1 text-[11px] font-bold uppercase tracking-wide {{ $order->channel === 'pos' ? 'bg-blue-50 text-blue-900' : 'bg-cyan-50 text-cyan-700' }}">{{ $order->channel }}</span></td>
                    <td class="px-5 py-3"><span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold capitalize ring-1 ring-inset {{ $statusColor }}">{{ $order->status }}</span></td>
                    <td class="px-5 py-3 text-right font-semibold text-slate-800">৳{{ number_format((float) $order->total, 2) }}</td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        @endif
      </article>

      <article class="overflow-hidden rounded-2xl border border-amber-100 bg-white shadow-soft">
        <div class="flex items-center justify-between border-b border-amber-100 bg-gradient-to-r from-amber-50 to-white px-5 py-4">
          <div class="flex items-center gap-3"><span class="grid h-10 w-10 place-items-center rounded-xl bg-amber-100 text-amber-700"><i class="fa-solid fa-triangle-exclamation" aria-hidden="true"></i></span><div><h2 class="text-base font-semibold text-amber-950">Low stock alerts</h2><p class="mt-1 text-sm text-[#85868d]">Products at or below reorder level</p></div></div>
          @can('inventory.view')<a href="{{ route('admin.inventory.index') }}" class="rounded-lg px-3 py-2 text-sm font-semibold text-amber-800 transition hover:bg-amber-100">Inventory <i class="fa-solid fa-arrow-right ml-1 text-xs" aria-hidden="true"></i></a>@endcan
        </div>
        @if ($lowStockProducts->isEmpty())
          <p class="px-5 py-10 text-center text-sm text-[#85868d]"><i class="fa-solid fa-circle-check mb-2 block text-2xl text-emerald-400" aria-hidden="true"></i>No low-stock products.</p>
        @else
          <div class="overflow-x-auto">
            <table class="w-full min-w-[440px] text-left text-sm">
              <thead class="bg-slate-50/80 text-xs uppercase tracking-wide text-slate-500"><tr><th class="px-5 py-3">Product</th><th class="px-5 py-3">Warehouse</th><th class="px-5 py-3 text-right">Available</th></tr></thead>
              <tbody class="divide-y divide-[#f0f0f2]">
                @foreach ($lowStockProducts as $product)
                  <tr><td class="px-5 py-3"><span class="font-semibold text-slate-800">{{ $product->name }}</span><span class="block text-xs text-[#85868d]">{{ $product->sku }}</span></td><td class="px-5 py-3 text-[#686970]">{{ $product->warehouse_name }}</td><td class="px-5 py-3 text-right"><span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold {{ $product->quantity <= 0 ? 'bg-blue-100 text-blue-900' : 'bg-amber-100 text-amber-800' }}">{{ $product->quantity }} / {{ $product->reorder_level }}</span></td></tr>
                @endforeach
              </tbody>
            </table>
          </div>
        @endif
      </article>
    </section>
  </div>
@endsection

@push('scripts')
  <script>
    const salesTrend = @json($salesTrend);
    const ordersTrend = @json($ordersTrend);
    const orderStatusChart = @json($orderStatusChart);
    const stockCategoryLabels = @json($stockByCategory->pluck('category')->values());
    const stockCategoryValues = @json($stockByCategory->pluck('stock_value')->map(fn ($value) => (float) $value)->values());
    const moneyLabel = (value) => `৳${Number(value).toLocaleString('en-BD', { maximumFractionDigits: 0 })}`;
    const chartGrid = '#e9edf2';

    Chart.defaults.font.family = 'Inter, sans-serif';
    Chart.defaults.color = '#64748b';

    const revenueCanvas = document.getElementById('revenueTrendChart');
    if (revenueCanvas) {
      const context = revenueCanvas.getContext('2d');
      const fill = context.createLinearGradient(0, 0, 0, 280);
      fill.addColorStop(0, 'rgba(16, 185, 129, 0.24)');
      fill.addColorStop(1, 'rgba(16, 185, 129, 0.01)');
      new Chart(revenueCanvas, {
        type: 'line',
        data: {
          labels: salesTrend.labels,
          datasets: [{
            label: 'Sales',
            data: salesTrend.values,
            borderColor: '#059669',
            backgroundColor: fill,
            borderWidth: 3,
            pointRadius: 3,
            pointHoverRadius: 6,
            pointBackgroundColor: '#fff',
            pointBorderColor: '#059669',
            pointBorderWidth: 2,
            tension: 0.35,
            fill: true
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          interaction: { intersect: false, mode: 'index' },
          plugins: {
            legend: { display: false },
            tooltip: { callbacks: { label: (context) => ` Sales: ${moneyLabel(context.parsed.y)}` } }
          },
          scales: {
            x: { grid: { display: false }, border: { display: false } },
            y: { beginAtZero: true, grid: { color: chartGrid }, border: { display: false }, ticks: { callback: (value) => moneyLabel(value), maxTicksLimit: 5 } }
          }
        }
      });
    }

    const ordersCanvas = document.getElementById('orderActivityChart');
    if (ordersCanvas) {
      new Chart(ordersCanvas, {
        type: 'bar',
        data: {
          labels: ordersTrend.labels,
          datasets: [{
            label: 'Orders',
            data: ordersTrend.values,
            backgroundColor: 'rgba(14, 165, 233, 0.78)',
            hoverBackgroundColor: '#0284c7',
            borderRadius: 7,
            borderSkipped: false,
            maxBarThickness: 32
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          plugins: { legend: { display: false }, tooltip: { displayColors: false } },
          scales: {
            x: { grid: { display: false }, border: { display: false } },
            y: { beginAtZero: true, grid: { color: chartGrid }, border: { display: false }, ticks: { precision: 0, maxTicksLimit: 5 } }
          }
        }
      });
    }

    const statusCanvas = document.getElementById('orderStatusChart');
    if (statusCanvas) {
      new Chart(statusCanvas, {
        type: 'doughnut',
        data: {
          labels: orderStatusChart.labels,
          datasets: [{ data: orderStatusChart.values, backgroundColor: orderStatusChart.colors, borderColor: '#fff', borderWidth: 4, hoverOffset: 7 }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          cutout: '68%',
          plugins: { legend: { position: 'bottom', labels: { usePointStyle: true, pointStyle: 'circle', padding: 18 } } }
        }
      });
    }

    const stockCanvas = document.getElementById('stockCategoryChart');
    if (stockCanvas) {
      new Chart(stockCanvas, {
        type: 'bar',
        data: {
          labels: stockCategoryLabels,
          datasets: [{
            label: 'Stock value',
            data: stockCategoryValues,
            backgroundColor: ['#f59e0b', '#8b5cf6', '#06b6d4', '#f43f5e', '#10b981', '#3b82f6'],
            borderRadius: 7,
            borderSkipped: false,
            maxBarThickness: 34
          }]
        },
        options: {
          indexAxis: 'y',
          responsive: true,
          maintainAspectRatio: false,
          plugins: {
            legend: { display: false },
            tooltip: { callbacks: { label: (context) => ` Stock value: ${moneyLabel(context.parsed.x)}` } }
          },
          scales: {
            x: { beginAtZero: true, grid: { color: chartGrid }, border: { display: false }, ticks: { callback: (value) => moneyLabel(value), maxTicksLimit: 5 } },
            y: { grid: { display: false }, border: { display: false } }
          }
        }
      });
    }

    const periodSelect = document.getElementById('dashboard-period');
    const customDateFields = document.getElementById('custom-date-fields');
    periodSelect?.addEventListener('change', () => {
      customDateFields?.classList.toggle('hidden', periodSelect.value !== 'custom');
      customDateFields?.classList.toggle('flex', periodSelect.value === 'custom');
    });
  </script>
@endpush
