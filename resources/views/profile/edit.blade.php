@extends('layouts.master')

@section('title', 'Profile settings — OriLove')
@section('body-class', '')

@section('content')
    <main class="mx-auto w-full max-w-7xl px-5 py-10 md:px-8 lg:py-14">
        <header class="mb-9">
            <p class="text-[10px] font-semibold uppercase tracking-[.22em] text-[#73786f]">Your OriLove account</p>
            <h1 class="mt-3 text-4xl font-medium tracking-[-.06em] text-[#171b1a] sm:text-5xl">Profile settings</h1>
            <p class="mt-4 max-w-2xl text-sm leading-7 text-[#626762]">
                Manage your account details, password, and profile preferences.
            </p>
        </header>

        <div class="grid items-start gap-6 lg:grid-cols-[minmax(230px,.7fr)_minmax(0,1.8fr)]">
            <aside class="rounded-2xl bg-[#171b1a] p-6 text-[#f5f2eb] sm:p-8">
                @if ($user->image)
                    <img src="{{ Illuminate\Support\Facades\Storage::disk('public')->url($user->image) }}" alt="{{ $user->name }}" class="h-12 w-12 rounded-full object-cover">
                @else
                    <span class="grid h-12 w-12 place-items-center rounded-full bg-[#d8ff76] text-[#171b1a]" aria-hidden="true">
                        <i class="fa-solid fa-user fa-icon"></i>
                    </span>
                @endif
                <p class="mt-6 text-[10px] font-semibold uppercase tracking-[.2em] text-[#d8ff76]">Account overview</p>
                <h2 class="mt-2 break-words text-xl font-medium">{{ $user->name }}</h2>
                <p class="mt-2 break-all text-sm text-[#c5cbc4]">{{ $user->email }}</p>
                <a class="mt-7 inline-flex items-center gap-2 text-xs font-semibold uppercase tracking-[.1em] text-white underline decoration-white/40 underline-offset-4 transition hover:decoration-white" href="{{ route('dashboard') }}">
                    Back to dashboard <span aria-hidden="true">→</span>
                </a>
            </aside>

            <div class="grid gap-6">
                <section id="profile-information" class="rounded-2xl border border-[#171b1a14] bg-[#f5f2eb] p-6 sm:p-8">
                    @include('profile.partials.update-profile-information-form')
                </section>

                <section id="update-password" class="rounded-2xl border border-[#171b1a14] bg-white p-6 sm:p-8">
                    @include('profile.partials.update-password-form')
                </section>

                <section id="delete-account" class="rounded-2xl border border-[#9a403230] bg-[#fffdfa] p-6 sm:p-8">
                    @include('profile.partials.delete-user-form')
                </section>
            </div>
        </div>
    </main>

    @vite('resources/js/app.js')
@endsection
