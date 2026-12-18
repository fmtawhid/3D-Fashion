@extends('layouts.admin-master')
@section('title', 'Add attribute')
@section('content')
  <div class="px-5 pb-10 pt-7 md:px-8 xl:px-10"><div class="mb-7"><h1 class="text-[27px] font-bold tracking-tight">Add attribute</h1><p class="mt-1 text-[15px] text-[#85868d]">Create a reusable product option and its values.</p></div>@include('admin.attributes._form')</div>
@endsection
