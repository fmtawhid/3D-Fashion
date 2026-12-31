@props(['article'])

<article class="group overflow-hidden rounded-2xl border border-stone-200 bg-white transition duration-300 hover:-translate-y-1 hover:shadow-xl hover:shadow-stone-900/10">
  <a href="{{ route('articles.show', ['article' => $article->slug]) }}" class="relative block aspect-[4/3] overflow-hidden bg-stone-100" aria-label="Read {{ $article->title }}">
    @if ($article->image)
      <img src="{{ Illuminate\Support\Facades\Storage::disk('public')->url($article->image) }}" alt="{{ $article->title }}" class="h-full w-full object-cover transition duration-500 group-hover:scale-105" loading="lazy">
    @else
      <div class="grid h-full place-items-center bg-gradient-to-br from-[#f5e9e8] via-[#f8f6f1] to-[#e5eee7]">
        <span class="grid h-16 w-16 place-items-center rounded-full bg-white/80 text-2xl text-rose-700 shadow-sm"><i class="fa-solid fa-feather-pointed fa-icon" aria-hidden="true"></i></span>
        <span class="absolute bottom-5 text-xs font-semibold uppercase tracking-[0.22em] text-stone-600">OriLove Journal</span>
      </div>
    @endif
    <span class="absolute left-4 top-4 rounded-full bg-white/90 px-3 py-1.5 text-[10px] font-semibold uppercase tracking-wider text-rose-800">Journal</span>
  </a>
  <div class="p-5 sm:p-6">
    <p class="text-xs font-medium text-stone-500"><i class="fa-regular fa-calendar fa-icon mr-1.5" aria-hidden="true"></i>{{ $article->created_at->format('M j, Y') }}</p>
    <h2 class="mt-3 text-xl font-semibold leading-snug tracking-tight text-stone-900">
      <a href="{{ route('articles.show', ['article' => $article->slug]) }}" class="transition hover:text-rose-700">{{ $article->title }}</a>
    </h2>
    <p class="mt-3 text-sm leading-7 text-stone-600">{{ Illuminate\Support\Str::limit($article->description, 130) }}</p>
    <a href="{{ route('articles.show', ['article' => $article->slug]) }}" class="mt-5 inline-flex items-center gap-2 text-sm font-semibold text-rose-700 transition group-hover:gap-3">
      Read article <i class="fa-solid fa-arrow-right fa-icon" aria-hidden="true"></i>
    </a>
  </div>
</article>
