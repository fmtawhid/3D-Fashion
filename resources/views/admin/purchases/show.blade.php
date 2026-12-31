@extends('layouts.admin-master')
@section('title', 'Purchase details')
@section('content')
  <div class="px-5 pb-10 pt-7 md:px-8 xl:px-10">
    @if (session('success'))<p role="status" class="mb-5 rounded-lg bg-green-50 px-4 py-3 text-sm text-green-800">{{ session('success') }}</p>@endif
    @if (session('error'))<p role="alert" class="mb-5 rounded-lg bg-red-50 px-4 py-3 text-sm text-red-800">{{ session('error') }}</p>@endif
    @if ($errors->any())<div role="alert" class="mb-5 rounded-lg bg-red-50 px-4 py-3 text-sm text-red-800">@foreach ($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>@endif
    <div class="mb-7 flex flex-wrap items-end justify-between gap-4"><div><p class="text-sm uppercase text-[#85868d]">Purchase · {{ $purchase->status }}</p><h1 class="text-[27px] font-bold tracking-tight">{{ $purchase->reference_number ?: 'Purchase #'.$purchase->id }}</h1></div><a href="{{ route('admin.purchases.index') }}" class="rounded-lg border border-[#dedee2] bg-white px-4 py-2.5 text-sm font-semibold">All purchases</a></div>
    <div class="grid items-start gap-5 xl:grid-cols-[1fr_340px]">
      <section class="overflow-hidden rounded-xl border border-[#e8e8eb] bg-white shadow-soft">
        <div class="border-b border-[#f0f0f2] px-5 py-4"><h2 class="font-semibold">Products</h2><p class="mt-1 text-sm text-[#85868d]">{{ $purchase->supplier->name }} · {{ $purchase->warehouse->name }}</p></div>
        <div class="overflow-x-auto"><table class="w-full min-w-[600px] text-left text-sm"><thead class="bg-[#fafafa] text-xs uppercase text-[#85868d]"><tr><th class="px-5 py-3">Product</th><th class="px-5 py-3">Qty</th><th class="px-5 py-3">Unit cost</th><th class="px-5 py-3">Discount</th><th class="px-5 py-3 text-right">Line total</th></tr></thead><tbody class="divide-y divide-[#f0f0f2]">@foreach ($purchase->items as $item)<tr><td class="px-5 py-4"><span class="font-semibold">{{ $item->product->name }}</span><span class="block text-xs text-[#85868d]">{{ $item->product->sku }}</span></td><td class="px-5 py-4">{{ $item->quantity }}</td><td class="px-5 py-4">৳{{ number_format((float) $item->unit_cost, 2) }}</td><td class="px-5 py-4">৳{{ number_format((float) $item->discount, 2) }}</td><td class="px-5 py-4 text-right">৳{{ number_format((float) $item->line_total, 2) }}</td></tr>@endforeach</tbody></table></div>
        <dl class="ml-auto grid max-w-sm gap-2 border-t border-[#f0f0f2] p-5 text-sm"><div class="flex justify-between"><dt>Subtotal</dt><dd>৳{{ number_format((float) $purchase->subtotal, 2) }}</dd></div><div class="flex justify-between"><dt>Purchase discount</dt><dd>-৳{{ number_format((float) $purchase->discount, 2) }}</dd></div><div class="flex justify-between border-t border-[#f0f0f2] pt-3 text-base font-bold"><dt>Total</dt><dd>৳{{ number_format((float) $purchase->total, 2) }}</dd></div></dl>
      </section>
      <aside class="grid gap-5">
        <article class="rounded-xl border border-[#e8e8eb] bg-white p-5 shadow-soft"><h2 class="font-semibold">Purchase status</h2><p class="mt-2 capitalize">{{ $purchase->status }} · {{ $purchase->purchased_at?->format('M j, Y') ?: 'Date not set' }}</p>
          @if ($purchase->status === 'draft')
            <div class="mt-5 grid gap-3">
              @can('purchases.edit')<form method="POST" action="{{ route('admin.purchases.confirm', $purchase) }}" onsubmit="return confirm('Confirm this purchase and add its quantities to stock?')">@csrf<button class="w-full rounded-lg bg-[#25262b] px-4 py-2.5 text-sm font-semibold text-white" type="submit">Confirm &amp; receive stock</button></form><a class="rounded-lg border border-[#dedee2] px-4 py-2.5 text-center text-sm font-semibold" href="{{ route('admin.purchases.edit', $purchase) }}">Edit draft</a>@endcan
              @can('purchases.delete')<form method="POST" action="{{ route('admin.purchases.destroy', $purchase) }}" onsubmit="return confirm('Delete this draft purchase?')">@csrf @method('DELETE')<button class="w-full rounded-lg px-4 py-2.5 text-sm font-semibold text-red-700" type="submit">Delete draft</button></form>@endcan
            </div>
          @endif
          <p class="mt-4 text-xs leading-5 text-[#85868d]">Created by {{ $purchase->creator?->name ?? 'Unknown' }} · {{ $purchase->created_at->format('M j, Y H:i') }}</p>
        </article>
        @if ($purchase->notes)<article class="rounded-xl border border-[#e8e8eb] bg-white p-5 shadow-soft"><h2 class="font-semibold">Notes</h2><p class="mt-3 whitespace-pre-line text-sm text-[#686970]">{{ $purchase->notes }}</p></article>@endif
      </aside>
    </div>
  </div>
@endsection
