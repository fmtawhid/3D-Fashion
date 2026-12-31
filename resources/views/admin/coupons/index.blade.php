@extends('layouts.admin-master')
@section('title', 'Coupons')
@section('content')
  <div class="px-5 pb-10 pt-7 md:px-8 xl:px-10">
    <div class="mb-7 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
      <div>
        <h1 class="text-[27px] font-bold tracking-tight">Coupons</h1>
        <p class="mt-1 text-[15px] text-[#85868d]">Create percentage discounts for online checkout.</p>
      </div>
      @can('coupons.create')<a href="{{ route('admin.coupons.create') }}" class="rounded-lg bg-[#25262b] px-4 py-2.5 text-sm font-semibold text-white">Create coupon</a>@endcan
    </div>
    @if (session('success'))<p role="status" class="mb-5 rounded-lg bg-green-50 px-4 py-3 text-sm text-green-800">{{ session('success') }}</p>@endif
    @if (session('error'))<p role="alert" class="mb-5 rounded-lg bg-red-50 px-4 py-3 text-sm text-red-800">{{ session('error') }}</p>@endif
    <section class="overflow-hidden rounded-xl border border-[#e8e8eb] bg-white shadow-soft">
      <div class="flex flex-col gap-3 border-b border-[#f0f0f2] px-5 py-4 md:flex-row md:items-center md:justify-between">
        <div>
          <h2 class="text-base font-semibold text-[#25262b]">All coupons</h2>
          <p class="mt-1 text-sm text-[#85868d]">{{ $coupons->total() }} {{ $coupons->total() === 1 ? 'coupon' : 'coupons' }}</p>
        </div>
        <form method="GET" action="{{ route('admin.coupons.index') }}" class="flex items-center gap-2">
          <label for="coupon-search" class="sr-only">Search coupon codes</label>
          <input id="coupon-search" name="search" value="{{ $search }}" type="search" placeholder="Search coupon code..." class="h-10 w-full rounded-lg border border-[#dedee2] px-3 text-sm outline-none ring-[#25262b] focus:border-[#25262b] focus:ring-1 md:w-64">
          <button type="submit" class="h-10 rounded-lg bg-[#25262b] px-4 text-sm font-semibold text-white">Search</button>
          @if ($search !== '')<a href="{{ route('admin.coupons.index') }}" class="text-sm font-semibold text-[#686970] underline-offset-4 hover:underline">Clear</a>@endif
        </form>
      </div>
      @if ($coupons->isEmpty())
        <p class="px-5 py-14 text-center text-sm text-[#85868d]">{{ $search !== '' ? 'No coupons match your search.' : 'No coupons yet. Create one to offer a checkout discount.' }}</p>
      @else
        <div class="overflow-x-auto">
          <table class="w-full min-w-[700px] text-left text-sm">
            <thead class="bg-[#fafafa] text-xs font-bold uppercase tracking-wider text-[#85868d]">
              <tr><th class="px-5 py-3">Code</th><th class="px-5 py-3">Discount</th><th class="px-5 py-3">Expires</th><th class="px-5 py-3">Status</th><th class="px-5 py-3 text-right">Actions</th></tr>
            </thead>
            <tbody class="divide-y divide-[#f0f0f2]">
              @foreach ($coupons as $coupon)
                @php($isExpired = $coupon->expires_at !== null && $coupon->expires_at->isBefore(today()))
                <tr>
                  <td class="px-5 py-4 font-semibold">{{ $coupon->code }}</td>
                  <td class="px-5 py-4">{{ number_format((float) $coupon->discount_percent, 2) }}%</td>
                  <td class="px-5 py-4 text-[#686970]">{{ $coupon->expires_at?->format('M j, Y') ?? 'Never' }}</td>
                  <td class="px-5 py-4"><span class="{{ $isExpired || ! $coupon->is_active ? 'text-[#85868d]' : 'text-green-700' }}">{{ $isExpired ? 'Expired' : ($coupon->is_active ? 'Active' : 'Inactive') }}</span></td>
                  <td class="px-5 py-4">
                    <div class="flex items-center justify-end gap-3">
                      @can('coupons.edit')<a class="font-semibold underline" href="{{ route('admin.coupons.edit', $coupon) }}">Edit</a>@endcan
                      @can('coupons.delete')
                        <form method="POST" action="{{ route('admin.coupons.destroy', $coupon) }}" onsubmit="return confirm('Delete this coupon?')">
                          @csrf
                          @method('DELETE')
                          <button type="submit" class="font-semibold text-red-600 underline">Delete</button>
                        </form>
                      @endcan
                    </div>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
        <div class="border-t border-[#f0f0f2] px-5 py-4">{{ $coupons->links() }}</div>
      @endif
    </section>
  </div>
@endsection
