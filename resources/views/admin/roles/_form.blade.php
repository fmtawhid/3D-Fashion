<form method="POST" action="{{ $role->exists ? route('admin.roles.update', $role) : route('admin.roles.store') }}" class="max-w-4xl rounded-xl border border-[#e8e8eb] bg-white p-5 shadow-soft md:p-7">
  @csrf
  @if ($role->exists) @method('PUT') @endif
  <div>
    <label for="role-name" class="mb-2 block text-sm font-semibold text-[#34353a]">Role name</label>
    <input id="role-name" name="name" type="text" value="{{ old('name', $role->name) }}" required maxlength="255" @readonly($role->name === 'Super Admin') class="w-full rounded-lg border border-[#dedee2] bg-white px-3.5 py-3 text-sm outline-none focus:border-[#3e9d52] focus:ring-2 focus:ring-[#3e9d52]/15" @error('name') aria-invalid="true" @enderror>
    @error('name')<p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>@enderror
    @if ($role->name === 'Super Admin')<p class="mt-1.5 text-xs text-[#85868d]">The built-in Super Admin role cannot be renamed or deleted.</p>@endif
  </div>

  @php($selectedPermissions = collect(old('permissions', $role->permissions->modelKeys()))->map(fn ($id) => (string) $id)->all())
  <fieldset class="mt-6">
    <legend class="text-sm font-semibold text-[#34353a]">Permissions</legend>
    <p class="mt-1 text-xs text-[#85868d]">Choose which admin sections, admin-user actions, and role-management actions this role can access.</p>
    @error('permissions')<p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>@enderror
    @error('permissions.*')<p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>@enderror
    <div class="mt-4 grid gap-4 md:grid-cols-2">
      @foreach ($permissionGroups as $group => $permissions)
        <section class="rounded-lg border border-[#e8e8eb] p-4">
          <h2 class="mb-3 text-sm font-semibold capitalize text-[#25262b]">{{ $group }}</h2>
          <div class="grid gap-2">
            @foreach ($permissions as $permission)
              <label class="flex items-center gap-2.5 text-sm text-[#55565d]">
                <input type="checkbox" name="permissions[]" value="{{ $permission->id }}" @checked(in_array((string) $permission->id, $selectedPermissions, true)) class="rounded border-[#c9c9ce] text-[#25262b] focus:ring-[#25262b]">
                {{ ucfirst(Str::after($permission->name, '.')) }}
              </label>
            @endforeach
          </div>
        </section>
      @endforeach
    </div>
  </fieldset>

  <div class="mt-7 flex justify-end gap-3 border-t border-[#f0f0f2] pt-5">
    <a class="rounded-lg border border-[#dedee2] px-5 py-2.5 text-sm font-semibold" href="{{ route('admin.roles.index') }}">Cancel</a>
    <button class="rounded-lg bg-[#25262b] px-5 py-2.5 text-sm font-semibold text-white" type="submit">{{ $role->exists ? 'Save role' : 'Create role' }}</button>
  </div>
</form>
