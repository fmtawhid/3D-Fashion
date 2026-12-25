@extends('layouts.master')
@section('title', 'Checkout — OriLove')
@section('body-class', '')
@section('content')
  <main class="page-wrap">
    <p class="eyebrow">A FEW DETAILS AND YOU’RE THERE</p>
    <h1 class="page-heading">Checkout.</h1>
    <div class="mt-10 grid items-start gap-12 lg:grid-cols-[1fr_360px]">
      <form class="grid gap-8" method="POST" action="{{ route('checkout.store') }}">
        @csrf
        <section class="grid gap-4">
          <h2 class="text-xl font-medium">Contact</h2>
          <label class="grid gap-2 text-xs font-semibold">Full name
            <input class="border border-black/15 bg-transparent px-4 py-3 text-sm font-normal" name="customer_name" value="{{ old('customer_name', $customer?->name) }}" autocomplete="name" required>
          </label>
          @error('customer_name')<p class="text-sm text-red-700">{{ $message }}</p>@enderror
          <label class="grid gap-2 text-xs font-semibold">Email address
            <input class="border border-black/15 bg-transparent px-4 py-3 text-sm font-normal" name="customer_email" type="email" value="{{ old('customer_email', $customer?->email) }}" autocomplete="email" required>
          </label>
          @error('customer_email')<p class="text-sm text-red-700">{{ $message }}</p>@enderror
          <label class="grid gap-2 text-xs font-semibold">Phone number
            <input class="border border-black/15 bg-transparent px-4 py-3 text-sm font-normal" name="customer_phone" value="{{ old('customer_phone') }}" autocomplete="tel" required>
          </label>
          @error('customer_phone')<p class="text-sm text-red-700">{{ $message }}</p>@enderror
        </section>
        <section class="grid gap-4">
          <h2 class="text-xl font-medium">Shipping address</h2>
          <label class="grid gap-2 text-xs font-semibold">Street address
            <input class="border border-black/15 bg-transparent px-4 py-3 text-sm font-normal" name="shipping_address" value="{{ old('shipping_address') }}" autocomplete="street-address" required>
          </label>
          @error('shipping_address')<p class="text-sm text-red-700">{{ $message }}</p>@enderror
          <div class="grid gap-4 sm:grid-cols-2">
            <label class="grid gap-2 text-xs font-semibold">City
              <input class="border border-black/15 bg-transparent px-4 py-3 text-sm font-normal" name="shipping_city" value="{{ old('shipping_city') }}" autocomplete="address-level2" required>
            </label>
            <label class="grid gap-2 text-xs font-semibold">Postal code
              <input class="border border-black/15 bg-transparent px-4 py-3 text-sm font-normal" name="shipping_postal_code" value="{{ old('shipping_postal_code') }}" autocomplete="postal-code" required>
            </label>
          </div>
          @error('shipping_city')<p class="text-sm text-red-700">{{ $message }}</p>@enderror
          @error('shipping_postal_code')<p class="text-sm text-red-700">{{ $message }}</p>@enderror
          <label class="grid gap-2 text-xs font-semibold">Country / region
            <input class="border border-black/15 bg-transparent px-4 py-3 text-sm font-normal" name="shipping_country" value="{{ old('shipping_country', 'Bangladesh') }}" autocomplete="country-name" required>
          </label>
          @error('shipping_country')<p class="text-sm text-red-700">{{ $message }}</p>@enderror
        </section>
        <fieldset class="grid gap-3">
          <legend class="mb-2 text-xl font-medium">Payment</legend>
          <label class="flex items-center gap-3 border border-black/15 p-4 text-sm">
            <input type="radio" name="payment_method" value="cod" checked>
            Cash on delivery
          </label>
          <p class="text-xs leading-6 text-stone-500">Payment is collected when your order arrives. Online card processing is not configured.</p>
        </fieldset>
        @error('items')<p class="text-sm text-red-700">{{ $message }}</p>@enderror
        @error('stock')<p class="text-sm text-red-700">{{ $message }}</p>@enderror
        @if ($coinSummary !== null)
          <section class="grid gap-3 border-t border-black/15 pt-5">
            <h2 class="text-xl font-medium">Loyalty wallet</h2>
            <p class="text-sm text-stone-600">Balance: <strong>{{ $coinSummary['balance'] }} coins</strong>. Coins can discount shipping only.</p>
            @if ($coinSummary['max_redeemable_coins'] > 0)
              <label class="grid max-w-xs gap-2 text-xs font-semibold">Coins to use (up to {{ $coinSummary['max_redeemable_coins'] }})
                <input
                  class="border border-black/15 bg-transparent px-4 py-3 text-sm font-normal"
                  name="coins_to_redeem"
                  type="number"
                  min="0"
                  max="{{ $coinSummary['max_redeemable_coins'] }}"
                  value="{{ old('coins_to_redeem', 0) }}"
                  data-loyalty-coins
                  data-max-coins="{{ $coinSummary['max_redeemable_coins'] }}"
                  data-shipping-cents="{{ (int) round((float) $totals['shipping'] * 100) }}"
                  data-rate-coins="{{ $coinSummary['redemption_coins'] }}"
                  data-rate-amount-cents="{{ $coinSummary['redemption_amount_cents'] }}"
                  data-base-total-cents="{{ (int) round((float) $totals['total'] * 100) }}"
                >
              </label>
              @error('coins_to_redeem')<p class="text-sm text-red-700">{{ $message }}</p>@enderror
              <p class="text-xs text-stone-500">The final discount is checked against your balance and shipping charge when the order is placed.</p>
            @else
              <p class="text-sm text-stone-600">No coins are currently available to apply to this shipping charge.</p>
            @endif
          </section>
        @endif
        <label class="grid gap-2 text-xs font-semibold">Order notes <span class="font-normal text-stone-500">(optional)</span>
          <textarea class="border border-black/15 bg-transparent px-4 py-3 text-sm font-normal" name="notes" rows="3">{{ old('notes') }}</textarea>
        </label>
        <button class="rounded-full bg-[#d8ff76] px-6 py-4 text-xs font-semibold tracking-widest hover:bg-[#c7f05e]" type="submit">PLACE ORDER ↗</button>
      </form>
      <aside class="h-fit rounded-2xl bg-[#f5f2eb] p-6 sm:p-8">
        <h2 class="text-xl font-medium">Your order</h2>
        <ul class="mt-6 grid gap-4 border-b border-black/15 pb-5 text-sm">
          @foreach ($lines as $line)
            <li class="flex justify-between gap-4">
              <span>{{ $line['product']->name }} × {{ $line['quantity'] }}</span>
              <b>৳{{ $line['line_total'] }}</b>
            </li>
          @endforeach
        </ul>
        <dl class="mt-5 grid gap-4 text-sm">
          <div class="flex justify-between"><dt>Subtotal</dt><dd>৳{{ $totals['subtotal'] }}</dd></div>
          <div class="flex justify-between"><dt>Shipping</dt><dd>{{ $totals['shipping'] === '0.00' ? 'Free' : '৳'.$totals['shipping'] }}</dd></div>
          @if ($coinSummary !== null)
            <div class="flex justify-between"><dt>Coin shipping discount</dt><dd id="checkout-shipping-discount">-৳{{ $coinSummary['shipping_discount'] }}</dd></div>
          @endif
          <div class="flex justify-between border-t border-black/15 pt-4 text-base font-semibold"><dt>Total</dt><dd id="checkout-total" data-base-total-cents="{{ (int) round((float) $totals['total'] * 100) }}">৳{{ number_format((float) $totals['total'] - (float) ($coinSummary['shipping_discount'] ?? 0), 2, '.', '') }}</dd></div>
        </dl>
        <a class="mt-6 inline-block text-xs text-stone-600" href="{{ route('cart') }}">← Return to bag</a>
      </aside>
    </div>
  </main>
  <script>
    const loyaltyCoinsInput = document.querySelector('[data-loyalty-coins]');
    const loyaltyDiscount = document.querySelector('#checkout-shipping-discount');
    const checkoutTotal = document.querySelector('#checkout-total');

    if (loyaltyCoinsInput && loyaltyDiscount && checkoutTotal) {
      const updateLoyaltyTotals = () => {
        const coins = Math.min(
          Number(loyaltyCoinsInput.dataset.maxCoins),
          Math.max(0, Number.parseInt(loyaltyCoinsInput.value, 10) || 0),
        );
        const discountCents = Math.min(
          Number(loyaltyCoinsInput.dataset.shippingCents),
          Math.floor(coins * Number(loyaltyCoinsInput.dataset.rateAmountCents) / Number(loyaltyCoinsInput.dataset.rateCoins)),
        );
        const totalCents = Number(checkoutTotal.dataset.baseTotalCents) - discountCents;
        loyaltyDiscount.textContent = `-৳${(discountCents / 100).toFixed(2)}`;
        checkoutTotal.textContent = `৳${(totalCents / 100).toFixed(2)}`;
      };

      loyaltyCoinsInput.addEventListener('input', updateLoyaltyTotals);
      updateLoyaltyTotals();
    }
  </script>
@endsection
