@extends('layouts.admin-master')

@section('title', 'Customers')

@section('content')
  <div class="px-5 pb-10 pt-7 md:px-8 xl:px-10">
    <div class="mb-7 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
      <div>
        <h1 class="text-[27px] font-bold tracking-tight text-[#25262b]">Customers</h1>
        <p class="mt-1 text-[15px] text-[#85868d]">View registered customers in your store.</p>
      </div>
      @can('customers.create')
        <a href="{{ route('admin.customers.create') }}" class="inline-flex items-center justify-center rounded-lg bg-[#25262b] px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-black">
          Create customer
        </a>
      @endcan
    </div>

    @if (session('success'))
      <div role="status" class="mb-5 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm font-medium text-green-800">
        {{ session('success') }}
      </div>
    @endif

    <section class="overflow-hidden rounded-xl border border-[#e8e8eb] bg-white shadow-soft">
      <div class="flex flex-col gap-3 border-b border-[#f0f0f2] px-5 py-4 md:flex-row md:items-center md:justify-between md:px-6">
        <div>
          <h2 class="text-base font-semibold text-[#25262b]">All customers</h2>
          <p class="mt-1 text-sm text-[#85868d]">{{ $customers->total() }} {{ $customers->total() === 1 ? 'customer' : 'customers' }}</p>
        </div>
        <form method="GET" action="{{ route('admin.customers.index') }}" class="flex items-center gap-2">
          <label for="customer-search" class="sr-only">Search customers</label>
          <input id="customer-search" name="search" value="{{ $search }}" type="search" placeholder="Search name or email..." class="h-10 w-full rounded-lg border border-[#dedee2] px-3 text-sm outline-none ring-[#25262b] focus:border-[#25262b] focus:ring-1 md:w-64">
          <button type="submit" class="h-10 rounded-lg bg-[#25262b] px-4 text-sm font-semibold text-white">Search</button>
          @if ($search !== '')<a href="{{ route('admin.customers.index') }}" class="text-sm font-semibold text-[#686970] underline-offset-4 hover:underline">Clear</a>@endif
        </form>
      </div>

      @if ($customers->isEmpty())
        <div class="px-5 py-14 text-center">
          <h3 class="text-base font-semibold text-[#34353a]">{{ $search !== '' ? 'No matching customers' : 'No customers yet' }}</h3>
          <p class="mt-1 text-sm text-[#85868d]">{{ $search !== '' ? 'Try a different name or email.' : 'Registered customers will appear here.' }}</p>
        </div>
      @else
        <div class="overflow-x-auto">
          <table class="w-full min-w-[600px] text-left text-sm">
            <thead class="bg-[#fafafa] text-xs font-bold uppercase tracking-wider text-[#85868d]">
              <tr>
                <th scope="col" class="px-5 py-3 md:px-6">Customer</th>
                <th scope="col" class="px-5 py-3">Email</th>
                <th scope="col" class="px-5 py-3">Joined</th>
                <th scope="col" class="px-5 py-3 text-right md:px-6">Actions</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-[#f0f0f2]">
              @foreach ($customers as $customer)
                <tr class="transition hover:bg-[#fcfcfc]">
                  <td class="px-5 py-4 md:px-6">
                    <div class="flex items-center gap-3">
                      @if ($customer->image)
                        <img src="{{ Illuminate\Support\Facades\Storage::disk('public')->url($customer->image) }}" alt="" class="h-10 w-10 shrink-0 rounded-full object-cover">
                      @else
                        <div class="grid h-10 w-10 shrink-0 place-items-center rounded-full bg-[#f0f0f2] text-sm font-semibold uppercase text-[#55565d]" aria-hidden="true">
                          {{ Illuminate\Support\Str::substr($customer->name, 0, 1) }}
                        </div>
                      @endif
                      <span class="font-semibold text-[#34353a]">{{ $customer->name }}</span>
                    </div>
                  </td>
                  <td class="px-5 py-4 text-[#686970]">{{ $customer->email }}</td>
                  <td class="px-5 py-4 text-[#85868d]">{{ $customer->created_at->format('M j, Y') }}</td>
                  <td class="px-5 py-4 md:px-6">
                    <div class="flex items-center justify-end gap-3">
                      <a href="{{ route('admin.customers.show', $customer) }}" class="font-semibold text-[#55565d] underline-offset-4 hover:text-black hover:underline">Show</a>
                      @can('customers.edit')<a href="{{ route('admin.customers.edit', $customer) }}" class="font-semibold text-[#55565d] underline-offset-4 hover:text-black hover:underline">Edit</a>@endcan
                      @can('customers.delete')
                        <form method="POST" action="{{ route('admin.customers.destroy', $customer) }}" onsubmit="return confirm('Delete this customer? Their product reviews will also be deleted; order history will be retained.')">
                          @csrf
                          @method('DELETE')
                          <button type="submit" class="font-semibold text-red-700 underline-offset-4 hover:underline">Delete</button>
                        </form>
                      @endcan
                    </div>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>

        <div class="border-t border-[#f0f0f2] px-5 py-4 md:px-6">
          {{ $customers->links() }}
        </div>
      @endif
    </section>
  </div>
@endsection