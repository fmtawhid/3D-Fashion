@extends('layouts.admin-master')

@section('title', 'Customer Details')

@section('content')
  <div class="px-5 pb-10 pt-7 md:px-8 xl:px-10">
    <div class="mb-7 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
      <div>
        <h1 class="text-[27px] font-bold tracking-tight text-[#25262b]">Customer details</h1>
        <p class="mt-1 text-[15px] text-[#85868d]">View this customer's account information.</p>
      </div>
      <div class="flex flex-wrap gap-3">
        <a href="{{ route('admin.customers.index') }}" class="inline-flex items-center justify-center rounded-lg border border-[#dedee2] bg-white px-4 py-2.5 text-sm font-semibold text-[#55565d] transition hover:bg-gray-50">Back to customers</a>
        @can('customers.edit')<a href="{{ route('admin.customers.edit', $customer) }}" class="inline-flex items-center justify-center rounded-lg bg-[#25262b] px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-black">Edit customer</a>@endcan
      </div>
    </div>

    <section class="max-w-3xl rounded-xl border border-[#e8e8eb] bg-white p-5 shadow-soft md:p-7">
      @if ($customer->image)
        <img src="{{ Illuminate\Support\Facades\Storage::disk('public')->url($customer->image) }}" alt="{{ $customer->name }}" class="mb-6 h-24 w-24 rounded-full border border-[#e8e8eb] object-cover">
      @else
        <div class="mb-6 grid h-24 w-24 place-items-center rounded-full bg-[#f0f0f2] text-2xl font-semibold uppercase text-[#55565d]" aria-hidden="true">
          {{ Illuminate\Support\Str::substr($customer->name, 0, 1) }}
        </div>
      @endif

      <dl class="grid gap-5 sm:grid-cols-2">
        <div>
          <dt class="text-xs font-bold uppercase tracking-wider text-[#85868d]">Name</dt>
          <dd class="mt-1.5 font-semibold text-[#25262b]">{{ $customer->name }}</dd>
        </div>
        <div>
          <dt class="text-xs font-bold uppercase tracking-wider text-[#85868d]">Email</dt>
          <dd class="mt-1.5 text-[#55565d]">{{ $customer->email }}</dd>
        </div>
        <div>
          <dt class="text-xs font-bold uppercase tracking-wider text-[#85868d]">Joined</dt>
          <dd class="mt-1.5 text-[#55565d]">{{ $customer->created_at->format('M j, Y') }}</dd>
        </div>
      </dl>
    </section>
  </div>
@endsection
