@extends('layouts.master')
@section('title', 'Articles — OriLove')
@section('body-class', '')
@section('content')
  <main class="shop-page">
    <header class="shop-page-heading px-5 py-8 sm:py-10">
      <p class="text-xs font-semibold uppercase tracking-[0.2em] text-blue-900">The OriLove journal</p>
      <h1 class="mt-2">Stories for everyday life</h1>
      <p class="mx-auto max-w-2xl text-sm leading-7 text-stone-600">Style notes, practical ideas and inspiration from a Bangladeshi point of view.</p>
      <nav aria-label="Breadcrumb">
        <a href="{{ route('home') }}">Home</a><span>/</span><span aria-current="page">Articles</span>
      </nav>
    </header>

    <section class="mx-auto w-[min(1240px,92%)] py-8 sm:py-12" aria-label="Articles">
      <div class="mb-7 flex flex-col gap-4 border-b border-stone-200 pb-5 sm:flex-row sm:items-center sm:justify-between">
        <div>
          <h2 class="text-xl font-semibold tracking-tight text-stone-900">From the journal</h2>
          <p class="mt-1 text-sm text-stone-500">Showing {{ $articles->firstItem() ?? 0 }}–{{ $articles->lastItem() ?? 0 }} of {{ $articles->total() }} {{ $articles->total() === 1 ? 'story' : 'stories' }}</p>
        </div>
        <form action="{{ route('articles.index') }}" method="GET" class="flex w-full gap-2 sm:w-auto">
          <label for="article-search" class="sr-only">Search articles</label>
          <div class="flex h-11 min-w-0 flex-1 items-center gap-2 rounded-lg border border-stone-300 bg-white px-3 focus-within:border-blue-700 focus-within:ring-2 focus-within:ring-blue-100 sm:w-72">
            <i class="fa-solid fa-magnifying-glass fa-icon text-sm text-stone-400" aria-hidden="true"></i>
            <input id="article-search" type="search" name="q" value="{{ $search }}" placeholder="Search stories..." class="w-full min-w-0 bg-transparent text-sm outline-none">
          </div>
          <button type="submit" class="h-11 rounded-lg bg-stone-900 px-5 text-sm font-semibold text-white transition hover:bg-blue-900">Search</button>
          @if ($search !== '')
            <a href="{{ route('articles.index') }}" class="inline-flex h-11 items-center rounded-lg border border-stone-300 px-4 text-sm font-semibold text-stone-600 transition hover:bg-stone-50">Clear</a>
          @endif
        </form>
      </div>

      @if ($articles->isEmpty())
        <div class="rounded-2xl border border-dashed border-stone-300 bg-stone-50 px-6 py-16 text-center">
          <span class="mx-auto grid h-14 w-14 place-items-center rounded-full bg-white text-xl text-blue-900 shadow-sm"><i class="fa-solid fa-book-open fa-icon" aria-hidden="true"></i></span>
          <h2 class="mt-5 text-xl font-semibold text-stone-900">{{ $search !== '' ? 'No stories found' : 'Stories are on the way' }}</h2>
          <p class="mt-2 text-sm text-stone-600">{{ $search !== '' ? 'Try another search term.' : 'Check back soon for new notes from OriLove.' }}</p>
          @if ($search !== '')
            <a href="{{ route('articles.index') }}" class="mt-5 inline-flex rounded-full bg-stone-900 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-900">Browse all articles</a>
          @endif
        </div>
      @else
        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3 lg:gap-7">
          @foreach ($articles as $article)
            <x-article-card :article="$article" />
          @endforeach
        </div>
        <div class="mt-9">{{ $articles->links() }}</div>
      @endif
    </section>
  </main>
@endsection
