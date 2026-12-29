@extends('layouts.master')
@section('title', 'Order received — OriLove')
@section('body-class', '')
@section('content')
  <main class="page-wrap">
    <section class="mx-auto max-w-2xl rounded-2xl bg-[#f5f2eb] p-8 text-center sm:p-12">
      <p class="eyebrow">THANK YOU, {{ strtoupper($order->customer_name) }}</p>
      <h1 class="page-heading">Order received.</h1>
      <p class="mt-4 text-sm leading-7 text-stone-600">Your order <strong>{{ $order->order_number }}</strong> is saved. We’ll contact you to confirm delivery and collect payment on arrival.</p>
      <div class="mt-7 border-y border-black/15 py-5 text-left">
        @foreach ($order->items as $item)
          <div class="flex justify-between gap-4 py-2 text-sm"><span>{{ $item->product_name }} × {{ $item->quantity }}</span><b>৳{{ number_format((float) $item->line_total, 2) }}</b></div>
        @endforeach
        <dl class="mt-3 grid gap-2 border-t border-black/15 pt-4 text-sm">
          <div class="flex justify-between"><dt>Subtotal</dt><dd>৳{{ number_format((float) $order->subtotal, 2) }}</dd></div>
          @if ($order->coupon_code !== null)
            <div class="flex justify-between"><dt>Coupon {{ $order->coupon_code }} ({{ number_format((float) $order->coupon_discount_percent, 2) }}%)</dt><dd>-৳{{ number_format((float) $order->discount, 2) }}</dd></div>
          @endif
          <div class="flex justify-between"><dt>Shipping</dt><dd>৳{{ number_format((float) $order->shipping, 2) }}</dd></div>
          @if ((float) $order->shipping_discount > 0)
            <div class="flex justify-between"><dt>Coin shipping discount</dt><dd>-৳{{ number_format((float) $order->shipping_discount, 2) }}</dd></div>
          @endif
          <div class="flex justify-between border-t border-black/15 pt-3 font-semibold"><dt>Total</dt><dd>৳{{ number_format((float) $order->total, 2) }}</dd></div>
        </dl>
      </div>
      @if ($order->user_id !== null)
        <p class="mt-4 text-xs leading-6 text-stone-600">Eligible coins will be added to your wallet after your order is delivered.</p>
      @endif
      <a class="shop-cta mt-7 inline-flex" href="{{ route('shop') }}">CONTINUE SHOPPING <span>↗</span></a>
    </section>
  </main>
@endsection
