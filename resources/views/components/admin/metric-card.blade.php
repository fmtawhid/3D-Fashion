@props([
    'label',
    'value',
    'icon',
    'tone' => 'emerald',
    'href' => null,
    'permission' => null,
    'detail' => null,
])

@php
  $tones = [
      'emerald' => ['border-emerald-100', 'from-white to-emerald-50', 'text-emerald-700', 'text-emerald-950', 'bg-emerald-100 text-emerald-700', 'bg-emerald-400'],
      'sky' => ['border-sky-100', 'from-white to-sky-50', 'text-sky-700', 'text-sky-950', 'bg-sky-100 text-sky-700', 'bg-sky-400'],
      'amber' => ['border-amber-100', 'from-white to-amber-50', 'text-amber-700', 'text-amber-950', 'bg-amber-100 text-amber-700', 'bg-amber-400'],
      'violet' => ['border-violet-100', 'from-white to-violet-50', 'text-violet-700', 'text-violet-950', 'bg-violet-100 text-violet-700', 'bg-violet-400'],
      'rose' => ['border-rose-100', 'from-white to-rose-50', 'text-rose-700', 'text-rose-950', 'bg-rose-100 text-rose-700', 'bg-rose-400'],
      'cyan' => ['border-cyan-100', 'from-white to-cyan-50', 'text-cyan-700', 'text-cyan-950', 'bg-cyan-100 text-cyan-700', 'bg-cyan-400'],
      'fuchsia' => ['border-fuchsia-100', 'from-white to-fuchsia-50', 'text-fuchsia-700', 'text-fuchsia-950', 'bg-fuchsia-100 text-fuchsia-700', 'bg-fuchsia-400'],
      'orange' => ['border-orange-100', 'from-white to-orange-50', 'text-orange-700', 'text-orange-950', 'bg-orange-100 text-orange-700', 'bg-orange-400'],
  ];
  $colors = $tones[$tone] ?? $tones['emerald'];
  $canNavigate = $href && (! $permission || auth()->user()->can($permission));
  $cardClasses = 'group relative block min-h-36 overflow-hidden rounded-2xl border '.$colors[0].' bg-gradient-to-br '.$colors[1].' p-5 shadow-soft transition duration-200';
  $cardClasses .= $canNavigate ? ' cursor-pointer hover:-translate-y-1 hover:shadow-float focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-slate-500' : '';
@endphp

@if ($canNavigate)
  <a href="{{ $href }}" class="{{ $cardClasses }}" aria-label="{{ $label }}: {{ $value }}. View details">
@else
  <article class="{{ $cardClasses }}">
@endif
  <div class="flex items-start justify-between gap-3">
    <div>
      <p class="text-sm font-medium {{ $colors[2] }}">{{ $label }}</p>
      <p class="mt-3 text-3xl font-bold tracking-tight {{ $colors[3] }}">{{ $value }}</p>
      @if ($detail)
        <p class="mt-2 text-xs font-medium text-slate-500">{{ $detail }}</p>
      @endif
      @if ($canNavigate)
        <span class="mt-3 inline-flex items-center gap-1 text-xs font-semibold text-slate-500 transition group-hover:text-slate-800">View details <i class="fa-solid fa-arrow-right text-[10px]" aria-hidden="true"></i></span>
      @endif
    </div>
    <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl text-lg {{ $colors[4] }}"><i class="fa-solid {{ $icon }}" aria-hidden="true"></i></span>
  </div>
  <div class="absolute inset-x-5 bottom-0 h-1 rounded-t-full {{ $colors[5] }}"></div>
@if ($canNavigate)
  </a>
@else
  </article>
@endif
