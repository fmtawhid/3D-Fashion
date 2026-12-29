@props([
    'name',
    'mediaImages' => [],
    'selected' => null,
    'multiple' => false,
    'label' => 'Choose image',
    'oldKey' => null,
    'disabled' => false,
    'showDetails' => true,
])

@php
    $currentSelection = old($oldKey ?? $name, $selected);
    $selectedPaths = collect(is_array($currentSelection) ? $currentSelection : [$currentSelection])
        ->filter(fn ($path) => is_string($path) && $path !== '')
        ->values()
        ->all();
    $selectedImages = collect($mediaImages)
        ->filter(fn (array $image): bool => in_array($image['path'], $selectedPaths, true))
        ->values();
    $previewImage = $selectedImages->first();
    $inputName = $multiple ? $name.'[]' : $name;
@endphp

<fieldset class="mt-3" data-media-picker data-multiple="{{ $multiple ? 'true' : 'false' }}">
  <legend class="mb-2 text-xs font-semibold text-[#55565d]">{{ $label }}</legend>
  <div class="flex items-center gap-3 rounded-lg border border-[#e8e8eb] bg-white p-3">
    <img
      data-media-selected-image
      class="{{ $previewImage ? '' : 'hidden' }} h-16 w-16 shrink-0 rounded-lg border border-[#e8e8eb] bg-[#f7f7f8] object-contain p-1"
      @if ($previewImage) src="{{ $previewImage['url'] }}" alt="{{ $previewImage['name'] }}" @endif
    >
    <div class="min-w-0 flex-1">
      <p data-media-selected-name title="{{ $multiple ? '' : ($previewImage['name'] ?? '') }}" aria-live="polite" class="truncate text-sm font-semibold text-[#34353a]">
        @if ($multiple)
          {{ $selectedImages->isEmpty() ? 'No images selected' : $selectedImages->count().' images selected' }}
        @else
          {{ Illuminate\Support\Str::limit($previewImage['name'] ?? 'No image selected', 24) }}
        @endif
      </p>
      <p data-media-selected-detail title="{{ $previewImage['path'] ?? '' }}" class="{{ $showDetails ? '' : 'hidden' }} mt-1 truncate text-xs text-[#85868d]">
        @if ($multiple && $previewImage)
          {{ Illuminate\Support\Str::limit($previewImage['name'], 24) }}
        @elseif (! $multiple && $previewImage)
          {{ Illuminate\Support\Str::limit($previewImage['path'], 40) }}
        @else
          Select an image from the Media library.
        @endif
      </p>
    </div>
    <button
      type="button"
      data-media-open
      @disabled($disabled)
      class="shrink-0 rounded-lg border border-[#dedee2] px-4 py-2.5 text-sm font-semibold text-[#34353a] transition hover:border-[#3e9d52] hover:text-[#287a3a] disabled:cursor-not-allowed disabled:opacity-50"
    >
      {{ $multiple ? 'Choose images' : 'Choose image' }}
    </button>
  </div>

  <dialog
    data-media-dialog
    aria-label="{{ $label }} media picker"
    class="m-auto max-h-[85vh] w-11/12 max-w-5xl rounded-2xl border-0 bg-white p-0 shadow-2xl backdrop:bg-black/60"
  >
    <div class="flex max-h-[85vh] flex-col">
      <div class="flex items-center justify-between gap-4 border-b border-[#ededf0] px-5 py-4">
        <div>
          <h2 class="text-base font-semibold text-[#25262b]">{{ $label }}</h2>
          <p class="mt-1 text-xs text-[#85868d]">
            {{ $multiple ? 'Select one or more images from your library.' : 'Choose one image from your library.' }}
          </p>
        </div>
        <button
          type="button"
          data-media-close
          class="grid h-9 w-9 shrink-0 place-items-center rounded-lg border border-[#e8e8eb] text-lg text-[#686970] transition hover:bg-[#f7f7f8]"
          aria-label="Close image picker"
        >&times;</button>
      </div>

      <div class="overflow-y-auto p-4 sm:p-5">
        <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5">
          @unless ($multiple)
            <label class="flex min-h-32 cursor-pointer flex-col items-center justify-center gap-2 rounded-xl border border-dashed border-[#dedee2] bg-[#fafafa] p-3 text-center text-sm text-[#686970] transition hover:border-[#9ca18f] has-[:checked]:border-[#3e9d52] has-[:checked]:bg-[#f3faf4] has-[:checked]:ring-1 has-[:checked]:ring-[#3e9d52]">
              <input
                class="sr-only"
                data-media-option
                type="radio"
                name="{{ $inputName }}"
                value=""
                data-name=""
                @checked($selectedPaths === [])
                @disabled($disabled)
              >
              <span class="text-2xl" aria-hidden="true">&times;</span>
              No image
            </label>
          @endunless
          @foreach ($mediaImages as $image)
            <label class="cursor-pointer rounded-xl border border-[#e8e8eb] bg-white p-2 transition hover:border-[#9ca18f] has-[:checked]:border-[#3e9d52] has-[:checked]:bg-[#f3faf4] has-[:checked]:ring-1 has-[:checked]:ring-[#3e9d52]">
              <input
                class="sr-only"
                data-media-option
                type="{{ $multiple ? 'checkbox' : 'radio' }}"
                name="{{ $inputName }}"
                value="{{ $image['path'] }}"
                data-name="{{ $image['name'] }}"
                data-url="{{ $image['url'] }}"
                @checked(in_array($image['path'], $selectedPaths, true))
                @disabled($disabled)
              >
              <img class="aspect-square w-full rounded-lg bg-[#f7f7f8] object-contain" src="{{ $image['url'] }}" alt="" loading="lazy">
              <span class="mt-2 block truncate text-center text-xs text-[#686970]" title="{{ $image['name'] }}">{{ Illuminate\Support\Str::limit($image['name'], 24) }}</span>
            </label>
          @endforeach
        </div>
        @if ($mediaImages === [])
          <p class="rounded-lg border border-dashed border-[#dedee2] px-4 py-8 text-center text-sm text-[#85868d]">No images are available. Upload images to the Media library first.</p>
        @endif
      </div>

      <div class="flex justify-end border-t border-[#ededf0] px-5 py-4">
        <button type="button" data-media-close class="rounded-lg bg-[#25262b] px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-black">
          Done
        </button>
      </div>
    </div>
  </dialog>
</fieldset>

@once
  <script>
    const compactImageName = (name) => {
      const characters = Array.from(name);

      return characters.length > 24 ? `${characters.slice(0, 21).join('')}...` : name;
    };

    document.addEventListener('click', (event) => {
      const target = event.target instanceof Element ? event.target : null;

      if (!target) {
        return;
      }

      const openButton = target.closest('[data-media-open]');

      if (openButton) {
        openButton.closest('[data-media-picker]')?.querySelector('[data-media-dialog]')?.showModal();
        return;
      }

      const closeButton = target.closest('[data-media-close]');

      if (closeButton) {
        closeButton.closest('[data-media-dialog]')?.close();
        return;
      }

      if (target.matches('[data-media-dialog]')) {
        target.close();
      }
    });

    document.addEventListener('change', (event) => {
      const input = event.target;

      if (!(input instanceof HTMLInputElement) || !input.matches('[data-media-option]')) {
        return;
      }

      const picker = input.closest('[data-media-picker]');
      const chosenOptions = [...picker.querySelectorAll('[data-media-option]:checked')];
      const selectedOptions = chosenOptions.filter((option) => option.value !== '');
      const previewOption = selectedOptions[0];
      const previewImage = picker.querySelector('[data-media-selected-image]');
      const selectedName = picker.querySelector('[data-media-selected-name]');
      const selectedDetail = picker.querySelector('[data-media-selected-detail]');
      const isMultiple = picker.dataset.multiple === 'true';

      if (previewOption) {
        previewImage.src = previewOption.dataset.url;
        previewImage.alt = previewOption.dataset.name;
        previewImage.hidden = false;
        selectedDetail.textContent = compactImageName(previewOption.dataset.name);
        selectedDetail.title = previewOption.dataset.name;
      } else {
        previewImage.removeAttribute('src');
        previewImage.alt = '';
        previewImage.hidden = true;
        selectedDetail.textContent = 'Select an image from the Media library.';
        selectedDetail.removeAttribute('title');
      }

      selectedName.textContent = isMultiple
        ? `${selectedOptions.length} ${selectedOptions.length === 1 ? 'image' : 'images'} selected`
        : (previewOption ? compactImageName(previewOption.dataset.name) : 'No image selected');
      selectedName.title = isMultiple ? '' : (previewOption?.dataset.name || '');

      if (input.type === 'radio') {
        input.closest('[data-media-dialog]').close();
      }
    });
  </script>
@endonce
