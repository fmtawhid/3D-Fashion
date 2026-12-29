@extends('layouts.admin-master')

@section('title', 'Notifications')

@section('content')
  <div class="px-5 pb-10 pt-7 md:px-8 xl:px-10">
    <div class="mb-7">
      <h1 class="text-[27px] font-bold tracking-tight text-[#25262b]">Notifications</h1>
      <p class="mt-1 text-[15px] text-[#85868d]">{{ $unreadCount }} unread · {{ $notifications->total() }} total</p>
    </div>

    <section class="overflow-hidden rounded-xl border border-[#e8e8eb] bg-white shadow-soft">
      @if ($notifications->isEmpty())
        <div class="px-5 py-14 text-center">
          <h2 class="text-base font-semibold text-[#34353a]">No notifications yet</h2>
          <p class="mt-1 text-sm text-[#85868d]">New order and product review notifications will appear here.</p>
        </div>
      @else
        <div class="divide-y divide-[#f0f0f2]">
          @foreach ($notifications as $notification)
            <article class="flex items-start gap-4 px-5 py-4 transition hover:bg-[#fafafa] md:px-6">
                <span class="mt-1 grid h-9 w-9 shrink-0 place-items-center rounded-full {{ $notification->read_at ? 'bg-[#f0f0f2] text-[#85868d]' : 'bg-[#fff0f4] text-[#d83e70]' }}">
                  <i class="fa-solid fa-bell text-sm" aria-hidden="true"></i>
                </span>
                <span class="min-w-0 flex-1">
                  <span class="flex flex-wrap items-center gap-x-2 gap-y-1">
                    <span class="font-semibold text-[#25262b]">{{ $notification->data['title'] ?? 'Notification' }}</span>
                    @unless ($notification->read_at)
                      <span class="rounded-full bg-[#fff0f4] px-2 py-0.5 text-[10px] font-bold uppercase tracking-wide text-[#d83e70]">Unread</span>
                    @endunless
                  </span>
                  <span class="mt-1 block text-sm leading-6 text-[#686970]">{{ $notification->data['message'] ?? '' }}</span>
                  <time class="mt-1 block text-xs text-[#9a9ba1]" datetime="{{ $notification->created_at->toIso8601String() }}">{{ $notification->created_at->format('M j, Y · g:i A') }}</time>
                </span>
                <span class="flex shrink-0 flex-col items-end gap-2 pt-1">
                  @if (filled($notification->action_url))
                    <a class="text-xs font-semibold text-[#34353a] underline-offset-4 hover:underline" href="{{ $notification->action_url }}">Open</a>
                  @endif
                  @unless ($notification->read_at)
                    <form method="POST" action="{{ route('admin.notifications.read', $notification->id) }}">
                      @csrf
                      <input type="hidden" name="return_to" value="notifications">
                      <button type="submit" class="text-xs font-semibold text-[#686970] underline-offset-4 hover:underline">Mark read</button>
                    </form>
                  @endunless
                </span>
            </article>
          @endforeach
        </div>
        <div class="border-t border-[#f0f0f2] px-5 py-4 md:px-6">{{ $notifications->links() }}</div>
      @endif
    </section>
  </div>
@endsection
