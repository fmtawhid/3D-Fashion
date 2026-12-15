@extends('layouts.master')

@section('title', 'Create an account — OriLove')
@section('body-class', 'auth-page')

@section('content')
    <main class="auth-page-content">
        <div class="auth-layout">
            <section class="auth-story">
                <p class="eyebrow">ORILOVE STUDIO</p>
                <h1>Find your<br><em>everyday layer.</em></h1>
                <p>Create an account for a warmer, more personal OriLove experience.</p>
                <span class="auth-story-meta">WINTER ESSENTIALS — 2026</span>
            </section>

            <section class="auth-panel">
                <p class="auth-kicker">JOIN ORILOVE</p>
                <h2>Create your account</h2>
                <p class="auth-description">A few details and you’re all set.</p>

                <form class="auth-form" method="POST" action="{{ route('register') }}">
                    @csrf

                    <div class="auth-field">
                        <label for="name" class="auth-label block text-xs font-semibold tracking-wide text-[#151717]">{{ __('Name') }}</label>
                        <input id="name" class="auth-input mt-2 block w-full rounded-sm border border-[#171b1a35] bg-[#fffdfa] px-4 py-3 text-sm text-[#151717] focus:border-[#151717] focus:outline-none focus:ring-2 focus:ring-[#d8ff76]/50" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name">
                        @error('name')
                            <p class="auth-errors text-xs text-[#9a4032]">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="auth-field">
                        <label for="email" class="auth-label block text-xs font-semibold tracking-wide text-[#151717]">{{ __('Email address') }}</label>
                        <input id="email" class="auth-input mt-2 block w-full rounded-sm border border-[#171b1a35] bg-[#fffdfa] px-4 py-3 text-sm text-[#151717] focus:border-[#151717] focus:outline-none focus:ring-2 focus:ring-[#d8ff76]/50" type="email" name="email" value="{{ old('email') }}" required autocomplete="username">
                        @error('email')
                            <p class="auth-errors text-xs text-[#9a4032]">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="auth-field">
                        <label for="password" class="auth-label block text-xs font-semibold tracking-wide text-[#151717]">{{ __('Password') }}</label>
                        <input id="password" class="auth-input mt-2 block w-full rounded-sm border border-[#171b1a35] bg-[#fffdfa] px-4 py-3 text-sm text-[#151717] focus:border-[#151717] focus:outline-none focus:ring-2 focus:ring-[#d8ff76]/50" type="password" name="password" required autocomplete="new-password">
                        @error('password')
                            <p class="auth-errors text-xs text-[#9a4032]">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="auth-field">
                        <label for="password_confirmation" class="auth-label block text-xs font-semibold tracking-wide text-[#151717]">{{ __('Confirm password') }}</label>
                        <input id="password_confirmation" class="auth-input mt-2 block w-full rounded-sm border border-[#171b1a35] bg-[#fffdfa] px-4 py-3 text-sm text-[#151717] focus:border-[#151717] focus:outline-none focus:ring-2 focus:ring-[#d8ff76]/50" type="password" name="password_confirmation" required autocomplete="new-password">
                        @error('password_confirmation')
                            <p class="auth-errors text-xs text-[#9a4032]">{{ $message }}</p>
                        @enderror
                    </div>

                    <button class="auth-submit w-full rounded-sm bg-[#171b1a] px-5 py-3 text-xs font-semibold uppercase tracking-[.14em] text-[#f5f2eb] transition hover:bg-[#303733] focus:outline-none focus:ring-2 focus:ring-[#d8ff76] focus:ring-offset-2" type="submit">
                        {{ __('Create account') }}
                    </button>
                </form>

                <p class="auth-switch">
                    {{ __('Already have an account?') }}
                    <a class="auth-link" href="{{ route('login') }}">{{ __('Sign in') }}</a>
                </p>
            </section>
        </div>
    </main>
@endsection
