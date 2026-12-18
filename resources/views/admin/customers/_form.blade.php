<form
  method="POST"
  action="{{ $customer->exists ? route('admin.customers.update', $customer) : route('admin.customers.store') }}"
  enctype="multipart/form-data"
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
      <label for="image" class="mb-2 block text-sm font-semibold text-[#34353a]">
        Profile image <span class="font-normal text-[#85868d]">(optional)</span>
      </label>
      <input id="image" name="image" type="file" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" class="block w-full rounded-lg border border-[#dedee2] bg-white text-sm text-[#55565d] file:mr-4 file:border-0 file:border-r file:border-[#dedee2] file:bg-[#f7f7f8] file:px-4 file:py-3 file:text-sm file:font-semibold file:text-[#34353a] focus:outline-none focus:ring-2 focus:ring-[#3e9d52]/20" @error('image') aria-invalid="true" @enderror>
      <p class="mt-1.5 text-xs text-[#85868d]">JPG, PNG, or WebP; maximum size 2 MB.</p>
      @error('image')
        <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
      @enderror

      @if ($customer->image)
        <div class="mt-4 flex items-center gap-3">
          <img src="{{ Illuminate\Support\Facades\Storage::disk('public')->url($customer->image) }}" alt="{{ $customer->name }}" class="h-16 w-16 rounded-full border border-[#e8e8eb] object-cover">
          <span class="text-sm text-[#85868d]">Current profile image</span>
        </div>
      @endif
    </div>
  </div>

  <div class="mt-7 flex flex-col-reverse gap-3 border-t border-[#f0f0f2] pt-5 sm:flex-row sm:justify-end">
    <a href="{{ route('admin.customers.index') }}" class="inline-flex items-center justify-center rounded-lg border border-[#dedee2] bg-white px-5 py-2.5 text-sm font-semibold text-[#55565d] transition hover:bg-gray-50">Cancel</a>
    <button type="submit" class="inline-flex items-center justify-center rounded-lg bg-[#25262b] px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-black">
      {{ $customer->exists ? 'Save changes' : 'Create customer' }}
    </button>
  </div>
</form>
