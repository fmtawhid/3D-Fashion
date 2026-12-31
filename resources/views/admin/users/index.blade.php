@extends('layouts.admin-master')
@section('title', 'Admin users')
@section('content')
  <div class="px-5 pb-10 pt-7 md:px-8 xl:px-10">
    <div class="mb-7 flex flex-wrap items-end justify-between gap-4">
      <div><h1 class="text-[27px] font-bold tracking-tight">Admin users</h1><p class="mt-1 text-[15px] text-[#85868d]">Create admin accounts and assign access roles.</p></div>
      @can('users.create')
        <a href="{{ route('admin.users.create') }}" class="rounded-lg bg-[#25262b] px-4 py-2.5 text-sm font-semibold text-white">Add admin user</a>
      @endcan
    </div>
    @if (session('success'))<p role="status" class="mb-5 rounded-lg bg-green-50 px-4 py-3 text-sm text-green-800">{{ session('success') }}</p>@endif
    @if (session('error'))<p role="alert" class="mb-5 rounded-lg bg-red-50 px-4 py-3 text-sm text-red-800">{{ session('error') }}</p>@endif
    <section class="overflow-hidden rounded-xl border border-[#e8e8eb] bg-white shadow-soft">
      <div class="flex flex-col gap-3 border-b border-[#f0f0f2] px-5 py-4 md:flex-row md:items-center md:justify-between">
        <div><h2 class="text-base font-semibold text-[#25262b]">All admin users</h2><p class="mt-1 text-sm text-[#85868d]">{{ $users->total() }} {{ $users->total() === 1 ? 'account' : 'accounts' }}</p></div>
        <form method="GET" action="{{ route('admin.users.index') }}" class="flex items-center gap-2">
          <label for="admin-user-search" class="sr-only">Search admin users</label>
          <input id="admin-user-search" name="search" value="{{ $search }}" type="search" placeholder="Search name or email..." class="h-10 w-full rounded-lg border border-[#dedee2] px-3 text-sm outline-none focus:border-[#25262b] focus:ring-1 focus:ring-[#25262b] md:w-64">
          <button type="submit" class="h-10 rounded-lg bg-[#25262b] px-4 text-sm font-semibold text-white">Search</button>
          @if ($search !== '')<a href="{{ route('admin.users.index') }}" class="text-sm font-semibold text-[#686970] underline-offset-4 hover:underline">Clear</a>@endif
        </form>
      </div>
      @if ($users->isEmpty())
        <p class="px-5 py-14 text-center text-sm text-[#85868d]">{{ $search !== '' ? 'No admin users match your search.' : 'No admin users yet.' }}</p>
      @else
        <div class="overflow-x-auto"><table class="w-full min-w-[680px] text-left text-sm">
          <thead class="bg-[#fafafa] text-xs font-bold uppercase tracking-wider text-[#85868d]"><tr><th class="px-5 py-3">Admin user</th><th class="px-5 py-3">Access role</th><th class="px-5 py-3">Created</th><th class="px-5 py-3 text-right">Actions</th></tr></thead>
          <tbody class="divide-y divide-[#f0f0f2]">
            @foreach ($users as $user)
              <tr>
                <td class="px-5 py-4"><p class="font-semibold text-[#25262b]">{{ $user->name }}</p><p class="mt-1 text-xs text-[#85868d]">{{ $user->email }}</p></td>
                <td class="px-5 py-4"><div class="flex flex-wrap gap-1.5">@forelse ($user->roles as $role)<span class="rounded-full bg-[#f0f0f2] px-2.5 py-1 text-xs font-semibold">{{ $role->name }}</span>@empty<span class="text-[#85868d]">No role</span>@endforelse</div></td>
                <td class="px-5 py-4 text-[#686970]">{{ $user->created_at?->format('M j, Y') ?? '—' }}</td>
                <td class="px-5 py-4 text-right">
                  @can('users.edit')<a class="font-semibold underline" href="{{ route('admin.users.edit', $user) }}">Edit</a>@endcan
                  @can('users.delete')
                    @if (! $user->is(auth()->user()))
                      <form method="POST" action="{{ route('admin.users.destroy', $user) }}" class="ml-3 inline" onsubmit="return confirm('Delete this admin account?')">@csrf @method('DELETE')<button class="font-semibold text-red-700 underline" type="submit">Delete</button></form>
                    @endif
                  @endcan
                </td>
              </tr>
            @endforeach
          </tbody>
        </table></div>
        <div class="border-t border-[#f0f0f2] px-5 py-4">{{ $users->links() }}</div>
      @endif
    </section>
  </div>
@endsection
