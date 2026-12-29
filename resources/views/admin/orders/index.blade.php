@extends('layouts.admin-master')

@section('title', 'Orders')

@section('content')
  <div class="px-5 pb-10 pt-7 md:px-8 xl:px-10">
    <div class="mb-7">
      <h1 class="text-[27px] font-bold tracking-tight">Orders</h1>
      <p class="mt-1 text-[15px] text-[#85868d]">Online orders and in-store POS sales.</p>
    </div>

    @if ($errors->any())
      <div role="alert" class="mb-5 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
        @foreach ($errors->all() as $error)
          <p>{{ $error }}</p>
        @endforeach
      </div>
    @endif

    <form class="mb-5 grid gap-3 rounded-xl border border-[#e8e8eb] bg-white p-4 sm:grid-cols-[1fr_180px_160px_auto]">
      <label class="sr-only" for="order-search">Search orders</label>
      <input id="order-search" class="rounded-lg border border-[#dedee2] px-3 py-2.5 text-sm" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Order number or customer">
      <label class="sr-only" for="order-status">Status</label>
      <select id="order-status" class="rounded-lg border border-[#dedee2] bg-white px-3 py-2.5 text-sm" name="status">
        <option value="">All statuses</option>
        @foreach (['pending', 'confirmed', 'processing', 'shipped', 'delivered', 'cancelled', 'refunded'] as $status)
          <option value="{{ $status }}" @selected(($filters['status'] ?? '') === $status)>{{ $status === 'shipped' ? 'On the Way' : ucfirst($status) }}</option>
        @endforeach
      </select>
      <label class="sr-only" for="order-channel">Channel</label>
      <select id="order-channel" class="rounded-lg border border-[#dedee2] bg-white px-3 py-2.5 text-sm" name="channel">
        <option value="">All channels</option>
        <option value="online" @selected(($filters['channel'] ?? '') === 'online')>Online</option>
        <option value="pos" @selected(($filters['channel'] ?? '') === 'pos')>POS</option>
      </select>
      <button class="rounded-lg bg-[#25262b] px-4 py-2.5 text-sm font-semibold text-white" type="submit">Filter</button>
    </form>

    <section class="overflow-hidden rounded-xl border border-[#e8e8eb] bg-white shadow-soft">
      @if ($orders->isEmpty())
        <p class="px-5 py-14 text-center text-sm text-[#85868d]">No orders found.</p>
      @else
        <form id="bulk-order-print" method="POST" action="{{ route('admin.orders.bulk-print') }}">
          @csrf
          <div class="flex flex-wrap items-center gap-3 border-b border-[#f0f0f2] px-5 py-3">
            <label class="flex items-center gap-2 text-sm font-medium text-[#55565d]">
              <input id="select-all-orders" type="checkbox" class="h-4 w-4 rounded border-[#b9bac0]">
              Select all on this page
            </label>
            <span id="selected-order-count" class="text-xs text-[#85868d]">0 selected</span>
            <button id="print-selected-orders" class="ml-auto inline-flex items-center gap-2 rounded-lg bg-[#25262b] px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-black disabled:cursor-not-allowed disabled:opacity-40" type="submit" disabled>
              <i class="fa-solid fa-print" aria-hidden="true"></i>Print selected invoices
            </button>
          </div>
          <div class="overflow-x-auto">
            <table class="w-full min-w-[900px] text-left text-sm">
              <thead class="bg-[#fafafa] text-xs font-bold uppercase text-[#85868d]">
                <tr>
                  <th scope="col" class="w-12 px-5 py-3"><span class="sr-only">Select</span></th>
                  <th scope="col" class="px-5 py-3">Order</th>
                  <th scope="col" class="px-5 py-3">Customer</th>
                  <th scope="col" class="px-5 py-3">Channel</th>
                  <th scope="col" class="px-5 py-3">Date</th>
                  <th scope="col" class="px-5 py-3">Status</th>
                  <th scope="col" class="px-5 py-3 text-right">Total</th>
                  <th scope="col" class="px-5 py-3 text-right">View</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-[#f0f0f2]">
                @foreach ($orders as $order)
                  <tr>
                    <td class="px-5 py-4">
                      <input class="order-select h-4 w-4 rounded border-[#b9bac0]" type="checkbox" name="order_ids[]" value="{{ $order->id }}" aria-label="Select order {{ $order->order_number }}">
                    </td>
                    <td class="px-5 py-4">
                      <a class="font-semibold underline" href="{{ route('admin.orders.show', $order) }}">{{ $order->order_number }}</a>
                      <span class="ml-2 text-xs text-[#85868d]">{{ $order->items_count }} items</span>
                    </td>
                    <td class="px-5 py-4">
                      <span class="font-medium">{{ $order->customer_name }}</span>
                      <span class="block text-xs text-[#85868d]">{{ $order->customer_email }}</span>
                    </td>
                    <td class="px-5 py-4 uppercase">{{ $order->channel }}</td>
                    <td class="px-5 py-4">{{ $order->created_at->format('M j, Y H:i') }}</td>
                    <td class="px-5 py-4 capitalize">{{ $order->status === 'shipped' ? 'On the Way' : $order->status }}</td>
                    <td class="px-5 py-4 text-right font-semibold">৳{{ number_format((float) $order->total, 2) }}</td>
                    <td class="px-5 py-4 text-right">
                      <a class="font-semibold underline" href="{{ route('admin.orders.show', $order) }}">Details</a>
                    </td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
          <div class="border-t border-[#f0f0f2] px-5 py-4">{{ $orders->links() }}</div>
        </form>
      @endif
    </section>
  </div>

  <script>
    const selectAllOrders = document.querySelector('#select-all-orders');
    const orderCheckboxes = [...document.querySelectorAll('.order-select')];
    const printOrdersButton = document.querySelector('#print-selected-orders');
    const selectedOrderCount = document.querySelector('#selected-order-count');

    function updateSelectedOrders() {
      const selectedCount = orderCheckboxes.filter((checkbox) => checkbox.checked).length;
      if (printOrdersButton) printOrdersButton.disabled = selectedCount === 0;
      if (selectedOrderCount) selectedOrderCount.textContent = `${selectedCount} selected`;
      if (selectAllOrders) {
        selectAllOrders.checked = selectedCount > 0 && selectedCount === orderCheckboxes.length;
        selectAllOrders.indeterminate = selectedCount > 0 && selectedCount < orderCheckboxes.length;
      }
    }

    selectAllOrders?.addEventListener('change', () => {
      orderCheckboxes.forEach((checkbox) => {
        checkbox.checked = selectAllOrders.checked;
      });
      updateSelectedOrders();
    });
    orderCheckboxes.forEach((checkbox) => checkbox.addEventListener('change', updateSelectedOrders));
  </script>
@endsection
