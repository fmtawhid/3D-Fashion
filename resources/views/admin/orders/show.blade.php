@extends('layouts.admin-master')
@section('title', 'Order details')
@section('content')
  <div class="px-5 pb-10 pt-7 md:px-8 xl:px-10">
    @if (session('success'))<p role="status" class="mb-5 rounded-lg bg-green-50 px-4 py-3 text-sm text-green-800">{{ session('success') }}</p>@endif
    @if ($errors->any())<div role="alert" class="mb-5 rounded-lg bg-red-50 px-4 py-3 text-sm text-red-800">@foreach ($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>@endif
    <div class="mb-7 flex flex-wrap items-end justify-between gap-4">
      <div>
        <p class="text-sm uppercase text-[#85868d]">{{ $order->channel }} sale · {{ $order->created_at->format('M j, Y H:i') }}</p>
        <h1 class="text-[27px] font-bold tracking-tight">{{ $order->order_number }}</h1>
      </div>
      <div class="flex flex-wrap gap-2">
        <a href="{{ route('admin.orders.index') }}" class="rounded-lg border border-[#dedee2] bg-white px-4 py-2.5 text-sm font-semibold">All orders</a>
        <a href="{{ route('admin.orders.invoice', $order) }}" class="inline-flex items-center gap-2 rounded-lg bg-[#25262b] px-4 py-2.5 text-sm font-semibold text-white">
          <i class="fa-solid fa-file-invoice" aria-hidden="true"></i>Invoice / Print
        </a>
      </div>
    </div>
    <div class="grid items-start gap-5 xl:grid-cols-[1fr_340px]">
      <section class="grid gap-5">
        <article class="overflow-hidden rounded-xl border border-[#e8e8eb] bg-white shadow-soft">
          <div class="border-b border-[#f0f0f2] px-5 py-4"><h2 class="font-semibold">Items</h2></div>
          <div class="overflow-x-auto"><table class="w-full min-w-[560px] text-left text-sm"><thead class="bg-[#fafafa] text-xs uppercase text-[#85868d]"><tr><th class="px-5 py-3">Product</th><th class="px-5 py-3">SKU</th><th class="px-5 py-3">Price</th><th class="px-5 py-3">Qty</th><th class="px-5 py-3 text-right">Total</th></tr></thead><tbody class="divide-y divide-[#f0f0f2]">@foreach ($order->items as $item)<tr><td class="px-5 py-4"><span class="font-semibold">{{ $item->product_name }}</span>@if ($item->options)<span class="block text-xs text-[#85868d]">{{ collect($item->options)->join(', ') }}</span>@endif</td><td class="px-5 py-4">{{ $item->product_sku }}</td><td class="px-5 py-4">৳{{ number_format((float) $item->unit_price, 2) }}</td><td class="px-5 py-4">{{ $item->quantity }}</td><td class="px-5 py-4 text-right">৳{{ number_format((float) $item->line_total, 2) }}</td></tr>@endforeach</tbody></table></div>
          <dl class="ml-auto grid max-w-sm gap-2 border-t border-[#f0f0f2] p-5 text-sm"><div class="flex justify-between"><dt>Subtotal</dt><dd>৳{{ number_format((float) $order->subtotal, 2) }}</dd></div><div class="flex justify-between"><dt>Discount</dt><dd>-৳{{ number_format((float) $order->discount, 2) }}</dd></div><div class="flex justify-between"><dt>Tax</dt><dd>৳{{ number_format((float) $order->tax, 2) }}</dd></div><div class="flex justify-between"><dt>Shipping</dt><dd>৳{{ number_format((float) $order->shipping, 2) }}</dd></div><div class="flex justify-between"><dt>Coin shipping discount</dt><dd>-৳{{ number_format((float) $order->shipping_discount, 2) }}</dd></div><div class="flex justify-between border-t border-[#f0f0f2] pt-3 text-base font-bold"><dt>Total</dt><dd>৳{{ number_format((float) $order->total, 2) }}</dd></div></dl>
        </article>
        <article class="rounded-xl border border-[#e8e8eb] bg-white p-5 shadow-soft">
          <h2 class="font-semibold">Stock history for this order</h2>
          <div class="mt-4 grid gap-3">
            @forelse ($order->stockMovements as $movement)
              <div class="flex flex-wrap justify-between gap-2 border-b border-[#f0f0f2] pb-3 text-sm"><span>{{ $movement->product->name }} · {{ ucfirst(str_replace('_', ' ', $movement->type)) }}</span><span>{{ $movement->quantity_change > 0 ? '+' : '' }}{{ $movement->quantity_change }} ({{ $movement->quantity_before }} → {{ $movement->quantity_after }}) · {{ $movement->warehouse->name }}</span></div>
            @empty<p class="text-sm text-[#85868d]">No stock movements linked to this order.</p>@endforelse
          </div>
        </article>
      </section>
      <aside class="grid gap-5">
        @if ($order->coupon_code !== null)
          <article class="rounded-xl border border-[#e8e8eb] bg-white p-5 shadow-soft">
            <h2 class="font-semibold">Coupon applied</h2>
            <p class="mt-2 text-sm text-[#686970]">{{ $order->coupon_code }} · {{ number_format((float) $order->coupon_discount_percent, 2) }}% off (৳{{ number_format((float) $order->discount, 2) }})</p>
          </article>
        @endif
        <article class="rounded-xl border border-[#e8e8eb] bg-white p-5 shadow-soft">
          <h2 class="font-semibold">Status</h2><p class="mt-2 text-lg font-bold capitalize">{{ $order->status === 'shipped' ? 'On the Way' : $order->status }}</p>
          @if (! in_array($order->status, ['cancelled', 'refunded'], true))
            @php($availableStatuses = $order->status === 'delivered'
              ? ['refunded']
              : ($order->status === 'pending'
                ? ['confirmed', 'processing', 'shipped', 'delivered', 'cancelled']
                : ['confirmed', 'processing', 'shipped', 'delivered', 'cancelled', 'refunded']))
            <form class="mt-4 grid gap-3" method="POST" action="{{ route('admin.orders.status', $order) }}">
              @csrf @method('PATCH')
              <label class="grid gap-1 text-xs font-semibold">Update status
                <select class="rounded-lg border border-[#dedee2] bg-white px-3 py-2.5 text-sm font-normal" name="status" required>
                  @foreach ($availableStatuses as $status)
                    <option value="{{ $status }}" @selected($order->status === $status)>{{ $status === 'shipped' ? 'Shipped (On the Way)' : ucfirst($status) }}</option>
                  @endforeach
                </select>
              </label>
              <button class="rounded-lg bg-[#25262b] px-4 py-2.5 text-sm font-semibold text-white" type="submit">Save status</button>
            </form>
            <p class="mt-3 text-xs leading-5 text-[#85868d]">Cancelling restores stock. Refunding reverses or returns loyalty coins; returned items must be added back to stock separately.</p>
          @endif
          <dl class="mt-5 grid gap-2 border-t border-[#f0f0f2] pt-4 text-sm"><div class="flex justify-between"><dt>Payment</dt><dd class="capitalize">{{ $order->payment_method }} · {{ $order->payment_status }}</dd></div><div class="flex justify-between"><dt>Warehouse</dt><dd>{{ $order->warehouse->name }}</dd></div></dl>
        </article>
        <article class="rounded-xl border border-[#e8e8eb] bg-white p-5 shadow-soft">
          <h2 class="font-semibold">Customer and delivery</h2>
          <p class="mt-3 text-sm font-semibold">{{ $order->customer_name }}</p><p class="text-sm text-[#686970]">{{ $order->customer_email }}</p><p class="text-sm text-[#686970]">{{ $order->customer_phone }}</p>
          <address class="mt-4 border-t border-[#f0f0f2] pt-4 text-sm not-italic leading-6 text-[#686970]">{{ $order->shipping_address }}<br>{{ $order->shipping_city }}, {{ $order->shipping_postal_code }}<br>{{ $order->shipping_country }}</address>
          @if ($order->notes)<p class="mt-4 border-t border-[#f0f0f2] pt-4 text-sm text-[#686970]"><b>Notes:</b> {{ $order->notes }}</p>@endif
        </article>
      </aside>
    </div>
  </div>
@endsection
