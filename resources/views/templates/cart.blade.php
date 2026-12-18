@extends('layouts.master')
@section('title', 'Your Bag — OriLove')
@section('body-class', '')
@section('content')
  <main class="page-wrap">
    <p class="eyebrow">YOUR WINTER LAYERS</p>
    <h1 class="page-heading">Your bag.</h1>
    @if (session('success'))
      <p class="mt-6 rounded-lg bg-emerald-50 px-4 py-3 text-sm text-emerald-800" role="status">{{ session('success') }}</p>
    @endif
    @if (session('error'))
      <p class="mt-6 rounded-lg bg-red-50 px-4 py-3 text-sm text-red-800" role="alert">{{ session('error') }}</p>
    @endif
    <div class="mt-10 grid gap-12 lg:grid-cols-[1fr_360px]">
      <section>
        @if ($lines === [])
          <div class="rounded-2xl bg-white/40 p-8 sm:p-12">
            <h2 class="text-2xl font-medium">Nothing in your bag. Yet.</h2>
            <p class="mt-3 text-sm leading-7 text-stone-600">Find a layer that feels like you and we’ll keep it here.</p>
            <a class="shop-cta mt-7 inline-flex" href="{{ route('shop') }}">SHOP THE COLLECTION <span>↗</span></a>
          </div>
        @else
          <div class="grid gap-4">
            @foreach ($lines as $line)
              <article class="grid gap-4 border-b border-black/15 pb-5 sm:grid-cols-[112px_1fr_auto] sm:items-center">
                @php($image = $line['product']->images->first())
                <img
                  src="{{ $image ? Illuminate\Support\Facades\Storage::disk('public')->url($image->path) : asset('assets/img/front.png') }}"
                  alt="{{ $line['product']->name }}"
                  class="h-28 w-28 bg-[#f5f2eb] object-contain"
                >
                <div>
                  <a class="text-lg font-medium text-current no-underline" href="{{ route('products.show', $line['product']->slug) }}">{{ $line['product']->name }}</a>
                  <p class="mt-1 text-sm text-stone-600">SKU {{ $line['product']->sku }}</p>
                  @foreach ($line['options'] as $name => $value)
                    <p class="text-sm text-stone-600">{{ $name }}: {{ $value }}</p>
                  @endforeach
                  <form class="mt-3 flex flex-wrap items-center gap-3" method="POST" action="{{ route('cart.items.update', $line['key']) }}">
                    @csrf
                    @method('PATCH')
                    <label class="text-xs font-semibold" for="quantity-{{ $line['key'] }}">Qty</label>
                    <input id="quantity-{{ $line['key'] }}" class="w-20 border border-black/20 bg-transparent px-2 py-2 text-sm" name="quantity" type="number" min="1" max="20" value="{{ $line['quantity'] }}">
                    <button class="text-xs font-semibold underline" type="submit">Update</button>
                    @error('quantity')
                      <span class="w-full text-xs text-red-700">{{ $message }}</span>
                    @enderror
                  </form>
                  <form class="mt-2" method="POST" action="{{ route('cart.items.destroy', $line['key']) }}">
                    @csrf
                    @method('DELETE')
                    <button class="text-xs text-stone-600 underline" type="submit">Remove</button>
                  </form>
                </div>
                <strong class="text-sm">${{ $line['line_total'] }}</strong>
              </article>
            @endforeach
          </div>
        @endif
      </section>
      <aside class="h-fit rounded-2xl bg-[#f5f2eb] p-6 sm:p-8">
        <h2 class="text-xl font-medium">Order summary</h2>
        <dl class="mt-6 grid gap-4 text-sm">
          <div class="flex justify-between"><dt>Subtotal</dt><dd>${{ $totals['subtotal'] }}</dd></div>
          <div class="flex justify-between"><dt>Shipping</dt><dd>{{ $totals['shipping'] === '0.00' ? 'Free' : '$'.$totals['shipping'] }}</dd></div>
          <div class="flex justify-between border-t border-black/15 pt-4 text-base font-semibold"><dt>Total</dt><dd>${{ $totals['total'] }}</dd></div>
        </dl>
        @if ($lines !== [])
          <a class="mt-6 block rounded-full bg-[#d8ff76] px-5 py-4 text-center text-xs font-semibold tracking-widest text-black no-underline hover:bg-[#c7f05e]" href="{{ route('checkout') }}">CONTINUE TO CHECKOUT ↗</a>
        @endif
        <p class="mt-4 text-center text-xs text-stone-500">Free shipping on orders over $150.</p>
      </aside>
    </div>
  </main>
@endsection
