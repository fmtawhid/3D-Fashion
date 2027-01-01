@extends('layouts.master')
@section('title', $article->title.' — OriLove')
@section('body-class', '')
@section('content')
  <main class="shop-page">
    <header class="shop-page-heading px-5 py-7 sm:py-9">
      <p class="text-xs font-semibold uppercase tracking-[0.2em] text-blue-900">The OriLove journal</p>
      <h1 class="mx-auto mt-2 max-w-4xl text-balance">{{ $article->title }}</h1>
      <nav aria-label="Breadcrumb">
        <a href="{{ route('home') }}">Home</a><span>/</span><a href="{{ route('articles.index') }}">Articles</a><span>/</span><span aria-current="page">{{ $article->title }}</span>
      </nav>
    </header>

    <article class="mx-auto max-w-4xl px-5 py-9 sm:px-8 sm:py-14">
      <div class="mb-6 flex flex-wrap items-center justify-center gap-x-5 gap-y-2 text-xs font-medium text-stone-500 sm:justify-start">
        <span class="inline-flex items-center gap-2 rounded-full bg-blue-50 px-3 py-1.5 font-semibold uppercase tracking-wider text-blue-950">OriLove Journal</span>
        <span><i class="fa-regular fa-calendar fa-icon mr-1.5" aria-hidden="true"></i>{{ $article->created_at->format('F j, Y') }}</span>
      </div>

      <div class="mb-8 overflow-hidden rounded-3xl bg-stone-100">
        @if ($article->image)
          <img src="{{ Illuminate\Support\Facades\Storage::disk('public')->url($article->image) }}" alt="{{ $article->title }}" class="aspect-[16/8] w-full object-cover">
        @else
          <div class="grid aspect-[16/8] min-h-56 place-items-center bg-gradient-to-br from-[#dbeafe] via-[#f8f6f1] to-[#e5eee7]">
            <div class="text-center">
              <span class="mx-auto grid h-16 w-16 place-items-center rounded-full bg-white/80 text-2xl text-blue-900 shadow-sm"><i class="fa-solid fa-feather-pointed fa-icon" aria-hidden="true"></i></span>
              <p class="mt-4 text-xs font-semibold uppercase tracking-[0.22em] text-stone-600">OriLove Journal</p>
            </div>
          </div>
        @endif
      </div>

      <div class="mx-auto max-w-3xl">
        <p class="whitespace-pre-line text-base leading-8 text-stone-700 sm:text-lg sm:leading-9">{{ $article->description }}</p>
        <div class="mt-10 flex flex-col gap-4 border-t border-stone-200 pt-6 sm:flex-row sm:items-center sm:justify-between">
          <a href="{{ route('articles.index') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-stone-700 transition hover:text-blue-900">
            <i class="fa-solid fa-arrow-left fa-icon" aria-hidden="true"></i> Back to all articles
          </a>
          <a href="{{ route('shop') }}" class="inline-flex w-fit items-center gap-2 rounded-full bg-stone-900 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-900">
            Explore the collection <i class="fa-solid fa-arrow-right fa-icon" aria-hidden="true"></i>
          </a>
        </div>
      </div>
    </article>

    @if ($relatedArticles->isNotEmpty())
      <section class="bg-[#f7f5f2] px-5 py-12 sm:px-8 sm:py-16">
        <div class="mx-auto max-w-7xl">
          <div class="mb-7 flex items-end justify-between gap-4">
            <div>
              <p class="text-xs font-semibold uppercase tracking-[0.18em] text-blue-900">Keep exploring</p>
              <h2 class="mt-2 text-2xl font-semibold tracking-tight text-stone-900 sm:text-3xl">More from the journal</h2>
            </div>
            <a href="{{ route('articles.index') }}" class="hidden text-sm font-semibold text-blue-900 hover:text-blue-950 sm:inline-flex sm:items-center sm:gap-2">All articles <i class="fa-solid fa-arrow-right fa-icon" aria-hidden="true"></i></a>
          </div>
          <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3 lg:gap-7">
            @foreach ($relatedArticles as $relatedArticle)
              <x-article-card :article="$relatedArticle" />
            @endforeach
          </div>
        </div>
      </section>
    @endif
  </main>
@endsection
