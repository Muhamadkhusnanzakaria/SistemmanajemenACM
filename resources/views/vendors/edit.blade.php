@extends('layouts.app')
@section('title', 'Edit Vendor')

@section('content')
<h1 class="text-xl font-extrabold text-navy-900 mb-6">Edit Vendor</h1>
<div class="bg-white border border-slate-200 rounded-xl shadow-sm p-6 max-w-2xl">
    <form action="{{ route('vendors.update', $vendor) }}" method="POST">
        @method('PUT')
        @include('vendors._form')
    </form>
</div>
@endsection
