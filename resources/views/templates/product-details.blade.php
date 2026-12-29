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
        @if ($ratingCount > 0)
          <a class="mt-2 inline-flex items-center gap-2 text-sm text-stone-700 underline-offset-4 hover:underline" href="#product-reviews">
            <span aria-label="{{ number_format((float) $ratingAverage, 1) }} out of 5 stars">★ {{ number_format((float) $ratingAverage, 1) }}</span>
            <span>{{ $ratingCount }} {{ $ratingCount === 1 ? 'rating' : 'ratings' }}</span>
          </a>
        @endif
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

    <section id="product-reviews" class="mt-16 border-t border-black/15 pt-10">
      <div class="grid gap-10 lg:grid-cols-[minmax(0,1fr)_minmax(280px,0.8fr)]">
        <div>
          <p class="eyebrow">CUSTOMER FEEDBACK</p>
          <h2 class="text-3xl font-semibold">Product reviews</h2>
          @if ($ratingCount > 0)
            <p class="mt-2 text-sm text-stone-600">★ {{ number_format((float) $ratingAverage, 1) }} average from {{ $ratingCount }} {{ $ratingCount === 1 ? 'rating' : 'ratings' }}</p>
          @endif

          <div class="mt-6 space-y-5">
            @forelse ($approvedReviews as $review)
              <article class="border-b border-black/10 pb-5">
                <div class="flex flex-wrap items-center justify-between gap-2">
                  <p class="font-semibold">{{ $review->user->name }}</p>
                  <time class="text-xs text-stone-500" datetime="{{ $review->created_at->toDateString() }}">{{ $review->created_at->format('M j, Y') }}</time>
                </div>
                @if ($review->rating)
                  <p class="mt-1 text-sm text-amber-700" aria-label="{{ $review->rating }} out of 5 stars">{{ str_repeat('★', $review->rating) }}{{ str_repeat('☆', 5 - $review->rating) }}</p>
                @endif
                @if ($review->note)
                  <p class="mt-2 whitespace-pre-line text-sm leading-6 text-stone-700">{{ $review->note }}</p>
                @endif
                @if ($review->image_path)
                  <img class="mt-3 max-h-64 max-w-full rounded-lg object-contain" src="{{ Illuminate\Support\Facades\Storage::disk('public')->url($review->image_path) }}" alt="Customer photo for {{ $product->name }} review" loading="lazy">
                @endif
              </article>
            @empty
              <p class="text-sm text-stone-600">There are no approved reviews yet. Be the first to share your experience.</p>
            @endforelse
          </div>
          <div class="mt-5">{{ $approvedReviews->links() }}</div>
        </div>

        <div class="h-fit border border-black/15 p-5 sm:p-6">
          <h3 class="text-xl font-semibold">{{ $currentReview ? 'Edit your review' : 'Write a review' }}</h3>
          <p class="mt-1 text-sm leading-6 text-stone-600">Rating, note, and photo are optional. Reviews are checked by our team before they appear publicly.</p>

          @if (session('success'))
            <p role="status" class="mt-4 rounded-md bg-emerald-50 px-3 py-2 text-sm text-emerald-800">{{ session('success') }}</p>
          @endif
          @if (session('error'))
            <p role="alert" class="mt-4 rounded-md bg-red-50 px-3 py-2 text-sm text-red-800">{{ session('error') }}</p>
          @endif
          @if ($errors->any())
            <div role="alert" class="mt-4 rounded-md bg-red-50 px-3 py-3 text-sm text-red-800">
              <ul class="list-inside list-disc space-y-1">
                @foreach ($errors->all() as $error)
                  <li>{{ $error }}</li>
                @endforeach
              </ul>
            </div>
          @endif

          @auth
            @if ($currentReview?->status === 'pending')
              <p class="mt-4 text-sm font-medium text-amber-800">Your latest changes are waiting for approval.</p>
            @endif
            <form class="mt-5 space-y-5" method="POST" enctype="multipart/form-data" action="{{ $currentReview ? route('products.reviews.update', [$product->slug, $currentReview]) : route('products.reviews.store', $product->slug) }}">
              @csrf
              @if ($currentReview)
                @method('PUT')
              @endif
              @php($selectedRating = old('rating', $currentReview?->rating))
              <fieldset>
                <legend class="mb-2 text-sm font-medium">Rating (optional)</legend>
                <div class="flex items-center gap-1" role="radiogroup" aria-label="Product rating">
                  @for ($rating = 1; $rating <= 5; $rating++)
                    <label class="cursor-pointer rounded-sm p-1 focus-within:outline focus-within:outline-2 focus-within:outline-offset-2 focus-within:outline-amber-600">
                      <input class="sr-only" type="radio" name="rating" value="{{ $rating }}" aria-label="Rate {{ $rating }} out of 5 stars" data-rating-star @checked((string) $selectedRating === (string) $rating)>
                      <span aria-hidden="true" class="text-3xl leading-none {{ $selectedRating >= $rating ? 'text-amber-500' : 'text-stone-300' }}">{{ $selectedRating >= $rating ? '★' : '☆' }}</span>
                    </label>
                  @endfor
                  <label class="ml-3 flex cursor-pointer items-center gap-2 text-xs font-normal text-stone-600">
                    <input type="radio" name="rating" value="" @checked($selectedRating === null || $selectedRating === '')>
                    No rating
                  </label>
                </div>
              </fieldset>
              <label class="block text-sm font-medium" for="review-note">Note (optional)
                <textarea id="review-note" name="note" rows="4" maxlength="3000" class="mt-2 w-full border border-black/20 bg-white px-3 py-2.5 text-sm font-normal" placeholder="Share your experience">{{ old('note', $currentReview?->note) }}</textarea>
              </label>
              <label class="block text-sm font-medium" for="review-image">Photo (optional)
                <input id="review-image" name="image" type="file" accept="image/jpeg,image/png,image/webp" class="mt-2 block w-full text-sm font-normal file:mr-3 file:border-0 file:bg-[#d8ff76] file:px-3 file:py-2">
              </label>
              @if ($currentReview?->image_path)
                <div class="flex items-center gap-3">
                  <img class="h-16 w-16 rounded border border-black/10 object-cover" src="{{ Illuminate\Support\Facades\Storage::disk('public')->url($currentReview->image_path) }}" alt="Your current review photo">
                  <label class="flex items-center gap-2 text-sm">
                    <input type="checkbox" name="remove_image" value="1" @checked(old('remove_image'))>
                    Remove current photo
                  </label>
                </div>
              @endif
              <button class="w-full bg-[#d8ff76] px-5 py-3 text-xs font-semibold tracking-widest transition hover:bg-[#c7f05e]" type="submit">
                {{ $currentReview ? 'UPDATE REVIEW' : 'SUBMIT REVIEW' }}
              </button>
            </form>
          @else
            <a class="mt-5 inline-flex bg-[#d8ff76] px-5 py-3 text-xs font-semibold tracking-widest transition hover:bg-[#c7f05e]" href="{{ route('login', ['redirect' => url()->current().'#product-reviews']) }}">LOG IN TO REVIEW</a>
          @endauth
        </div>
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

    const reviewRatingInputs = [...document.querySelectorAll('input[name="rating"]')];
    reviewRatingInputs.forEach((input) => {
      input.addEventListener('change', () => {
        const selectedRating = Number(reviewRatingInputs.find((ratingInput) => ratingInput.checked)?.value || 0);
        reviewRatingInputs.forEach((ratingInput) => {
          if (!ratingInput.hasAttribute('data-rating-star')) {
            return;
          }

          const star = ratingInput.nextElementSibling;
          const isActive = Number(ratingInput.value) <= selectedRating;
          star.textContent = isActive ? '★' : '☆';
          star.classList.toggle('text-amber-500', isActive);
          star.classList.toggle('text-stone-300', !isActive);
        });
      });
    });

  </script>
@endsection
