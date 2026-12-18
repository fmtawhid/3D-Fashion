@extends('layouts.admin-master')
@section('title', 'Attribute values')
@section('content')
  <div class="px-5 pb-10 pt-7 md:px-8 xl:px-10">
    <div class="mb-7 flex items-end justify-between gap-4"><div><h1 class="text-[27px] font-bold tracking-tight">{{ $attribute->name }}</h1><p class="mt-1 text-sm text-[#85868d]">Reusable values and assigned products</p></div><a class="rounded-lg bg-[#25262b] px-4 py-2.5 text-sm font-semibold text-white" href="{{ route('admin.attributes.edit', $attribute) }}">Edit attribute</a></div>
    <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
      @foreach ($attribute->values as $value)
        <article class="rounded-xl border border-[#e8e8eb] bg-white p-5 shadow-soft"><h2 class="font-semibold">{{ $value->value }}</h2><p class="mt-1 text-sm text-[#85868d]">{{ $value->products->count() }} products use this value</p><div class="mt-4 flex flex-wrap gap-2">@foreach ($value->images as $image)<img class="h-16 w-16 rounded object-cover" src="{{ Illuminate\Support\Facades\Storage::disk('public')->url($image->path) }}" alt="">@endforeach</div></article>
      @endforeach
    </section>
  </div>
@endsection
