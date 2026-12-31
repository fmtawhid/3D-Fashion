@extends('layouts.admin-master')
@section('title', 'Products')
@section('content')
  <div class="px-5 pb-10 pt-7 md:px-8 xl:px-10">
    <div class="mb-7 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
      <div><h1 class="text-[27px] font-bold tracking-tight">Products</h1><p class="mt-1 text-[15px] text-[#85868d]">Catalog, pricing, and product availability.</p></div>
      @can('products.create')<a href="{{ route('admin.products.create') }}" class="rounded-lg bg-[#25262b] px-4 py-2.5 text-sm font-semibold text-white">Add product</a>@endcan
    </div>
    @if (session('success'))<p role="status" class="mb-5 rounded-lg bg-green-50 px-4 py-3 text-sm text-green-800">{{ session('success') }}</p>@endif
    @if (session('error'))<p role="alert" class="mb-5 rounded-lg bg-red-50 px-4 py-3 text-sm text-red-800">{{ session('error') }}</p>@endif
    <section class="overflow-hidden rounded-xl border border-[#e8e8eb] bg-white shadow-soft">
      <div class="flex flex-col gap-3 border-b border-[#f0f0f2] px-5 py-4 md:flex-row md:items-center md:justify-between md:px-6">
        <div>
          <h2 class="text-base font-semibold text-[#25262b]">All products</h2>
          <p class="mt-1 text-sm text-[#85868d]">{{ $products->total() }} {{ $products->total() === 1 ? 'product' : 'products' }}</p>
        </div>
        <form method="GET" action="{{ route('admin.products.index') }}" class="flex items-center gap-2">
          <label for="product-search" class="sr-only">Search products</label>
          <input id="product-search" name="search" value="{{ $search }}" type="search" placeholder="Search name, SKU, brand..." class="h-10 w-full rounded-lg border border-[#dedee2] px-3 text-sm outline-none ring-[#25262b] focus:border-[#25262b] focus:ring-1 md:w-64">
          <button type="submit" class="h-10 rounded-lg bg-[#25262b] px-4 text-sm font-semibold text-white">Search</button>
          @if ($search !== '')<a href="{{ route('admin.products.index') }}" class="text-sm font-semibold text-[#686970] underline-offset-4 hover:underline">Clear</a>@endif
        </form>
      </div>
      @if ($products->isEmpty())
        <p class="px-5 py-14 text-center text-sm text-[#85868d]">{{ $search !== '' ? 'No products match your search.' : 'No products yet. Add your first product to start building the catalog.' }}</p>
      @else
        <div class="overflow-x-auto">
          <table class="w-full min-w-[780px] text-left text-sm">
            <thead class="bg-[#fafafa] text-xs font-bold uppercase tracking-wider text-[#85868d]"><tr><th class="px-5 py-3">Product</th><th class="px-5 py-3">Category</th><th class="px-5 py-3">SKU</th><th class="px-5 py-3">Price</th><th class="px-5 py-3">Stock</th><th class="px-5 py-3">Status</th><th class="px-5 py-3 text-right">Actions</th></tr></thead>
            <tbody class="divide-y divide-[#f0f0f2]">
              @foreach ($products as $product)
                @php($image = $product->images->firstWhere('is_primary', true) ?? $product->images->first())
                <tr>
                  <td class="px-5 py-4">
                    <div class="flex items-center gap-3">
                      <img class="h-11 w-11 rounded-lg object-cover" src="{{ $image ? Illuminate\Support\Facades\Storage::disk('public')->url($image->path) : asset('assets/img/front.png') }}" alt="{{ $product->name }}">
                      <a class="font-semibold text-[#34353a] underline-offset-4 hover:underline" href="{{ route('admin.products.show', $product) }}">{{ $product->name }}</a>
                    </div>
                  </td>
                  <td class="px-5 py-4 text-[#686970]">{{ $product->category?->title ?? 'Uncategorized' }}</td>
                  <td class="px-5 py-4 text-[#686970]">{{ $product->sku }}</td>
                  <td class="px-5 py-4">৳{{ number_format((float) $product->currentPrice(), 2) }}</td>
                  <td class="px-5 py-4">{{ $product->stock_quantity }}</td>
                  <td class="px-5 py-4 capitalize">{{ $product->status }}</td>
                  <td class="px-5 py-4 text-right">@can('products.edit')<a class="font-semibold underline" href="{{ route('admin.products.edit', $product) }}">Edit</a>@endcan</td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
        <div class="border-t border-[#f0f0f2] px-5 py-4">{{ $products->links() }}</div>
      @endif
    </section>
  </div>
@endsection
