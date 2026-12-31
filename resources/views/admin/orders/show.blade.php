@extends('layouts.admin-master')
@section('title', 'Order details')
@section('content')
  <div class="px-5 pb-10 pt-7 md:px-8 xl:px-10">
    @if (session('success'))<p role="status" class="mb-5 rounded-lg bg-green-50 px-4 py-3 text-sm text-green-800">{{ session('success') }}</p>@endif
    @if ($errors->any())<div role="alert" class="mb-5 rounded-lg bg-red-50 px-4 py-3 text-sm text-red-800">@foreach ($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>@endif

    <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
      <div>
        <p class="text-sm font-semibold uppercase tracking-wide text-slate-500">{{ ucfirst($order->channel) }} sale · {{ $order->created_at->format('M j, Y · g:i A') }}</p>
        <h1 class="mt-1 text-[27px] font-bold tracking-tight text-[#25262b]">Order {{ $order->order_number }}</h1>
      </div>
      <div class="flex flex-wrap gap-2">
        <a href="{{ route('admin.orders.index') }}" class="rounded-lg border border-[#dedee2] bg-white px-4 py-2.5 text-sm font-semibold text-[#34353a] transition hover:bg-slate-50">All orders</a>
        <a href="{{ route('admin.orders.invoice', $order) }}" class="inline-flex items-center gap-2 rounded-lg bg-[#25262b] px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-black">
          <i class="fa-solid fa-file-invoice" aria-hidden="true"></i>Invoice / Print
        </a>
      </div>
    </div>

    <div class="grid items-start gap-6 xl:grid-cols-[minmax(0,1fr)_320px]">
      <section class="grid min-w-0 gap-6">
        <x-admin.order-invoice :order="$order" />

        <article class="overflow-hidden rounded-xl border border-[#e8e8eb] bg-white shadow-soft">
          <div class="border-b border-[#f0f0f2] px-5 py-4">
            <h2 class="font-semibold text-[#25262b]">Stock history</h2>
            <p class="mt-1 text-sm text-[#85868d]">Inventory movements recorded for this order.</p>
          </div>
          <div class="p-5">
            @forelse ($order->stockMovements as $movement)
              <div class="flex flex-wrap justify-between gap-2 border-b border-[#f0f0f2] py-3 text-sm first:pt-0 last:border-0 last:pb-0">
                <span class="font-medium text-[#34353a]">{{ $movement->product->name }} · {{ ucfirst(str_replace('_', ' ', $movement->type)) }}</span>
                <span class="text-[#686970]">{{ $movement->quantity_change > 0 ? '+' : '' }}{{ $movement->quantity_change }} ({{ $movement->quantity_before }} → {{ $movement->quantity_after }}) · {{ $movement->warehouse->name }}</span>
              </div>
            @empty
              <p class="text-sm text-[#85868d]">No stock movements linked to this order.</p>
            @endforelse
          </div>
        </article>
      </section>

      <aside class="grid gap-5">
        <article class="rounded-xl border border-[#e8e8eb] bg-white p-5 shadow-soft">
          <div class="flex items-start justify-between gap-3">
            <div>
              <h2 class="font-semibold text-[#25262b]">Order status</h2>
              <p class="mt-2 text-lg font-bold capitalize text-[#34353a]">{{ $order->status === 'shipped' ? 'On the Way' : $order->status }}</p>
            </div>
            @php($statusColor = match ($order->status) {
              'pending' => 'bg-amber-50 text-amber-700 ring-amber-200',
              'confirmed', 'processing' => 'bg-sky-50 text-sky-700 ring-sky-200',
              'shipped' => 'bg-violet-50 text-violet-700 ring-violet-200',
              'delivered' => 'bg-emerald-50 text-emerald-700 ring-emerald-200',
              'cancelled', 'refunded' => 'bg-rose-50 text-rose-700 ring-rose-200',
              default => 'bg-slate-50 text-slate-600 ring-slate-200',
            })
            <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold capitalize ring-1 ring-inset {{ $statusColor }}">{{ $order->status }}</span>
          </div>

          @if (! in_array($order->status, ['cancelled', 'refunded'], true))
            @php($availableStatuses = $order->status === 'delivered'
              ? ['refunded']
              : ($order->status === 'pending'
                ? ['confirmed', 'processing', 'shipped', 'delivered', 'cancelled']
                : ['confirmed', 'processing', 'shipped', 'delivered', 'cancelled', 'refunded']))
            @can('orders.edit')
              <form class="mt-5 grid gap-3 border-t border-[#f0f0f2] pt-4" method="POST" action="{{ route('admin.orders.status', $order) }}">
                @csrf
                @method('PATCH')
                <label class="grid gap-1 text-xs font-semibold">Update status
                  <select class="rounded-lg border border-[#dedee2] bg-white px-3 py-2.5 text-sm font-normal" name="status" required>
                    @foreach ($availableStatuses as $status)
                      <option value="{{ $status }}" @selected($order->status === $status)>{{ $status === 'shipped' ? 'Shipped (On the Way)' : ucfirst($status) }}</option>
                    @endforeach
                  </select>
                </label>
                <button class="rounded-lg bg-[#25262b] px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-black" type="submit">Save status</button>
                <p class="text-xs leading-5 text-[#85868d]">Cancelling restores stock. Refunding reverses or returns loyalty coins; returned items must be added back to stock separately.</p>
              </form>
            @endcan
          @endif

          <dl class="mt-5 grid gap-3 border-t border-[#f0f0f2] pt-4 text-sm">
            <div class="flex justify-between gap-3"><dt class="text-[#85868d]">Payment</dt><dd class="text-right font-medium capitalize text-[#34353a]">{{ $order->payment_method }} · {{ $order->payment_status }}</dd></div>
            <div class="flex justify-between gap-3"><dt class="text-[#85868d]">Warehouse</dt><dd class="text-right font-medium text-[#34353a]">{{ $order->warehouse->name }}</dd></div>
          </dl>
        </article>

        @if ($order->coupon_code !== null)
          <article class="rounded-xl border border-violet-100 bg-violet-50/50 p-5">
            <h2 class="font-semibold text-violet-950"><i class="fa-solid fa-ticket mr-2 text-violet-600" aria-hidden="true"></i>Coupon applied</h2>
            <p class="mt-2 text-sm text-violet-900">{{ $order->coupon_code }} · {{ number_format((float) $order->coupon_discount_percent, 2) }}% off</p>
          </article>
        @endif

        @if ($order->notes)
          <article class="rounded-xl border border-[#e8e8eb] bg-white p-5 shadow-soft">
            <h2 class="font-semibold text-[#25262b]">Order notes</h2>
            <p class="mt-2 whitespace-pre-line text-sm leading-6 text-[#686970]">{{ $order->notes }}</p>
          </article>
        @endif
      </aside>
    </div>
  </div>
@endsection
