<form
  method="POST"
  action="{{ $attribute->exists ? route('admin.attributes.update', $attribute) : route('admin.attributes.store') }}"
  enctype="multipart/form-data"
  class="max-w-5xl rounded-xl border border-[#e8e8eb] bg-white p-5 shadow-soft md:p-7"
>
  @csrf
  @if ($attribute->exists) @method('PUT') @endif
  <div class="grid gap-5 md:grid-cols-2">
    <label class="grid gap-2 text-sm font-semibold">Name
      <input class="rounded-lg border border-[#dedee2] px-3.5 py-3 text-sm font-normal" name="name" value="{{ old('name', $attribute->name) }}" required maxlength="255">
      @error('name')<span class="text-xs text-red-700">{{ $message }}</span>@enderror
    </label>
    <label class="grid gap-2 text-sm font-semibold">Slug
      <input class="rounded-lg border border-[#dedee2] px-3.5 py-3 text-sm font-normal" name="slug" value="{{ old('slug', $attribute->slug) }}" required maxlength="255">
      @error('slug')<span class="text-xs text-red-700">{{ $message }}</span>@enderror
    </label>
    <label class="grid gap-2 text-sm font-semibold">Display type
      <select class="rounded-lg border border-[#dedee2] bg-white px-3.5 py-3 text-sm font-normal" name="type">
        @foreach (['select' => 'Dropdown', 'color' => 'Color swatches', 'button' => 'Buttons'] as $value => $label)
          <option value="{{ $value }}" @selected(old('type', $attribute->type ?? 'select') === $value)>{{ $label }}</option>
        @endforeach
      </select>
    </label>
    <label class="flex items-center gap-3 text-sm font-semibold"><input name="is_filterable" type="checkbox" value="1" @checked(old('is_filterable', $attribute->is_filterable ?? true))> Show in filters</label>
  </div>
  <section class="mt-8 border-t border-[#f0f0f2] pt-6">
    <div class="flex flex-wrap items-center justify-between gap-3">
      <div><h2 class="text-base font-semibold">Attribute values</h2><p class="mt-1 text-sm text-[#85868d]">Values may be reused on many products. Add optional swatch colors and image galleries.</p></div>
      <button id="add-value" class="rounded-lg border border-[#dedee2] px-4 py-2 text-sm font-semibold" type="button">Add value</button>
    </div>
    @error('values')<p class="mt-2 text-xs text-red-700">{{ $message }}</p>@enderror
    @error('values.*.value')<p class="mt-2 text-xs text-red-700">{{ $message }}</p>@enderror
    @error('values.*.swatch_color')<p class="mt-2 text-xs text-red-700">{{ $message }}</p>@enderror
    <div id="attribute-values" class="mt-4 grid gap-4">
      @foreach ($attribute->values as $value)
        <article class="rounded-lg border border-[#e8e8eb] p-4">
          <input type="hidden" name="values[{{ $value->id }}][id]" value="{{ $value->id }}">
          <div class="grid gap-4 sm:grid-cols-[1fr_180px_auto]">
            <label class="grid gap-2 text-sm font-semibold">Value
              <input class="rounded-lg border border-[#dedee2] px-3 py-2.5 text-sm font-normal" name="values[{{ $value->id }}][value]" value="{{ old('values.'.$value->id.'.value', $value->value) }}" required>
            </label>
            <label class="grid gap-2 text-sm font-semibold">Swatch color
              <input class="h-10 w-full rounded-lg border border-[#dedee2] px-2" name="values[{{ $value->id }}][swatch_color]" type="color" value="{{ old('values.'.$value->id.'.swatch_color', $value->swatch_color ?: '#ffffff') }}">
            </label>
            <label class="flex items-center gap-2 self-end pb-2 text-sm text-red-700"><input name="delete_values[]" type="checkbox" value="{{ $value->id }}"> Delete value</label>
          </div>
          <label class="mt-4 grid gap-2 text-sm font-semibold">Value image gallery
            <input class="block text-sm font-normal" name="values[{{ $value->id }}][images][]" type="file" accept="image/jpeg,image/png,image/webp" multiple>
          </label>
          <div class="mt-3 flex flex-wrap gap-3">
            @foreach ($value->images as $image)
              <label class="relative">
                <img class="h-20 w-20 rounded-lg object-cover" src="{{ Illuminate\Support\Facades\Storage::disk('public')->url($image->path) }}" alt="">
                <span class="mt-1 flex items-center gap-1 text-xs text-red-700"><input type="checkbox" name="values[{{ $value->id }}][delete_images][]" value="{{ $image->id }}"> Remove</span>
                @if ($image->is_primary)<span class="absolute left-1 top-1 rounded bg-black/70 px-1 text-[10px] text-white">Primary</span>@endif
              </label>
            @endforeach
          </div>
        </article>
      @endforeach
    </div>
  </section>
  <div class="mt-8 flex flex-col-reverse gap-3 border-t border-[#f0f0f2] pt-5 sm:flex-row sm:justify-end">
    <a class="rounded-lg border border-[#dedee2] px-5 py-2.5 text-center text-sm font-semibold" href="{{ route('admin.attributes.index') }}">Cancel</a>
    <button class="rounded-lg bg-[#25262b] px-5 py-2.5 text-sm font-semibold text-white" type="submit">{{ $attribute->exists ? 'Save attribute' : 'Create attribute' }}</button>
  </div>
</form>
<template id="new-attribute-value">
  <article class="rounded-lg border border-[#e8e8eb] p-4">
    <div class="grid gap-4 sm:grid-cols-[1fr_180px_auto]">
      <label class="grid gap-2 text-sm font-semibold">Value<input class="rounded-lg border border-[#dedee2] px-3 py-2.5 text-sm font-normal" name="values[__KEY__][value]" required></label>
      <label class="grid gap-2 text-sm font-semibold">Swatch color<input class="h-10 w-full rounded-lg border border-[#dedee2] px-2" name="values[__KEY__][swatch_color]" type="color" value="#ffffff"></label>
      <button class="remove-value self-end pb-2 text-sm text-red-700 underline" type="button">Remove</button>
    </div>
    <label class="mt-4 grid gap-2 text-sm font-semibold">Value image gallery<input class="block text-sm font-normal" name="values[__KEY__][images][]" type="file" accept="image/jpeg,image/png,image/webp" multiple></label>
  </article>
</template>
<script>
  let nextValueKey = {{ $attribute->values->count() + 1 }};
  document.querySelector('#add-value').addEventListener('click', () => {
    const template = document.querySelector('#new-attribute-value').innerHTML.replaceAll('__KEY__', `new-${nextValueKey++}`);
    document.querySelector('#attribute-values').insertAdjacentHTML('beforeend', template);
  });
  document.querySelector('#attribute-values').addEventListener('click', (event) => {
    const button = event.target.closest('.remove-value');
    if (button) button.closest('article').remove();
  });
</script>
