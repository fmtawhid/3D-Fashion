@extends('layouts.master')
@section('title', 'Contact — OriLove')
@section('body-class', '')

@section('content')
  <main class="page-wrap">
    <p class="eyebrow">WE’RE HERE TO HELP</p>
    <h1 class="page-heading">Let’s talk.</h1>
    <p class="page-lead">Questions about a layer, an order, or anything else? Send a note and our studio team will be in touch.</p>
    <div class="mt-12 grid gap-12 lg:grid-cols-[1fr_320px]">
      <form class="grid gap-5 rounded-2xl bg-[#f5f2eb] p-6 sm:p-9" data-demo-form data-success-message="Thanks for getting in touch. Your message is saved in this preview.">
        <div class="grid gap-5 sm:grid-cols-2">
          <label class="grid gap-2 text-xs font-semibold">Your name<input class="border border-black/15 bg-transparent px-4 py-3 text-sm font-normal" name="name" autocomplete="name" required></label>
          <label class="grid gap-2 text-xs font-semibold">Email address<input class="border border-black/15 bg-transparent px-4 py-3 text-sm font-normal" name="email" type="email" autocomplete="email" required></label>
        </div>
        <label class="grid gap-2 text-xs font-semibold">What can we help with?
          <select class="border border-black/15 bg-transparent px-4 py-3 text-sm font-normal" name="topic" required><option value="">Choose a topic</option><option>Product question</option><option>Order help</option><option>Returns</option><option>Something else</option></select>
        </label>
        <label class="grid gap-2 text-xs font-semibold">Your message<textarea class="min-h-36 resize-y border border-black/15 bg-transparent px-4 py-3 text-sm font-normal" name="message" required></textarea></label>
        <p class="text-sm text-emerald-900" role="status" aria-live="polite"></p>
        <button class="w-fit rounded-full bg-[#d8ff76] px-7 py-4 text-xs font-semibold tracking-widest hover:bg-[#c7f05e]" type="submit">SEND MESSAGE ↗</button>
        <p class="text-xs leading-6 text-stone-500">This preview does not send data to a server. Your message stays in this browser.</p>
      </form>
      <aside class="grid content-start gap-8">
        <section><p class="eyebrow">EMAIL</p><a class="mt-3 inline-block text-sm text-current" href="mailto:hello@orilove.studio">hello@orilove.studio</a></section>
        <section><p class="eyebrow">STUDIO HOURS</p><p class="mt-3 text-sm leading-7 text-stone-600">Monday–Friday<br>9:00 AM–5:00 PM</p></section>
        <section><p class="eyebrow">NEED A QUICK ANSWER?</p><a class="mt-3 inline-block text-sm text-current" href="help.html#faq">Browse FAQs ↗</a></section>
      </aside>
    </div>
  </main>
@endsection
