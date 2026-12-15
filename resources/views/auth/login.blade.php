@extends('layouts.master')
@section('title', 'Sign in — OriLove')
@section('body-class', 'auth-page')
@section('content')
    <main class="auth-page-content">
        <div class="auth-layout">
            <section class="auth-story">
                <p class="eyebrow">ORILOVE STUDIO</p>
                <h1>Come back<br><em>to warmth.</em></h1>
                <p>Sign in to find your everyday layer and keep your winter essentials close.</p>
                <span class="auth-story-meta">WINTER ESSENTIALS — 2026</span>
            </section>

            <section class="auth-panel">
                <p class="auth-kicker">YOUR ACCOUNT</p>
                <h2>Welcome back</h2>
                <p class="auth-description">Enter your details to sign in.</p>

                @if (session('status'))
                    <p class="auth-status mt-5 text-sm text-[#46573d]">{{ session('status') }}</p>
                @endif

                <form class="auth-form" method="POST" action="{{ route('login') }}">
                    @csrf

                    <div class="auth-field">
                        <label for="email" class="auth-label block text-xs font-semibold tracking-wide text-[#151717]">{{ __('Email address') }}</label>
                        <input id="email" class="auth-input mt-2 block w-full rounded-sm border border-[#171b1a35] bg-[#fffdfa] px-4 py-3 text-sm text-[#151717] focus:border-[#151717] focus:outline-none focus:ring-2 focus:ring-[#d8ff76]/50" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username">
                        @error('email')
                            <p class="auth-errors text-xs text-[#9a4032]">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="auth-field">
                        <label for="password" class="auth-label block text-xs font-semibold tracking-wide text-[#151717]">{{ __('Password') }}</label>
                        <input id="password" class="auth-input mt-2 block w-full rounded-sm border border-[#171b1a35] bg-[#fffdfa] px-4 py-3 text-sm text-[#151717] focus:border-[#151717] focus:outline-none focus:ring-2 focus:ring-[#d8ff76]/50" type="password" name="password" required autocomplete="current-password">
                        @error('password')
                            <p class="auth-errors text-xs text-[#9a4032]">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="auth-form-options">
                        <label class="auth-remember" for="remember_me">
                            <input id="remember_me" class="auth-checkbox h-4 w-4 rounded border-gray-300 accent-[#151717] focus:ring-2 focus:ring-[#d8ff76]" type="checkbox" name="remember">
                            <span>{{ __('Remember me') }}</span>
                        </label>
                        @if (Route::has('password.request'))
                            <a class="auth-link" href="{{ route('password.request') }}">{{ __('Forgot password?') }}</a>
                        @endif
                    </div>

                    <button class="auth-submit w-full rounded-sm bg-[#171b1a] px-5 py-3 text-xs font-semibold uppercase tracking-[.14em] text-[#f5f2eb] transition hover:bg-[#303733] focus:outline-none focus:ring-2 focus:ring-[#d8ff76] focus:ring-offset-2" type="submit">
                        {{ __('Sign in') }}
                    </button>
                </form>

                <p class="auth-switch">
                    {{ __('New to OriLove?') }}
                    <a class="auth-link" href="{{ route('register') }}">{{ __('Create an account') }}</a>
                </p>
            </section>
        </div>
    </main>
@endsection
