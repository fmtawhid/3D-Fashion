@extends('layouts.master')
@section('title', 'Checkout — OriLove')
@section('body-class', '')

@section('content')
  <main class="page-wrap">
    <p class="eyebrow">A FEW DETAILS AND YOU’RE THERE</p>
    <h1 class="page-heading">Checkout.</h1>
    <div class="mt-10 grid items-start gap-12 lg:grid-cols-[1fr_360px]">
      <form id="checkout-form" class="grid gap-8">
        <section class="grid gap-4">
          <h2 class="text-xl font-medium">Contact</h2>
          <label class="grid gap-2 text-xs font-semibold">Full name<input class="border border-black/15 bg-transparent px-4 py-3 text-sm font-normal" name="name" autocomplete="name" required></label>
          <label class="grid gap-2 text-xs font-semibold">Email address<input class="border border-black/15 bg-transparent px-4 py-3 text-sm font-normal" name="email" type="email" autocomplete="email" required></label>
        </section>
        <section class="grid gap-4">
          <h2 class="text-xl font-medium">Shipping address</h2>
          <label class="grid gap-2 text-xs font-semibold">Street address<input class="border border-black/15 bg-transparent px-4 py-3 text-sm font-normal" name="address" autocomplete="street-address" required></label>
          <div class="grid gap-4 sm:grid-cols-2">
            <label class="grid gap-2 text-xs font-semibold">City<input class="border border-black/15 bg-transparent px-4 py-3 text-sm font-normal" name="city" autocomplete="address-level2" required></label>
            <label class="grid gap-2 text-xs font-semibold">Postal code<input class="border border-black/15 bg-transparent px-4 py-3 text-sm font-normal" name="postal" autocomplete="postal-code" required></label>
          </div>
          <label class="grid gap-2 text-xs font-semibold">Country / region
            <select class="border border-black/15 bg-transparent px-4 py-3 text-sm font-normal" name="country" autocomplete="country-name" required>
              <option value="">Choose your country</option><option>United States</option><option>Canada</option><option>United Kingdom</option><option>Bangladesh</option>
            </select>
          </label>
        </section>
        <fieldset class="grid gap-3">
          <legend class="mb-2 text-xl font-medium">Payment</legend>
          <label class="flex items-center gap-3 border border-black/15 p-4 text-sm"><input type="radio" name="payment" value="cod" checked> Cash on delivery</label>
          <label class="flex items-center gap-3 border border-black/15 p-4 text-sm"><input type="radio" name="payment" value="card"> Card (demo only)</label>
          <p class="text-xs leading-6 text-stone-500">Payments are not connected in this preview. Orders are stored only in this browser.</p>
        </fieldset>
        <p id="checkout-status" class="text-sm text-red-800" role="status" aria-live="polite"></p>
        <button class="rounded-full bg-[#d8ff76] px-6 py-4 text-xs font-semibold tracking-widest hover:bg-[#c7f05e]" type="submit">PLACE ORDER ↗</button>
      </form>
      <aside class="h-fit rounded-2xl bg-[#f5f2eb] p-6 sm:p-8">
        <h2 class="text-xl font-medium">Your order</h2>
        <ul id="checkout-items" class="mt-6 grid gap-4 border-b border-black/15 pb-5 text-sm"></ul>
        <dl class="mt-5 grid gap-4 text-sm">
          <div class="flex justify-between"><dt>Subtotal</dt><dd id="checkout-subtotal">$0.00</dd></div>
          <div id="checkout-discount" class="flex justify-between text-emerald-800" hidden><dt>Discount</dt><dd><b></b></dd></div>
          <div class="flex justify-between"><dt>Shipping</dt><dd id="checkout-shipping">Free</dd></div>
          <div class="flex justify-between border-t border-black/15 pt-4 text-base font-semibold"><dt>Total</dt><dd id="checkout-total">$0.00</dd></div>
        </dl>
        <a class="mt-6 inline-block text-xs text-stone-600" href="{{ route('cart') }}">← Return to bag</a>
      </aside>
    </div>
  </main>
@endsection
