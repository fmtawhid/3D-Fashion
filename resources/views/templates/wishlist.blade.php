@extends('layouts.master')
@section('title', 'Your Wishlist — OriLove')
@section('body-class', '')

@section('content')
  <main class="page-wrap">
    <p class="eyebrow">KEEP THE GOOD ONES CLOSE</p>
    <h1 class="page-heading">Your wishlist.</h1>
    <div id="wishlist-empty" class="mt-10 rounded-2xl bg-[#f5f2eb] p-8 sm:p-12">
      <h2 class="text-2xl font-medium">Nothing saved just yet.</h2>
      <p class="mt-3 text-sm leading-7 text-stone-600">Tap the heart on a jacket to keep it here for later.</p>
      <a class="shop-cta mt-7 inline-flex" href="{{ route('shop') }}">EXPLORE THE LAYERS <span>↗</span></a>
    </div>
    <div id="wishlist-grid" class="product-grid mt-10"></div>
  </main>
@endsection
