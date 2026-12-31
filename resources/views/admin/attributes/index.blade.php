@extends('layouts.admin-master')
@section('title', 'Attributes')
@section('content')
  <div class="px-5 pb-10 pt-7 md:px-8 xl:px-10">
    <div class="mb-7 flex flex-wrap items-end justify-between gap-4">
      <div><h1 class="text-[27px] font-bold tracking-tight">Attributes</h1><p class="mt-1 text-[15px] text-[#85868d]">Reusable options and values shared across products.</p></div>
      @can('attributes.create')<a href="{{ route('admin.attributes.create') }}" class="rounded-lg bg-[#25262b] px-4 py-2.5 text-sm font-semibold text-white">Add attribute</a>@endcan
    </div>
    @if (session('success'))<p role="status" class="mb-5 rounded-lg bg-green-50 px-4 py-3 text-sm text-green-800">{{ session('success') }}</p>@endif
    @if (session('error'))<p role="alert" class="mb-5 rounded-lg bg-red-50 px-4 py-3 text-sm text-red-800">{{ session('error') }}</p>@endif
    <section class="overflow-hidden rounded-xl border border-[#e8e8eb] bg-white shadow-soft">
      <div class="flex flex-col gap-3 border-b border-[#f0f0f2] px-5 py-4 md:flex-row md:items-center md:justify-between">
        <div><h2 class="text-base font-semibold text-[#25262b]">All attributes</h2><p class="mt-1 text-sm text-[#85868d]">{{ $attributes->total() }} {{ $attributes->total() === 1 ? 'attribute' : 'attributes' }}</p></div>
        <form method="GET" action="{{ route('admin.attributes.index') }}" class="flex items-center gap-2">
          <label for="attribute-search" class="sr-only">Search attributes</label>
          <input id="attribute-search" name="search" value="{{ $search }}" type="search" placeholder="Search attributes..." class="h-10 w-full rounded-lg border border-[#dedee2] px-3 text-sm outline-none ring-[#25262b] focus:border-[#25262b] focus:ring-1 md:w-64">
          <button type="submit" class="h-10 rounded-lg bg-[#25262b] px-4 text-sm font-semibold text-white">Search</button>
          @if ($search !== '')<a href="{{ route('admin.attributes.index') }}" class="text-sm font-semibold text-[#686970] underline-offset-4 hover:underline">Clear</a>@endif
        </form>
      </div>
      @if ($attributes->isEmpty())
        <p class="px-5 py-14 text-center text-sm text-[#85868d]">{{ $search !== '' ? 'No attributes match your search.' : 'Create reusable options such as Color, Size, Material, or Style.' }}</p>
      @else
        <div class="overflow-x-auto">
          <table class="w-full min-w-[560px] text-left text-sm">
            <thead class="bg-[#fafafa] text-xs font-bold uppercase tracking-wider text-[#85868d]"><tr><th class="px-5 py-3">Attribute</th><th class="px-5 py-3">Display type</th><th class="px-5 py-3">Values</th><th class="px-5 py-3 text-right">Actions</th></tr></thead>
            <tbody class="divide-y divide-[#f0f0f2]">
              @foreach ($attributes as $attribute)
                <tr><td class="px-5 py-4 font-semibold">{{ $attribute->name }}</td><td class="px-5 py-4 capitalize">{{ $attribute->type }}</td><td class="px-5 py-4">{{ $attribute->values_count }}</td><td class="px-5 py-4 text-right">@can('attributes.edit')<a class="font-semibold underline" href="{{ route('admin.attributes.edit', $attribute) }}">Manage values</a>@endcan</td></tr>
              @endforeach
            </tbody>
          </table>
        </div>
        <div class="border-t border-[#f0f0f2] px-5 py-4">{{ $attributes->links() }}</div>
      @endif
    </section>
  </div>
@endsection
