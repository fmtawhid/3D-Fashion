<form method="POST" action="{{ $warehouse->exists ? route('admin.warehouses.update', $warehouse) : route('admin.warehouses.store') }}" class="max-w-3xl rounded-xl border border-[#e8e8eb] bg-white p-5 shadow-soft md:p-7">
  @csrf
  @if ($warehouse->exists) @method('PUT') @endif
  <div class="grid gap-5">
    <label class="grid gap-2 text-sm font-semibold">Warehouse name<input class="rounded-lg border border-[#dedee2] px-3.5 py-3 text-sm font-normal" name="name" value="{{ old('name', $warehouse->name) }}" required maxlength="255">@error('name')<span class="text-xs text-red-700">{{ $message }}</span>@enderror</label>
    <label class="grid gap-2 text-sm font-semibold">Code / store ID<input class="rounded-lg border border-[#dedee2] px-3.5 py-3 text-sm font-normal" name="code" value="{{ old('code', $warehouse->code) }}" required maxlength="50">@error('code')<span class="text-xs text-red-700">{{ $message }}</span>@enderror</label>
    <label class="grid gap-2 text-sm font-semibold">Address<textarea class="rounded-lg border border-[#dedee2] px-3.5 py-3 text-sm font-normal" name="address" rows="3">{{ old('address', $warehouse->address) }}</textarea>@error('address')<span class="text-xs text-red-700">{{ $message }}</span>@enderror</label>
    <label class="flex items-center gap-3 text-sm font-semibold"><input type="hidden" name="allow_negative_stock" value="0"><input type="checkbox" name="allow_negative_stock" value="1" @checked(old('allow_negative_stock', $warehouse->allow_negative_stock ?? false))> Allow stock to go below zero at this location</label>
    <label class="flex items-center gap-3 text-sm font-semibold"><input type="hidden" name="is_default" value="0"><input type="checkbox" name="is_default" value="1" @checked(old('is_default', $warehouse->is_default ?? false))> Use as the default online fulfillment warehouse</label>
    @error('is_default')<p class="text-xs text-red-700">{{ $message }}</p>@enderror
  </div>
  <div class="mt-7 flex justify-end gap-3 border-t border-[#f0f0f2] pt-5"><a class="rounded-lg border border-[#dedee2] px-5 py-2.5 text-sm font-semibold" href="{{ route('admin.warehouses.index') }}">Cancel</a><button class="rounded-lg bg-[#25262b] px-5 py-2.5 text-sm font-semibold text-white" type="submit">Save warehouse</button></div>
</form>
