@extends('layouts.admin-master')

@section('title', 'Racks')

@section('content')
  <div class="px-5 pb-10 pt-7 md:px-8 xl:px-10">
    <div class="mb-7 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
      <div>
        <h1 class="text-[27px] font-bold tracking-tight text-[#25262b]">Racks</h1>
        <p class="mt-1 text-[15px] text-[#85868d]">Manage rack names, product links, and images.</p>
      </div>
      @can('racks.create')<a href="{{ route('admin.racks.create') }}" class="inline-flex items-center justify-center rounded-lg bg-[#25262b] px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-black">Add rack</a>@endcan
    </div>

    @if (session('success'))
      <div role="status" class="mb-5 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm font-medium text-green-800">{{ session('success') }}</div>
    @endif

    <section class="overflow-hidden rounded-xl border border-[#e8e8eb] bg-white shadow-soft">
      <div class="flex flex-col gap-3 border-b border-[#f0f0f2] px-5 py-4 md:flex-row md:items-center md:justify-between md:px-6">
        <div>
          <h2 class="text-base font-semibold text-[#25262b]">All racks</h2>
          <p class="mt-1 text-sm text-[#85868d]">{{ $racks->total() }} {{ $racks->total() === 1 ? 'rack' : 'racks' }}</p>
        </div>
        <form method="GET" action="{{ route('admin.racks.index') }}" class="flex items-center gap-2">
          <label for="rack-search" class="sr-only">Search racks</label>
          <input id="rack-search" name="search" value="{{ $search }}" type="search" placeholder="Search rack or product..." class="h-10 w-full rounded-lg border border-[#dedee2] px-3 text-sm outline-none ring-[#25262b] focus:border-[#25262b] focus:ring-1 md:w-64">
          <button type="submit" class="h-10 rounded-lg bg-[#25262b] px-4 text-sm font-semibold text-white">Search</button>
          @if ($search !== '')<a href="{{ route('admin.racks.index') }}" class="text-sm font-semibold text-[#686970] underline-offset-4 hover:underline">Clear</a>@endif
        </form>
      </div>

      @if (session('error'))
        <div role="alert" class="border-b border-red-100 bg-red-50 px-5 py-3 text-sm font-medium text-red-700">{{ session('error') }}</div>
      @endif

      @if ($racks->isEmpty())
        <div class="px-5 py-14 text-center">
          <h3 class="text-base font-semibold text-[#34353a]">{{ $search !== '' ? 'No matching racks' : 'No racks yet' }}</h3>
          <p class="mt-1 text-sm text-[#85868d]">{{ $search !== '' ? 'Try a different search term.' : 'Create a rack to associate it with a product.' }}</p>
          @if ($search === '' && auth()->user()->can('racks.create'))<a href="{{ route('admin.racks.create') }}" class="mt-5 inline-flex rounded-lg bg-[#25262b] px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-black">Add rack</a>@endif
        </div>
      @else
        <div class="overflow-x-auto">
          <table class="w-full min-w-[760px] text-left text-sm">
            <thead class="bg-[#fafafa] text-xs font-bold uppercase tracking-wider text-[#85868d]">
              <tr>
                <th scope="col" class="px-5 py-3 md:px-6">Rack name</th>
                <th scope="col" class="px-5 py-3">Product</th>
                <th scope="col" class="px-5 py-3">Images</th>
                <th scope="col" class="px-5 py-3 text-right md:px-6">Actions</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-[#f0f0f2]">
              @foreach ($racks as $rack)
                <tr class="transition hover:bg-[#fcfcfc]">
                  <td class="px-5 py-4 font-semibold text-[#34353a] md:px-6">{{ $rack->name }}</td>
                  <td class="px-5 py-4 text-[#55565d]">{{ $rack->product->name }}</td>
                  <td class="px-5 py-4">
                    <div class="flex gap-2">
                      @foreach ([$rack->image_one, $rack->image_two] as $image)
                        @if ($image)
                          <img src="{{ Illuminate\Support\Facades\Storage::disk('public')->url($image) }}" alt="" class="h-10 w-10 rounded-md border border-[#e8e8eb] object-cover">
                        @endif
                      @endforeach
                      @if (! $rack->image_one && ! $rack->image_two)<span class="text-[#85868d]">—</span>@endif
                    </div>
                  </td>
                  <td class="px-5 py-4 md:px-6">
                    <div class="flex items-center justify-end gap-3">
                      <a href="{{ route('admin.racks.show', $rack) }}" class="font-semibold text-[#55565d] underline-offset-4 hover:text-black hover:underline">View</a>
                      @can('racks.edit')<a href="{{ route('admin.racks.edit', $rack) }}" class="font-semibold text-[#55565d] underline-offset-4 hover:text-black hover:underline">Edit</a>@endcan
                      @can('racks.delete')
                        <form method="POST" action="{{ route('admin.racks.destroy', $rack) }}" onsubmit="return confirm('Delete this rack?')">
                          @csrf
                          @method('DELETE')
                          <button type="submit" class="font-semibold text-red-600 underline-offset-4 hover:text-red-800 hover:underline">Delete</button>
                        </form>
                      @endcan
                    </div>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
        <div class="border-t border-[#f0f0f2] px-5 py-4 md:px-6">{{ $racks->links() }}</div>
      @endif
    </section>
  </div>
@endsection
