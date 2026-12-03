@extends('layouts.app')
@section('title', 'Edit Aset')

@section('content')
<h1 class="text-xl font-extrabold text-navy-900 mb-6">Edit Aset — {{ $asset->name }}</h1>
<div class="bg-white border border-slate-200 rounded-xl shadow-sm p-6 max-w-2xl">
    <form action="{{ route('assets.update', $asset) }}" method="POST">
        @method('PUT')
        @include('assets._form')
    </form>
</div>
@endsection
