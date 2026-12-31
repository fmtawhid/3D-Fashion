<form
  method="POST"
  action="{{ $customer->exists ? route('admin.customers.update', $customer) : route('admin.customers.store') }}"
  class="max-w-3xl rounded-xl border border-[#e8e8eb] bg-white p-5 shadow-soft md:p-7"
>
  @csrf
  @if ($customer->exists)
    @method('PUT')
  @endif

  <div class="grid gap-5 md:grid-cols-2">
    <div>
      <label for="name" class="mb-2 block text-sm font-semibold text-[#34353a]">Name</label>
      <input id="name" name="name" type="text" value="{{ old('name', $customer->name) }}" required maxlength="255" autocomplete="name" class="w-full rounded-lg border border-[#dedee2] bg-white px-3.5 py-3 text-sm text-[#25262b] outline-none transition focus:border-[#3e9d52] focus:ring-2 focus:ring-[#3e9d52]/15" @error('name') aria-invalid="true" @enderror>
      @error('name')
        <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
      @enderror
    </div>

    <div>
      <label for="email" class="mb-2 block text-sm font-semibold text-[#34353a]">Email</label>
      <input id="email" name="email" type="email" value="{{ old('email', $customer->email) }}" required maxlength="255" autocomplete="email" class="w-full rounded-lg border border-[#dedee2] bg-white px-3.5 py-3 text-sm text-[#25262b] outline-none transition focus:border-[#3e9d52] focus:ring-2 focus:ring-[#3e9d52]/15" @error('email') aria-invalid="true" @enderror>
      @error('email')
        <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
      @enderror
    </div>

    <div>
      <label for="password" class="mb-2 block text-sm font-semibold text-[#34353a]">
        Password
        @if ($customer->exists)
          <span class="font-normal text-[#85868d]">(leave blank to keep current)</span>
        @endif
      </label>
      <input id="password" name="password" type="password" @required(!$customer->exists) autocomplete="new-password" class="w-full rounded-lg border border-[#dedee2] bg-white px-3.5 py-3 text-sm text-[#25262b] outline-none transition focus:border-[#3e9d52] focus:ring-2 focus:ring-[#3e9d52]/15" @error('password') aria-invalid="true" @enderror>
      @error('password')
        <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
      @enderror
    </div>

    <div>
      <label for="password_confirmation" class="mb-2 block text-sm font-semibold text-[#34353a]">Confirm password</label>
      <input id="password_confirmation" name="password_confirmation" type="password" @required(!$customer->exists) autocomplete="new-password" class="w-full rounded-lg border border-[#dedee2] bg-white px-3.5 py-3 text-sm text-[#25262b] outline-none transition focus:border-[#3e9d52] focus:ring-2 focus:ring-[#3e9d52]/15">
    </div>

    <div class="md:col-span-2">
      <x-admin.media-picker name="image" :media-images="$mediaImages" :selected="$customer->image" label="Profile image (optional)" />
      @can('media.view')<a class="mt-2 inline-block text-xs font-semibold underline" href="{{ route('admin.media.index') }}">Upload or manage images in Media library</a>@endcan
      @error('image')
        <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
      @enderror
    </div>
  </div>

  <div class="mt-7 flex flex-col-reverse gap-3 border-t border-[#f0f0f2] pt-5 sm:flex-row sm:justify-end">
    <a href="{{ route('admin.customers.index') }}" class="inline-flex items-center justify-center rounded-lg border border-[#dedee2] bg-white px-5 py-2.5 text-sm font-semibold text-[#55565d] transition hover:bg-gray-50">Cancel</a>
    <button type="submit" class="inline-flex items-center justify-center rounded-lg bg-[#25262b] px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-black">
      {{ $customer->exists ? 'Save changes' : 'Create customer' }}
    </button>
  </div>
</form>
