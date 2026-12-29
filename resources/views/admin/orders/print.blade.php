@extends('layouts.admin-master')

@section('title', 'Order invoice')

@section('content')
  <style>
    @media print {
      @page { size: A4; margin: 12mm; }
      body { background: #fff !important; }
      #sidebar, #dashboard > header, .no-print { display: none !important; }
      #dashboard { margin-left: 0 !important; min-height: 0 !important; }
      .print-area { padding: 0 !important; }
      .order-invoice { max-width: none !important; border: 0 !important; box-shadow: none !important; padding: 0 !important; break-after: page; page-break-after: always; }
      .order-invoice:last-child { break-after: auto; page-break-after: auto; }
    }
  </style>

  <div class="print-area px-5 pb-10 pt-7 md:px-8 xl:px-10">
    <div class="no-print mb-5 flex flex-wrap items-center justify-between gap-3">
      <a href="{{ $returnUrl }}" class="rounded-lg border border-[#dedee2] bg-white px-4 py-2.5 text-sm font-semibold">Back</a>
      <button class="inline-flex items-center gap-2 rounded-lg bg-[#25262b] px-4 py-2.5 text-sm font-semibold text-white" type="button" onclick="window.print()">
        <i class="fa-solid fa-print" aria-hidden="true"></i>Print {{ $orders->count() === 1 ? 'invoice' : 'invoices' }}
      </button>
    </div>
    <div class="grid gap-6">
      @foreach ($orders as $order)
        <x-admin.order-invoice :order="$order" />
      @endforeach
    </div>
  </div>
@endsection
