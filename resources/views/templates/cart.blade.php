@extends('layouts.master')
@section('title', 'Your Bag — OriLove')
@section('body-class', '')

@section('content')
  <main class="page-wrap">
    <p class="eyebrow">YOUR WINTER LAYERS</p>
    <h1 class="page-heading">Your bag.</h1>
    <div class="mt-10 grid gap-12 lg:grid-cols-[1fr_360px]">
      <section>
        <div id="cart-empty" class="rounded-2xl bg-white/40 p-8 sm:p-12">
          <h2 class="text-2xl font-medium">Nothing in your bag. Yet.</h2>
          <p class="mt-3 text-sm leading-7 text-stone-600">Find a layer that feels like you and we’ll keep it here.</p>
          <a class="shop-cta mt-7 inline-flex" href="{{ route('shop') }}">SHOP JACKETS <span>↗</span></a>
        </div>
        <div id="cart-items" class="grid gap-4"></div>
      </section>
      <aside class="h-fit rounded-2xl bg-[#f5f2eb] p-6 sm:p-8">
        <h2 class="text-xl font-medium">Order summary</h2>
        <dl class="mt-6 grid gap-4 text-sm">
          <div class="flex justify-between"><dt>Subtotal</dt><dd id="cart-subtotal">$0.00</dd></div>
          <div id="cart-discount" class="flex justify-between text-emerald-800" hidden><dt>Discount</dt><dd><b></b></dd></div>
          <div class="flex justify-between"><dt>Shipping</dt><dd id="cart-shipping">Free</dd></div>
          <div class="flex justify-between border-t border-black/15 pt-4 text-base font-semibold"><dt>Total</dt><dd id="cart-total">$0.00</dd></div>
        </dl>
        <form id="coupon-form" class="mt-6 grid grid-cols-[1fr_auto] gap-2">
          <label class="sr-only" for="coupon-code">Coupon code</label>
          <input class="min-w-0 border border-black/15 bg-transparent px-3 py-3 text-sm" id="coupon-code" name="coupon" placeholder="Coupon code">
          <button class="border border-black/20 px-4 text-xs font-semibold tracking-wider hover:bg-black hover:text-white" type="submit">APPLY</button>
          <p class="col-span-2 text-xs text-stone-600" id="coupon-status" role="status" aria-live="polite">Use ORILOVE10 for 10% off.</p>
        </form>
        <a id="cart-checkout" class="mt-6 block rounded-full bg-[#d8ff76] px-5 py-4 text-center text-xs font-semibold tracking-widest text-black no-underline hover:bg-[#c7f05e]" href="{{ route('checkout') }}" hidden>CONTINUE TO CHECKOUT ↗</a>
        <p class="mt-4 text-center text-xs text-stone-500">Free shipping on orders over $150.</p>
      </aside>
    </div>
  </main>
@endsection
