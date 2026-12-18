@extends('layouts.admin-master')
@section('title', 'Add product')
@section('content')
  <div class="px-5 pb-10 pt-7 md:px-8 xl:px-10">
    <div class="mb-7"><h1 class="text-[27px] font-bold tracking-tight">Add product</h1><p class="mt-1 text-[15px] text-[#85868d]">Create a catalog item and configure its gallery and options.</p></div>
    @include('admin.products._form')
  </div>
@endsection
