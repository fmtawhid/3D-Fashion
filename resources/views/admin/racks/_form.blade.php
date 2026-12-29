<form
  method="POST"
  action="{{ $rack->exists ? route('admin.racks.update', $rack) : route('admin.racks.store') }}"
  class="max-w-3xl rounded-xl border border-[#e8e8eb] bg-white p-5 shadow-soft md:p-7"
>
  @csrf
  @if ($rack->exists)
    @method('PUT')
  @endif

  <div class="grid gap-5 md:grid-cols-2">
    <div>
      <label for="name" class="mb-2 block text-sm font-semibold text-[#34353a]">Rack name</label>
      <input id="name" name="name" type="text" value="{{ old('name', $rack->name) }}" required maxlength="255" class="w-full rounded-lg border border-[#dedee2] bg-white px-3.5 py-3 text-sm text-[#25262b] outline-none transition focus:border-[#3e9d52] focus:ring-2 focus:ring-[#3e9d52]/15" @error('name') aria-invalid="true" @enderror>
      @error('name')<p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>@enderror
    </div>
    <div>
      <label for="product_id" class="mb-2 block text-sm font-semibold text-[#34353a]">Product</label>
      <select id="product_id" name="product_id" required class="w-full rounded-lg border border-[#dedee2] bg-white px-3.5 py-3 text-sm text-[#25262b] outline-none transition focus:border-[#3e9d52] focus:ring-2 focus:ring-[#3e9d52]/15" @error('product_id') aria-invalid="true" @enderror>
        <option value="">Choose a product</option>
        @foreach ($products as $product)
          <option value="{{ $product->id }}" @selected((string) old('product_id', $rack->product_id) === (string) $product->id)>{{ $product->name }} ({{ $product->sku }})</option>
        @endforeach
      </select>
      @error('product_id')<p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>@enderror
    </div>

    <div>
      <x-admin.media-picker name="image_one" :media-images="$mediaImages" :selected="$rack->image_one" :show-details="false" label="Image 1 (optional)" />
      @error('image_one')<p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>@enderror
    </div>
    <div>
      <x-admin.media-picker name="image_two" :media-images="$mediaImages" :selected="$rack->image_two" :show-details="false" label="Image 2 (optional)" />
      @error('image_two')<p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>@enderror
    </div>
  </div>

  @if ($products->isEmpty())
    <p class="mt-5 rounded-lg border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800">Create a product before adding a rack.</p>
  @endif

  <div class="mt-7 flex flex-col-reverse gap-3 border-t border-[#f0f0f2] pt-5 sm:flex-row sm:justify-end">
    <a href="{{ route('admin.racks.index') }}" class="inline-flex items-center justify-center rounded-lg border border-[#dedee2] bg-white px-5 py-2.5 text-sm font-semibold text-[#55565d] transition hover:bg-gray-50">Cancel</a>
    <button type="submit" @disabled($products->isEmpty()) class="inline-flex items-center justify-center rounded-lg bg-[#25262b] px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-black disabled:cursor-not-allowed disabled:opacity-50">
      {{ $rack->exists ? 'Save changes' : 'Create rack' }}
    </button>
  </div>
</form>
