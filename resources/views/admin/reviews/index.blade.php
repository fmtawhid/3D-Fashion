@extends('layouts.admin-master')

@section('title', 'Product reviews')

@section('content')
  <div class="px-5 pb-10 pt-7 md:px-8 xl:px-10">
    <div class="mb-7">
      <h1 class="text-[27px] font-bold tracking-tight text-[#25262b]">Product reviews</h1>
      <p class="mt-1 text-[15px] text-[#85868d]">Approve customer reviews before they appear on the storefront.</p>
    </div>

    @if (session('success'))
      <div role="status" class="mb-5 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm font-medium text-green-800">{{ session('success') }}</div>
    @endif

    <section class="overflow-hidden rounded-xl border border-[#e8e8eb] bg-white shadow-soft">
      <div class="flex flex-wrap items-center gap-3 border-b border-[#f0f0f2] px-5 py-4 md:px-6">
        <h2 class="mr-auto text-base font-semibold text-[#25262b]">{{ ucfirst($status) }} reviews</h2>
        <a href="{{ route('admin.reviews.index', ['status' => 'pending']) }}" class="rounded-lg px-3 py-2 text-sm font-semibold {{ $status === 'pending' ? 'bg-[#25262b] text-white' : 'border border-[#dedee2] text-[#55565d]' }}">Pending</a>
        <a href="{{ route('admin.reviews.index', ['status' => 'approved']) }}" class="rounded-lg px-3 py-2 text-sm font-semibold {{ $status === 'approved' ? 'bg-[#25262b] text-white' : 'border border-[#dedee2] text-[#55565d]' }}">Approved</a>
      </div>

      @if ($reviews->isEmpty())
        <div class="px-5 py-14 text-center">
          <h3 class="text-base font-semibold text-[#34353a]">No {{ $status }} reviews</h3>
          <p class="mt-1 text-sm text-[#85868d]">Customer reviews matching this filter will appear here.</p>
        </div>
      @else
        <div class="divide-y divide-[#f0f0f2]">
          @foreach ($reviews as $review)
            <article class="flex flex-col gap-4 px-5 py-5 md:flex-row md:items-start md:px-6">
              @if ($review->image_path)
                <img class="h-20 w-20 shrink-0 rounded-lg border border-[#e8e8eb] object-cover" src="{{ Illuminate\Support\Facades\Storage::disk('public')->url($review->image_path) }}" alt="Review photo">
              @endif
              <div class="min-w-0 flex-1">
                <div class="flex flex-wrap items-center gap-x-3 gap-y-1">
                  <h3 class="font-semibold text-[#34353a]">{{ $review->product->name }}</h3>
                  <span class="text-xs text-[#85868d]">by {{ $review->user->name }} · {{ $review->created_at->format('M j, Y') }}</span>
                </div>
                @if ($review->rating)
                  <p class="mt-1 text-sm text-amber-700">{{ str_repeat('★', $review->rating) }}{{ str_repeat('☆', 5 - $review->rating) }}</p>
                @endif
                @if ($review->note)
                  <p class="mt-2 whitespace-pre-line text-sm leading-6 text-[#55565d]">{{ $review->note }}</p>
                @endif
              </div>
              <div class="flex shrink-0 items-center gap-3">
                @can('reviews.edit')
                <form method="POST" action="{{ route('admin.reviews.status', $review) }}">
                  @csrf
                  @method('PATCH')
                  <input type="hidden" name="status" value="{{ $status === 'pending' ? 'approved' : 'pending' }}">
                  <button type="submit" class="rounded-lg bg-[#25262b] px-3 py-2 text-sm font-semibold text-white">{{ $status === 'pending' ? 'Approve' : 'Unapprove' }}</button>
                </form>
                @endcan
                @can('reviews.delete')
                <form method="POST" action="{{ route('admin.reviews.destroy', $review) }}" onsubmit="return confirm('Delete this review?')">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="rounded-lg border border-red-200 px-3 py-2 text-sm font-semibold text-red-700 hover:bg-red-50">Delete</button>
                </form>
                @endcan
              </div>
            </article>
          @endforeach
        </div>
        <div class="border-t border-[#f0f0f2] px-5 py-4 md:px-6">{{ $reviews->links() }}</div>
      @endif
    </section>
  </div>
@endsection
