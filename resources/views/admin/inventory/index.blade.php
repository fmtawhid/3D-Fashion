@extends('layouts.admin-master')
@section('title', 'Inventory')
@section('content')
  <div class="px-5 pb-10 pt-7 md:px-8 xl:px-10">
    @if (session('success'))<p role="status" class="mb-5 rounded-lg bg-green-50 px-4 py-3 text-sm text-green-800">{{ session('success') }}</p>@endif
    @if ($errors->any())<div role="alert" class="mb-5 rounded-lg bg-red-50 px-4 py-3 text-sm text-red-800">@foreach ($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>@endif
    <div class="mb-7 flex flex-wrap items-end justify-between gap-4"><div><h1 class="text-[27px] font-bold tracking-tight">Inventory</h1><p class="mt-1 text-[15px] text-[#85868d]">Warehouse balances, stock alerts, adjustments, and movement history.</p></div>
      <form class="flex items-center gap-2" method="GET"><label class="sr-only" for="inventory-warehouse">Warehouse</label><select id="inventory-warehouse" class="rounded-lg border border-[#dedee2] bg-white px-3 py-2.5 text-sm" name="warehouse_id" onchange="this.form.submit()">@foreach ($warehouses as $warehouse)<option value="{{ $warehouse->id }}" @selected($selectedWarehouse?->id === $warehouse->id)>{{ $warehouse->name }}</option>@endforeach</select></form>
    </div>
    @if ($selectedWarehouse)
      <div class="mb-5 grid gap-5 xl:grid-cols-2">
        <section class="rounded-xl border border-[#e8e8eb] bg-white p-5 shadow-soft"><h2 class="font-semibold">Adjust stock count</h2><p class="mt-1 text-xs text-[#85868d]">Set the actual quantity on hand; the difference is recorded in the ledger.</p>
          @can('inventory.edit')
          <form class="mt-4 grid gap-3 sm:grid-cols-2" method="POST" action="{{ route('admin.inventory.adjust') }}">@csrf
            <input type="hidden" name="warehouse_id" value="{{ $selectedWarehouse->id }}">
            <label class="grid gap-1 text-xs font-semibold">Product<select class="rounded-lg border border-[#dedee2] bg-white px-3 py-2.5 text-sm font-normal" name="product_id" required>@foreach ($products as $product)<option value="{{ $product->id }}">{{ $product->name }} · {{ $product->sku }}</option>@endforeach</select></label>
            <label class="grid gap-1 text-xs font-semibold">Counted quantity<input class="rounded-lg border border-[#dedee2] px-3 py-2.5 text-sm font-normal" name="quantity_after" type="number" min="-1000000" max="1000000" required></label>
            <label class="grid gap-1 text-xs font-semibold sm:col-span-2">Reason (optional)<input class="rounded-lg border border-[#dedee2] px-3 py-2.5 text-sm font-normal" name="notes" maxlength="2000"></label>
            <button class="rounded-lg bg-[#25262b] px-4 py-2.5 text-sm font-semibold text-white sm:col-span-2" type="submit">Save adjustment</button>
          </form>
          @endcan
        </section>
        <section class="rounded-xl border border-[#e8e8eb] bg-white p-5 shadow-soft"><h2 class="font-semibold">Transfer stock</h2><p class="mt-1 text-xs text-[#85868d]">Transfer one or more products between warehouses.</p>
          @can('inventory.edit')
          @if ($warehouses->count() < 2)
            <p class="mt-4 rounded-lg bg-amber-50 px-3 py-2 text-sm text-amber-800">Create another warehouse to transfer stock.</p>
          @else
          <form class="mt-4 grid gap-3" method="POST" action="{{ route('admin.inventory.transfers') }}">@csrf
            @php($destinationWarehouse = $warehouses->first(fn ($warehouse) => $warehouse->id !== $selectedWarehouse->id))
            <div class="grid gap-3 sm:grid-cols-2"><label class="grid gap-1 text-xs font-semibold">From<select class="rounded-lg border border-[#dedee2] bg-white px-3 py-2.5 text-sm font-normal" name="from_warehouse_id" required>@foreach ($warehouses as $warehouse)<option value="{{ $warehouse->id }}" @selected($selectedWarehouse->id === $warehouse->id)>{{ $warehouse->name }}</option>@endforeach</select></label><label class="grid gap-1 text-xs font-semibold">To<select class="rounded-lg border border-[#dedee2] bg-white px-3 py-2.5 text-sm font-normal" name="to_warehouse_id" required>@foreach ($warehouses as $warehouse)<option value="{{ $warehouse->id }}" @selected($destinationWarehouse?->id === $warehouse->id)>{{ $warehouse->name }}</option>@endforeach</select></label></div>
            <div id="transfer-items" class="grid gap-2"><div class="transfer-line grid gap-2 sm:grid-cols-[1fr_130px_auto]"><label class="sr-only">Product<select class="w-full rounded-lg border border-[#dedee2] bg-white px-3 py-2.5 text-sm" name="items[0][product_id]" required>@foreach ($products as $product)<option value="{{ $product->id }}">{{ $product->name }} · {{ $product->sku }}</option>@endforeach</select></label><label class="sr-only">Quantity<input class="rounded-lg border border-[#dedee2] px-3 py-2.5 text-sm" name="items[0][quantity]" type="number" min="1" value="1" required></label><button class="remove-transfer-item px-2 text-sm font-semibold text-red-700" type="button" aria-label="Remove item">Remove</button></div></div>
            <button id="add-transfer-item" class="w-fit rounded-lg border border-[#dedee2] px-3 py-2 text-sm font-semibold" type="button">Add product</button>
            <label class="grid gap-1 text-xs font-semibold">Notes<textarea class="rounded-lg border border-[#dedee2] px-3 py-2.5 text-sm font-normal" name="notes" rows="2" maxlength="2000"></textarea></label>
            <button class="rounded-lg bg-[#25262b] px-4 py-2.5 text-sm font-semibold text-white" type="submit">Complete transfer</button>
          </form>
          @endif
          @endcan
        </section>
      </div>
    @else
      <div class="mb-5 rounded-xl border border-[#e8e8eb] bg-white p-8 text-center text-sm text-[#85868d]">Create a warehouse before managing inventory.</div>
    @endif
    <section class="mb-5 overflow-hidden rounded-xl border border-[#e8e8eb] bg-white shadow-soft">
      <div class="border-b border-[#f0f0f2] px-5 py-4"><h2 class="font-semibold">Low stock alerts</h2><p class="mt-1 text-xs text-[#85868d]">At or below the reorder threshold in {{ $selectedWarehouse?->name ?? 'the selected warehouse' }}.</p></div>
      @if ($lowStockProducts->isEmpty())<p class="px-5 py-8 text-sm text-[#85868d]">No low-stock products in this warehouse.</p>
      @else<div class="overflow-x-auto"><table class="w-full min-w-[560px] text-left text-sm"><thead class="bg-[#fafafa] text-xs uppercase text-[#85868d]"><tr><th class="px-5 py-3">Product</th><th class="px-5 py-3">SKU</th><th class="px-5 py-3">Warehouse</th><th class="px-5 py-3 text-right">On hand</th><th class="px-5 py-3 text-right">Reorder at</th></tr></thead><tbody class="divide-y divide-[#f0f0f2]">@foreach ($lowStockProducts as $product)<tr><td class="px-5 py-4 font-semibold">{{ $product->product_name }}</td><td class="px-5 py-4">{{ $product->sku }}</td><td class="px-5 py-4">{{ $product->warehouse_name }}</td><td class="px-5 py-4 text-right text-red-700">{{ $product->quantity }}</td><td class="px-5 py-4 text-right">{{ $product->reorder_level }}</td></tr>@endforeach</tbody></table></div>@endif
    </section>
    <section class="overflow-hidden rounded-xl border border-[#e8e8eb] bg-white shadow-soft">
      <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#f0f0f2] px-5 py-4"><div><h2 class="font-semibold">Stock movement history</h2><p class="mt-1 text-xs text-[#85868d]">{{ $selectedWarehouse?->name ?? 'All warehouses' }}</p></div><form class="flex gap-2" method="GET"><input type="hidden" name="warehouse_id" value="{{ $selectedWarehouse?->id }}"><label class="sr-only" for="movement-product">Filter by product</label><select id="movement-product" class="rounded-lg border border-[#dedee2] bg-white px-3 py-2 text-sm" name="product_id"><option value="">All products</option>@foreach ($products as $product)<option value="{{ $product->id }}" @selected($filterProductId === $product->id)>{{ $product->name }}</option>@endforeach</select><button class="rounded-lg border border-[#dedee2] px-3 py-2 text-sm font-semibold" type="submit">Filter</button></form></div>
      @if ($movements->isEmpty())<p class="px-5 py-10 text-center text-sm text-[#85868d]">No stock movements found.</p>
      @else<div class="overflow-x-auto"><table class="w-full min-w-[850px] text-left text-sm"><thead class="bg-[#fafafa] text-xs uppercase text-[#85868d]"><tr><th class="px-5 py-3">Date</th><th class="px-5 py-3">Product</th><th class="px-5 py-3">Warehouse</th><th class="px-5 py-3">Type</th><th class="px-5 py-3 text-right">Change</th><th class="px-5 py-3 text-right">Balance</th><th class="px-5 py-3">Recorded by</th></tr></thead><tbody class="divide-y divide-[#f0f0f2]">@foreach ($movements as $movement)<tr><td class="px-5 py-4">{{ $movement->created_at->format('M j, Y H:i') }}</td><td class="px-5 py-4"><span class="font-semibold">{{ $movement->product->name }}</span><span class="block text-xs text-[#85868d]">{{ $movement->product->sku }}</span></td><td class="px-5 py-4">{{ $movement->warehouse->name }}</td><td class="px-5 py-4">{{ ucfirst(str_replace('_', ' ', $movement->type)) }}</td><td class="px-5 py-4 text-right {{ $movement->quantity_change < 0 ? 'text-red-700' : 'text-green-700' }}">{{ $movement->quantity_change > 0 ? '+' : '' }}{{ $movement->quantity_change }}</td><td class="px-5 py-4 text-right">{{ $movement->quantity_before }} → {{ $movement->quantity_after }}</td><td class="px-5 py-4">{{ $movement->user?->name ?? 'System' }}@if ($movement->notes)<span class="block max-w-[220px] truncate text-xs text-[#85868d]" title="{{ $movement->notes }}">{{ $movement->notes }}</span>@endif</td></tr>@endforeach</tbody></table></div><div class="border-t border-[#f0f0f2] px-5 py-4">{{ $movements->links() }}</div>@endif
    </section>
  </div>
  <script>
    const inventoryProducts = {{ Illuminate\Support\Js::from($products->map(fn ($product) => ['id' => $product->id, 'name' => $product->name, 'sku' => $product->sku])) }};
    const transferItems = document.getElementById('transfer-items');
    let transferItemIndex = 1;
    document.getElementById('add-transfer-item')?.addEventListener('click', () => {
      const index = transferItemIndex++;
      const row = document.createElement('div');
      row.className = 'transfer-line grid gap-2 sm:grid-cols-[1fr_130px_auto]';
      row.innerHTML = `<label class="sr-only">Product<select class="w-full rounded-lg border border-[#dedee2] bg-white px-3 py-2.5 text-sm" name="items[${index}][product_id]" required></select></label><label class="sr-only">Quantity<input class="rounded-lg border border-[#dedee2] px-3 py-2.5 text-sm" name="items[${index}][quantity]" type="number" min="1" value="1" required></label><button class="remove-transfer-item px-2 text-sm font-semibold text-red-700" type="button" aria-label="Remove item">Remove</button>`;
      const select = row.querySelector('select');
      inventoryProducts.forEach((product) => {
        const option = document.createElement('option');
        option.value = product.id;
        option.textContent = `${product.name} · ${product.sku}`;
        select.append(option);
      });
      transferItems.append(row);
    });
    transferItems?.addEventListener('click', (event) => {
      if (event.target.closest('.remove-transfer-item') && transferItems.querySelectorAll('.transfer-line').length > 1) {
        event.target.closest('.transfer-line').remove();
      }
    });
  </script>
@endsection
