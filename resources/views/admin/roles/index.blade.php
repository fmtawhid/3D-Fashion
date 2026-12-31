@extends('layouts.admin-master')
@section('title', 'Roles & permissions')
@section('content')
  <div class="px-5 pb-10 pt-7 md:px-8 xl:px-10">
    <div class="mb-7 flex flex-wrap items-end justify-between gap-4">
      <div><h1 class="text-[27px] font-bold tracking-tight">Roles & permissions</h1><p class="mt-1 text-[15px] text-[#85868d]">Control which admin areas each role can access.</p></div>
      @can('roles.create')
        <a href="{{ route('admin.roles.create') }}" class="rounded-lg bg-[#25262b] px-4 py-2.5 text-sm font-semibold text-white">Add role</a>
      @endcan
    </div>
    @if (session('success'))<p role="status" class="mb-5 rounded-lg bg-green-50 px-4 py-3 text-sm text-green-800">{{ session('success') }}</p>@endif
    @if (session('error'))<p role="alert" class="mb-5 rounded-lg bg-red-50 px-4 py-3 text-sm text-red-800">{{ session('error') }}</p>@endif
    <section class="overflow-hidden rounded-xl border border-[#e8e8eb] bg-white shadow-soft">
      <div class="border-b border-[#f0f0f2] px-5 py-4"><h2 class="text-base font-semibold text-[#25262b]">Access roles</h2><p class="mt-1 text-sm text-[#85868d]">{{ $roles->total() }} {{ $roles->total() === 1 ? 'role' : 'roles' }}</p></div>
      @if ($roles->isEmpty())
        <p class="px-5 py-14 text-center text-sm text-[#85868d]">No roles configured.</p>
      @else
        <div class="overflow-x-auto"><table class="w-full min-w-[580px] text-left text-sm">
          <thead class="bg-[#fafafa] text-xs font-bold uppercase tracking-wider text-[#85868d]"><tr><th class="px-5 py-3">Role</th><th class="px-5 py-3">Permissions</th><th class="px-5 py-3">Type</th><th class="px-5 py-3 text-right">Actions</th></tr></thead>
          <tbody class="divide-y divide-[#f0f0f2]">
            @foreach ($roles as $role)
              <tr>
                <td class="px-5 py-4 font-semibold text-[#25262b]">{{ $role->name }}</td>
                <td class="px-5 py-4">{{ $role->permissions_count }}</td>
                <td class="px-5 py-4 text-[#686970]">{{ $role->name === 'Super Admin' ? 'Full access' : 'Custom role' }}</td>
                <td class="px-5 py-4 text-right">
                  @can('roles.edit')
                    @if ($role->name !== 'Super Admin' || auth()->user()->hasRole('Super Admin'))
                      <a class="font-semibold underline" href="{{ route('admin.roles.edit', $role) }}">Edit</a>
                    @endif
                  @endcan
                  @can('roles.delete')
                    @if ($role->name !== 'Super Admin')
                      <form method="POST" action="{{ route('admin.roles.destroy', $role) }}" class="ml-3 inline" onsubmit="return confirm('Delete this role? Users assigned to it will lose the role.')">@csrf @method('DELETE')<button class="font-semibold text-red-700 underline" type="submit">Delete</button></form>
                    @endif
                  @endcan
                </td>
              </tr>
            @endforeach
          </tbody>
        </table></div>
        <div class="border-t border-[#f0f0f2] px-5 py-4">{{ $roles->links() }}</div>
      @endif
    </section>
  </div>
@endsection
