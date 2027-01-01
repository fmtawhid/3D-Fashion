@extends('layouts.master')
@section('title', 'Contact — OriLove')
@section('body-class', '')

@section('content')
  <main class="shop-page">
    <header class="shop-page-heading px-5 py-8">
      <p class="text-xs font-semibold uppercase tracking-[0.2em] text-blue-900">We are here to help</p>
      <h1 class="mt-2">Talk to the OriLove team</h1>
      <p class="mx-auto max-w-2xl text-sm leading-7 text-stone-600">Need help with an order or choosing a style? Send us a message and we will be happy to help.</p>
      <nav aria-label="Breadcrumb">
        <a href="{{ route('home') }}">Home</a><span>/</span><span aria-current="page">Contact</span>
      </nav>
    </header>

    <section class="mx-auto grid max-w-7xl gap-8 px-5 py-10 sm:px-8 sm:py-14 lg:grid-cols-[minmax(0,1fr)_340px] lg:gap-12">
      <div class="rounded-3xl border border-stone-200 bg-white p-5 shadow-sm sm:p-8">
        <div class="mb-7">
          <p class="text-xs font-semibold uppercase tracking-[0.18em] text-blue-900"><i class="fa-solid fa-envelope fa-icon mr-2" aria-hidden="true"></i>Send us a message</p>
          <h2 class="mt-3 text-2xl font-semibold tracking-tight text-stone-900">How can we help?</h2>
          <p class="mt-2 text-sm leading-7 text-stone-600">Share a few details and our Bangladesh-based team will get back to you.</p>
        </div>
        @if (session('success'))
          <p class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800" role="status">{{ session('success') }}</p>
        @endif
        <form class="grid gap-5" method="POST" action="{{ route('contact.store') }}">
          @csrf
          <div class="grid gap-5 sm:grid-cols-2">
            <label class="grid gap-2 text-sm font-medium text-stone-700">Your name
              <input class="w-full rounded-xl border border-stone-300 bg-stone-50 px-4 py-3 text-sm font-normal text-stone-900 outline-none transition placeholder:text-stone-400 focus:border-blue-700 focus:ring-2 focus:ring-blue-100" name="name" value="{{ old('name') }}" autocomplete="name" placeholder="Enter your name" required>
              @error('name')<span class="text-xs font-normal text-red-700" role="alert">{{ $message }}</span>@enderror
            </label>
            <label class="grid gap-2 text-sm font-medium text-stone-700">Email address
              <input class="w-full rounded-xl border border-stone-300 bg-stone-50 px-4 py-3 text-sm font-normal text-stone-900 outline-none transition placeholder:text-stone-400 focus:border-blue-700 focus:ring-2 focus:ring-blue-100" name="email" value="{{ old('email') }}" type="email" autocomplete="email" placeholder="you@example.com" required>
              @error('email')<span class="text-xs font-normal text-red-700" role="alert">{{ $message }}</span>@enderror
            </label>
          </div>
          <label class="grid gap-2 text-sm font-medium text-stone-700">What can we help with?
            <select class="w-full rounded-xl border border-stone-300 bg-stone-50 px-4 py-3 text-sm font-normal text-stone-900 outline-none transition focus:border-blue-700 focus:ring-2 focus:ring-blue-100" name="topic" required>
              <option value="">Choose a topic</option>
              <option value="product_question" @selected(old('topic') === 'product_question')>Product question</option>
              <option value="order_help" @selected(old('topic') === 'order_help')>Order help</option>
              <option value="delivery" @selected(old('topic') === 'delivery')>Delivery</option>
              <option value="returns_exchanges" @selected(old('topic') === 'returns_exchanges')>Returns and exchanges</option>
              <option value="other" @selected(old('topic') === 'other')>Something else</option>
            </select>
            @error('topic')<span class="text-xs font-normal text-red-700" role="alert">{{ $message }}</span>@enderror
          </label>
          <label class="grid gap-2 text-sm font-medium text-stone-700">Your message
            <textarea class="min-h-36 w-full resize-y rounded-xl border border-stone-300 bg-stone-50 px-4 py-3 text-sm font-normal text-stone-900 outline-none transition placeholder:text-stone-400 focus:border-blue-700 focus:ring-2 focus:ring-blue-100" name="message" placeholder="Tell us how we can help..." required>{{ old('message') }}</textarea>
            @error('message')<span class="text-xs font-normal text-red-700" role="alert">{{ $message }}</span>@enderror
          </label>
          <button class="inline-flex w-fit items-center gap-3 rounded-full bg-stone-900 px-6 py-3 text-sm font-semibold text-white transition hover:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-blue-300 focus:ring-offset-2" type="submit">Send message <i class="fa-solid fa-arrow-right fa-icon" aria-hidden="true"></i></button>
          <p class="text-xs leading-6 text-stone-500">Your message will be sent directly to the OriLove support team.</p>
        </form>
      </div>

      <aside class="grid content-start gap-4">
        <section class="rounded-3xl bg-[#f7f5f2] p-6 sm:p-7">
          <span class="grid size-11 place-items-center rounded-full bg-white text-lg text-blue-900"><i class="fa-solid fa-at fa-icon" aria-hidden="true"></i></span>
          <h2 class="mt-5 text-lg font-semibold text-stone-900">Email us</h2>
          <p class="mt-2 text-sm leading-6 text-stone-600">For product, order or general questions, drop us a line.</p>
          <a class="mt-3 inline-flex items-center gap-2 text-sm font-semibold text-blue-900 hover:text-blue-950" href="mailto:hello@orilove.studio">hello@orilove.studio <i class="fa-solid fa-arrow-up-right-from-square fa-icon text-xs" aria-hidden="true"></i></a>
        </section>
        <section class="rounded-3xl bg-[#f7f5f2] p-6 sm:p-7">
          <span class="grid size-11 place-items-center rounded-full bg-white text-lg text-blue-900"><i class="fa-solid fa-location-dot fa-icon" aria-hidden="true"></i></span>
          <h2 class="mt-5 text-lg font-semibold text-stone-900">Based in Bangladesh</h2>
          <p class="mt-2 text-sm leading-6 text-stone-600">OriLove is a Bangladeshi fashion company, here to help you shop with confidence.</p>
        </section>
        <section class="rounded-3xl bg-stone-900 p-6 text-white sm:p-7">
          <span class="grid size-11 place-items-center rounded-full bg-white/10 text-lg text-blue-200"><i class="fa-solid fa-box-open fa-icon" aria-hidden="true"></i></span>
          <h2 class="mt-5 text-lg font-semibold">Need an order update?</h2>
          <p class="mt-2 text-sm leading-6 text-stone-300">Check your delivery progress with your order details.</p>
          <a class="mt-4 inline-flex items-center gap-2 text-sm font-semibold text-white hover:text-blue-200" href="{{ route('orders.track') }}">Track your order <i class="fa-solid fa-arrow-right fa-icon text-xs" aria-hidden="true"></i></a>
        </section>
      </aside>
    </section>
  </main>
@endsection
