@extends('layouts.admin-master')
@section('title', 'Supplier details')
@section('content')
  <div class="px-5 pb-10 pt-7 md:px-8 xl:px-10">
    @if (session('success'))<p role="status" class="mb-5 rounded-lg bg-green-50 px-4 py-3 text-sm text-green-800">{{ session('success') }}</p>@endif
    @if (session('error'))<p role="alert" class="mb-5 rounded-lg bg-red-50 px-4 py-3 text-sm text-red-800">{{ session('error') }}</p>@endif
    <div class="mb-7 flex flex-wrap items-end justify-between gap-4"><div><h1 class="text-[27px] font-bold tracking-tight">{{ $supplier->name }}</h1><p class="mt-1 text-sm text-[#85868d]">{{ $supplier->email }} {{ $supplier->phone ? '· '.$supplier->phone : '' }}</p></div>@can('suppliers.edit')<a href="{{ route('admin.suppliers.edit', $supplier) }}" class="rounded-lg bg-[#25262b] px-4 py-2.5 text-sm font-semibold text-white">Edit supplier</a>@endcan</div>
    <section class="overflow-hidden rounded-xl border border-[#e8e8eb] bg-white shadow-soft">
      <div class="border-b border-[#f0f0f2] px-5 py-4"><h2 class="font-semibold">Recent purchases</h2></div>
      @if ($supplier->purchases->isEmpty())<p class="px-5 py-10 text-center text-sm text-[#85868d]">This supplier has no purchases.</p>
      @else
        <div class="overflow-x-auto"><table class="w-full min-w-[560px] text-left text-sm"><thead class="bg-[#fafafa] text-xs uppercase text-[#85868d]"><tr><th class="px-5 py-3">Reference</th><th class="px-5 py-3">Date</th><th class="px-5 py-3">Warehouse</th><th class="px-5 py-3">Status</th><th class="px-5 py-3 text-right">Total</th></tr></thead><tbody class="divide-y divide-[#f0f0f2]">@foreach ($supplier->purchases as $purchase)<tr><td class="px-5 py-4">@can('purchases.view')<a class="font-semibold underline" href="{{ route('admin.purchases.show', $purchase) }}">{{ $purchase->reference_number ?: '#'.$purchase->id }}</a>@else{{ $purchase->reference_number ?: '#'.$purchase->id }}@endcan</td><td class="px-5 py-4">{{ $purchase->purchased_at?->format('M j, Y') ?: '—' }}</td><td class="px-5 py-4">{{ $purchase->warehouse->name }}</td><td class="px-5 py-4 capitalize">{{ $purchase->status }}</td><td class="px-5 py-4 text-right">৳{{ number_format((float) $purchase->total, 2) }}</td></tr>@endforeach</tbody></table></div>
      @endif
      @can('suppliers.delete')<form class="border-t border-[#f0f0f2] px-5 py-4" method="POST" action="{{ route('admin.suppliers.destroy', $supplier) }}" onsubmit="return confirm('Delete this supplier?')">@csrf @method('DELETE')<button class="text-sm font-semibold text-red-700 underline" type="submit">Delete supplier</button></form>@endcan
    </section>
  </div>
@endsection
