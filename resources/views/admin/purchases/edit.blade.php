@extends('layouts.admin-master')
@section('title', 'Edit purchase')
@section('content')
  <div class="px-5 pb-10 pt-7 md:px-8 xl:px-10"><div class="mb-7"><h1 class="text-[27px] font-bold tracking-tight">Edit purchase</h1></div>@include('admin.purchases._form')</div>
@endsection
