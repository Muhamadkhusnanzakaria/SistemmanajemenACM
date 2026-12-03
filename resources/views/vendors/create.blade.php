@extends('layouts.app')
@section('title', 'Tambah Vendor')

@section('content')
<h1 class="text-xl font-extrabold text-navy-900 mb-6">Tambah Vendor</h1>
<div class="bg-white border border-slate-200 rounded-xl shadow-sm p-6 max-w-2xl">
    <form action="{{ route('vendors.store') }}" method="POST">
        @include('vendors._form')
    </form>
</div>
@endsection
