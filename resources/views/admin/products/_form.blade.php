<form
  method="POST"
  action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}"
  enctype="multipart/form-data"
  class="max-w-6xl rounded-xl border border-[#e8e8eb] bg-white p-5 shadow-soft md:p-7"
>
  @csrf
  @if ($product->exists) @method('PUT') @endif
  <div class="grid gap-5 md:grid-cols-2">
    <label class="grid gap-2 text-sm font-semibold">Product name
      <input class="rounded-lg border border-[#dedee2] px-3.5 py-3 text-sm font-normal" name="name" value="{{ old('name', $product->name) }}" maxlength="255" required>
      @error('name')<span class="text-xs text-red-700">{{ $message }}</span>@enderror
    </label>
    <label class="grid gap-2 text-sm font-semibold">Slug
      <input class="rounded-lg border border-[#dedee2] px-3.5 py-3 text-sm font-normal" name="slug" value="{{ old('slug', $product->slug) }}" maxlength="255" required>
      @error('slug')<span class="text-xs text-red-700">{{ $message }}</span>@enderror
    </label>
    <label class="grid gap-2 text-sm font-semibold">SKU / barcode
      <input class="rounded-lg border border-[#dedee2] px-3.5 py-3 text-sm font-normal" name="sku" value="{{ old('sku', $product->sku) }}" maxlength="255" required>
      @error('sku')<span class="text-xs text-red-700">{{ $message }}</span>@enderror
    </label>
    <label class="grid gap-2 text-sm font-semibold">Category
      <select class="rounded-lg border border-[#dedee2] bg-white px-3.5 py-3 text-sm font-normal" name="category_id" required>
        <option value="">Choose category</option>
        @foreach ($categories as $category)
          <option value="{{ $category->id }}" @selected(old('category_id', $product->category_id) == $category->id)>{{ $category->title }}</option>
        @endforeach
      </select>
      @error('category_id')<span class="text-xs text-red-700">{{ $message }}</span>@enderror
    </label>
    <label class="grid gap-2 text-sm font-semibold">Brand
      <input class="rounded-lg border border-[#dedee2] px-3.5 py-3 text-sm font-normal" name="brand" value="{{ old('brand', $product->brand) }}" maxlength="255">
      @error('brand')<span class="text-xs text-red-700">{{ $message }}</span>@enderror
    </label>
    <label class="grid gap-2 text-sm font-semibold">Regular price
      <input class="rounded-lg border border-[#dedee2] px-3.5 py-3 text-sm font-normal" name="regular_price" type="number" step="0.01" min="0" value="{{ old('regular_price', $product->regular_price) }}" required>
      @error('regular_price')<span class="text-xs text-red-700">{{ $message }}</span>@enderror
    </label>
    <label class="grid gap-2 text-sm font-semibold">Sale price <span class="font-normal text-[#85868d]">(optional)</span>
      <input class="rounded-lg border border-[#dedee2] px-3.5 py-3 text-sm font-normal" name="sale_price" type="number" step="0.01" min="0" value="{{ old('sale_price', $product->sale_price) }}">
      @error('sale_price')<span class="text-xs text-red-700">{{ $message }}</span>@enderror
    </label>
    <label class="grid gap-2 text-sm font-semibold">Low-stock alert level
      <input class="rounded-lg border border-[#dedee2] px-3.5 py-3 text-sm font-normal" name="low_stock_threshold" type="number" min="0" value="{{ old('low_stock_threshold', $product->low_stock_threshold ?? 5) }}" required>
      @error('low_stock_threshold')<span class="text-xs text-red-700">{{ $message }}</span>@enderror
    </label>
    <label class="grid gap-2 text-sm font-semibold">Status
      <select class="rounded-lg border border-[#dedee2] bg-white px-3.5 py-3 text-sm font-normal" name="status" required>
        @foreach (['draft' => 'Draft', 'active' => 'Active', 'archived' => 'Archived'] as $value => $label)
          <option value="{{ $value }}" @selected(old('status', $product->status ?? 'draft') === $value)>{{ $label }}</option>
        @endforeach
      </select>
      @error('status')<span class="text-xs text-red-700">{{ $message }}</span>@enderror
    </label>
    <label class="flex items-center gap-3 text-sm font-semibold">
      <input name="is_featured" type="checkbox" value="1" @checked(old('is_featured', $product->is_featured ?? false))>
      Featured product
    </label>
    <label class="grid gap-2 text-sm font-semibold md:col-span-2">Short description
      <textarea class="rounded-lg border border-[#dedee2] px-3.5 py-3 text-sm font-normal" name="short_description" rows="2" maxlength="1000">{{ old('short_description', $product->short_description) }}</textarea>
      @error('short_description')<span class="text-xs text-red-700">{{ $message }}</span>@enderror
    </label>
    <label class="grid gap-2 text-sm font-semibold md:col-span-2">Full description
      <textarea class="rounded-lg border border-[#dedee2] px-3.5 py-3 text-sm font-normal" name="description" rows="6">{{ old('description', $product->description) }}</textarea>
      @error('description')<span class="text-xs text-red-700">{{ $message }}</span>@enderror
    </label>
    <label class="grid gap-2 text-sm font-semibold">SEO title
      <input class="rounded-lg border border-[#dedee2] px-3.5 py-3 text-sm font-normal" name="seo_title" value="{{ old('seo_title', $product->seo_title) }}" maxlength="255">
      @error('seo_title')<span class="text-xs text-red-700">{{ $message }}</span>@enderror
    </label>
    <label class="grid gap-2 text-sm font-semibold">SEO description
      <textarea class="rounded-lg border border-[#dedee2] px-3.5 py-3 text-sm font-normal" name="seo_description" rows="2" maxlength="320">{{ old('seo_description', $product->seo_description) }}</textarea>
      @error('seo_description')<span class="text-xs text-red-700">{{ $message }}</span>@enderror
    </label>
  </div>

  <section class="mt-8 border-t border-[#f0f0f2] pt-6">
    <h2 class="text-base font-semibold">Product options</h2>
    <p class="mt-1 text-sm text-[#85868d]">Select reusable values such as color, size, material, and style. Add an image for each selected value on this product.</p>
    @php($selectedAttributeValueIds = collect(old('attribute_values', $product->attributeValues->modelKeys())))
    <div class="mt-4 grid gap-4 md:grid-cols-2">
      @foreach ($attributes as $attribute)
        @if ($attribute->values->isNotEmpty())
          <fieldset class="rounded-lg border border-[#e8e8eb] p-4">
            <legend class="px-1 text-sm font-semibold">{{ $attribute->name }}</legend>
            <div class="grid gap-3">
              @foreach ($attribute->values as $value)
                @php($isValueSelected = $selectedAttributeValueIds->contains($value->id))
                @php($productAttributeValue = $product->attributeValues->firstWhere('id', $value->id))
                @php($variantImagePath = $productAttributeValue?->pivot?->image_path)
                @php($removeVariantImage = collect(old('remove_attribute_images', []))->contains($value->id))
                <div class="rounded-lg bg-[#fafafa] p-3">
                  <label class="flex items-center gap-2 text-sm font-medium">
                    <input type="checkbox" name="attribute_values[]" value="{{ $value->id }}" data-attribute-value-toggle="{{ $value->id }}" @checked($isValueSelected)>
                    {{ $value->value }}
                  </label>
                  <div class="mt-3 grid gap-2 {{ $isValueSelected ? '' : 'hidden' }}" data-attribute-image-control="{{ $value->id }}">
                    <label class="grid gap-2 text-xs font-semibold">Image for {{ $attribute->name }}: {{ $value->value }}
                      <input class="block text-xs font-normal" type="file" name="attribute_images[{{ $value->id }}]" accept="image/jpeg,image/png,image/webp" data-attribute-image-upload @disabled(! $isValueSelected)>
                    </label>
                    @if ($variantImagePath)
                      <div class="flex items-center gap-3">
                        <img class="h-16 w-16 rounded object-cover" src="{{ Illuminate\Support\Facades\Storage::disk('public')->url($variantImagePath) }}" alt="{{ $attribute->name }} {{ $value->value }} image">
                        <label class="flex items-center gap-2 text-xs text-red-700">
                          <input type="checkbox" name="remove_attribute_images[]" value="{{ $value->id }}" @checked($removeVariantImage) @disabled(! $isValueSelected)>
                          Remove current image
                        </label>
                      </div>
                    @endif
                    <div class="flex flex-wrap gap-2" data-attribute-image-preview></div>
                  </div>
                </div>
              @endforeach
            </div>
          </fieldset>
        @endif
      @endforeach
    </div>
    @error('attribute_values')<p class="mt-2 text-xs text-red-700">{{ $message }}</p>@enderror
    @error('attribute_images')<p class="mt-2 text-xs text-red-700">{{ $message }}</p>@enderror
    @error('attribute_images.*')<p class="mt-2 text-xs text-red-700">{{ $message }}</p>@enderror
    @error('remove_attribute_images')<p class="mt-2 text-xs text-red-700">{{ $message }}</p>@enderror
    <a class="mt-4 inline-block text-sm font-semibold underline" href="{{ route('admin.attributes.create') }}">Create an attribute or value</a>
  </section>

  <section class="mt-8 border-t border-[#f0f0f2] pt-6">
    <h2 class="text-base font-semibold">Product gallery</h2>
    <p class="mt-1 text-sm text-[#85868d]">Upload up to 20 JPG, PNG, or WebP images. Reorder thumbnails and choose the primary image.</p>
    <input id="product-images" class="mt-4 block w-full text-sm" type="file" name="images[]" accept="image/jpeg,image/png,image/webp" multiple>
    @error('images')<p class="mt-2 text-xs text-red-700">{{ $message }}</p>@enderror
    @error('images.*')<p class="mt-2 text-xs text-red-700">{{ $message }}</p>@enderror
    <div id="product-gallery" class="mt-4 grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-5">
      @foreach ($product->images as $image)
        <div class="gallery-card rounded-lg border border-[#e8e8eb] p-2" data-existing-image>
          <input type="hidden" name="gallery_order[]" value="{{ $image->id }}">
          <img class="h-28 w-full rounded object-cover" src="{{ Illuminate\Support\Facades\Storage::disk('public')->url($image->path) }}" alt="Product image">
          <div class="mt-2 flex items-center justify-between gap-2 text-xs">
            <label class="flex items-center gap-1"><input type="radio" name="primary_image" value="{{ $image->id }}" @checked($image->is_primary)> Primary</label>
            <label class="flex items-center gap-1 text-red-700"><input type="checkbox" name="delete_images[]" value="{{ $image->id }}"> Remove</label>
          </div>
          <div class="mt-2 flex justify-end gap-3 text-xs">
            <button type="button" data-move="up">Move up</button><button type="button" data-move="down">Move down</button>
          </div>
        </div>
      @endforeach
    </div>
    @error('delete_images')<p class="mt-2 text-xs text-red-700">{{ $message }}</p>@enderror
    @error('primary_image')<p class="mt-2 text-xs text-red-700">{{ $message }}</p>@enderror
    @error('gallery_order.*')<p class="mt-2 text-xs text-red-700">{{ $message }}</p>@enderror
  </section>

  <div class="mt-8 flex flex-col-reverse gap-3 border-t border-[#f0f0f2] pt-5 sm:flex-row sm:justify-end">
    <a href="{{ route('admin.products.index') }}" class="rounded-lg border border-[#dedee2] px-5 py-2.5 text-center text-sm font-semibold">Cancel</a>
    <button class="rounded-lg bg-[#25262b] px-5 py-2.5 text-sm font-semibold text-white" type="submit">{{ $product->exists ? 'Save product' : 'Create product' }}</button>
  </div>
</form>
<script>
  document.querySelectorAll('[data-attribute-value-toggle]').forEach((checkbox) => {
    checkbox.addEventListener('change', () => {
      const control = document.querySelector(`[data-attribute-image-control="${checkbox.value}"]`);
      control?.classList.toggle('hidden', !checkbox.checked);
      control?.querySelectorAll('input').forEach((input) => {
        input.disabled = !checkbox.checked;
        if (!checkbox.checked && input.type === 'checkbox') input.checked = false;
        if (!checkbox.checked && input.type === 'file') input.value = '';
      });
    });
  });

  document.querySelectorAll('[data-attribute-image-upload]').forEach((input) => {
    input.addEventListener('change', () => {
      const preview = input.closest('[data-attribute-image-control]').querySelector('[data-attribute-image-preview]');
      preview.replaceChildren();
      const file = input.files[0];
      if (!file) return;
      const image = document.createElement('img');
      image.className = 'h-16 w-16 rounded object-cover';
      image.alt = file.name;
      image.src = URL.createObjectURL(file);
      preview.append(image);
    });
  });

  const gallery = document.querySelector('#product-gallery');
  const imageInput = document.querySelector('#product-images');

  gallery?.addEventListener('click', (event) => {
    const button = event.target.closest('[data-move]');
    if (!button) return;
    const card = button.closest('.gallery-card');
    const sibling = button.dataset.move === 'up' ? card.previousElementSibling : card.nextElementSibling;
    if (sibling) {
      button.dataset.move === 'up' ? gallery.insertBefore(card, sibling) : gallery.insertBefore(sibling, card);
    }
  });

  gallery?.addEventListener('change', (event) => {
    if (!event.target.matches('input[name="delete_images[]"]') || !event.target.checked) return;
    const card = event.target.closest('.gallery-card');
    const primary = card.querySelector('input[name="primary_image"]');
    if (!primary?.checked) return;
    primary.checked = false;
    const nextPrimary = [...gallery.querySelectorAll('input[name="primary_image"]')]
      .find((radio) => !radio.closest('.gallery-card').querySelector('input[name="delete_images[]"]:checked'));
    if (nextPrimary) nextPrimary.checked = true;
  });

  imageInput?.addEventListener('change', () => {
    gallery.querySelectorAll('[data-new-image]').forEach((image) => image.remove());
    Array.from(imageInput.files).forEach((file, index) => {
      const card = document.createElement('div');
      card.className = 'gallery-card rounded-lg border border-[#e8e8eb] p-2';
      card.dataset.newImage = '';
      const image = document.createElement('img');
      image.className = 'h-28 w-full rounded object-cover';
      image.alt = file.name;
      image.src = URL.createObjectURL(file);
      const order = document.createElement('input');
      order.type = 'hidden';
      order.name = 'gallery_order[]';
      order.value = `new-${index}`;
      const label = document.createElement('label');
      label.className = 'mt-2 flex items-center gap-1 text-xs';
      const radio = document.createElement('input');
      radio.type = 'radio';
      radio.name = 'primary_image';
      radio.value = `new-${index}`;
      radio.checked = !gallery.querySelector('input[name="primary_image"]:checked');
      label.append(radio, document.createTextNode('Primary'));
      const controls = document.createElement('div');
      controls.className = 'mt-2 flex justify-end gap-3 text-xs';
      controls.innerHTML = '<button type="button" data-move="up">Move up</button><button type="button" data-move="down">Move down</button>';
      card.append(image, order, label, controls);
      gallery.append(card);
    });
  });
</script>
