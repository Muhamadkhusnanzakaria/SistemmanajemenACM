@extends('layouts.app')
@section('title', 'Tambah Jabatan')

@section('content')
<h1 class="text-xl font-extrabold text-navy-900 mb-6">Tambah Jabatan</h1>
<div class="bg-white border border-slate-200 rounded-xl shadow-sm p-6 max-w-2xl">
    <form action="{{ route('positions.store') }}" method="POST">
        @include('positions._form')
    </form>
</div>
@endsection
