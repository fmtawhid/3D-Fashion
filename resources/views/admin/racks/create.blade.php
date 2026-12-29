@extends('layouts.admin-master')

@section('title', 'Add Rack')

@section('content')
  <div class="px-5 pb-10 pt-7 md:px-8 xl:px-10">
    <div class="mb-7 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
      <div>
        <h1 class="text-[27px] font-bold tracking-tight text-[#25262b]">Add rack</h1>
        <p class="mt-1 text-[15px] text-[#85868d]">Name the rack, connect a product, and choose up to two images.</p>
      </div>
      <a href="{{ route('admin.racks.index') }}" class="inline-flex items-center justify-center rounded-lg border border-[#dedee2] bg-white px-4 py-2.5 text-sm font-semibold text-[#55565d] transition hover:bg-gray-50">Back to racks</a>
    </div>
    @include('admin.racks._form')
  </div>
@endsection
