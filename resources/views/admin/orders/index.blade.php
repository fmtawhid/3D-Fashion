@extends('layouts.admin-master')
@section('title', 'Orders')
@section('content')
  <div class="px-5 pb-10 pt-7 md:px-8 xl:px-10">
    <div class="mb-7"><h1 class="text-[27px] font-bold tracking-tight">Orders</h1><p class="mt-1 text-[15px] text-[#85868d]">Online orders and in-store POS sales.</p></div>
    <form class="mb-5 grid gap-3 rounded-xl border border-[#e8e8eb] bg-white p-4 sm:grid-cols-[1fr_180px_160px_auto]">
      <label class="sr-only" for="order-search">Search orders</label><input id="order-search" class="rounded-lg border border-[#dedee2] px-3 py-2.5 text-sm" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Order number or customer">
      <label class="sr-only" for="order-status">Status</label><select id="order-status" class="rounded-lg border border-[#dedee2] bg-white px-3 py-2.5 text-sm" name="status"><option value="">All statuses</option>@foreach (['pending', 'confirmed', 'processing', 'shipped', 'delivered', 'cancelled', 'refunded'] as $status)<option value="{{ $status }}" @selected(($filters['status'] ?? '') === $status)>{{ $status === 'shipped' ? 'On the Way' : ucfirst($status) }}</option>@endforeach</select>
      <label class="sr-only" for="order-channel">Channel</label><select id="order-channel" class="rounded-lg border border-[#dedee2] bg-white px-3 py-2.5 text-sm" name="channel"><option value="">All channels</option><option value="online" @selected(($filters['channel'] ?? '') === 'online')>Online</option><option value="pos" @selected(($filters['channel'] ?? '') === 'pos')>POS</option></select>
      <button class="rounded-lg bg-[#25262b] px-4 py-2.5 text-sm font-semibold text-white" type="submit">Filter</button>
    </form>
    <section class="overflow-hidden rounded-xl border border-[#e8e8eb] bg-white shadow-soft">
      @if ($orders->isEmpty())<p class="px-5 py-14 text-center text-sm text-[#85868d]">No orders found.</p>
      @else
        <div class="overflow-x-auto"><table class="w-full min-w-[820px] text-left text-sm"><thead class="bg-[#fafafa] text-xs font-bold uppercase text-[#85868d]"><tr><th class="px-5 py-3">Order</th><th class="px-5 py-3">Customer</th><th class="px-5 py-3">Channel</th><th class="px-5 py-3">Date</th><th class="px-5 py-3">Status</th><th class="px-5 py-3 text-right">Total</th><th class="px-5 py-3 text-right">View</th></tr></thead><tbody class="divide-y divide-[#f0f0f2]">
          @foreach ($orders as $order)
            <tr><td class="px-5 py-4"><a class="font-semibold underline" href="{{ route('admin.orders.show', $order) }}">{{ $order->order_number }}</a><span class="ml-2 text-xs text-[#85868d]">{{ $order->items_count }} items</span></td><td class="px-5 py-4"><span class="font-medium">{{ $order->customer_name }}</span><span class="block text-xs text-[#85868d]">{{ $order->customer_email }}</span></td><td class="px-5 py-4 uppercase">{{ $order->channel }}</td><td class="px-5 py-4">{{ $order->created_at->format('M j, Y H:i') }}</td><td class="px-5 py-4 capitalize">{{ $order->status === 'shipped' ? 'On the Way' : $order->status }}</td><td class="px-5 py-4 text-right font-semibold">৳{{ number_format((float) $order->total, 2) }}</td><td class="px-5 py-4 text-right"><a class="font-semibold underline" href="{{ route('admin.orders.show', $order) }}">Details</a></td></tr>
          @endforeach
        </tbody></table></div>
        <div class="border-t border-[#f0f0f2] px-5 py-4">{{ $orders->links() }}</div>
      @endif
    </section>
  </div>
@endsection
