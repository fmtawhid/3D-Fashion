@extends('layouts.master')
@section('title', 'About — OriLove')
@section('body-class', '')

@section('content')
  <main>
    <section id="story" class="page-wrap">
      <p class="eyebrow">A NOTE FROM THE ORILOVE STUDIO</p>
      <h1 class="page-heading">Warmth, with<br><em>intention.</em></h1>
      <p class="page-lead">We make considered cold-weather layers for the everyday out there. Fewer, better pieces that feel good to wear and are made to go further.</p>
      <div class="mt-12 grid gap-10 md:grid-cols-2 md:items-center">
        <div class="min-h-[320px] bg-[#c8d1cc] p-8 sm:min-h-[480px]">
          <img class="h-full max-h-[460px] w-full object-contain mix-blend-multiply" src="{{ asset('assets/img/front.png') }}" alt="OriLove jacket designed for everyday warmth">
        </div>
        <div class="max-w-xl">
          <p class="eyebrow">NOT JUST ANOTHER LAYER</p>
          <h2 class="mt-4 text-3xl font-medium leading-tight tracking-tight sm:text-5xl">Designed for the in-between.</h2>
          <p class="mt-6 text-sm leading-7 text-stone-600">The walk before work. The long way home. The first cold snap that catches you off guard. OriLove started with one simple idea: everyday outerwear should feel effortless, work hard, and last beyond one season.</p>
          <p class="mt-4 text-sm leading-7 text-stone-600">We focus on useful details, comfortable shapes and materials chosen with care, so you can get outside and get on with your day.</p>
        </div>
      </div>
    </section>
    <section id="materials" class="bg-[#f5f2eb] px-[7vw] py-16 sm:py-24">
      <p class="eyebrow">MADE WITH CARE</p>
      <h2 class="mt-4 max-w-2xl text-3xl font-medium tracking-tight sm:text-5xl">Materials that earn their place.</h2>
      <div class="mt-10 grid gap-8 sm:grid-cols-3">
        <article class="border-t border-black/15 pt-5"><span class="text-xs text-stone-500">01</span><h3 class="mt-5 text-lg font-semibold">Thoughtful insulation</h3><p class="mt-3 text-sm leading-7 text-stone-600">Warmth designed to keep bulk down and movement easy.</p></article>
        <article id="sustainability" class="border-t border-black/15 pt-5"><span class="text-xs text-stone-500">02</span><h3 class="mt-5 text-lg font-semibold">Longer wear</h3><p class="mt-3 text-sm leading-7 text-stone-600">Timeless shapes and considered construction made for repeat wear.</p></article>
        <article id="journal" class="border-t border-black/15 pt-5"><span class="text-xs text-stone-500">03</span><h3 class="mt-5 text-lg font-semibold">Better by degrees</h3><p class="mt-3 text-sm leading-7 text-stone-600">We keep reviewing materials and processes as we grow.</p></article>
      </div>
    </section>
    <section id="team" class="px-[7vw] py-16 sm:py-24">
      <p class="eyebrow">SMALL STUDIO, BIG OUTDOORS</p>
      <h2 class="mt-4 text-3xl font-medium tracking-tight sm:text-5xl">Built around real life.</h2>
      <p class="page-lead mt-5">We’re an independent team of designers and cold-weather regulars who believe the best gear is the gear you reach for again and again.</p>
      <a class="text-link inline-block" href="{{ route('contact') }}">SAY HELLO ↗</a>
    </section>
  </main>

@endsection