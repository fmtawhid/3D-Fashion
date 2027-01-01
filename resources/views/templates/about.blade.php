@extends('layouts.master')
@section('title', 'About — OriLove')
@section('body-class', '')

@section('content')
  <main class="shop-page">
    <header class="shop-page-heading px-5 py-8">
      <p class="text-xs font-semibold uppercase tracking-[0.2em] text-blue-900">Our story</p>
      <h1 class="mt-2">Style for life in Bangladesh</h1>
      <p class="mx-auto max-w-2xl text-sm leading-7 text-stone-600">Thoughtful everyday clothing, inspired by the people, places and pace of life around us.</p>
      <nav aria-label="Breadcrumb">
        <a href="{{ route('home') }}">Home</a><span>/</span><span aria-current="page">About</span>
      </nav>
    </header>

    <section id="story" class="mx-auto grid max-w-7xl gap-8 px-5 py-12 sm:px-8 sm:py-16 lg:grid-cols-2 lg:items-center lg:gap-14">
      <div class="order-2 lg:order-1">
        <p class="text-xs font-semibold uppercase tracking-[0.18em] text-blue-900"><i class="fa-solid fa-heart fa-icon mr-2" aria-hidden="true"></i>Rooted in Bangladesh</p>
        <h2 class="mt-4 text-3xl font-semibold leading-tight tracking-tight text-stone-900 sm:text-5xl">Made for the days that make up your life.</h2>
        <p class="mt-5 text-base leading-8 text-stone-600">OriLove is a Bangladeshi fashion company with a simple point of view: getting dressed should feel good, fit real life and let your own style shine.</p>
        <p class="mt-4 text-sm leading-7 text-stone-600">From busy mornings and long commutes to family gatherings and slower weekends, we design with everyday comfort and confidence in mind. Our collections bring together considered details and easy-to-wear style for life here in Bangladesh.</p>
        <a class="mt-7 inline-flex items-center gap-3 rounded-full bg-stone-900 px-6 py-3 text-sm font-semibold text-white transition hover:bg-blue-900" href="{{ route('shop') }}">Explore the collection <i class="fa-solid fa-arrow-right fa-icon" aria-hidden="true"></i></a>
      </div>
      <div class="order-1 overflow-hidden rounded-3xl bg-[#eff6ff] p-6 sm:p-10 lg:order-2">
        <img class="mx-auto aspect-[4/3] w-full max-w-xl object-contain" src="{{ asset('assets/img/front.png') }}" alt="OriLove everyday fashion collection" loading="lazy">
      </div>
    </section>

    <section id="materials" class="bg-[#f7f5f2] px-5 py-14 sm:px-8 sm:py-20">
      <div class="mx-auto max-w-7xl">
        <div class="max-w-2xl">
          <p class="text-xs font-semibold uppercase tracking-[0.18em] text-blue-900">What matters to us</p>
          <h2 class="mt-3 text-3xl font-semibold tracking-tight text-stone-900 sm:text-4xl">Good style should feel good, too.</h2>
          <p class="mt-4 text-sm leading-7 text-stone-600">We keep the focus on the things you notice when you wear something every day.</p>
        </div>
        <div class="mt-9 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
          <article class="rounded-2xl border border-stone-200 bg-white p-6 sm:p-7">
            <span class="grid size-12 place-items-center rounded-full bg-blue-50 text-xl text-blue-900"><i class="fa-solid fa-shirt fa-icon" aria-hidden="true"></i></span>
            <h3 class="mt-5 text-lg font-semibold text-stone-900">Easy everyday wear</h3>
            <p class="mt-2 text-sm leading-7 text-stone-600">Comfortable styles that work for everyday plans, from the first errand to the last stop.</p>
          </article>
          <article class="rounded-2xl border border-stone-200 bg-white p-6 sm:p-7">
            <span class="grid size-12 place-items-center rounded-full bg-blue-50 text-xl text-blue-900"><i class="fa-solid fa-wand-magic-sparkles fa-icon" aria-hidden="true"></i></span>
            <h3 class="mt-5 text-lg font-semibold text-stone-900">Thoughtful details</h3>
            <p class="mt-2 text-sm leading-7 text-stone-600">We pay attention to the little things that make a piece feel right, useful and easy to style.</p>
          </article>
          <article id="sustainability" class="rounded-2xl border border-stone-200 bg-white p-6 sm:p-7">
            <span class="grid size-12 place-items-center rounded-full bg-blue-50 text-xl text-blue-900"><i class="fa-solid fa-people-group fa-icon" aria-hidden="true"></i></span>
            <h3 class="mt-5 text-lg font-semibold text-stone-900">A local point of view</h3>
            <p class="mt-2 text-sm leading-7 text-stone-600">As a Bangladeshi brand, we take inspiration from the colour, character and everyday energy of life here.</p>
          </article>
        </div>
      </div>
    </section>

    <section id="journal" class="mx-auto flex max-w-7xl flex-col gap-6 px-5 py-14 sm:px-8 sm:py-20 md:flex-row md:items-center md:justify-between">
      <div class="max-w-2xl">
        <p class="text-xs font-semibold uppercase tracking-[0.18em] text-blue-900">The OriLove feeling</p>
        <h2 class="mt-3 text-3xl font-semibold tracking-tight text-stone-900 sm:text-4xl">Your style. Your story.</h2>
        <p class="mt-4 text-sm leading-7 text-stone-600">We are here to help you find pieces that feel like you. Have a question? Our team would love to hear from you.</p>
      </div>
      <a class="inline-flex w-fit items-center gap-3 rounded-full border border-stone-300 px-6 py-3 text-sm font-semibold text-stone-900 transition hover:border-blue-900 hover:text-blue-900" href="{{ route('contact') }}">Get in touch <i class="fa-solid fa-arrow-right fa-icon" aria-hidden="true"></i></a>
    </section>
  </main>
@endsection
