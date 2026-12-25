@extends('layouts.master')

@section('title', 'My Dashboard — OriLove')
@section('body-class', '')

@section('content')
    <main class="mx-auto w-full max-w-7xl px-5 py-10 md:px-8 lg:py-14">
        <section class="relative isolate overflow-hidden rounded-3xl bg-[#171b1a] px-6 py-9 text-[#f5f2eb] shadow-[0_24px_70px_rgba(23,27,26,.14)] sm:px-10 sm:py-12 lg:px-14">
            <div class="pointer-events-none absolute -right-16 -top-24 -z-10 h-72 w-72 rounded-full border border-white/10 sm:-right-8 sm:-top-32 sm:h-96 sm:w-96"></div>
            <div class="pointer-events-none absolute -right-4 bottom-[-8rem] -z-10 h-56 w-56 rounded-full border border-white/10 sm:right-24"></div>

            <p class="text-[10px] font-semibold uppercase tracking-[.24em] text-[#d8ff76]">Your OriLove account</p>
            <h1 class="mt-5 max-w-3xl break-words text-4xl font-medium leading-[1.05] tracking-[-.06em] sm:text-5xl lg:text-6xl">
                Welcome back, {{ auth()->user()->name }}.
            </h1>
            <p class="mt-5 max-w-xl text-sm leading-7 text-[#c5cbc4] sm:text-base">
                Your space for saved layers, account details, and everything that keeps you moving.
            </p>

            <div class="mt-8 flex flex-wrap gap-3">
                <a class="inline-flex min-h-12 items-center justify-center gap-2 rounded-full bg-[#d8ff76] px-6 text-xs font-semibold uppercase tracking-[.12em] text-[#171b1a] transition hover:bg-[#c7f05e] focus:outline-none focus:ring-2 focus:ring-[#d8ff76] focus:ring-offset-2 focus:ring-offset-[#171b1a]" href="{{ route('shop') }}">
                    Explore the collection <span aria-hidden="true">→</span>
                </a>
                <a class="inline-flex min-h-12 items-center justify-center rounded-full border border-white/25 px-6 text-xs font-semibold uppercase tracking-[.12em] text-white transition hover:border-white/60 hover:bg-white/5 focus:outline-none focus:ring-2 focus:ring-white/70" href="{{ route('profile.edit') }}">
                    Edit profile
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="inline-flex min-h-12 items-center justify-center rounded-full border border-[#e7a69d]/50 px-6 text-xs font-semibold uppercase tracking-[.12em] text-[#f5b5aa] transition hover:border-[#9a4032] hover:bg-[#9a4032] hover:text-white focus:outline-none focus:ring-2 focus:ring-[#e7a69d]/60" type="submit">
                        Log out
                    </button>
                </form>
            </div>
        </section>

        <div class="mt-8 grid gap-5 lg:grid-cols-[.9fr_1.1fr]">
            <section class="rounded-2xl border border-[#171b1a12] bg-[#f5f2eb] p-6 sm:p-8" aria-labelledby="account-details-heading">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <p class="text-[10px] font-semibold uppercase tracking-[.2em] text-[#73786f]">Your account</p>
                        <h2 id="account-details-heading" class="mt-2 text-2xl font-medium tracking-tight text-[#171b1a]">Account details</h2>
                    </div>
                    <span class="grid h-11 w-11 shrink-0 place-items-center rounded-full bg-[#d8ff76] text-[#171b1a]" aria-hidden="true">
                        <i class="fa-solid fa-user fa-icon text-sm" aria-hidden="true"></i>
                    </span>
                </div>

                <dl class="mt-7 grid gap-5">
                    <div class="border-b border-[#171b1a16] pb-4">
                        <dt class="text-[10px] font-semibold uppercase tracking-[.16em] text-[#73786f]">Name</dt>
                        <dd class="mt-2 break-words text-sm font-medium text-[#171b1a]">{{ auth()->user()->name }}</dd>
                    </div>
                    <div>
                        <dt class="text-[10px] font-semibold uppercase tracking-[.16em] text-[#73786f]">Email address</dt>
                        <dd class="mt-2 break-all text-sm font-medium text-[#171b1a]">{{ auth()->user()->email }}</dd>
                    </div>
                </dl>

                <a class="mt-7 inline-flex items-center gap-2 text-xs font-semibold uppercase tracking-[.12em] text-[#171b1a] underline decoration-[#9ca18f] underline-offset-4 transition hover:decoration-[#171b1a]" href="{{ route('profile.edit') }}">
                    Manage your profile <span aria-hidden="true">→</span>
                </a>
            </section>

            <section class="rounded-2xl border border-[#171b1a12] bg-white p-6 sm:p-8" aria-labelledby="shortcuts-heading">
                <p class="text-[10px] font-semibold uppercase tracking-[.2em] text-[#73786f]">Make yourself at home</p>
                <h2 id="shortcuts-heading" class="mt-2 text-2xl font-medium tracking-tight text-[#171b1a]">Your shortcuts</h2>

                <div class="mt-6 grid gap-3 sm:grid-cols-2">
                    <a class="group flex min-h-28 items-center gap-4 rounded-xl border border-[#171b1a14] p-4 transition hover:border-[#171b1a45] hover:bg-[#f5f2eb] focus:outline-none focus:ring-2 focus:ring-[#171b1a]/30" href="{{ route('wishlist') }}">
                        <span class="grid h-11 w-11 shrink-0 place-items-center rounded-full bg-[#e9e5dc] text-[#171b1a]" aria-hidden="true">
                            <i class="fa-solid fa-heart fa-icon text-sm" aria-hidden="true"></i>
                        </span>
                        <span>
                            <span class="block text-sm font-semibold text-[#171b1a]">Saved layers</span>
                            <span class="mt-1 block text-xs leading-5 text-[#73786f]">Visit your wishlist</span>
                        </span>
                        <span class="ml-auto text-lg text-[#73786f] transition group-hover:translate-x-1" aria-hidden="true">→</span>
                    </a>

                    <a class="group flex min-h-28 items-center gap-4 rounded-xl border border-[#171b1a14] p-4 transition hover:border-[#171b1a45] hover:bg-[#f5f2eb] focus:outline-none focus:ring-2 focus:ring-[#171b1a]/30" href="{{ route('cart') }}">
                        <span class="grid h-11 w-11 shrink-0 place-items-center rounded-full bg-[#e9e5dc] text-[#171b1a]" aria-hidden="true">
                            <i class="fa-solid fa-bag-shopping fa-icon text-sm" aria-hidden="true"></i>
                        </span>
                        <span>
                            <span class="block text-sm font-semibold text-[#171b1a]">Your bag</span>
                            <span class="mt-1 block text-xs leading-5 text-[#73786f]">Review your selections</span>
                        </span>
                        <span class="ml-auto text-lg text-[#73786f] transition group-hover:translate-x-1" aria-hidden="true">→</span>
                    </a>
                </div>
            </section>
        </div>

        <section class="mt-8 rounded-2xl border border-[#171b1a12] bg-white p-6 sm:p-8" aria-labelledby="loyalty-wallet-heading">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div>
                    <p class="text-[10px] font-semibold uppercase tracking-[.2em] text-[#73786f]">Loyalty rewards</p>
                    <h2 id="loyalty-wallet-heading" class="mt-2 text-2xl font-medium tracking-tight text-[#171b1a]">Your coin wallet</h2>
                    <p class="mt-2 text-sm text-[#73786f]">Earn coins when an order is delivered. Use them toward shipping at checkout.</p>
                </div>
                <p class="rounded-full bg-[#eff8d7] px-5 py-3 text-sm font-semibold text-[#354321]">
                    Balance: {{ number_format($coinBalance) }} coins
                </p>
            </div>

            <div class="mt-6 divide-y divide-[#171b1a12]">
                @forelse ($coinTransactions as $transaction)
                    <article class="flex flex-wrap items-center justify-between gap-3 py-4">
                        <div>
                            <p class="text-sm font-medium text-[#171b1a]">{{ $transaction->description }}</p>
                            <p class="mt-1 text-xs text-[#73786f]">
                                {{ $transaction->created_at->format('M j, Y') }}
                                @if ($transaction->order)
                                    · <a class="underline" href="{{ route('orders.track', ['order_number' => $transaction->order->order_number]) }}">Order {{ $transaction->order->order_number }}</a>
                                @endif
                            </p>
                        </div>
                        <strong class="text-sm {{ $transaction->coins_delta < 0 ? 'text-red-700' : 'text-emerald-800' }}">
                            {{ $transaction->coins_delta > 0 ? '+' : '' }}{{ number_format($transaction->coins_delta) }} coins
                        </strong>
                    </article>
                @empty
                    <p class="py-5 text-sm text-[#73786f]">Your coin activity will appear here after your first eligible delivered order.</p>
                @endforelse
            </div>

            @if ($coinTransactions->hasPages())
                <div class="mt-4 border-t border-[#171b1a12] pt-4">{{ $coinTransactions->links() }}</div>
            @endif
        </section>

        <section class="mt-8 flex flex-col gap-5 rounded-2xl border border-[#171b1a12] bg-[#d9e1df] p-6 sm:flex-row sm:items-center sm:justify-between sm:p-8" aria-labelledby="discover-heading">
            <div class="max-w-2xl">
                <p class="text-[10px] font-semibold uppercase tracking-[.2em] text-[#515c55]">Made for the everyday out there</p>
                <h2 id="discover-heading" class="mt-2 text-2xl font-medium tracking-tight text-[#171b1a]">Find your next favorite layer.</h2>
                <p class="mt-2 text-sm leading-6 text-[#515c55]">Thoughtful warmth, considered details, and easy pieces made to go further.</p>
            </div>
            <a class="inline-flex min-h-12 shrink-0 items-center justify-center gap-2 rounded-full bg-[#171b1a] px-6 text-xs font-semibold uppercase tracking-[.12em] text-white transition hover:bg-[#303733] focus:outline-none focus:ring-2 focus:ring-[#171b1a] focus:ring-offset-2 focus:ring-offset-[#d9e1df]" href="{{ route('shop') }}">
                Shop all layers <span aria-hidden="true">↗</span>
            </a>
        </section>
    </main>
@endsection
