@extends('layouts.admin-master')
@section('title', 'Reports')
@section('content')
  <div class="px-5 pb-10 pt-7 md:px-8 xl:px-10">
    <div class="mb-7 flex flex-wrap items-end justify-between gap-4">
      <div>
        <h1 class="text-[27px] font-bold tracking-tight text-[#25262b]">Reports</h1>
        <p class="mt-1 text-[15px] text-[#85868d]">Sales, purchases, inventory, and customer activity.</p>
      </div>
      <form method="GET" action="{{ route('admin.reports.index') }}" class="flex flex-wrap items-end gap-3 rounded-2xl border border-slate-200 bg-white p-3 shadow-soft">
        <label for="report-start-date" class="grid gap-1.5 text-xs font-semibold text-slate-600">
          From
          <input id="report-start-date" type="date" name="start_date" value="{{ $startDate->format('Y-m-d') }}" class="h-10 rounded-lg border border-slate-200 bg-slate-50 px-3 text-sm font-medium text-slate-800">
        </label>
        <label for="report-end-date" class="grid gap-1.5 text-xs font-semibold text-slate-600">
          To
          <input id="report-end-date" type="date" name="end_date" value="{{ $endDate->format('Y-m-d') }}" class="h-10 rounded-lg border border-slate-200 bg-slate-50 px-3 text-sm font-medium text-slate-800">
        </label>
        <button type="submit" class="inline-flex h-10 items-center gap-2 rounded-lg bg-slate-900 px-4 text-sm font-semibold text-white transition hover:bg-slate-700">
          <i class="fa-solid fa-filter text-xs" aria-hidden="true"></i>Apply
        </button>
        <a href="{{ route('admin.reports.index') }}" class="inline-flex h-10 items-center rounded-lg border border-slate-200 px-4 text-sm font-semibold text-slate-700">This month</a>
        @error('start_date')<p class="w-full text-xs font-medium text-blue-800">{{ $message }}</p>@enderror
        @error('end_date')<p class="w-full text-xs font-medium text-blue-800">{{ $message }}</p>@enderror
      </form>
    </div>

    <section id="sales-report" class="scroll-mt-24" aria-labelledby="sales-report-title">
      <div class="mb-4 flex items-end justify-between gap-3">
        <div>
          <h2 id="sales-report-title" class="text-lg font-semibold text-[#25262b]">Sales report</h2>
          <p class="mt-1 text-sm text-[#85868d]">Orders placed {{ $startDate->format('M j, Y') }} – {{ $endDate->format('M j, Y') }}. Cancelled and refunded orders are excluded from sales.</p>
        </div>
      </div>
      <div class="mb-5 grid gap-4 sm:grid-cols-3">
        <div class="rounded-xl border border-[#e8e8eb] bg-white p-5 shadow-soft"><p class="text-sm text-[#85868d]">Net sales</p><p class="mt-2 text-2xl font-bold text-[#25262b]">৳{{ number_format((float) ($salesSummary->sales_total ?? 0), 2) }}</p></div>
        <div class="rounded-xl border border-[#e8e8eb] bg-white p-5 shadow-soft"><p class="text-sm text-[#85868d]">Orders</p><p class="mt-2 text-2xl font-bold text-[#25262b]">{{ number_format((int) ($salesSummary->order_count ?? 0)) }}</p></div>
        <div class="rounded-xl border border-[#e8e8eb] bg-white p-5 shadow-soft"><p class="text-sm text-[#85868d]">Cancelled / refunded</p><p class="mt-2 text-2xl font-bold text-[#25262b]">{{ number_format((int) ($salesSummary->excluded_orders ?? 0)) }}</p></div>
      </div>
      <div class="mb-7 grid gap-5 xl:grid-cols-2">
        <section class="overflow-hidden rounded-xl border border-[#e8e8eb] bg-white shadow-soft">
          <div class="border-b border-[#f0f0f2] px-5 py-4"><h3 class="font-semibold">Orders by status</h3></div>
          @if ($salesByStatus->isEmpty())<p class="px-5 py-8 text-sm text-[#85868d]">No orders in this date range.</p>
          @else<div class="overflow-x-auto"><table class="w-full text-left text-sm"><thead class="bg-[#fafafa] text-xs uppercase text-[#85868d]"><tr><th class="px-5 py-3">Status</th><th class="px-5 py-3 text-right">Orders</th><th class="px-5 py-3 text-right">Order total</th></tr></thead><tbody class="divide-y divide-[#f0f0f2]">@foreach ($salesByStatus as $row)<tr><td class="px-5 py-3 font-medium">{{ ucfirst(str_replace('_', ' ', $row->status)) }}</td><td class="px-5 py-3 text-right">{{ number_format((int) $row->order_count) }}</td><td class="px-5 py-3 text-right">৳{{ number_format((float) $row->order_total, 2) }}</td></tr>@endforeach</tbody></table></div>@endif
        </section>
        <section class="overflow-hidden rounded-xl border border-[#e8e8eb] bg-white shadow-soft">
          <div class="border-b border-[#f0f0f2] px-5 py-4"><h3 class="font-semibold">Top selling products</h3><p class="mt-1 text-xs text-[#85868d]">Net sales after order discounts.</p></div>
          @if ($topProducts->isEmpty())<p class="px-5 py-8 text-sm text-[#85868d]">No product sales in this date range.</p>
          @else<div class="overflow-x-auto"><table class="w-full text-left text-sm"><thead class="bg-[#fafafa] text-xs uppercase text-[#85868d]"><tr><th class="px-5 py-3">Product</th><th class="px-5 py-3 text-right">Units</th><th class="px-5 py-3 text-right">Net sales</th></tr></thead><tbody class="divide-y divide-[#f0f0f2]">@foreach ($topProducts as $product)<tr><td class="px-5 py-3"><span class="font-semibold">{{ $product->product_name }}</span><span class="block text-xs text-[#85868d]">{{ $product->product_sku }}</span></td><td class="px-5 py-3 text-right">{{ number_format((int) $product->units_sold) }}</td><td class="px-5 py-3 text-right">৳{{ number_format((float) $product->net_sales, 2) }}</td></tr>@endforeach</tbody></table></div>@endif
        </section>
      </div>
    </section>

    <section id="purchase-report" class="mb-7 scroll-mt-24" aria-labelledby="purchase-report-title">
      <div class="mb-4">
        <h2 id="purchase-report-title" class="text-lg font-semibold text-[#25262b]">Purchase report</h2>
        <p class="mt-1 text-sm text-[#85868d]">Confirmed purchases within the selected date range.</p>
      </div>
      <div class="mb-5 grid gap-4 sm:grid-cols-2">
        <div class="rounded-xl border border-[#e8e8eb] bg-white p-5 shadow-soft"><p class="text-sm text-[#85868d]">Purchase amount</p><p class="mt-2 text-2xl font-bold text-[#25262b]">৳{{ number_format((float) ($purchaseSummary->purchase_total ?? 0), 2) }}</p></div>
        <div class="rounded-xl border border-[#e8e8eb] bg-white p-5 shadow-soft"><p class="text-sm text-[#85868d]">Confirmed purchases</p><p class="mt-2 text-2xl font-bold text-[#25262b]">{{ number_format((int) ($purchaseSummary->purchase_count ?? 0)) }}</p></div>
      </div>
      <div class="grid gap-5 xl:grid-cols-2">
        <section class="overflow-hidden rounded-xl border border-[#e8e8eb] bg-white shadow-soft">
          <div class="border-b border-[#f0f0f2] px-5 py-4"><h3 class="font-semibold">Purchases by supplier</h3></div>
          @if ($purchasesBySupplier->isEmpty())<p class="px-5 py-8 text-sm text-[#85868d]">No confirmed purchases in this date range.</p>
          @else<div class="overflow-x-auto"><table class="w-full text-left text-sm"><thead class="bg-[#fafafa] text-xs uppercase text-[#85868d]"><tr><th class="px-5 py-3">Supplier</th><th class="px-5 py-3 text-right">Purchases</th><th class="px-5 py-3 text-right">Amount</th></tr></thead><tbody class="divide-y divide-[#f0f0f2]">@foreach ($purchasesBySupplier as $row)<tr><td class="px-5 py-3 font-semibold">{{ $row->supplier_name }}</td><td class="px-5 py-3 text-right">{{ number_format((int) $row->purchase_count) }}</td><td class="px-5 py-3 text-right">৳{{ number_format((float) $row->purchase_total, 2) }}</td></tr>@endforeach</tbody></table></div>@endif
        </section>
        <section class="overflow-hidden rounded-xl border border-[#e8e8eb] bg-white shadow-soft">
          <div class="border-b border-[#f0f0f2] px-5 py-4"><h3 class="font-semibold">Latest confirmed purchases</h3></div>
          @if ($latestPurchases->isEmpty())<p class="px-5 py-8 text-sm text-[#85868d]">No confirmed purchases in this date range.</p>
          @else<div class="overflow-x-auto"><table class="w-full text-left text-sm"><thead class="bg-[#fafafa] text-xs uppercase text-[#85868d]"><tr><th class="px-5 py-3">Date / supplier</th><th class="px-5 py-3">Reference</th><th class="px-5 py-3 text-right">Total</th></tr></thead><tbody class="divide-y divide-[#f0f0f2]">@foreach ($latestPurchases as $purchase)<tr><td class="px-5 py-3"><span class="font-semibold">{{ $purchase->supplier->name }}</span><span class="block text-xs text-[#85868d]">{{ $purchase->purchased_at?->format('M j, Y') }}</span></td><td class="px-5 py-3">{{ $purchase->reference_number ?: '—' }}</td><td class="px-5 py-3 text-right">৳{{ number_format((float) $purchase->total, 2) }}</td></tr>@endforeach</tbody></table></div>@endif
        </section>
      </div>
    </section>

    <section id="inventory-report" class="mb-7 scroll-mt-24" aria-labelledby="inventory-report-title">
      <div class="mb-4">
        <h2 id="inventory-report-title" class="text-lg font-semibold text-[#25262b]">Inventory report</h2>
        <p class="mt-1 text-sm text-[#85868d]">Current stock position; inventory is not limited by the date filter.</p>
      </div>
      <div class="mb-5 grid gap-4 sm:grid-cols-2">
        <div class="rounded-xl border border-[#e8e8eb] bg-white p-5 shadow-soft"><p class="text-sm text-[#85868d]">Positive stock units</p><p class="mt-2 text-2xl font-bold text-[#25262b]">{{ number_format((int) ($inventorySummary->stock_units ?? 0)) }}</p></div>
        <div class="rounded-xl border border-[#e8e8eb] bg-white p-5 shadow-soft"><p class="text-sm text-[#85868d]">Stock retail value</p><p class="mt-2 text-2xl font-bold text-[#25262b]">৳{{ number_format((float) ($inventorySummary->stock_value ?? 0), 2) }}</p></div>
      </div>
      <section class="overflow-hidden rounded-xl border border-[#e8e8eb] bg-white shadow-soft">
        <div class="border-b border-[#f0f0f2] px-5 py-4"><h3 class="font-semibold">Low stock alerts</h3><p class="mt-1 text-xs text-[#85868d]">Products at or below their reorder level.</p></div>
        @if ($lowStockProducts->isEmpty())<p class="px-5 py-8 text-sm text-[#85868d]">No low-stock products.</p>
        @else<div class="overflow-x-auto"><table class="w-full min-w-[560px] text-left text-sm"><thead class="bg-[#fafafa] text-xs uppercase text-[#85868d]"><tr><th class="px-5 py-3">Product</th><th class="px-5 py-3">Warehouse</th><th class="px-5 py-3 text-right">On hand</th><th class="px-5 py-3 text-right">Reorder at</th></tr></thead><tbody class="divide-y divide-[#f0f0f2]">@foreach ($lowStockProducts as $product)<tr><td class="px-5 py-3"><span class="font-semibold">{{ $product->product_name }}</span><span class="block text-xs text-[#85868d]">{{ $product->sku }}</span></td><td class="px-5 py-3">{{ $product->warehouse_name }}</td><td class="px-5 py-3 text-right text-red-700">{{ number_format((int) $product->quantity) }}</td><td class="px-5 py-3 text-right">{{ number_format((int) $product->reorder_level) }}</td></tr>@endforeach</tbody></table></div>@endif
      </section>
    </section>

    <section id="customer-report" class="scroll-mt-24" aria-labelledby="customer-report-title">
      <div class="mb-4">
        <h2 id="customer-report-title" class="text-lg font-semibold text-[#25262b]">Customer report</h2>
        <p class="mt-1 text-sm text-[#85868d]">Customer registrations within the selected date range.</p>
      </div>
      <div class="overflow-hidden rounded-xl border border-[#e8e8eb] bg-white shadow-soft">
        <div class="border-b border-[#f0f0f2] px-5 py-4"><h3 class="font-semibold">New customers <span class="ml-1 text-[#85868d]">({{ number_format($customerCount) }})</span></h3></div>
        @if ($latestCustomers->isEmpty())<p class="px-5 py-8 text-sm text-[#85868d]">No new customers in this date range.</p>
        @else<div class="overflow-x-auto"><table class="w-full text-left text-sm"><thead class="bg-[#fafafa] text-xs uppercase text-[#85868d]"><tr><th class="px-5 py-3">Customer</th><th class="px-5 py-3">Email</th><th class="px-5 py-3 text-right">Registered</th></tr></thead><tbody class="divide-y divide-[#f0f0f2]">@foreach ($latestCustomers as $customer)<tr><td class="px-5 py-3 font-semibold">{{ $customer->name }}</td><td class="px-5 py-3">{{ $customer->email }}</td><td class="px-5 py-3 text-right">{{ $customer->created_at->format('M j, Y') }}</td></tr>@endforeach</tbody></table></div>@endif
      </div>
    </section>
  </div>
@endsection
