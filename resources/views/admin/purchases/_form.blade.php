<form class="grid gap-5" method="POST" action="{{ $purchase->exists ? route('admin.purchases.update', $purchase) : route('admin.purchases.store') }}">
  @csrf
  @if ($purchase->exists) @method('PUT') @endif
  @if ($errors->any())<div role="alert" class="rounded-lg bg-red-50 px-4 py-3 text-sm text-red-800">@foreach ($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>@endif
  <section class="grid gap-4 rounded-xl border border-[#e8e8eb] bg-white p-5 shadow-soft md:grid-cols-2 xl:grid-cols-4">
    <label class="grid gap-1 text-xs font-semibold">Supplier<select class="rounded-lg border border-[#dedee2] bg-white px-3 py-2.5 text-sm font-normal" name="supplier_id" required>@foreach ($suppliers as $supplier)<option value="{{ $supplier->id }}" @selected(old('supplier_id', $purchase->supplier_id) == $supplier->id)>{{ $supplier->name }}</option>@endforeach</select></label>
    <label class="grid gap-1 text-xs font-semibold">Receive into warehouse<select class="rounded-lg border border-[#dedee2] bg-white px-3 py-2.5 text-sm font-normal" name="warehouse_id" required>@foreach ($warehouses as $warehouse)<option value="{{ $warehouse->id }}" @selected(old('warehouse_id', $purchase->warehouse_id) == $warehouse->id)>{{ $warehouse->name }}</option>@endforeach</select></label>
    <label class="grid gap-1 text-xs font-semibold">Supplier reference<input class="rounded-lg border border-[#dedee2] px-3 py-2.5 text-sm font-normal" name="reference_number" value="{{ old('reference_number', $purchase->reference_number) }}" maxlength="255"></label>
    <label class="grid gap-1 text-xs font-semibold">Purchase date<input class="rounded-lg border border-[#dedee2] px-3 py-2.5 text-sm font-normal" name="purchased_at" type="date" value="{{ old('purchased_at', $purchase->purchased_at?->format('Y-m-d')) }}"></label>
  </section>
  <section class="overflow-hidden rounded-xl border border-[#e8e8eb] bg-white shadow-soft">
    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#f0f0f2] px-5 py-4"><h2 class="font-semibold">Products received</h2><button id="add-purchase-item" class="rounded-lg border border-[#dedee2] px-3 py-2 text-sm font-semibold" type="button">Add product</button></div>
    <div id="purchase-items" class="grid gap-3 p-5">
      @php($purchaseLines = old('items', $purchase->exists ? $purchase->items->map(fn ($item) => ['product_id' => $item->product_id, 'quantity' => $item->quantity, 'unit_cost' => $item->unit_cost, 'discount' => $item->discount])->all() : [['product_id' => '', 'quantity' => 1, 'unit_cost' => '', 'discount' => 0]]))
      @foreach ($purchaseLines as $index => $line)
        <div class="purchase-line grid gap-3 rounded-lg border border-[#f0f0f2] p-3 sm:grid-cols-2 lg:grid-cols-[2fr_1fr_1fr_1fr_auto]">
          <label class="grid gap-1 text-xs font-semibold">Product<select class="rounded-lg border border-[#dedee2] bg-white px-3 py-2.5 text-sm font-normal" name="items[{{ $index }}][product_id]" required><option value="">Choose product</option>@foreach ($products as $product)<option value="{{ $product->id }}" @selected(($line['product_id'] ?? '') == $product->id)>{{ $product->name }} · {{ $product->sku }}</option>@endforeach</select></label>
          <label class="grid gap-1 text-xs font-semibold">Quantity<input class="rounded-lg border border-[#dedee2] px-3 py-2.5 text-sm font-normal" name="items[{{ $index }}][quantity]" type="number" min="1" max="1000000" value="{{ $line['quantity'] ?? 1 }}" required></label>
          <label class="grid gap-1 text-xs font-semibold">Unit cost<input class="rounded-lg border border-[#dedee2] px-3 py-2.5 text-sm font-normal" name="items[{{ $index }}][unit_cost]" type="number" min="0" step="0.01" value="{{ $line['unit_cost'] ?? '' }}" required></label>
          <label class="grid gap-1 text-xs font-semibold">Line discount<input class="rounded-lg border border-[#dedee2] px-3 py-2.5 text-sm font-normal" name="items[{{ $index }}][discount]" type="number" min="0" step="0.01" value="{{ $line['discount'] ?? 0 }}"></label>
          <button class="remove-purchase-item self-end rounded-lg px-3 py-2.5 text-sm font-semibold text-red-700" type="button" aria-label="Remove product">Remove</button>
        </div>
      @endforeach
    </div>
  </section>
  <section class="grid gap-4 rounded-xl border border-[#e8e8eb] bg-white p-5 shadow-soft md:grid-cols-2">
    <label class="grid gap-1 text-xs font-semibold">Additional purchase discount<input class="rounded-lg border border-[#dedee2] px-3 py-2.5 text-sm font-normal" name="discount" type="number" min="0" step="0.01" value="{{ old('discount', $purchase->discount ?? 0) }}"></label>
    <label class="grid gap-1 text-xs font-semibold md:row-span-2">Notes<textarea class="rounded-lg border border-[#dedee2] px-3 py-2.5 text-sm font-normal" name="notes" rows="3">{{ old('notes', $purchase->notes) }}</textarea></label>
    <p class="self-end text-xs leading-5 text-[#85868d]">Confirming this draft adds the listed quantities to the selected warehouse and records each stock movement.</p>
  </section>
  <div class="flex flex-wrap gap-3"><button class="rounded-lg bg-[#25262b] px-5 py-3 text-sm font-semibold text-white" type="submit">{{ $purchase->exists ? 'Save changes' : 'Save draft' }}</button><a class="rounded-lg border border-[#dedee2] bg-white px-5 py-3 text-sm font-semibold" href="{{ $purchase->exists ? route('admin.purchases.show', $purchase) : route('admin.purchases.index') }}">Cancel</a></div>
</form>
<script>
  const purchaseProducts = {{ Illuminate\Support\Js::from($products->map(fn ($product) => ['id' => $product->id, 'name' => $product->name, 'sku' => $product->sku])) }};
  const purchaseItems = document.getElementById('purchase-items');
  let purchaseLineIndex = {{ count($purchaseLines) }};
  document.getElementById('add-purchase-item').addEventListener('click', () => {
    const index = purchaseLineIndex++;
    const row = document.createElement('div');
    row.className = 'purchase-line grid gap-3 rounded-lg border border-[#f0f0f2] p-3 sm:grid-cols-2 lg:grid-cols-[2fr_1fr_1fr_1fr_auto]';
    row.innerHTML = `<label class="grid gap-1 text-xs font-semibold">Product<select class="rounded-lg border border-[#dedee2] bg-white px-3 py-2.5 text-sm font-normal" name="items[${index}][product_id]" required><option value="">Choose product</option></select></label><label class="grid gap-1 text-xs font-semibold">Quantity<input class="rounded-lg border border-[#dedee2] px-3 py-2.5 text-sm font-normal" name="items[${index}][quantity]" type="number" min="1" max="1000000" value="1" required></label><label class="grid gap-1 text-xs font-semibold">Unit cost<input class="rounded-lg border border-[#dedee2] px-3 py-2.5 text-sm font-normal" name="items[${index}][unit_cost]" type="number" min="0" step="0.01" required></label><label class="grid gap-1 text-xs font-semibold">Line discount<input class="rounded-lg border border-[#dedee2] px-3 py-2.5 text-sm font-normal" name="items[${index}][discount]" type="number" min="0" step="0.01" value="0"></label><button class="remove-purchase-item self-end rounded-lg px-3 py-2.5 text-sm font-semibold text-red-700" type="button" aria-label="Remove product">Remove</button>`;
    const select = row.querySelector('select');
    purchaseProducts.forEach((product) => {
      const option = document.createElement('option');
      option.value = product.id;
      option.textContent = `${product.name} · ${product.sku}`;
      select.append(option);
    });
    purchaseItems.append(row);
  });
  purchaseItems.addEventListener('click', (event) => {
    if (event.target.closest('.remove-purchase-item') && purchaseItems.querySelectorAll('.purchase-line').length > 1) {
      event.target.closest('.purchase-line').remove();
    }
  });
</script>
