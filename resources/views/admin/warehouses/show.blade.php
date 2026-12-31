@extends('layouts.admin-master')
@section('title', 'Warehouse details')
@section('content')
  <div class="px-5 pb-10 pt-7 md:px-8 xl:px-10">
    @if (session('success'))<p role="status" class="mb-5 rounded-lg bg-green-50 px-4 py-3 text-sm text-green-800">{{ session('success') }}</p>@endif
    <div class="mb-7 flex flex-wrap items-end justify-between gap-4"><div><h1 class="text-[27px] font-bold tracking-tight">{{ $warehouse->name }}</h1><p class="mt-1 text-sm text-[#85868d]">{{ $warehouse->code }} · {{ $warehouse->is_default ? 'Default online warehouse' : 'Additional location' }}</p></div>@can('warehouses.edit')<a href="{{ route('admin.warehouses.edit', $warehouse) }}" class="rounded-lg bg-[#25262b] px-4 py-2.5 text-sm font-semibold text-white">Edit warehouse</a>@endcan</div>
    <section class="overflow-hidden rounded-xl border border-[#e8e8eb] bg-white shadow-soft">
      <div class="border-b border-[#f0f0f2] px-5 py-4"><h2 class="font-semibold">Product stock</h2></div>
      @if ($products->isEmpty())<p class="px-5 py-10 text-center text-sm text-[#85868d]">No stock has been recorded at this warehouse.</p>
      @else
        <div class="overflow-x-auto"><table class="w-full min-w-[600px] text-left text-sm"><thead class="bg-[#fafafa] text-xs uppercase text-[#85868d]"><tr><th class="px-5 py-3">Product</th><th class="px-5 py-3">SKU</th><th class="px-5 py-3">Quantity</th><th class="px-5 py-3">Reorder level</th></tr></thead><tbody class="divide-y divide-[#f0f0f2]">@foreach ($products as $product)<tr><td class="px-5 py-4">{{ $product->name }}</td><td class="px-5 py-4">{{ $product->sku }}</td><td class="px-5 py-4 font-semibold">{{ $product->pivot->quantity }}</td><td class="px-5 py-4">{{ $product->pivot->reorder_level }}</td></tr>@endforeach</tbody></table></div>
        <div class="border-t border-[#f0f0f2] px-5 py-4">{{ $products->links() }}</div>
      @endif
      @can('warehouses.delete')<form class="border-t border-[#f0f0f2] px-5 py-4" method="POST" action="{{ route('admin.warehouses.destroy', $warehouse) }}" onsubmit="return confirm('Delete this warehouse?')">@csrf @method('DELETE')<button class="text-sm font-semibold text-red-700 underline" type="submit">Delete warehouse</button></form>@endcan
    </section>
  </div>
@endsection
