<form
  method="POST"
  action="{{ $category->exists ? route('admin.categories.update', $category) : route('admin.categories.store') }}"
  enctype="multipart/form-data"
  class="max-w-3xl rounded-xl border border-[#e8e8eb] bg-white p-5 shadow-soft md:p-7"
>
  @csrf
  @if ($category->exists)
    @method('PUT')
  @endif

  <div class="grid gap-5 md:grid-cols-2">
    <div>
      <label for="title" class="mb-2 block text-sm font-semibold text-[#34353a]">Title</label>
      <input id="title" name="title" type="text" value="{{ old('title', $category->title) }}" required maxlength="255" class="w-full rounded-lg border border-[#dedee2] bg-white px-3.5 py-3 text-sm text-[#25262b] outline-none transition focus:border-[#3e9d52] focus:ring-2 focus:ring-[#3e9d52]/15" @error('title') aria-invalid="true" @enderror>
      @error('title')
        <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
      @enderror
    </div>

    <div>
      <label for="slug" class="mb-2 block text-sm font-semibold text-[#34353a]">Slug</label>
      <input id="slug" name="slug" type="text" value="{{ old('slug', $category->slug) }}" required maxlength="255" class="w-full rounded-lg border border-[#dedee2] bg-white px-3.5 py-3 text-sm text-[#25262b] outline-none transition focus:border-[#3e9d52] focus:ring-2 focus:ring-[#3e9d52]/15" @error('slug') aria-invalid="true" @enderror>
      @error('slug')
        <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
      @enderror
      <p class="mt-1.5 text-xs text-[#85868d]">Use letters, numbers, hyphens, or underscores.</p>
    </div>

    <div class="md:col-span-2">
      <label for="image" class="mb-2 block text-sm font-semibold text-[#34353a]">Image <span class="font-normal text-[#85868d]">(optional)</span></label>
      <input id="image" name="image" type="file" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" class="block w-full rounded-lg border border-[#dedee2] bg-white text-sm text-[#55565d] file:mr-4 file:border-0 file:border-r file:border-[#dedee2] file:bg-[#f7f7f8] file:px-4 file:py-3 file:text-sm file:font-semibold file:text-[#34353a] focus:outline-none focus:ring-2 focus:ring-[#3e9d52]/20" @error('image') aria-invalid="true" @enderror>
      <p class="mt-1.5 text-xs text-[#85868d]">JPG, PNG, or WebP; maximum size 2 MB.</p>
      @error('image')
        <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
      @enderror

      @if ($category->image)
        <div class="mt-4 flex items-center gap-3">
          <img src="{{ Illuminate\Support\Facades\Storage::disk('public')->url($category->image) }}" alt="{{ $category->title }}" class="h-16 w-16 rounded-lg border border-[#e8e8eb] object-cover">
          <span class="text-sm text-[#85868d]">Current image</span>
        </div>
      @endif
    </div>

    <div class="md:col-span-2">
      <label for="note" class="mb-2 block text-sm font-semibold text-[#34353a]">Note <span class="font-normal text-[#85868d]">(optional)</span></label>
      <textarea id="note" name="note" rows="4" class="w-full resize-y rounded-lg border border-[#dedee2] bg-white px-3.5 py-3 text-sm text-[#25262b] outline-none transition focus:border-[#3e9d52] focus:ring-2 focus:ring-[#3e9d52]/15" @error('note') aria-invalid="true" @enderror>{{ old('note', $category->note) }}</textarea>
      @error('note')
        <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
      @enderror
    </div>
  </div>

  <div class="mt-7 flex flex-col-reverse gap-3 border-t border-[#f0f0f2] pt-5 sm:flex-row sm:justify-end">
    <a href="{{ route('admin.categories.index') }}" class="inline-flex items-center justify-center rounded-lg border border-[#dedee2] bg-white px-5 py-2.5 text-sm font-semibold text-[#55565d] transition hover:bg-gray-50">Cancel</a>
    <button type="submit" class="inline-flex items-center justify-center rounded-lg bg-[#25262b] px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-black">
      {{ $category->exists ? 'Save changes' : 'Create category' }}
    </button>
  </div>
</form>
