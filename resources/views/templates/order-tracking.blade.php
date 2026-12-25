@extends('layouts.master')
@section('title', 'Track your order — OriLove')
@section('content')
  <main class="page-wrap">
    <section class="mx-auto max-w-4xl py-10 md:py-16">
      <div class="mx-auto max-w-2xl text-center">
        <p class="eyebrow">ORDER TRACKING</p>
        <h1 class="page-heading">Track your order.</h1>
        <p class="mt-4 text-sm leading-7 text-stone-600">Enter the order number from your confirmation to see its latest status.</p>
      </div>

      <form class="mx-auto mt-8 grid max-w-2xl gap-3 sm:grid-cols-[minmax(0,1fr)_auto]" method="GET" action="{{ route('orders.track') }}">
        <label class="grid gap-2 text-sm font-semibold">Order number
          <input
            class="w-full border border-black/20 bg-white px-4 py-3 text-sm font-normal uppercase tracking-wide"
            name="order_number"
            type="text"
            value="{{ $orderNumber }}"
            placeholder="OD1001"
            maxlength="64"
            autocomplete="off"
            autocapitalize="characters"
            required
          >
          @error('order_number')
            <span class="text-xs font-normal text-red-700">{{ $message }}</span>
          @enderror
        </label>
        <button class="self-end rounded-full bg-[#d8ff76] px-7 py-3.5 text-xs font-semibold tracking-widest transition hover:bg-[#c7f05e]" type="submit">
          TRACK ORDER
        </button>
      </form>

      @if ($searched && $order === null)
        <p class="mx-auto mt-6 max-w-2xl rounded-xl border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-800" role="alert">
          We could not find that order number. Check it and try again.
        </p>
      @elseif ($order !== null)
        <article class="mx-auto mt-8 max-w-4xl rounded-2xl border border-black/10 bg-white p-5 shadow-sm sm:p-8" aria-live="polite">
          <div class="flex flex-wrap items-start justify-between gap-4 border-b border-black/10 pb-5">
            <div>
              <p class="text-xs font-semibold uppercase tracking-widest text-stone-500">Order number</p>
              <h2 class="mt-1 break-all text-xl font-semibold tracking-wide">{{ $order->order_number }}</h2>
            </div>
            <p class="text-sm text-stone-600">Placed {{ $order->created_at->format('M j, Y') }}</p>
          </div>

          @if (in_array($order->status, ['cancelled', 'refunded'], true))
            <div class="mt-6 rounded-xl border border-red-200 bg-red-50 p-5">
              <p class="text-xs font-semibold uppercase tracking-widest text-red-700">Order {{ $statusLabel }}</p>
              <p class="mt-2 text-sm leading-6 text-red-800">{{ $order->status === 'refunded' ? 'This order has been refunded.' : 'This order is no longer being processed.' }} Please contact us if you need help.</p>
            </div>
          @else
            <div class="mt-6 flex flex-wrap items-center gap-2 text-sm">
              <span class="text-stone-600">Current status:</span>
              <span class="rounded-full bg-[#eff8d7] px-3 py-1 font-semibold text-[#354321]">{{ $statusLabel }}</span>
            </div>

            <div
              class="relative mt-8"
              role="progressbar"
              aria-label="Order progress"
              aria-valuemin="0"
              aria-valuemax="100"
              aria-valuenow="{{ $progressPercent }}"
            >
              <div class="absolute left-[10%] right-[10%] top-5 h-1 rounded-full bg-stone-200">
                <div class="order-tracking-progress h-full rounded-full bg-[#a5c957]" style="--tracking-progress-width: {{ $progressPercent }}%;"></div>
              </div>
              <ol class="relative grid grid-cols-5 gap-1">
                @foreach ($steps as $index => $step)
                  @php($isComplete = $progressIndex !== null && $index < $progressIndex)
                  @php($isCurrent = $progressIndex === $index)
                  @php($stepClass = $isComplete
                    ? 'border-[#a5c957] bg-[#d8ff76] text-[#25262b]'
                    : ($isCurrent
                      ? 'animate-pulse border-[#25262b] bg-[#25262b] text-white motion-reduce:animate-none'
                      : 'border-stone-300 bg-white text-stone-400'))
                  <li class="grid justify-items-center gap-2 text-center">
                    <span class="grid h-10 w-10 place-items-center rounded-full border-2 text-sm font-semibold {{ $stepClass }}" @if ($isCurrent) aria-current="step" @endif>
                      @if ($isComplete)
                        <i class="fa-solid fa-check" aria-hidden="true"></i>
                      @else
                        {{ $index + 1 }}
                      @endif
                    </span>
                    <span class="max-w-20 break-words text-[10px] leading-4 text-stone-600 sm:max-w-none sm:text-xs">{{ $step['label'] }}</span>
                  </li>
                @endforeach
              </ol>
            </div>
          @endif
        </article>
      @endif
    </section>
  </main>
  <style>
    @keyframes order-tracking-fill {
      from { width: 0; }
      to { width: var(--tracking-progress-width); }
    }

    .order-tracking-progress {
      width: var(--tracking-progress-width);
      animation: order-tracking-fill 900ms ease-out both;
    }

    @media (prefers-reduced-motion: reduce) {
      .order-tracking-progress { animation: none; }
    }
  </style>
@endsection
