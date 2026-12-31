<form
  method="POST"
  action="{{ $article->exists ? route('admin.articles.update', $article) : route('admin.articles.store') }}"
  class="max-w-3xl rounded-xl border border-[#e8e8eb] bg-white p-5 shadow-soft md:p-7"
>
  @csrf
  @if ($article->exists)
    @method('PUT')
  @endif

  <div class="grid gap-5">
    <div>
      <label for="title" class="mb-2 block text-sm font-semibold text-[#34353a]">Title</label>
      <input id="title" name="title" type="text" value="{{ old('title', $article->title) }}" required maxlength="255" class="w-full rounded-lg border border-[#dedee2] bg-white px-3.5 py-3 text-sm text-[#25262b] outline-none transition focus:border-[#3e9d52] focus:ring-2 focus:ring-[#3e9d52]/15" @error('title') aria-invalid="true" @enderror>
      @error('title')<p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>@enderror
    </div>

    <div>
      <label for="slug" class="mb-2 block text-sm font-semibold text-[#34353a]">Slug</label>
      <input id="slug" name="slug" type="text" value="{{ old('slug', $article->slug) }}" required maxlength="255" class="w-full rounded-lg border border-[#dedee2] bg-white px-3.5 py-3 text-sm text-[#25262b] outline-none transition focus:border-[#3e9d52] focus:ring-2 focus:ring-[#3e9d52]/15" @error('slug') aria-invalid="true" @enderror>
      <p class="mt-1.5 text-xs text-[#85868d]">Use letters, numbers, hyphens or underscores.</p>
      @error('slug')<p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>@enderror
    </div>

    <div>
      <label for="description" class="mb-2 block text-sm font-semibold text-[#34353a]">Description</label>
      <textarea id="description" name="description" rows="8" required class="w-full resize-y rounded-lg border border-[#dedee2] bg-white px-3.5 py-3 text-sm leading-6 text-[#25262b] outline-none transition focus:border-[#3e9d52] focus:ring-2 focus:ring-[#3e9d52]/15" @error('description') aria-invalid="true" @enderror>{{ old('description', $article->description) }}</textarea>
      @error('description')<p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>@enderror
    </div>

    <div>
      <x-admin.media-picker name="image" :media-images="$mediaImages" :selected="$article->image" label="Article image (optional)" />
      @can('media.view')<a class="mt-2 inline-block text-xs font-semibold text-[#55565d] underline underline-offset-4" href="{{ route('admin.media.index') }}">Upload or manage images in Media library</a>@endcan
      @error('image')<p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>@enderror
    </div>
  </div>

  <div class="mt-7 flex flex-col-reverse gap-3 border-t border-[#f0f0f2] pt-5 sm:flex-row sm:justify-end">
    <a href="{{ route('admin.articles.index') }}" class="inline-flex items-center justify-center rounded-lg border border-[#dedee2] bg-white px-5 py-2.5 text-sm font-semibold text-[#55565d] transition hover:bg-gray-50">Cancel</a>
    <button type="submit" class="inline-flex items-center justify-center rounded-lg bg-[#25262b] px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-black">
      {{ $article->exists ? 'Save changes' : 'Create article' }}
    </button>
  </div>
</form>
