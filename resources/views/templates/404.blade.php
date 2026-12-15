@extends('layouts.master')
@section('title', 'Page not found — OriLove')
@section('body-class', '')

@section('content')
  <main class="page-wrap grid min-h-[65vh] place-items-center text-center">
    <section>
      <p class="eyebrow">404 / WRONG TURN, WARM JACKET</p>
      <h1 class="page-heading mt-5">This trail ends here.</h1>
      <p class="page-lead mx-auto">The page you’re looking for has moved or doesn’t exist.</p>
      <a class="shop-cta mt-8 inline-flex" href="{{ route('shop') }}">BACK TO THE SHOP <span>↗</span></a>
    </section>
  </main>
@endsection
