@extends('layouts.admin-master')
@section('title', 'Purchases')
@section('content')
  <div class="px-5 pb-10 pt-7 md:px-8 xl:px-10">
    @if (session('success'))<p role="status" class="mb-5 rounded-lg bg-green-50 px-4 py-3 text-sm text-green-800">{{ session('success') }}</p>@endif
    @if (session('error'))<p role="alert" class="mb-5 rounded-lg bg-red-50 px-4 py-3 text-sm text-red-800">{{ session('error') }}</p>@endif
    <div class="mb-7 flex flex-wrap items-end justify-between gap-4"><div><h1 class="text-[27px] font-bold tracking-tight">Purchases</h1><p class="mt-1 text-[15px] text-[#85868d]">Receive supplier stock into a selected warehouse.</p></div>@can('purchases.create')<a href="{{ route('admin.purchases.create') }}" class="rounded-lg bg-[#25262b] px-4 py-2.5 text-sm font-semibold text-white">Record purchase</a>@endcan</div>
    <section class="overflow-hidden rounded-xl border border-[#e8e8eb] bg-white shadow-soft">
      @if ($purchases->isEmpty())<p class="px-5 py-14 text-center text-sm text-[#85868d]">No purchases recorded yet.</p>
      @else
        <div class="overflow-x-auto"><table class="w-full min-w-[720px] text-left text-sm"><thead class="bg-[#fafafa] text-xs font-bold uppercase text-[#85868d]"><tr><th class="px-5 py-3">Reference</th><th class="px-5 py-3">Supplier</th><th class="px-5 py-3">Warehouse</th><th class="px-5 py-3">Date</th><th class="px-5 py-3">Status</th><th class="px-5 py-3 text-right">Total</th></tr></thead><tbody class="divide-y divide-[#f0f0f2]">
          @foreach ($purchases as $purchase)
            <tr><td class="px-5 py-4"><a class="font-semibold underline" href="{{ route('admin.purchases.show', $purchase) }}">{{ $purchase->reference_number ?: 'Purchase #'.$purchase->id }}</a></td><td class="px-5 py-4">{{ $purchase->supplier->name }}</td><td class="px-5 py-4">{{ $purchase->warehouse->name }}</td><td class="px-5 py-4">{{ $purchase->purchased_at?->format('M j, Y') ?: '—' }}</td><td class="px-5 py-4 capitalize">{{ $purchase->status }}</td><td class="px-5 py-4 text-right font-semibold">৳{{ number_format((float) $purchase->total, 2) }}</td></tr>
          @endforeach
        </tbody></table></div>
        <div class="border-t border-[#f0f0f2] px-5 py-4">{{ $purchases->links() }}</div>
      @endif
    </section>
  </div>
@endsection
