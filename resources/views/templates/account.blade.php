@extends('layouts.master')
@section('title', 'Account — OriLove')
@section('body-class', '')

@section('content')
  <main class="page-wrap">
    <p class="eyebrow">YOUR ORILOVE STUDIO</p>
    <h1 class="page-heading">Welcome back.</h1>
    <p class="page-lead">Sign in or create an account to keep your orders and favorite layers together.</p>
    <div class="mt-10 grid gap-6 lg:grid-cols-2">
      <form class="grid content-start gap-5 rounded-2xl bg-[#f5f2eb] p-6 sm:p-9" data-demo-form data-success-message="Sign-in is a preview only; customer accounts are not connected yet.">
        <h2 class="text-2xl font-medium">Sign in</h2>
        <label class="grid gap-2 text-xs font-semibold">Email address<input class="border border-black/15 bg-transparent px-4 py-3 text-sm font-normal" name="email" type="email" autocomplete="email" required></label>
        <label class="grid gap-2 text-xs font-semibold">Password<input class="border border-black/15 bg-transparent px-4 py-3 text-sm font-normal" name="password" type="password" autocomplete="current-password" required></label>
        <a class="text-xs text-stone-600" href="#forgot-password">Forgot your password?</a>
        <p class="text-sm text-emerald-900" role="status" aria-live="polite"></p>
        <button class="rounded-full bg-[#d8ff76] px-6 py-4 text-xs font-semibold tracking-widest" type="submit">SIGN IN</button>
      </form>
      <form class="grid content-start gap-5 rounded-2xl border border-black/15 p-6 sm:p-9" data-demo-form data-success-message="Thanks for your interest. Account creation is not connected in this preview.">
        <h2 class="text-2xl font-medium">Create an account</h2>
        <label class="grid gap-2 text-xs font-semibold">Your name<input class="border border-black/15 bg-transparent px-4 py-3 text-sm font-normal" name="name" autocomplete="name" required></label>
        <label class="grid gap-2 text-xs font-semibold">Email address<input class="border border-black/15 bg-transparent px-4 py-3 text-sm font-normal" name="email" type="email" autocomplete="email" required></label>
        <label class="grid gap-2 text-xs font-semibold">Create a password<input class="border border-black/15 bg-transparent px-4 py-3 text-sm font-normal" name="password" type="password" minlength="8" autocomplete="new-password" required></label>
        <p class="text-sm text-emerald-900" role="status" aria-live="polite"></p>
        <button class="rounded-full border border-black/20 px-6 py-4 text-xs font-semibold tracking-widest hover:bg-black hover:text-white" type="submit">CREATE ACCOUNT</button>
      </form>
    </div>
    <p class="mt-8 text-sm text-stone-600">Already exploring? <a class="font-semibold text-current" href="customer.html">Open the customer dashboard preview ↗</a></p>
    <div id="forgot-password" class="mt-8 border-t border-black/15 pt-5 text-sm text-stone-600">Password reset will be available when customer accounts are connected.</div>
  </main>
@endsection
