@extends('layouts.admin-master')

@section('title', 'Contact messages')

@section('content')
  <div class="px-5 pb-10 pt-7 md:px-8 xl:px-10">
    <div class="mb-7 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
      <div>
        <h1 class="text-[27px] font-bold tracking-tight text-[#25262b]">Contact messages</h1>
        <p class="mt-1 text-[15px] text-[#85868d]">Messages submitted through the storefront contact form.</p>
      </div>
      <form method="GET" action="{{ route('admin.contact-messages.index') }}" class="flex items-center gap-2">
        <label for="contact-message-search" class="sr-only">Search contact messages</label>
        <input id="contact-message-search" name="search" value="{{ $search }}" type="search" placeholder="Search messages..." class="h-10 w-full rounded-lg border border-[#dedee2] bg-white px-3 text-sm outline-none focus:border-[#25262b] focus:ring-1 sm:w-64">
        <button type="submit" class="h-10 rounded-lg bg-[#25262b] px-4 text-sm font-semibold text-white">Search</button>
        @if ($search !== '')
          <a href="{{ route('admin.contact-messages.index') }}" class="text-sm font-semibold text-[#686970] underline-offset-4 hover:underline">Clear</a>
        @endif
      </form>
    </div>

    <section class="overflow-hidden rounded-xl border border-[#e8e8eb] bg-white shadow-soft">
      <div class="border-b border-[#f0f0f2] px-5 py-4 md:px-6">
        <h2 class="text-base font-semibold text-[#25262b]">All messages</h2>
        <p class="mt-1 text-sm text-[#85868d]">{{ $contactMessages->total() }} {{ $contactMessages->total() === 1 ? 'message' : 'messages' }}</p>
      </div>

      @if ($contactMessages->isEmpty())
        <div class="px-5 py-14 text-center">
          <span class="mx-auto grid h-12 w-12 place-items-center rounded-full bg-[#f4f5f6] text-lg text-[#85868d]"><i class="fa-regular fa-envelope" aria-hidden="true"></i></span>
          <h3 class="mt-4 text-base font-semibold text-[#34353a]">{{ $search !== '' ? 'No matching messages' : 'No contact messages yet' }}</h3>
          <p class="mt-1 text-sm text-[#85868d]">{{ $search !== '' ? 'Try another name, email, topic or keyword.' : 'Messages from the contact form will appear here.' }}</p>
        </div>
      @else
        <div class="overflow-x-auto">
          <table class="w-full min-w-[900px] text-left text-sm">
            <thead class="bg-[#fafafa] text-xs font-bold uppercase tracking-wider text-[#85868d]">
              <tr>
                <th scope="col" class="px-5 py-3 md:px-6">From</th>
                <th scope="col" class="px-5 py-3">Topic</th>
                <th scope="col" class="px-5 py-3">Message</th>
                <th scope="col" class="whitespace-nowrap px-5 py-3">Received</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-[#f0f0f2]">
              @foreach ($contactMessages as $contactMessage)
                <tr class="align-top transition hover:bg-[#fcfcfc]">
                  <td class="px-5 py-4 md:px-6">
                    <p class="font-semibold text-[#34353a]">{{ $contactMessage->name }}</p>
                    <a href="mailto:{{ $contactMessage->email }}" class="mt-1 inline-block text-[#686970] underline-offset-4 hover:text-black hover:underline">{{ $contactMessage->email }}</a>
                  </td>
                  <td class="whitespace-nowrap px-5 py-4 text-[#55565d]">{{ Illuminate\Support\Str::headline($contactMessage->topic) }}</td>
                  <td class="max-w-2xl whitespace-pre-line break-words px-5 py-4 leading-6 text-[#686970]">{{ $contactMessage->message }}</td>
                  <td class="whitespace-nowrap px-5 py-4 text-[#85868d]">{{ $contactMessage->created_at->format('M j, Y g:i A') }}</td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
        <div class="border-t border-[#f0f0f2] px-5 py-4 md:px-6">{{ $contactMessages->links() }}</div>
      @endif
    </section>
  </div>
@endsection
