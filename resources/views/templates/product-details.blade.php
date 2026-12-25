@extends('layouts.master')
@section('title', $product->seo_title ?: $product->name.' — OriLove')
@section('content')
  <main class="page-wrap">
    <p class="eyebrow"><a class="text-black/60 no-underline" href="{{ route('shop') }}">SHOP</a> / {{ strtoupper($product->category->title) }}</p>
    <section class="grid gap-10 lg:grid-cols-2 lg:gap-16">
      <div>
        <div class="relative grid min-h-[420px] place-items-center bg-[#d4d7cc] p-8 sm:min-h-[600px]">
          <img id="product-main-image" class="max-h-[560px] w-full object-contain mix-blend-multiply" src="{{ $galleryImages[0] }}" alt="{{ $product->name }}">
          @if (count($galleryImages) > 1)
            <button id="product-image-previous" class="absolute left-3 top-1/2 grid h-10 w-10 -translate-y-1/2 place-items-center rounded-full bg-white/80 text-xl shadow transition hover:bg-white focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-black" type="button" aria-label="Previous product image">
              <span aria-hidden="true">&larr;</span>
            </button>
            <button id="product-image-next" class="absolute right-3 top-1/2 grid h-10 w-10 -translate-y-1/2 place-items-center rounded-full bg-white/80 text-xl shadow transition hover:bg-white focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-black" type="button" aria-label="Next product image">
              <span aria-hidden="true">&rarr;</span>
            </button>
          @endif
        </div>
        <div id="product-thumbnails" class="mt-3 flex gap-3 overflow-x-auto">
          @foreach ($galleryImages as $index => $image)
            <button type="button" data-gallery-index="{{ $index }}" data-gallery-image="{{ $image }}" aria-label="Show product image {{ $index + 1 }}" aria-current="{{ $index === 0 ? 'true' : 'false' }}" class="h-20 w-20 shrink-0 border {{ $index === 0 ? 'border-black' : 'border-black/15' }} p-1">
              <img src="{{ $image }}" alt="" class="h-full w-full object-cover">
            </button>
          @endforeach
        </div>
      </div>
      <div class="flex flex-col justify-center py-4">
        <p class="eyebrow">{{ $product->brand ?: $product->category->title }}</p>
        <h1 class="page-heading">{{ $product->name }}</h1>
        @if ($product->brand)
          <p class="text-sm text-stone-600">{{ $product->brand }} <span class="px-1">/</span> SKU {{ $product->sku }}</p>
        @endif
        <div class="mt-5 flex items-center gap-3 text-2xl font-medium">
          @if ($product->sale_price !== null)
            <span>৳{{ number_format((float) $product->sale_price, 2) }}</span>
            <del class="text-base text-stone-500">৳{{ number_format((float) $product->regular_price, 2) }}</del>
          @else
            <span>৳{{ number_format((float) $product->regular_price, 2) }}</span>
          @endif
        </div>
        <p class="mt-4 text-sm {{ $stock > 0 ? 'text-emerald-800' : 'text-red-700' }}" aria-live="polite">
          {{ $stock > 0 ? $stock.' in stock' : 'Currently out of stock' }}
        </p>
        @if ($product->short_description)
          <p class="mt-6 max-w-lg text-sm leading-7 text-stone-600">{{ $product->short_description }}</p>
        @endif

        <form class="mt-8 grid max-w-md gap-6" method="POST" action="{{ route('cart.items.store', $product) }}">
          @csrf
          @foreach ($attributeGroups as $values)
            @php($attribute = $values->first()->attribute)
            <fieldset class="grid gap-2">
              <legend class="text-xs font-semibold uppercase tracking-wider">{{ $attribute->name }}</legend>
              <div class="flex flex-wrap gap-2">
                @foreach ($values as $value)
                  <label class="cursor-pointer">
                    <input
                      class="peer sr-only"
                      type="radio"
                      name="attribute_values[{{ $attribute->id }}]"
                      value="{{ $value->id }}"
                      data-variant-image="{{ $value->pivot->image_path ? Illuminate\Support\Facades\Storage::disk('public')->url($value->pivot->image_path) : '' }}"
                      data-variant-type="{{ $attribute->type }}"
                      data-variant-name="{{ $attribute->name }}"
                      required
                    >
                    <span class="inline-flex min-h-10 items-center gap-2 border border-black/20 px-3 py-2 text-sm peer-checked:border-black peer-checked:bg-black peer-checked:text-white">
                      @if ($attribute->type === 'color' && $value->swatch_color)
                        <span class="h-4 w-4 rounded-full border border-black/15" style="background-color: {{ $value->swatch_color }}"></span>
                      @endif
                      {{ $value->value }}
                    </span>
                  </label>
                @endforeach
              </div>
              @error('attribute_values')
                <p class="text-xs text-red-700">{{ $message }}</p>
              @enderror
            </fieldset>
          @endforeach

          <label class="grid max-w-36 gap-2 text-xs font-semibold uppercase tracking-wider">Quantity
            <input class="border border-black/20 bg-transparent px-4 py-3 text-sm font-normal" name="quantity" type="number" min="1" max="{{ max(1, $stock) }}" value="1" required @disabled($stock < 1)>
          </label>
          <button class="rounded-full bg-[#d8ff76] px-7 py-4 text-xs font-semibold tracking-widest transition hover:bg-[#c7f05e] disabled:cursor-not-allowed disabled:opacity-50" type="submit" @disabled($stock < 1)>
            {{ $stock > 0 ? 'ADD TO BAG' : 'OUT OF STOCK' }}
          </button>
          @error('quantity')
            <p class="text-sm text-red-700">{{ $message }}</p>
          @enderror
          @error('product')
            <p class="text-sm text-red-700">{{ $message }}</p>
          @enderror
        </form>
        @if ($product->description)
          <div class="mt-8 border-t border-black/15 pt-5 text-sm leading-7 text-stone-600">{{ $product->description }}</div>
        @endif
      </div>
    </section>
  </main>
  <script>
    const mainImage = document.querySelector('#product-main-image');
    const thumbnails = document.querySelector('#product-thumbnails');
    const galleryImages = @json($galleryImages);
    const galleryButtons = [...thumbnails.querySelectorAll('[data-gallery-image]')];
    let activeImageIndex = 0;

    function showProductImage(index) {
      if (galleryButtons.length === 0) {
        return;
      }

      activeImageIndex = (index + galleryButtons.length) % galleryButtons.length;
      const activeButton = galleryButtons[activeImageIndex];
      mainImage.src = activeButton.dataset.galleryImage;

      galleryButtons.forEach((button, buttonIndex) => {
        const isActive = buttonIndex === activeImageIndex;
        button.classList.toggle('border-black', isActive);
        button.classList.toggle('border-black/15', !isActive);
        button.setAttribute('aria-current', String(isActive));
      });
    }

    thumbnails.addEventListener('click', (event) => {
      const button = event.target.closest('[data-gallery-image]');
      if (button) showProductImage(Number(button.dataset.galleryIndex));
    });

    function updateSelectedVariantImage() {
      const selectedInputs = [...document.querySelectorAll('[data-variant-image]:checked')];
      const selectedColor = selectedInputs.find((input) =>
        (input.dataset.variantType === 'color' || input.dataset.variantName.toLowerCase() === 'color')
        && input.dataset.variantImage
      );
      const selectedImage = selectedColor?.dataset.variantImage
        || selectedInputs.find((input) => input.dataset.variantImage)?.dataset.variantImage;

      if (selectedImage) {
        const selectedImageIndex = galleryImages.indexOf(selectedImage);
        if (selectedImageIndex !== -1) {
          showProductImage(selectedImageIndex);
        }
      }
    }

    document.querySelector('#product-image-previous')?.addEventListener('click', () => {
      showProductImage(activeImageIndex - 1);
    });
    document.querySelector('#product-image-next')?.addEventListener('click', () => {
      showProductImage(activeImageIndex + 1);
    });

    document.querySelectorAll('[data-variant-image]').forEach((input) => {
      input.addEventListener('change', updateSelectedVariantImage);
    });

  </script>
@endsection
