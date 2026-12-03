@extends('layouts.app')
@section('title', 'Tambah Aset')

@section('content')
<h1 class="text-xl font-extrabold text-navy-900 mb-6">Tambah Aset</h1>
<div class="bg-white border border-slate-200 rounded-xl shadow-sm p-6 max-w-2xl">
    <form action="{{ route('assets.store') }}" method="POST">
        @include('assets._form')
    </form>
</div>
@endsection
