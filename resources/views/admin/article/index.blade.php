@extends('layouts.admin-master')

@section('title', 'Articles')

@section('content')
  <div class="px-5 pb-10 pt-7 md:px-8 xl:px-10">
    <div class="mb-7 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
      <div>
        <h1 class="text-[27px] font-bold tracking-tight text-[#25262b]">Articles</h1>
        <p class="mt-1 text-[15px] text-[#85868d]">Manage the articles shown in your store.</p>
      </div>
      @can('articles.create')
        <a href="{{ route('admin.articles.create') }}" class="inline-flex items-center justify-center gap-2 rounded-lg bg-[#25262b] px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-black">
          <i class="fa-solid fa-plus" aria-hidden="true"></i> Add article
        </a>
      @endcan
    </div>

    @if (session('success'))
      <div role="status" class="mb-5 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm font-medium text-green-800">{{ session('success') }}</div>
    @endif
    @if (session('error'))
      <div role="alert" class="mb-5 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-700">{{ session('error') }}</div>
    @endif

    <section class="overflow-hidden rounded-xl border border-[#e8e8eb] bg-white shadow-soft">
      <div class="flex flex-col gap-3 border-b border-[#f0f0f2] px-5 py-4 md:flex-row md:items-center md:justify-between md:px-6">
        <div>
          <h2 class="text-base font-semibold text-[#25262b]">All articles</h2>
          <p class="mt-1 text-sm text-[#85868d]">{{ $articles->total() }} {{ $articles->total() === 1 ? 'article' : 'articles' }}</p>
        </div>
        <form method="GET" action="{{ route('admin.articles.index') }}" class="flex items-center gap-2">
          <label for="article-search" class="sr-only">Search articles</label>
          <input id="article-search" name="search" value="{{ $search }}" type="search" placeholder="Search articles..." class="h-10 w-full rounded-lg border border-[#dedee2] px-3 text-sm outline-none focus:border-[#25262b] focus:ring-1 md:w-64">
          <button type="submit" class="h-10 rounded-lg bg-[#25262b] px-4 text-sm font-semibold text-white">Search</button>
          @if ($search !== '')<a href="{{ route('admin.articles.index') }}" class="text-sm font-semibold text-[#686970] underline-offset-4 hover:underline">Clear</a>@endif
        </form>
      </div>

      @if ($articles->isEmpty())
        <div class="px-5 py-14 text-center">
          <span class="mx-auto grid h-12 w-12 place-items-center rounded-full bg-[#f4f5f6] text-lg text-[#85868d]"><i class="fa-solid fa-newspaper" aria-hidden="true"></i></span>
          <h3 class="mt-4 text-base font-semibold text-[#34353a]">{{ $search !== '' ? 'No matching articles' : 'No articles yet' }}</h3>
          <p class="mt-1 text-sm text-[#85868d]">{{ $search !== '' ? 'Try another title, slug or description.' : 'Create your first article to get started.' }}</p>
          @if ($search === '' && auth()->user()->can('articles.create'))
            <a href="{{ route('admin.articles.create') }}" class="mt-5 inline-flex rounded-lg bg-[#25262b] px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-black">Add article</a>
          @endif
        </div>
      @else
        <div class="overflow-x-auto">
          <table class="w-full min-w-[850px] text-left text-sm">
            <thead class="bg-[#fafafa] text-xs font-bold uppercase tracking-wider text-[#85868d]">
              <tr>
                <th scope="col" class="px-5 py-3 md:px-6">Article</th>
                <th scope="col" class="px-5 py-3">Slug</th>
                <th scope="col" class="px-5 py-3">Description</th>
                <th scope="col" class="px-5 py-3">Updated</th>
                <th scope="col" class="px-5 py-3 text-right md:px-6">Actions</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-[#f0f0f2]">
              @foreach ($articles as $article)
                <tr class="transition hover:bg-[#fcfcfc]">
                  <td class="px-5 py-4 md:px-6">
                    <div class="flex items-center gap-3">
                      @if ($article->image)
                        <img src="{{ Illuminate\Support\Facades\Storage::disk('public')->url($article->image) }}" alt="" class="h-12 w-14 rounded-lg border border-[#e8e8eb] bg-[#f7f7f8] object-cover">
                      @else
                        <div class="grid h-12 w-14 place-items-center rounded-lg border border-[#e8e8eb] bg-[#f7f7f8] text-[#85868d]" aria-hidden="true"><i class="fa-regular fa-image"></i></div>
                      @endif
                      <span class="font-semibold text-[#34353a]">{{ $article->title }}</span>
                    </div>
                  </td>
                  <td class="px-5 py-4 text-[#686970]">{{ $article->slug }}</td>
                  <td class="max-w-sm px-5 py-4 text-[#85868d]">{{ Illuminate\Support\Str::limit($article->description, 100) }}</td>
                  <td class="whitespace-nowrap px-5 py-4 text-[#85868d]">{{ $article->updated_at->format('M j, Y') }}</td>
                  <td class="px-5 py-4 md:px-6">
                    <div class="flex items-center justify-end gap-3">
                      <a href="{{ route('admin.articles.show', $article) }}" class="font-semibold text-[#55565d] underline-offset-4 hover:text-black hover:underline">View</a>
                      @can('articles.edit')
                        <a href="{{ route('admin.articles.edit', $article) }}" class="font-semibold text-[#55565d] underline-offset-4 hover:text-black hover:underline">Edit</a>
                      @endcan
                      @can('articles.delete')
                        <form method="POST" action="{{ route('admin.articles.destroy', $article) }}" onsubmit="return confirm('Delete this article?')">
                          @csrf
                          @method('DELETE')
                          <button type="submit" class="font-semibold text-red-600 underline-offset-4 hover:text-red-800 hover:underline">Delete</button>
                        </form>
                      @endcan
                    </div>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
        <div class="border-t border-[#f0f0f2] px-5 py-4 md:px-6">{{ $articles->links() }}</div>
      @endif
    </section>
  </div>
@endsection
