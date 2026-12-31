@extends('layouts.admin-master')
@section('title', 'Media library')
@section('content')
  <div class="px-5 pb-10 pt-7 md:px-8 xl:px-10">
    <div class="mb-7">
      <h1 class="text-[27px] font-bold tracking-tight text-[#25262b]">Media library</h1>
      <p class="mt-1 text-[15px] text-[#85868d]">Upload images once, then select them for products, categories, customers, and store settings.</p>
    </div>

    @if (session('success'))
      <p role="status" class="mb-5 rounded-lg bg-green-50 px-4 py-3 text-sm text-green-800">{{ session('success') }}</p>
    @endif
    @if ($errors->any())
      <div role="alert" class="mb-5 rounded-lg bg-red-50 px-4 py-3 text-sm text-red-800">
        @foreach ($errors->all() as $error)<p>{{ $error }}</p>@endforeach
      </div>
    @endif

    @can('media.create')
      <form class="mb-7 rounded-xl border border-[#e8e8eb] bg-white p-5 shadow-soft md:p-7" method="POST" action="{{ route('admin.media.store') }}" enctype="multipart/form-data">
        @csrf
        <label class="grid gap-2 text-sm font-semibold">Upload images
          <input class="block w-full rounded-lg border border-[#dedee2] bg-white text-sm text-[#55565d] file:mr-4 file:border-0 file:border-r file:border-[#dedee2] file:bg-[#f7f7f8] file:px-4 file:py-3 file:text-sm file:font-semibold file:text-[#34353a]" type="file" name="images[]" accept="image/jpeg,image/png,image/webp,image/gif,image/x-icon" multiple required>
        </label>
        <p class="mt-2 text-xs text-[#85868d]">JPG, PNG, WebP, GIF, or ICO; up to 20 files, 5 MB each. Identical images are stored once.</p>
        <button class="mt-4 rounded-lg bg-[#25262b] px-5 py-2.5 text-sm font-semibold text-white" type="submit">Upload to library</button>
      </form>
    @endcan

    <section class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3 2xl:grid-cols-5">
      @forelse ($images as $image)
        <article class="overflow-hidden rounded-xl border border-[#e8e8eb] bg-white shadow-soft">
          <img class="aspect-square w-full bg-[#f7f7f8] object-contain p-3" src="{{ $image['url'] }}" alt="{{ $image['name'] }}" loading="lazy">
          <div class="p-4">
            <p class="truncate text-sm font-semibold" title="{{ $image['name'] }}">{{ $image['name'] }}</p>
            <p class="mt-1 truncate text-xs text-[#85868d]" title="{{ $image['path'] }}">{{ $image['path'] }}</p>
            <div class="mt-3 flex items-center justify-between gap-3">
              <span class="text-xs {{ $image['in_use'] ? 'text-amber-700' : 'text-emerald-700' }}">
                {{ $image['in_use'] ? 'In use' : 'Available' }}
              </span>
              @if ($image['managed'] && ! $image['in_use'] && auth()->user()->can('media.delete'))
                <form method="POST" action="{{ route('admin.media.destroy') }}" onsubmit="return confirm('Delete this image from the Media library?')">
                  @csrf
                  @method('DELETE')
                  <input type="hidden" name="path" value="{{ $image['path'] }}">
                  <button class="text-xs font-semibold text-red-700 underline" type="submit">Delete</button>
                </form>
              @elseif ($image['managed'])
                <span class="text-xs text-[#85868d]">Remove references first</span>
              @else
                <span class="text-xs text-[#85868d]">Existing image</span>
              @endif
            </div>
          </div>
        </article>
      @empty
        <p class="rounded-xl border border-dashed border-[#dedee2] bg-white px-5 py-12 text-center text-sm text-[#85868d] sm:col-span-2 lg:col-span-3 2xl:col-span-5">No images are in the library yet. Upload the first one above.</p>
      @endforelse
    </section>
  </div>
@endsection
