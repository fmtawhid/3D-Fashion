@extends('layouts.admin-master')
@section('title', 'Create coupon')
@section('content')
  <div class="px-5 pb-10 pt-7 md:px-8 xl:px-10">
    <div class="mb-7">
      <h1 class="text-[27px] font-bold tracking-tight">Create coupon</h1>
      <p class="mt-1 text-[15px] text-[#85868d]">Set a percentage discount for online orders.</p>
    </div>
    @include('admin.coupons._form')
  </div>
@endsection
