@extends('layouts.admin-master')
@section('title', 'Point of sale')
@section('content')
  <div class="px-5 pb-10 pt-7 md:px-8 xl:px-10">
    <div class="mb-7 flex flex-wrap items-end justify-between gap-4"><div><h1 class="text-[27px] font-bold tracking-tight">Point of sale</h1><p class="mt-1 text-[15px] text-[#85868d]">Scan or search products, build a cart, and complete an in-store sale.</p></div>@can('orders.view')<a href="{{ route('admin.orders.index', ['channel' => 'pos']) }}" class="text-sm font-semibold underline">POS sales</a>@endcan</div>
    @if (session('error'))<p role="alert" class="mb-5 rounded-lg bg-red-50 px-4 py-3 text-sm text-red-800">{{ session('error') }}</p>@endif
    @if ($errors->any())<div role="alert" class="mb-5 rounded-lg bg-red-50 px-4 py-3 text-sm text-red-800"><p class="font-semibold">Please review the sale:</p><ul class="mt-2 list-inside list-disc">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
    <form class="mb-5 flex flex-wrap items-center gap-3" method="GET" action="{{ route('admin.pos.index') }}">
      <label class="text-sm font-semibold" for="pos-warehouse">Store</label>
      <select id="pos-warehouse" class="rounded-lg border border-[#dedee2] bg-white px-3 py-2.5 text-sm" name="warehouse_id" onchange="this.form.submit()" required>
        @foreach ($warehouses as $warehouse)<option value="{{ $warehouse->id }}" @selected($selectedWarehouse?->id === $warehouse->id)>{{ $warehouse->name }}{{ $warehouse->is_default ? ' (default)' : '' }}</option>@endforeach
      </select>
      @if ($warehouses->isEmpty())<span class="text-sm text-red-700">Create a warehouse before making a sale.</span>@endif
    </form>

    @can('pos.create')
    <form id="pos-form" class="grid items-start gap-5 xl:grid-cols-[1fr_390px]" method="POST" action="{{ route('admin.pos.store') }}">
      @csrf
      <input type="hidden" name="warehouse_id" value="{{ $selectedWarehouse?->id }}">
      <section>
        <div class="mb-4 grid gap-3 sm:grid-cols-[1fr_220px]">
          <label class="sr-only" for="pos-search">Search products or scan SKU</label>
          <input id="pos-search" class="rounded-lg border border-[#dedee2] bg-white px-4 py-3 text-sm" placeholder="Search products or scan barcode / SKU">
          <label class="sr-only" for="pos-category">Filter by category</label>
          <select id="pos-category" class="rounded-lg border border-[#dedee2] bg-white px-4 py-3 text-sm">
            <option value="">All categories</option>@foreach ($categories as $category)<option value="{{ $category->id }}">{{ $category->title }}</option>@endforeach
          </select>
        </div>
        <div id="pos-products" class="grid grid-cols-2 gap-3 sm:grid-cols-3 2xl:grid-cols-4">
          @foreach ($products as $product)
            @php($stockLocation = $product->warehouses->firstWhere('id', $selectedWarehouse?->id))
            @php($available = (int) ($stockLocation?->pivot?->quantity ?? 0))
            @php($image = $product->images->firstWhere('is_primary', true) ?? $product->images->first())
            @php($attributeGroups = $product->attributeValues->groupBy('attribute_id'))
            <article class="pos-product overflow-hidden rounded-xl border border-[#e8e8eb] bg-white" data-name="{{ strtolower($product->name.' '.$product->sku.' '.$product->attributeValues->pluck('value')->join(' ')) }}" data-category="{{ $product->category_id }}">
              <button
                type="button"
                class="block w-full text-left disabled:cursor-not-allowed disabled:opacity-50"
                data-add-product
                data-id="{{ $product->id }}"
                data-name="{{ $product->name }}"
                data-sku="{{ $product->sku }}"
                data-price="{{ $product->currentPrice() }}"
                data-stock="{{ $available }}"
                @disabled($available < 1 || $attributeGroups->isNotEmpty())
              >
                <img class="aspect-square w-full bg-[#f5f2eb] object-contain" src="{{ $image ? Illuminate\Support\Facades\Storage::disk('public')->url($image->path) : asset('assets/img/front.png') }}" alt="{{ $product->name }}" loading="lazy">
                <span class="block p-3"><strong class="block truncate text-sm">{{ $product->name }}</strong><span class="mt-1 block text-xs text-[#85868d]">{{ $product->sku }}</span><span class="mt-2 flex justify-between text-sm"><b>৳{{ number_format((float) $product->currentPrice(), 2) }}</b><span>{{ $available }} left</span></span>
                  @if ($attributeGroups->isNotEmpty())<span class="mt-2 block text-xs font-semibold text-sky-700">Choose options below</span>@endif
                </span>
              </button>
              @if ($attributeGroups->isNotEmpty())
                <div class="grid gap-2 border-t border-[#f0f0f2] p-3">
                  @foreach ($attributeGroups as $attributeValues)
                    @php($attribute = $attributeValues->first()->attribute)
                    <label class="grid gap-1 text-xs font-semibold text-[#55565d]">
                      {{ $attribute->name }}
                      <select class="rounded-lg border border-[#dedee2] bg-white px-2.5 py-2 text-sm font-normal" data-variant-select data-attribute="{{ $attribute->slug }}" @disabled($available < 1)>
                        <option value="">Choose {{ strtolower($attribute->name) }}</option>
                        @foreach ($attributeValues as $attributeValue)
                          <option value="{{ $attributeValue->value }}">{{ $attributeValue->value }}</option>
                        @endforeach
                      </select>
                    </label>
                  @endforeach
                  <p class="text-[11px] text-[#85868d]">Select each option, then tap the product to add it.</p>
                </div>
              @endif
            </article>
          @endforeach
        </div>
        <p id="pos-no-products" class="mt-6 hidden text-sm text-[#85868d]">No products match your search.</p>
      </section>

      <aside class="rounded-xl border border-[#e8e8eb] bg-white p-5 shadow-soft">
        <h2 class="text-lg font-semibold">Current sale</h2>
        <div id="pos-cart-items" class="mt-4 grid gap-3"></div>
        <div id="pos-empty" class="mt-4 rounded-lg bg-[#f7f7f8] p-5 text-center text-sm text-[#85868d]">Cart is empty. Select products to start a sale.</div>
        <div id="pos-hidden-items"></div>
        <div class="mt-5 grid gap-3 border-t border-[#f0f0f2] pt-4">
          <label class="grid gap-1 text-xs font-semibold">Customer
            <select id="pos-customer" name="customer_user_id" class="rounded-lg border border-[#dedee2] bg-white px-3 py-2.5 text-sm font-normal">
              <option value="">Walk-in customer</option>@foreach ($customers as $customer)<option value="{{ $customer->id }}" @selected((string) old('customer_user_id') === (string) $customer->id)>{{ $customer->name }} · {{ $customer->email }}</option>@endforeach
            </select>
          </label>
          <fieldset id="pos-walk-in-fields" class="grid gap-3" @disabled(old('customer_user_id')) @if (old('customer_user_id')) hidden @endif>
            <legend class="text-xs font-semibold text-[#55565d]">Walk-in contact details</legend>
            <label class="grid gap-1 text-xs font-semibold">Customer name
              <input class="rounded-lg border border-[#dedee2] px-3 py-2.5 text-sm font-normal" name="customer_name" maxlength="255" value="{{ old('customer_name') }}">
            </label>
            <div class="grid grid-cols-2 gap-2">
              <label class="grid gap-1 text-xs font-semibold">Email<input class="min-w-0 rounded-lg border border-[#dedee2] px-2 py-2.5 text-sm font-normal" name="customer_email" type="email" value="{{ old('customer_email') }}"></label>
              <label class="grid gap-1 text-xs font-semibold">Phone<input class="min-w-0 rounded-lg border border-[#dedee2] px-2 py-2.5 text-sm font-normal" name="customer_phone" value="{{ old('customer_phone') }}"></label>
            </div>
          </fieldset>
          <div class="grid grid-cols-2 gap-2">
            <label class="grid gap-1 text-xs font-semibold">Discount (৳)<input id="pos-discount" class="rounded-lg border border-[#dedee2] px-2 py-2.5 text-sm font-normal" name="discount_amount" type="number" step="0.01" min="0" value="0"></label>
            <label class="grid gap-1 text-xs font-semibold">Tax (%)<input id="pos-tax-rate" class="rounded-lg border border-[#dedee2] px-2 py-2.5 text-sm font-normal" name="tax_rate" type="number" step="0.01" min="0" max="30" value="0"></label>
          </div>
          <label class="grid gap-1 text-xs font-semibold">Payment method
            <select class="rounded-lg border border-[#dedee2] bg-white px-3 py-2.5 text-sm font-normal" name="payment_method" required><option value="cash">Cash</option><option value="card">Card (manual terminal payment)</option></select>
          </label>
          <label class="grid gap-1 text-xs font-semibold">Notes <textarea class="rounded-lg border border-[#dedee2] px-3 py-2.5 text-sm font-normal" name="notes" rows="2"></textarea></label>
        </div>
        <dl class="mt-5 grid gap-2 border-t border-[#f0f0f2] pt-4 text-sm">
          <div class="flex justify-between"><dt>Subtotal</dt><dd id="pos-subtotal">৳0.00</dd></div>
          <div class="flex justify-between"><dt>Discount</dt><dd id="pos-discount-value">৳0.00</dd></div>
          <div class="flex justify-between"><dt>Tax</dt><dd id="pos-tax-value">৳0.00</dd></div>
          <div class="flex justify-between border-t border-[#f0f0f2] pt-3 text-base font-bold"><dt>Total</dt><dd id="pos-total">৳0.00</dd></div>
        </dl>
        <button id="pos-submit" class="mt-5 w-full rounded-lg bg-[#25262b] px-4 py-3 text-sm font-semibold text-white disabled:cursor-not-allowed disabled:opacity-50" type="submit" disabled>Complete sale</button>
      </aside>
    </form>
    @else
      <p class="rounded-xl border border-[#e8e8eb] bg-white p-5 text-sm text-[#85868d]">You have view-only access to the point of sale.</p>
    @endcan
  </div>
  @can('pos.create')
  <script>
    const posCart = new Map();
    const productCards = [...document.querySelectorAll('.pos-product')];
    const cartContainer = document.querySelector('#pos-cart-items');
    const hiddenItems = document.querySelector('#pos-hidden-items');
    const money = (amount) => `৳${amount.toFixed(2)}`;

    function renderPosCart() {
      cartContainer.replaceChildren();
      hiddenItems.replaceChildren();
      const entries = [...posCart.values()];
      document.querySelector('#pos-empty').hidden = entries.length > 0;
      document.querySelector('#pos-submit').disabled = entries.length === 0;
      productCards.forEach((card) => {
        const button = card.querySelector('[data-add-product]');
        const selectedOptions = [...card.querySelectorAll('[data-variant-select]')];
        const quantityInCart = entries
          .filter((product) => product.id === button.dataset.id)
          .reduce((total, product) => total + product.quantity, 0);
        button.disabled = Number(button.dataset.stock) <= quantityInCart
          || selectedOptions.some((select) => !select.value);
      });
      let subtotal = 0;

      entries.forEach((product, index) => {
        subtotal += Number(product.price) * product.quantity;
        const row = document.createElement('div');
        row.className = 'grid grid-cols-[1fr_74px_auto] items-center gap-2 border-b border-[#f0f0f2] pb-3 text-sm';
        const name = document.createElement('span');
        name.className = 'min-w-0';
        name.textContent = `${product.name} · ${product.sku}`;
        const quantity = document.createElement('input');
        quantity.type = 'number';
        quantity.min = '1';
        const otherVariantQuantity = entries
          .filter((item) => item.id === product.id && item !== product)
          .reduce((total, item) => total + item.quantity, 0);
        quantity.max = String(product.stock - otherVariantQuantity);
        quantity.value = String(product.quantity);
        quantity.className = 'w-full rounded border border-[#dedee2] px-2 py-1';
        quantity.setAttribute('aria-label', `Quantity of ${product.name}`);
        quantity.addEventListener('change', () => {
          product.quantity = Math.max(1, Math.min(Number(quantity.max), Number(quantity.value) || 1));
          renderPosCart();
        });
        const remove = document.createElement('button');
        remove.type = 'button';
        remove.className = 'text-xs text-red-700 underline';
        remove.textContent = 'Remove';
        remove.addEventListener('click', () => {
          posCart.delete(product.id);
          renderPosCart();
        });
        row.append(name, quantity, remove);
        cartContainer.append(row);

        [['product_id', product.id], ['quantity', product.quantity]].forEach(([field, value]) => {
          const input = document.createElement('input');
          input.type = 'hidden';
          input.name = `items[${index}][${field}]`;
          input.value = String(value);
          hiddenItems.append(input);
        });
        Object.entries(product.options).forEach(([attribute, value]) => {
          const input = document.createElement('input');
          input.type = 'hidden';
          input.name = `items[${index}][options][${attribute}]`;
          input.value = value;
          hiddenItems.append(input);
        });
      });

      const discount = Math.min(subtotal, Number(document.querySelector('#pos-discount').value) || 0);
      const taxRate = Number(document.querySelector('#pos-tax-rate').value) || 0;
      const tax = (subtotal - discount) * taxRate / 100;
      document.querySelector('#pos-subtotal').textContent = money(subtotal);
      document.querySelector('#pos-discount-value').textContent = money(discount);
      document.querySelector('#pos-tax-value').textContent = money(tax);
      document.querySelector('#pos-total').textContent = money(subtotal - discount + tax);
    }

    function addProduct(button) {
      const id = button.dataset.id;
      const card = button.closest('.pos-product');
      const options = Object.fromEntries([...card.querySelectorAll('[data-variant-select]')]
        .map((select) => [select.dataset.attribute, select.value]));
      const optionEntries = Object.entries(options).sort(([left], [right]) => left.localeCompare(right));
      const optionKey = JSON.stringify(optionEntries);
      const cartKey = `${id}:${optionKey}`;
      const product = posCart.get(cartKey) || {
        id,
        name: button.dataset.name,
        sku: button.dataset.sku,
        price: button.dataset.price,
        stock: Number(button.dataset.stock),
        quantity: 0,
        options: Object.fromEntries(optionEntries)
      };
      const productQuantityInCart = [...posCart.values()]
        .filter((item) => item.id === id)
        .reduce((total, item) => total + item.quantity, 0);
      if (Object.values(options).some((value) => !value) || productQuantityInCart >= product.stock) return;
      product.quantity += 1;
      posCart.set(cartKey, product);
      renderPosCart();
    }

    document.querySelectorAll('[data-add-product]').forEach((button) => {
      button.addEventListener('click', () => addProduct(button));
    });
    document.querySelectorAll('[data-variant-select]').forEach((select) => {
      select.addEventListener('change', renderPosCart);
    });

    function filterProducts() {
      const term = document.querySelector('#pos-search').value.trim().toLowerCase();
      const categoryId = document.querySelector('#pos-category').value;
      let visible = 0;
      productCards.forEach((card) => {
        const matches = card.dataset.name.includes(term) && (!categoryId || card.dataset.category === categoryId);
        card.hidden = !matches;
        if (matches) visible += 1;
      });
      document.querySelector('#pos-no-products').classList.toggle('hidden', visible !== 0);
    }

    document.querySelector('#pos-search').addEventListener('input', filterProducts);
    document.querySelector('#pos-category').addEventListener('change', filterProducts);
    document.querySelector('#pos-search').addEventListener('keydown', (event) => {
      if (event.key !== 'Enter') return;
      event.preventDefault();
      const term = event.currentTarget.value.trim().toLowerCase();
      const exactSku = productCards.find((card) => card.querySelector('[data-add-product]').dataset.sku.toLowerCase() === term);
      const firstVisible = productCards.find((card) => !card.hidden);
      const button = (exactSku || firstVisible)?.querySelector('[data-add-product]');
      if (button && !button.disabled) addProduct(button);
    });
    document.querySelector('#pos-discount').addEventListener('input', renderPosCart);
    document.querySelector('#pos-tax-rate').addEventListener('input', renderPosCart);
    const customerSelect = document.querySelector('#pos-customer');
    const walkInFields = document.querySelector('#pos-walk-in-fields');
    function updateWalkInFields() {
      const isWalkIn = customerSelect.value === '';
      walkInFields.hidden = !isWalkIn;
      walkInFields.disabled = !isWalkIn;
    }
    customerSelect.addEventListener('change', updateWalkInFields);
    updateWalkInFields();
    renderPosCart();
  </script>
  @endcan
@endsection
