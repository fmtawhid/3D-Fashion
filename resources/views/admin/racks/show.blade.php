@extends('layouts.admin-master')

@section('title', 'Rack Details')

@section('content')
  <div class="px-5 pb-10 pt-7 md:px-8 xl:px-10">
    <div class="mb-7 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
      <div>
        <h1 class="text-[27px] font-bold tracking-tight text-[#25262b]">Rack details</h1>
        <p class="mt-1 text-[15px] text-[#85868d]">View the rack, linked product, and selected images.</p>
      </div>
      <div class="flex flex-wrap gap-3">
        <a href="{{ route('admin.racks.index') }}" class="inline-flex items-center justify-center rounded-lg border border-[#dedee2] bg-white px-4 py-2.5 text-sm font-semibold text-[#55565d] transition hover:bg-gray-50">Back to racks</a>
        @can('racks.edit')<a href="{{ route('admin.racks.edit', $rack) }}" class="inline-flex items-center justify-center rounded-lg bg-[#25262b] px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-black">Edit rack</a>@endcan
      </div>
    </div>

    @if (session('success'))
      <div role="status" class="mb-5 max-w-3xl rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm font-medium text-green-800">{{ session('success') }}</div>
    @endif

    <section class="max-w-3xl rounded-xl border border-[#e8e8eb] bg-white p-5 shadow-soft md:p-7">
      <div class="mb-6 grid gap-4 sm:grid-cols-2">
        @foreach ([$rack->image_one, $rack->image_two] as $image)
          @if ($image)
            <img src="{{ Illuminate\Support\Facades\Storage::disk('public')->url($image) }}" alt="{{ $rack->name }}" class="h-56 w-full rounded-lg border border-[#e8e8eb] object-cover">
          @endif
        @endforeach
      </div>
      <dl class="grid gap-5 sm:grid-cols-2">
        <div>
          <dt class="text-xs font-bold uppercase tracking-wider text-[#85868d]">Rack name</dt>
          <dd class="mt-1.5 font-semibold text-[#25262b]">{{ $rack->name }}</dd>
        </div>
        <div>
          <dt class="text-xs font-bold uppercase tracking-wider text-[#85868d]">Linked product</dt>
          <dd class="mt-1.5 font-semibold text-[#25262b]">{{ $rack->product->name }} <span class="font-normal text-[#85868d]">({{ $rack->product->sku }})</span></dd>
        </div>
      </dl>
    </section>
  </div>
@endsection
