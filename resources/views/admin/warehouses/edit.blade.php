@extends('layouts.admin-master')
@section('title', 'Edit warehouse')
@section('content')
  <div class="px-5 pb-10 pt-7 md:px-8 xl:px-10"><div class="mb-7"><h1 class="text-[27px] font-bold tracking-tight">Edit warehouse</h1><p class="mt-1 text-sm text-[#85868d]">{{ $warehouse->name }}</p></div>@include('admin.warehouses._form')</div>
@endsection
