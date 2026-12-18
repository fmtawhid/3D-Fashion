<form method="POST" action="{{ $supplier->exists ? route('admin.suppliers.update', $supplier) : route('admin.suppliers.store') }}" class="max-w-3xl rounded-xl border border-[#e8e8eb] bg-white p-5 shadow-soft md:p-7">
  @csrf
  @if ($supplier->exists) @method('PUT') @endif
  <div class="grid gap-5">
    <label class="grid gap-2 text-sm font-semibold">Supplier name<input class="rounded-lg border border-[#dedee2] px-3.5 py-3 text-sm font-normal" name="name" value="{{ old('name', $supplier->name) }}" required maxlength="255">@error('name')<span class="text-xs text-red-700">{{ $message }}</span>@enderror</label>
    <div class="grid gap-5 sm:grid-cols-2">
      <label class="grid gap-2 text-sm font-semibold">Email<input class="rounded-lg border border-[#dedee2] px-3.5 py-3 text-sm font-normal" name="email" type="email" value="{{ old('email', $supplier->email) }}">@error('email')<span class="text-xs text-red-700">{{ $message }}</span>@enderror</label>
      <label class="grid gap-2 text-sm font-semibold">Phone<input class="rounded-lg border border-[#dedee2] px-3.5 py-3 text-sm font-normal" name="phone" value="{{ old('phone', $supplier->phone) }}">@error('phone')<span class="text-xs text-red-700">{{ $message }}</span>@enderror</label>
    </div>
    <label class="grid gap-2 text-sm font-semibold">Address<textarea class="rounded-lg border border-[#dedee2] px-3.5 py-3 text-sm font-normal" name="address" rows="3">{{ old('address', $supplier->address) }}</textarea>@error('address')<span class="text-xs text-red-700">{{ $message }}</span>@enderror</label>
    <label class="grid gap-2 text-sm font-semibold">Notes<textarea class="rounded-lg border border-[#dedee2] px-3.5 py-3 text-sm font-normal" name="notes" rows="3">{{ old('notes', $supplier->notes) }}</textarea>@error('notes')<span class="text-xs text-red-700">{{ $message }}</span>@enderror</label>
    <label class="flex items-center gap-3 text-sm font-semibold"><input type="hidden" name="is_active" value="0"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $supplier->is_active ?? true))> Active supplier</label>
  </div>
  <div class="mt-7 flex justify-end gap-3 border-t border-[#f0f0f2] pt-5"><a class="rounded-lg border border-[#dedee2] px-5 py-2.5 text-sm font-semibold" href="{{ route('admin.suppliers.index') }}">Cancel</a><button class="rounded-lg bg-[#25262b] px-5 py-2.5 text-sm font-semibold text-white" type="submit">Save supplier</button></div>
</form>
