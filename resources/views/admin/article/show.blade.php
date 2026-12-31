@extends('layouts.admin-master')

@section('title', 'Article Details')

@section('content')
  <div class="px-5 pb-10 pt-7 md:px-8 xl:px-10">
    <div class="mb-7 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
      <div>
        <h1 class="text-[27px] font-bold tracking-tight text-[#25262b]">Article details</h1>
        <p class="mt-1 text-[15px] text-[#85868d]">View the saved article information.</p>
      </div>
      <div class="flex flex-wrap gap-3">
        <a href="{{ route('admin.articles.index') }}" class="inline-flex items-center justify-center rounded-lg border border-[#dedee2] bg-white px-4 py-2.5 text-sm font-semibold text-[#55565d] transition hover:bg-gray-50">Back to articles</a>
        @can('articles.edit')
          <a href="{{ route('admin.articles.edit', $article) }}" class="inline-flex items-center justify-center rounded-lg bg-[#25262b] px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-black">Edit article</a>
        @endcan
      </div>
    </div>

    <section class="max-w-3xl rounded-xl border border-[#e8e8eb] bg-white p-5 shadow-soft md:p-7">
      @if ($article->image)
        <img src="{{ Illuminate\Support\Facades\Storage::disk('public')->url($article->image) }}" alt="{{ $article->title }}" class="mb-6 h-56 w-full rounded-lg bg-[#f7f7f8] object-contain sm:w-96">
      @endif

      <dl class="grid gap-5 sm:grid-cols-2">
        <div>
          <dt class="text-xs font-bold uppercase tracking-wider text-[#85868d]">Title</dt>
          <dd class="mt-1.5 font-semibold text-[#25262b]">{{ $article->title }}</dd>
        </div>
        <div>
          <dt class="text-xs font-bold uppercase tracking-wider text-[#85868d]">Slug</dt>
          <dd class="mt-1.5 break-all text-[#55565d]">{{ $article->slug }}</dd>
        </div>
        <div class="sm:col-span-2">
          <dt class="text-xs font-bold uppercase tracking-wider text-[#85868d]">Description</dt>
          <dd class="mt-1.5 whitespace-pre-line text-[#55565d]">{{ $article->description }}</dd>
        </div>
        <div>
          <dt class="text-xs font-bold uppercase tracking-wider text-[#85868d]">Created</dt>
          <dd class="mt-1.5 text-[#55565d]">{{ $article->created_at->format('M j, Y g:i A') }}</dd>
        </div>
        <div>
          <dt class="text-xs font-bold uppercase tracking-wider text-[#85868d]">Last updated</dt>
          <dd class="mt-1.5 text-[#55565d]">{{ $article->updated_at->format('M j, Y g:i A') }}</dd>
        </div>
      </dl>
    </section>
  </div>
@endsection
