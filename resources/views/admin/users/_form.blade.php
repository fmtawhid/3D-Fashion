<form method="POST" action="{{ $user->exists ? route('admin.users.update', $user) : route('admin.users.store') }}" class="max-w-3xl rounded-xl border border-[#e8e8eb] bg-white p-5 shadow-soft md:p-7">
  @csrf
  @if ($user->exists) @method('PUT') @endif
  <div class="grid gap-5">
    <label class="grid gap-2 text-sm font-semibold">Full name
      <input class="rounded-lg border border-[#dedee2] px-3.5 py-3 text-sm font-normal" name="name" value="{{ old('name', $user->name) }}" required maxlength="255" autocomplete="name">
      @error('name')<span class="text-xs text-red-700">{{ $message }}</span>@enderror
    </label>
    <label class="grid gap-2 text-sm font-semibold">Email
      <input class="rounded-lg border border-[#dedee2] px-3.5 py-3 text-sm font-normal" name="email" type="email" value="{{ old('email', $user->email) }}" required maxlength="255" autocomplete="email">
      @error('email')<span class="text-xs text-red-700">{{ $message }}</span>@enderror
    </label>
    <label class="grid gap-2 text-sm font-semibold">Password
      <input class="rounded-lg border border-[#dedee2] px-3.5 py-3 text-sm font-normal" name="password" type="password" @required(! $user->exists) minlength="8" autocomplete="new-password">
      <span class="text-xs font-normal text-[#85868d]">{{ $user->exists ? 'Leave blank to keep the current password. Minimum 8 characters when changing it.' : 'Use at least 8 characters.' }}</span>
      @error('password')<span class="text-xs text-red-700">{{ $message }}</span>@enderror
    </label>
    <label class="grid gap-2 text-sm font-semibold">Access role
      <select class="rounded-lg border border-[#dedee2] px-3.5 py-3 text-sm font-normal" name="access_role" required>
        <option value="">Choose a role</option>
        @foreach ($roles as $role)
          <option value="{{ $role->name }}" @selected(old('access_role', $user->roles->first()?->name) === $role->name)>{{ $role->name }}</option>
        @endforeach
      </select>
      @error('access_role')<span class="text-xs text-red-700">{{ $message }}</span>@enderror
      @if ($roles->isEmpty())<span class="text-xs font-normal text-amber-800">Create an access role before adding admin users.</span>@endif
    </label>
  </div>
  <div class="mt-7 flex justify-end gap-3 border-t border-[#f0f0f2] pt-5">
    <a class="rounded-lg border border-[#dedee2] px-5 py-2.5 text-sm font-semibold" href="{{ route('admin.users.index') }}">Cancel</a>
    <button class="rounded-lg bg-[#25262b] px-5 py-2.5 text-sm font-semibold text-white" type="submit" @disabled($roles->isEmpty())>{{ $user->exists ? 'Save changes' : 'Create admin user' }}</button>
  </div>
</form>
