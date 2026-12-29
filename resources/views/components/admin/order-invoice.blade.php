@props(['order'])

<article class="order-invoice mx-auto w-full max-w-4xl rounded-xl border border-[#e8e8eb] bg-white p-6 shadow-soft sm:p-10">
  <header class="flex flex-wrap items-start justify-between gap-6 border-b border-[#e8e8eb] pb-6">
    <div>
      <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#85868d]">Invoice</p>
      <h1 class="mt-2 text-2xl font-bold text-[#25262b]">{{ $siteSetting?->name ?? config('app.name') }}</h1>
      <p class="mt-1 text-sm text-[#686970]">Thank you for shopping with us.</p>
    </div>
    <dl class="grid gap-1 text-sm sm:text-right">
      <div><dt class="inline text-[#85868d]">Invoice:</dt> <dd class="inline font-semibold">{{ $order->order_number }}</dd></div>
      <div><dt class="inline text-[#85868d]">Date:</dt> <dd class="inline">{{ $order->created_at->format('M j, Y H:i') }}</dd></div>
      <div><dt class="inline text-[#85868d]">Channel:</dt> <dd class="inline capitalize">{{ $order->channel }}</dd></div>
      <div><dt class="inline text-[#85868d]">Status:</dt> <dd class="inline capitalize">{{ $order->status }}</dd></div>
    </dl>
  </header>

  <section class="grid gap-6 border-b border-[#e8e8eb] py-6 sm:grid-cols-2">
    <div>
      <h2 class="text-xs font-bold uppercase tracking-wider text-[#85868d]">Bill to</h2>
      <p class="mt-2 font-semibold text-[#25262b]">{{ $order->customer_name }}</p>
      <p class="mt-1 text-sm text-[#686970]">{{ $order->customer_email }}</p>
      @if ($order->customer_phone)
        <p class="mt-1 text-sm text-[#686970]">{{ $order->customer_phone }}</p>
      @endif
    </div>
    <div>
      <h2 class="text-xs font-bold uppercase tracking-wider text-[#85868d]">Delivery address</h2>
      <address class="mt-2 text-sm not-italic leading-6 text-[#686970]">
        {{ $order->shipping_address ?: '—' }}<br>
        {{ collect([$order->shipping_city, $order->shipping_postal_code])->filter()->join(', ') ?: '—' }}<br>
        {{ $order->shipping_country ?: '—' }}
      </address>
    </div>
  </section>

  <div class="overflow-x-auto">
    <table class="w-full min-w-[560px] text-left text-sm">
      <thead class="border-b border-[#e8e8eb] text-xs uppercase tracking-wider text-[#85868d]">
        <tr>
          <th scope="col" class="py-3 pr-3">Item</th>
          <th scope="col" class="px-3 py-3">SKU</th>
          <th scope="col" class="px-3 py-3 text-right">Qty</th>
          <th scope="col" class="px-3 py-3 text-right">Price</th>
          <th scope="col" class="py-3 pl-3 text-right">Total</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-[#f0f0f2]">
        @foreach ($order->items as $item)
          <tr>
            <td class="py-4 pr-3">
              <span class="font-semibold">{{ $item->product_name }}</span>
              @if ($item->options)
                <span class="mt-1 block text-xs text-[#85868d]">{{ collect($item->options)->join(', ') }}</span>
              @endif
            </td>
            <td class="px-3 py-4 text-[#686970]">{{ $item->product_sku ?: '—' }}</td>
            <td class="px-3 py-4 text-right">{{ $item->quantity }}</td>
            <td class="px-3 py-4 text-right">৳{{ number_format((float) $item->unit_price, 2) }}</td>
            <td class="py-4 pl-3 text-right font-medium">৳{{ number_format((float) $item->line_total, 2) }}</td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>

  <dl class="ml-auto mt-5 grid max-w-sm gap-2 text-sm">
    <div class="flex justify-between gap-5"><dt>Subtotal</dt><dd>৳{{ number_format((float) $order->subtotal, 2) }}</dd></div>
    <div class="flex justify-between gap-5"><dt>Discount</dt><dd>-৳{{ number_format((float) $order->discount, 2) }}</dd></div>
    <div class="flex justify-between gap-5"><dt>Tax</dt><dd>৳{{ number_format((float) $order->tax, 2) }}</dd></div>
    <div class="flex justify-between gap-5"><dt>Shipping</dt><dd>৳{{ number_format((float) $order->shipping, 2) }}</dd></div>
    <div class="flex justify-between gap-5"><dt>Shipping discount</dt><dd>-৳{{ number_format((float) $order->shipping_discount, 2) }}</dd></div>
    <div class="flex justify-between gap-5 border-t border-[#e8e8eb] pt-3 text-base font-bold"><dt>Amount due</dt><dd>৳{{ number_format((float) $order->total, 2) }}</dd></div>
  </dl>

  <footer class="mt-8 border-t border-[#e8e8eb] pt-4 text-center text-xs text-[#85868d]">
    Payment: {{ ucfirst($order->payment_method) }} · {{ ucfirst($order->payment_status) }}
  </footer>
</article>
