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
          <div class="flex justify-between gap-4 py-2 text-sm"><span>{{ $item->product_name }} × {{ $item->quantity }}</span><b>${{ number_format((float) $item->line_total, 2) }}</b></div>
        @endforeach
        <div class="mt-3 flex justify-between border-t border-black/15 pt-4 font-semibold"><span>Total</span><span>${{ number_format((float) $order->total, 2) }}</span></div>
      </div>
      <a class="shop-cta mt-7 inline-flex" href="{{ route('shop') }}">CONTINUE SHOPPING <span>↗</span></a>
    </section>
  </main>
@endsection
