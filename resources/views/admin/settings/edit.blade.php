@extends('layouts.admin-master')

@section('title', 'Store Settings')

@section('content')
  @php
    $socialLinks = old('social_links', $setting->socialLinks
      ->map(fn ($socialLink) => $socialLink->only(['name', 'icon', 'link']))
      ->all());

    if ($socialLinks === []) {
      $socialLinks = [['name' => '', 'icon' => '', 'link' => '']];
    }
  @endphp

  <div class="px-5 pb-10 pt-7 md:px-8 xl:px-10">
    <div class="mb-7">
      <h1 class="text-[27px] font-bold tracking-tight text-[#25262b]">Store settings</h1>
      <p class="mt-1 text-[15px] text-[#85868d]">Manage your storefront identity and contact information.</p>
    </div>

    @if (session('success'))
      <div role="status" class="mb-5 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">
        {{ session('success') }}
      </div>
    @endif

    <form method="POST" action="{{ route('admin.settings.update') }}" class="space-y-6">
      @csrf
      @method('PUT')

      <section class="rounded-xl border border-[#e8e8eb] bg-white p-5 shadow-soft md:p-7">
        <h2 class="text-lg font-semibold text-[#25262b]">Store identity</h2>
        <div class="mt-5 grid gap-5 md:grid-cols-2">
          <div>
            <label for="name" class="mb-2 block text-sm font-semibold text-[#34353a]">Store name</label>
            <input id="name" name="name" type="text" value="{{ old('name', $setting->name) }}" required maxlength="255" class="w-full rounded-lg border border-[#dedee2] bg-white px-3.5 py-3 text-sm outline-none focus:border-[#3e9d52] focus:ring-2 focus:ring-[#3e9d52]/15" @error('name') aria-invalid="true" @enderror>
            @error('name')<p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>@enderror
          </div>

          <div>
            <label for="tagline" class="mb-2 block text-sm font-semibold text-[#34353a]">Tagline</label>
            <input id="tagline" name="tagline" type="text" value="{{ old('tagline', $setting->tagline) }}" maxlength="255" class="w-full rounded-lg border border-[#dedee2] bg-white px-3.5 py-3 text-sm outline-none focus:border-[#3e9d52] focus:ring-2 focus:ring-[#3e9d52]/15" @error('tagline') aria-invalid="true" @enderror>
            @error('tagline')<p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>@enderror
          </div>

          <div class="md:col-span-2">
            <label for="description" class="mb-2 block text-sm font-semibold text-[#34353a]">Description</label>
            <textarea id="description" name="description" rows="4" class="w-full resize-y rounded-lg border border-[#dedee2] bg-white px-3.5 py-3 text-sm outline-none focus:border-[#3e9d52] focus:ring-2 focus:ring-[#3e9d52]/15" @error('description') aria-invalid="true" @enderror>{{ old('description', $setting->description) }}</textarea>
            @error('description')<p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>@enderror
          </div>

          <div>
            <x-admin.media-picker name="logo" :media-images="$mediaImages" :selected="$setting->logo" label="Logo" />
            @can('media.view')<a class="mt-2 inline-block text-xs font-semibold underline" href="{{ route('admin.media.index') }}">Upload or manage images in Media library</a>@endcan
            @error('logo')<p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>@enderror
          </div>

          <div>
            <x-admin.media-picker name="favicon" :media-images="$mediaImages" :selected="$setting->favicon" label="Favicon" />
            @can('media.view')<a class="mt-2 inline-block text-xs font-semibold underline" href="{{ route('admin.media.index') }}">Upload or manage images in Media library</a>@endcan
            @error('favicon')<p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>@enderror
          </div>
        </div>
      </section>

      <section class="rounded-xl border border-[#e8e8eb] bg-white p-5 shadow-soft md:p-7">
        <h2 class="text-lg font-semibold text-[#25262b]">Contact details</h2>
        <div class="mt-5 grid gap-5 md:grid-cols-2">
          <div>
            <label for="phone" class="mb-2 block text-sm font-semibold text-[#34353a]">Phone</label>
            <input id="phone" name="phone" type="text" value="{{ old('phone', $setting->phone) }}" maxlength="50" class="w-full rounded-lg border border-[#dedee2] bg-white px-3.5 py-3 text-sm outline-none focus:border-[#3e9d52] focus:ring-2 focus:ring-[#3e9d52]/15" @error('phone') aria-invalid="true" @enderror>
            @error('phone')<p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>@enderror
          </div>

          <div>
            <label for="email" class="mb-2 block text-sm font-semibold text-[#34353a]">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email', $setting->email) }}" maxlength="255" class="w-full rounded-lg border border-[#dedee2] bg-white px-3.5 py-3 text-sm outline-none focus:border-[#3e9d52] focus:ring-2 focus:ring-[#3e9d52]/15" @error('email') aria-invalid="true" @enderror>
            @error('email')<p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>@enderror
          </div>

          <div>
            <label for="whatsapp" class="mb-2 block text-sm font-semibold text-[#34353a]">WhatsApp</label>
            <input id="whatsapp" name="whatsapp" type="text" value="{{ old('whatsapp', $setting->whatsapp) }}" maxlength="50" class="w-full rounded-lg border border-[#dedee2] bg-white px-3.5 py-3 text-sm outline-none focus:border-[#3e9d52] focus:ring-2 focus:ring-[#3e9d52]/15" @error('whatsapp') aria-invalid="true" @enderror>
            @error('whatsapp')<p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>@enderror
          </div>

          <div>
            <label for="google_maps_url" class="mb-2 block text-sm font-semibold text-[#34353a]">Google Maps URL</label>
            <input id="google_maps_url" name="google_maps_url" type="url" value="{{ old('google_maps_url', $setting->google_maps_url) }}" maxlength="2048" class="w-full rounded-lg border border-[#dedee2] bg-white px-3.5 py-3 text-sm outline-none focus:border-[#3e9d52] focus:ring-2 focus:ring-[#3e9d52]/15" @error('google_maps_url') aria-invalid="true" @enderror>
            @error('google_maps_url')<p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>@enderror
          </div>

          <div class="md:col-span-2">
            <label for="address" class="mb-2 block text-sm font-semibold text-[#34353a]">Address</label>
            <textarea id="address" name="address" rows="3" class="w-full resize-y rounded-lg border border-[#dedee2] bg-white px-3.5 py-3 text-sm outline-none focus:border-[#3e9d52] focus:ring-2 focus:ring-[#3e9d52]/15" @error('address') aria-invalid="true" @enderror>{{ old('address', $setting->address) }}</textarea>
            @error('address')<p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>@enderror
          </div>
        </div>
      </section>

      <section class="rounded-xl border border-[#e8e8eb] bg-white p-5 shadow-soft md:p-7">
        <h2 class="text-lg font-semibold text-[#25262b]">Loyalty wallet</h2>
        <p class="mt-1 text-sm text-[#85868d]">Customers earn coins after delivery. Coins can only reduce shipping charges.</p>
        <div class="mt-5 grid gap-5 md:grid-cols-2">
          <div>
            <label for="coin_earning_purchase_amount" class="mb-2 block text-sm font-semibold text-[#34353a]">Eligible purchase amount (৳)</label>
            <input id="coin_earning_purchase_amount" name="coin_earning_purchase_amount" type="number" step="0.01" min="0.01" max="10000000" value="{{ old('coin_earning_purchase_amount', $setting->coin_earning_purchase_amount ?? '100.00') }}" required class="w-full rounded-lg border border-[#dedee2] bg-white px-3.5 py-3 text-sm outline-none focus:border-[#3e9d52] focus:ring-2 focus:ring-[#3e9d52]/15" @error('coin_earning_purchase_amount') aria-invalid="true" @enderror>
            @error('coin_earning_purchase_amount')<p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>@enderror
          </div>
          <div>
            <label for="coin_earning_coins" class="mb-2 block text-sm font-semibold text-[#34353a]">Coins earned for that amount</label>
            <input id="coin_earning_coins" name="coin_earning_coins" type="number" step="1" min="1" max="1000000" value="{{ old('coin_earning_coins', $setting->coin_earning_coins ?? 10) }}" required class="w-full rounded-lg border border-[#dedee2] bg-white px-3.5 py-3 text-sm outline-none focus:border-[#3e9d52] focus:ring-2 focus:ring-[#3e9d52]/15" @error('coin_earning_coins') aria-invalid="true" @enderror>
            @error('coin_earning_coins')<p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>@enderror
          </div>
          <div>
            <label for="coin_redemption_coins" class="mb-2 block text-sm font-semibold text-[#34353a]">Coins required for shipping discount</label>
            <input id="coin_redemption_coins" name="coin_redemption_coins" type="number" step="1" min="1" max="1000000" value="{{ old('coin_redemption_coins', $setting->coin_redemption_coins ?? 10) }}" required class="w-full rounded-lg border border-[#dedee2] bg-white px-3.5 py-3 text-sm outline-none focus:border-[#3e9d52] focus:ring-2 focus:ring-[#3e9d52]/15" @error('coin_redemption_coins') aria-invalid="true" @enderror>
            @error('coin_redemption_coins')<p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>@enderror
          </div>
          <div>
            <label for="coin_redemption_amount" class="mb-2 block text-sm font-semibold text-[#34353a]">Shipping discount amount (৳)</label>
            <input id="coin_redemption_amount" name="coin_redemption_amount" type="number" step="0.01" min="0.01" max="10000000" value="{{ old('coin_redemption_amount', $setting->coin_redemption_amount ?? '1.00') }}" required class="w-full rounded-lg border border-[#dedee2] bg-white px-3.5 py-3 text-sm outline-none focus:border-[#3e9d52] focus:ring-2 focus:ring-[#3e9d52]/15" @error('coin_redemption_amount') aria-invalid="true" @enderror>
            @error('coin_redemption_amount')<p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>@enderror
          </div>
        </div>
      </section>

      <section class="rounded-xl border border-[#e8e8eb] bg-white p-5 shadow-soft md:p-7">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
          <div>
            <h2 class="text-lg font-semibold text-[#25262b]">Social links</h2>
            <p class="mt-1 text-sm text-[#85868d]">Add a platform name, Font Awesome icon class, and profile URL.</p>
          </div>
          <button id="add-social-link" type="button" class="inline-flex items-center justify-center rounded-lg border border-[#dedee2] bg-white px-4 py-2.5 text-sm font-semibold text-[#34353a] transition hover:bg-gray-50">Add social link</button>
        </div>

        @error('social_links')
          <p class="mt-3 text-sm text-red-600">{{ $message }}</p>
        @enderror

        <div id="social-links" data-next-index="{{ count($socialLinks) }}" class="mt-5 space-y-4">
          @foreach ($socialLinks as $index => $socialLink)
            <div data-social-row class="grid gap-4 rounded-lg border border-[#ededf0] p-4 md:grid-cols-[1fr_1fr_2fr_auto]">
              <div>
                <label for="social-name-{{ $index }}" class="mb-2 block text-xs font-semibold text-[#55565d]">Name</label>
                <input id="social-name-{{ $index }}" name="social_links[{{ $index }}][name]" type="text" value="{{ $socialLink['name'] ?? '' }}" maxlength="255" placeholder="Instagram" class="w-full rounded-lg border border-[#dedee2] px-3 py-2.5 text-sm outline-none focus:border-[#3e9d52] focus:ring-2 focus:ring-[#3e9d52]/15">
                @error("social_links.$index.name")<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
              </div>
              <div>
                <label for="social-icon-{{ $index }}" class="mb-2 block text-xs font-semibold text-[#55565d]">Icon class</label>
                <input id="social-icon-{{ $index }}" name="social_links[{{ $index }}][icon]" type="text" value="{{ $socialLink['icon'] ?? '' }}" maxlength="255" placeholder="fa-brands fa-instagram" class="w-full rounded-lg border border-[#dedee2] px-3 py-2.5 text-sm outline-none focus:border-[#3e9d52] focus:ring-2 focus:ring-[#3e9d52]/15">
                @error("social_links.$index.icon")<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
              </div>
              <div>
                <label for="social-link-{{ $index }}" class="mb-2 block text-xs font-semibold text-[#55565d]">Profile URL</label>
                <input id="social-link-{{ $index }}" name="social_links[{{ $index }}][link]" type="url" value="{{ $socialLink['link'] ?? '' }}" maxlength="2048" placeholder="https://instagram.com/your-store" class="w-full rounded-lg border border-[#dedee2] px-3 py-2.5 text-sm outline-none focus:border-[#3e9d52] focus:ring-2 focus:ring-[#3e9d52]/15">
                @error("social_links.$index.link")<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
              </div>
              <button type="button" data-remove-social-link class="self-end rounded-lg border border-[#dedee2] px-3 py-2.5 text-sm font-semibold text-[#777981] transition hover:border-red-300 hover:text-red-600">Remove</button>
            </div>
          @endforeach
        </div>
      </section>

      <div class="flex justify-end">
        @can('settings.edit')<button type="submit" class="inline-flex items-center justify-center rounded-lg bg-[#25262b] px-5 py-3 text-sm font-semibold text-white transition hover:bg-black">Save settings</button>@endcan
      </div>
    </form>
  </div>

  <template id="social-link-template">
    <div data-social-row class="grid gap-4 rounded-lg border border-[#ededf0] p-4 md:grid-cols-[1fr_1fr_2fr_auto]">
      <div>
        <label for="social-name-__INDEX__" class="mb-2 block text-xs font-semibold text-[#55565d]">Name</label>
        <input id="social-name-__INDEX__" name="social_links[__INDEX__][name]" type="text" maxlength="255" placeholder="Instagram" class="w-full rounded-lg border border-[#dedee2] px-3 py-2.5 text-sm outline-none focus:border-[#3e9d52] focus:ring-2 focus:ring-[#3e9d52]/15">
      </div>
      <div>
        <label for="social-icon-__INDEX__" class="mb-2 block text-xs font-semibold text-[#55565d]">Icon class</label>
        <input id="social-icon-__INDEX__" name="social_links[__INDEX__][icon]" type="text" maxlength="255" placeholder="fa-brands fa-instagram" class="w-full rounded-lg border border-[#dedee2] px-3 py-2.5 text-sm outline-none focus:border-[#3e9d52] focus:ring-2 focus:ring-[#3e9d52]/15">
      </div>
      <div>
        <label for="social-link-__INDEX__" class="mb-2 block text-xs font-semibold text-[#55565d]">Profile URL</label>
        <input id="social-link-__INDEX__" name="social_links[__INDEX__][link]" type="url" maxlength="2048" placeholder="https://instagram.com/your-store" class="w-full rounded-lg border border-[#dedee2] px-3 py-2.5 text-sm outline-none focus:border-[#3e9d52] focus:ring-2 focus:ring-[#3e9d52]/15">
      </div>
      <button type="button" data-remove-social-link class="self-end rounded-lg border border-[#dedee2] px-3 py-2.5 text-sm font-semibold text-[#777981] transition hover:border-red-300 hover:text-red-600">Remove</button>
    </div>
  </template>

  <script>
    const socialLinksContainer = document.getElementById('social-links');
    const socialLinkTemplate = document.getElementById('social-link-template');
    const addSocialLinkButton = document.getElementById('add-social-link');

    addSocialLinkButton.addEventListener('click', () => {
      const index = Number(socialLinksContainer.dataset.nextIndex);
      socialLinksContainer.dataset.nextIndex = String(index + 1);
      socialLinksContainer.insertAdjacentHTML(
        'beforeend',
        socialLinkTemplate.innerHTML.replaceAll('__INDEX__', String(index))
      );
    });

    socialLinksContainer.addEventListener('click', (event) => {
      const removeButton = event.target.closest('[data-remove-social-link]');

      if (removeButton) {
        removeButton.closest('[data-social-row]').remove();
      }
    });
  </script>
@endsection
