@extends('layouts.admin-master')

@section('title', 'Notifications')

@section('content')
  <div class="px-5 pb-10 pt-7 md:px-8 xl:px-10">
    <div class="mb-7 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
      <div>
        <h1 class="text-[27px] font-bold tracking-tight text-[#25262b]">Notifications</h1>
        <p class="mt-1 text-[15px] text-[#85868d]">{{ $unreadCount }} unread · {{ $notifications->total() }} shown</p>
      </div>
      <form method="GET" action="{{ route('admin.notifications.index') }}" class="flex flex-wrap items-end gap-3 rounded-xl border border-[#e8e8eb] bg-white p-3 shadow-soft">
        <label for="notification-start-date" class="grid gap-1 text-xs font-semibold text-[#686970]">
          From
          <input id="notification-start-date" type="date" name="start_date" value="{{ $filters['start_date'] ?? '' }}" class="h-10 rounded-lg border border-[#dedee2] bg-white px-3 text-sm font-medium text-[#34353a] outline-none focus:border-sky-400 focus:ring-2 focus:ring-sky-100">
        </label>
        <label for="notification-end-date" class="grid gap-1 text-xs font-semibold text-[#686970]">
          To
          <input id="notification-end-date" type="date" name="end_date" value="{{ $filters['end_date'] ?? '' }}" class="h-10 rounded-lg border border-[#dedee2] bg-white px-3 text-sm font-medium text-[#34353a] outline-none focus:border-sky-400 focus:ring-2 focus:ring-sky-100">
        </label>
        <button type="submit" class="h-10 rounded-lg bg-[#25262b] px-4 text-sm font-semibold text-white transition hover:bg-black">Filter</button>
        @if (filled($filters['start_date'] ?? null) || filled($filters['end_date'] ?? null))
          <a href="{{ route('admin.notifications.index') }}" class="h-10 rounded-lg px-3 py-2.5 text-sm font-semibold text-[#686970] underline-offset-4 hover:bg-[#f7f7f8] hover:underline">Clear</a>
        @endif
        @error('start_date')<p class="w-full text-xs font-medium text-blue-800">{{ $message }}</p>@enderror
        @error('end_date')<p class="w-full text-xs font-medium text-blue-800">{{ $message }}</p>@enderror
      </form>
    </div>

    <section class="overflow-hidden rounded-xl border border-[#e8e8eb] bg-white shadow-soft">
      @if ($notifications->isEmpty())
        <div class="px-5 py-14 text-center">
          <h2 class="text-base font-semibold text-[#34353a]">{{ filled($filters['start_date'] ?? null) || filled($filters['end_date'] ?? null) ? 'No notifications in this date range' : 'No notifications yet' }}</h2>
          <p class="mt-1 text-sm text-[#85868d]">New order and product review notifications will appear here.</p>
        </div>
      @else
        <div class="overflow-x-auto">
          <table class="w-full min-w-[700px] text-left text-sm">
            <thead class="bg-slate-50/80 text-xs uppercase tracking-wide text-slate-500">
              <tr><th class="px-5 py-3">Notification</th><th class="px-5 py-3">Message</th><th class="px-5 py-3">Date</th><th class="px-5 py-3">Status</th><th class="px-5 py-3 text-right">Action</th></tr>
            </thead>
            <tbody class="divide-y divide-[#f0f0f2]">
              @foreach ($notifications as $notification)
                <tr
                  @if (filled($notification->action_url))
                    class="notification-row group relative cursor-pointer transition hover:bg-sky-50/60 focus-within:bg-sky-50/60"
                    data-href="{{ $notification->action_url }}"
                    role="link"
                    tabindex="0"
                    aria-label="Open notification: {{ $notification->data['title'] ?? 'Notification' }}"
                  @else
                    class="transition hover:bg-slate-50/60"
                  @endif
                >
                  <td class="px-5 py-4">
                    <span class="flex items-center gap-3">
                      <span class="grid h-9 w-9 shrink-0 place-items-center rounded-full {{ $notification->read_at ? 'bg-slate-100 text-slate-500' : 'bg-sky-100 text-sky-700' }}">
                        <i class="fa-solid fa-bell text-sm" aria-hidden="true"></i>
                      </span>
                      <span class="font-semibold text-[#25262b]">{{ $notification->data['title'] ?? 'Notification' }}</span>
                    </span>
                  </td>
                  <td class="max-w-md px-5 py-4 text-[#686970]">{{ $notification->data['message'] ?? '' }}</td>
                  <td class="whitespace-nowrap px-5 py-4 text-xs text-[#85868d]">
                    <time datetime="{{ $notification->created_at->toIso8601String() }}">{{ $notification->created_at->format('M j, Y · g:i A') }}</time>
                  </td>
                  <td class="px-5 py-4">
                    @unless ($notification->read_at)
                      <span class="inline-flex rounded-full bg-sky-50 px-2.5 py-1 text-[10px] font-bold uppercase tracking-wide text-sky-700">Unread</span>
                    @else
                      <span class="inline-flex rounded-full bg-slate-100 px-2.5 py-1 text-[10px] font-bold uppercase tracking-wide text-slate-500">Read</span>
                    @endunless
                  </td>
                  <td class="relative z-10 px-5 py-4 text-right">
                    @can('notifications.edit')
                      @unless ($notification->read_at)
                        <form method="POST" action="{{ route('admin.notifications.read', $notification->id) }}">
                          @csrf
                          <input type="hidden" name="return_to" value="notifications">
                          <button type="submit" class="rounded-md px-2 py-1 text-xs font-semibold text-slate-600 underline-offset-4 hover:bg-white hover:text-slate-900 hover:underline">Mark read</button>
                        </form>
                      @endunless
                    @endcan
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
        <div class="border-t border-[#f0f0f2] px-5 py-4 md:px-6">{{ $notifications->links() }}</div>
      @endif
    </section>
  </div>
@endsection

@push('scripts')
  <script>
    document.querySelectorAll('.notification-row[data-href]').forEach((row) => {
      row.addEventListener('click', (event) => {
        if (event.target.closest('button, form, a')) return;
        window.location.assign(row.dataset.href);
      });

      row.addEventListener('keydown', (event) => {
        if (event.key !== 'Enter' && event.key !== ' ') return;
        event.preventDefault();
        window.location.assign(row.dataset.href);
      });
    });
  </script>
@endpush
