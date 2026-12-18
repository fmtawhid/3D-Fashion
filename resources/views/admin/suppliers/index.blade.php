@extends('layouts.admin-master')
@section('title', 'Suppliers')
@section('content')
  <div class="px-5 pb-10 pt-7 md:px-8 xl:px-10">
    <div class="mb-7 flex flex-wrap items-end justify-between gap-4"><div><h1 class="text-[27px] font-bold tracking-tight">Suppliers</h1><p class="mt-1 text-[15px] text-[#85868d]">Manage supplier records and purchase history.</p></div><a href="{{ route('admin.suppliers.create') }}" class="rounded-lg bg-[#25262b] px-4 py-2.5 text-sm font-semibold text-white">Add supplier</a></div>
    @if (session('success'))<p role="status" class="mb-5 rounded-lg bg-green-50 px-4 py-3 text-sm text-green-800">{{ session('success') }}</p>@endif
    @if (session('error'))<p role="alert" class="mb-5 rounded-lg bg-red-50 px-4 py-3 text-sm text-red-800">{{ session('error') }}</p>@endif
    <section class="overflow-hidden rounded-xl border border-[#e8e8eb] bg-white shadow-soft">
      @if ($suppliers->isEmpty())<p class="px-5 py-14 text-center text-sm text-[#85868d]">No suppliers yet.</p>
      @else
        <div class="overflow-x-auto"><table class="w-full min-w-[640px] text-left text-sm">
          <thead class="bg-[#fafafa] text-xs font-bold uppercase tracking-wider text-[#85868d]"><tr><th class="px-5 py-3">Supplier</th><th class="px-5 py-3">Contact</th><th class="px-5 py-3">Purchases</th><th class="px-5 py-3">Status</th><th class="px-5 py-3 text-right">Actions</th></tr></thead>
          <tbody class="divide-y divide-[#f0f0f2]">@foreach ($suppliers as $supplier)
            <tr><td class="px-5 py-4"><a class="font-semibold underline" href="{{ route('admin.suppliers.show', $supplier) }}">{{ $supplier->name }}</a></td><td class="px-5 py-4 text-[#686970]">{{ $supplier->email ?: $supplier->phone ?: '—' }}</td><td class="px-5 py-4">{{ $supplier->purchases_count }}</td><td class="px-5 py-4">{{ $supplier->is_active ? 'Active' : 'Inactive' }}</td><td class="px-5 py-4 text-right"><a class="font-semibold underline" href="{{ route('admin.suppliers.edit', $supplier) }}">Edit</a></td></tr>
          @endforeach</tbody>
        </table></div>
        <div class="border-t border-[#f0f0f2] px-5 py-4">{{ $suppliers->links() }}</div>
      @endif
    </section>
  </div>
@endsection
