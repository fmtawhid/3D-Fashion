@extends('layouts.admin-master')

@section('title', 'Categories')

@section('content')
  <div class="px-5 pb-10 pt-7 md:px-8 xl:px-10">
    <div class="mb-7 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
      <div>
        <h1 class="text-[27px] font-bold tracking-tight text-[#25262b]">Categories</h1>
        <p class="mt-1 text-[15px] text-[#85868d]">Manage the categories shown in your store.</p>
      </div>
      @can('categories.create')
        <a href="{{ route('admin.categories.create') }}" class="inline-flex items-center justify-center rounded-lg bg-[#25262b] px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-black">
          Add category
        </a>
      @endcan
    </div>

    @if (session('success'))
      <div role="status" class="mb-5 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm font-medium text-green-800">
        {{ session('success') }}
      </div>
    @endif

    <section class="overflow-hidden rounded-xl border border-[#e8e8eb] bg-white shadow-soft">
      <div class="flex flex-col gap-3 border-b border-[#f0f0f2] px-5 py-4 md:flex-row md:items-center md:justify-between md:px-6">
        <div>
          <h2 class="text-base font-semibold text-[#25262b]">All categories</h2>
          <p class="mt-1 text-sm text-[#85868d]">{{ $categories->total() }} {{ $categories->total() === 1 ? 'category' : 'categories' }}</p>
        </div>
        <form method="GET" action="{{ route('admin.categories.index') }}" class="flex items-center gap-2">
          <label for="category-search" class="sr-only">Search categories</label>
          <input id="category-search" name="search" value="{{ $search }}" type="search" placeholder="Search categories..." class="h-10 w-full rounded-lg border border-[#dedee2] px-3 text-sm outline-none ring-[#25262b] focus:border-[#25262b] focus:ring-1 md:w-64">
          <button type="submit" class="h-10 rounded-lg bg-[#25262b] px-4 text-sm font-semibold text-white">Search</button>
          @if ($search !== '')<a href="{{ route('admin.categories.index') }}" class="text-sm font-semibold text-[#686970] underline-offset-4 hover:underline">Clear</a>@endif
        </form>
      </div>

      @if ($categories->isEmpty())
        <div class="px-5 py-14 text-center">
          <h3 class="text-base font-semibold text-[#34353a]">{{ $search !== '' ? 'No matching categories' : 'No categories yet' }}</h3>
          <p class="mt-1 text-sm text-[#85868d]">{{ $search !== '' ? 'Try a different search term.' : 'Create your first category to organize products.' }}</p>
          @if ($search === '' && auth()->user()->can('categories.create'))<a href="{{ route('admin.categories.create') }}" class="mt-5 inline-flex rounded-lg bg-[#25262b] px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-black">Add category</a>@endif
        </div>
      @else
        <div class="overflow-x-auto">
          <table class="w-full min-w-[700px] text-left text-sm">
            <thead class="bg-[#fafafa] text-xs font-bold uppercase tracking-wider text-[#85868d]">
              <tr>
                <th scope="col" class="px-5 py-3 md:px-6">Category</th>
                <th scope="col" class="px-5 py-3">Slug</th>
                <th scope="col" class="px-5 py-3">Note</th>
                <th scope="col" class="px-5 py-3 text-right md:px-6">Actions</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-[#f0f0f2]">
              @foreach ($categories as $category)
                <tr class="transition hover:bg-[#fcfcfc]">
                  <td class="px-5 py-4 md:px-6">
                    <div class="flex items-center gap-3">
                      @if ($category->image)
                        <img src="{{ Illuminate\Support\Facades\Storage::disk('public')->url($category->image) }}" alt="" class="h-11 w-11 rounded-lg border border-[#e8e8eb] object-cover">
                      @else
                        <div class="grid h-11 w-11 place-items-center rounded-lg border border-[#e8e8eb] bg-[#f7f7f8] text-xs font-bold uppercase text-[#85868d]" aria-hidden="true">{{ Illuminate\Support\Str::substr($category->title, 0, 1) }}</div>
                      @endif
                      <span class="font-semibold text-[#34353a]">{{ $category->title }}</span>
                    </div>
                  </td>
                  <td class="px-5 py-4 text-[#686970]">{{ $category->slug }}</td>
                  <td class="max-w-xs px-5 py-4 text-[#85868d]">{{ $category->note ?: '—' }}</td>
                  <td class="px-5 py-4 md:px-6">
                    <div class="flex items-center justify-end gap-3">
                      <a href="{{ route('admin.categories.show', $category) }}" class="font-semibold text-[#55565d] underline-offset-4 hover:text-black hover:underline">View</a>
                      @can('categories.edit')
                        <a href="{{ route('admin.categories.edit', $category) }}" class="font-semibold text-[#55565d] underline-offset-4 hover:text-black hover:underline">Edit</a>
                      @endcan
                      @can('categories.delete')
                        <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" onsubmit="return confirm('Delete this category?')">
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

        <div class="border-t border-[#f0f0f2] px-5 py-4 md:px-6">
          {{ $categories->links() }}
        </div>
      @endif
    </section>
  </div>
@endsection