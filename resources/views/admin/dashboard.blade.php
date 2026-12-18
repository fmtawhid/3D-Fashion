@extends('layouts.admin-master')
@section('title', 'Dashboard')
@section('content')
  <div class="px-5 pb-10 pt-7 md:px-8 xl:px-10">
    <div class="mb-7 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
      <div>
        <h1 class="text-[27px] font-bold tracking-tight text-[#25262b]">Dashboard</h1>
        <p class="mt-1 text-[15px] text-[#85868d]">Your store activity and inventory at a glance.</p>
      </div>
      <a href="{{ route('admin.pos.index') }}" class="inline-flex items-center justify-center rounded-lg bg-[#25262b] px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-black">Open POS</a>
    </div>

    <section class="grid grid-cols-1 gap-5 sm:grid-cols-2 2xl:grid-cols-4" aria-label="Store metrics">
      <article class="rounded-xl border border-[#e8e8eb] bg-white p-5 shadow-soft">
        <p class="text-sm text-[#85868d]">Sales today</p>
        <p class="mt-2 text-3xl font-bold">${{ number_format((float) $todaySales, 2) }}</p>
      </article>
      <article class="rounded-xl border border-[#e8e8eb] bg-white p-5 shadow-soft">
        <p class="text-sm text-[#85868d]">Pending orders</p>
        <p class="mt-2 text-3xl font-bold">{{ number_format($pendingOrders) }}</p>
      </article>
      <article class="rounded-xl border border-[#e8e8eb] bg-white p-5 shadow-soft">
        <p class="text-sm text-[#85868d]">Active products</p>
        <p class="mt-2 text-3xl font-bold">{{ number_format($activeProducts) }}</p>
      </article>
      <article class="rounded-xl border border-[#e8e8eb] bg-white p-5 shadow-soft">
        <p class="text-sm text-[#85868d]">Low stock</p>
        <p class="mt-2 text-3xl font-bold {{ $lowStockCount > 0 ? 'text-amber-700' : '' }}">{{ number_format($lowStockCount) }}</p>
      </article>
    </section>

    <section class="mt-7 grid grid-cols-1 gap-5 xl:grid-cols-2">
      <article class="overflow-hidden rounded-xl border border-[#e8e8eb] bg-white shadow-soft">
        <div class="flex items-center justify-between border-b border-[#f0f0f2] px-5 py-4">
          <div><h2 class="text-base font-semibold">Recent orders</h2><p class="mt-1 text-sm text-[#85868d]">Latest online and POS sales</p></div>
          <a href="{{ route('admin.orders.index') }}" class="text-sm font-semibold underline">All orders</a>
        </div>
        @if ($latestOrders->isEmpty())
          <p class="px-5 py-10 text-center text-sm text-[#85868d]">Orders will appear here after the first sale.</p>
        @else
          <div class="overflow-x-auto">
            <table class="w-full min-w-[520px] text-left text-sm">
              <thead class="bg-[#fafafa] text-xs uppercase text-[#85868d]"><tr><th class="px-5 py-3">Order</th><th class="px-5 py-3">Channel</th><th class="px-5 py-3">Status</th><th class="px-5 py-3 text-right">Total</th></tr></thead>
              <tbody class="divide-y divide-[#f0f0f2]">
                @foreach ($latestOrders as $order)
                  <tr>
                    <td class="px-5 py-3"><a class="font-semibold underline" href="{{ route('admin.orders.show', $order) }}">{{ $order->order_number }}</a><span class="ml-2 text-xs text-[#85868d]">{{ $order->items_count }} items</span></td>
                    <td class="px-5 py-3 uppercase text-[#686970]">{{ $order->channel }}</td>
                    <td class="px-5 py-3 capitalize text-[#686970]">{{ $order->status }}</td>
                    <td class="px-5 py-3 text-right font-semibold">${{ number_format((float) $order->total, 2) }}</td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        @endif
      </article>

      <article class="overflow-hidden rounded-xl border border-[#e8e8eb] bg-white shadow-soft">
        <div class="flex items-center justify-between border-b border-[#f0f0f2] px-5 py-4">
          <div><h2 class="text-base font-semibold">Low stock alerts</h2><p class="mt-1 text-sm text-[#85868d]">Products at or below reorder level</p></div>
          <a href="{{ route('admin.inventory.index') }}" class="text-sm font-semibold underline">Inventory</a>
        </div>
        @if ($lowStockProducts->isEmpty())
          <p class="px-5 py-10 text-center text-sm text-[#85868d]">No low-stock products.</p>
        @else
          <div class="overflow-x-auto">
            <table class="w-full min-w-[440px] text-left text-sm">
              <thead class="bg-[#fafafa] text-xs uppercase text-[#85868d]"><tr><th class="px-5 py-3">Product</th><th class="px-5 py-3">Warehouse</th><th class="px-5 py-3 text-right">Available</th></tr></thead>
              <tbody class="divide-y divide-[#f0f0f2]">
                @foreach ($lowStockProducts as $product)
                  <tr><td class="px-5 py-3"><span class="font-semibold">{{ $product->name }}</span><span class="block text-xs text-[#85868d]">{{ $product->sku }}</span></td><td class="px-5 py-3 text-[#686970]">{{ $product->warehouse_name }}</td><td class="px-5 py-3 text-right font-semibold text-amber-700">{{ $product->quantity }} / {{ $product->reorder_level }}</td></tr>
                @endforeach
              </tbody>
            </table>
          </div>
        @endif
      </article>
    </section>
  </div>
@endsection
