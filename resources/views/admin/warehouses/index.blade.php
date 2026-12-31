@extends('layouts.admin-master')
@section('title', 'Warehouses')
@section('content')
  <div class="px-5 pb-10 pt-7 md:px-8 xl:px-10">
    <div class="mb-7 flex flex-wrap items-end justify-between gap-4"><div><h1 class="text-[27px] font-bold tracking-tight">Warehouses</h1><p class="mt-1 text-[15px] text-[#85868d]">Manage store locations and stock rules.</p></div>@can('warehouses.create')<a href="{{ route('admin.warehouses.create') }}" class="rounded-lg bg-[#25262b] px-4 py-2.5 text-sm font-semibold text-white">Add warehouse</a>@endcan</div>
    @if (session('success'))<p role="status" class="mb-5 rounded-lg bg-green-50 px-4 py-3 text-sm text-green-800">{{ session('success') }}</p>@endif
    @if (session('error'))<p role="alert" class="mb-5 rounded-lg bg-red-50 px-4 py-3 text-sm text-red-800">{{ session('error') }}</p>@endif
    <section class="overflow-hidden rounded-xl border border-[#e8e8eb] bg-white shadow-soft">
      @if ($warehouses->isEmpty())<p class="px-5 py-14 text-center text-sm text-[#85868d]">No warehouses configured.</p>
      @else
        <div class="overflow-x-auto"><table class="w-full min-w-[640px] text-left text-sm"><thead class="bg-[#fafafa] text-xs font-bold uppercase text-[#85868d]"><tr><th class="px-5 py-3">Location</th><th class="px-5 py-3">Products</th><th class="px-5 py-3">Total stock</th><th class="px-5 py-3">Negative stock</th><th class="px-5 py-3 text-right">Actions</th></tr></thead><tbody class="divide-y divide-[#f0f0f2]">
          @foreach ($warehouses as $warehouse)
            <tr><td class="px-5 py-4"><a class="font-semibold underline" href="{{ route('admin.warehouses.show', $warehouse) }}">{{ $warehouse->name }}</a><span class="ml-2 text-xs text-[#85868d]">{{ $warehouse->code }}{{ $warehouse->is_default ? ' · Default' : '' }}</span></td><td class="px-5 py-4">{{ $warehouse->products_count }}</td><td class="px-5 py-4">{{ $warehouse->total_stock ?? 0 }}</td><td class="px-5 py-4">{{ $warehouse->allow_negative_stock ? 'Allowed' : 'Blocked' }}</td><td class="px-5 py-4 text-right">@can('warehouses.edit')<a class="font-semibold underline" href="{{ route('admin.warehouses.edit', $warehouse) }}">Edit</a>@endcan</td></tr>
          @endforeach
        </tbody></table></div>
        <div class="border-t border-[#f0f0f2] px-5 py-4">{{ $warehouses->links() }}</div>
      @endif
    </section>
  </div>
@endsection
