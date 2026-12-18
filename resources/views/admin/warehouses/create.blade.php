@extends('layouts.admin-master')
@section('title', 'Add warehouse')
@section('content')
  <div class="px-5 pb-10 pt-7 md:px-8 xl:px-10"><div class="mb-7"><h1 class="text-[27px] font-bold tracking-tight">Add warehouse</h1></div>@include('admin.warehouses._form')</div>
@endsection
