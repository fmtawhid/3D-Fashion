@extends('layouts.admin-master')
@section('title', 'Add admin user')
@section('content')
  <div class="px-5 pb-10 pt-7 md:px-8 xl:px-10">
    <div class="mb-7"><h1 class="text-[27px] font-bold tracking-tight">Add admin user</h1><p class="mt-1 text-sm text-[#85868d]">Create an admin account and choose its access role.</p></div>
    @include('admin.users._form')
  </div>
@endsection
