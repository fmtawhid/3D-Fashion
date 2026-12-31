@extends('layouts.admin-master')
@section('title', 'Product details')
@section('content')
  <div class="px-5 pb-10 pt-7 md:px-8 xl:px-10">
    @if (session('success'))<p role="status" class="mb-5 rounded-lg bg-green-50 px-4 py-3 text-sm text-green-800">{{ session('success') }}</p>@endif
    @if (session('error'))<p role="alert" class="mb-5 rounded-lg bg-red-50 px-4 py-3 text-sm text-red-800">{{ session('error') }}</p>@endif
    <div class="mb-7 flex flex-wrap items-end justify-between gap-4">
      <div><p class="text-sm text-[#85868d]">{{ $product->category?->title }}</p><h1 class="text-[27px] font-bold tracking-tight">{{ $product->name }}</h1><p class="mt-1 text-sm text-[#85868d]">SKU {{ $product->sku }} · {{ ucfirst($product->status) }}</p></div>
      @can('products.edit')<a href="{{ route('admin.products.edit', $product) }}" class="rounded-lg bg-[#25262b] px-4 py-2.5 text-sm font-semibold text-white">Edit product</a>@endcan
    </div>
    <section class="grid gap-5 xl:grid-cols-[1fr_320px]">
      <article class="rounded-xl border border-[#e8e8eb] bg-white p-5 shadow-soft">
        <h2 class="text-base font-semibold">Gallery and description</h2>
        <div class="mt-4 grid grid-cols-2 gap-3 sm:grid-cols-4">
          @foreach ($product->images as $image)
            <figure class="relative">
              <img class="aspect-square w-full rounded-lg object-cover" src="{{ Illuminate\Support\Facades\Storage::disk('public')->url($image->path) }}" alt="{{ $product->name }}">
              @if ($image->is_primary)<figcaption class="absolute bottom-2 left-2 rounded bg-black/75 px-2 py-1 text-xs text-white">Primary</figcaption>@endif
            </figure>
          @endforeach
        </div>
        <p class="mt-5 text-sm leading-7 text-stone-600">{{ $product->description }}</p>
      </article>
      <aside class="grid h-fit gap-4 rounded-xl border border-[#e8e8eb] bg-white p-5 shadow-soft">
        <div><p class="text-sm text-[#85868d]">Current price</p><p class="text-2xl font-bold">৳{{ number_format((float) $product->currentPrice(), 2) }}</p></div>
        <div><p class="text-sm text-[#85868d]">Total stock</p><p class="text-2xl font-bold">{{ $product->stock_quantity }}</p></div>
        @if ($product->is_featured)<span class="w-fit rounded-full bg-amber-50 px-3 py-1 text-xs font-semibold text-amber-800">Featured</span>@endif
        <h3 class="border-t border-[#f0f0f2] pt-4 text-sm font-semibold">Options</h3>
        @foreach ($product->attributeValues->groupBy('attribute_id') as $values)
          <p class="text-sm"><span class="font-semibold">{{ $values->first()->attribute->name }}:</span> {{ $values->pluck('value')->join(', ') }}</p>
        @endforeach
        @can('products.delete')
          <form method="POST" action="{{ route('admin.products.destroy', $product) }}" onsubmit="return confirm('Delete this product? Products with stock or sales history must be archived instead.')">
            @csrf @method('DELETE')
            <button class="mt-2 text-sm font-semibold text-red-700 underline" type="submit">Delete product</button>
          </form>
        @endcan
      </aside>
    </section>
  </div>
@endsection
