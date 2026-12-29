<form method="POST" action="{{ $coupon->exists ? route('admin.coupons.update', $coupon) : route('admin.coupons.store') }}" class="max-w-3xl rounded-xl border border-[#e8e8eb] bg-white p-5 shadow-soft md:p-7">
  @csrf
  @if ($coupon->exists) @method('PUT') @endif
  <div class="grid gap-5">
    <label class="grid gap-2 text-sm font-semibold">Coupon code
      <input class="rounded-lg border border-[#dedee2] px-3.5 py-3 text-sm font-normal uppercase" name="code" value="{{ old('code', $coupon->code) }}" maxlength="50" pattern="[A-Za-z0-9_-]+" autocomplete="off" required>
      <span class="text-xs font-normal text-[#85868d]">Letters, numbers, hyphens, and underscores. Codes are saved uppercase.</span>
      @error('code')<span class="text-xs text-red-700">{{ $message }}</span>@enderror
    </label>
    <label class="grid gap-2 text-sm font-semibold">Discount percentage
      <input class="rounded-lg border border-[#dedee2] px-3.5 py-3 text-sm font-normal" name="discount_percent" type="number" value="{{ old('discount_percent', $coupon->discount_percent) }}" min="0.01" max="100" step="0.01" required>
      @error('discount_percent')<span class="text-xs text-red-700">{{ $message }}</span>@enderror
    </label>
    <label class="grid gap-2 text-sm font-semibold">Expiry date <span class="font-normal text-[#85868d]">(optional; leave blank for no expiry)</span>
      <input class="rounded-lg border border-[#dedee2] px-3.5 py-3 text-sm font-normal" name="expires_at" type="date" value="{{ old('expires_at', $coupon->expires_at?->format('Y-m-d')) }}">
      <span class="text-xs font-normal text-[#85868d]">The coupon can be used through the selected date.</span>
      @error('expires_at')<span class="text-xs text-red-700">{{ $message }}</span>@enderror
    </label>
    <label class="flex items-center gap-3 text-sm font-semibold">
      <input type="hidden" name="is_active" value="0">
      <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $coupon->is_active ?? true))>
      Active
    </label>
  </div>
  <div class="mt-7 flex justify-end gap-3 border-t border-[#f0f0f2] pt-5">
    <a class="rounded-lg border border-[#dedee2] px-5 py-2.5 text-sm font-semibold" href="{{ route('admin.coupons.index') }}">Cancel</a>
    <button class="rounded-lg bg-[#25262b] px-5 py-2.5 text-sm font-semibold text-white" type="submit">Save coupon</button>
  </div>
</form>
