@extends('layouts.app')
@section('title', 'Tambah Pengguna')

@section('content')
<h1 class="text-xl font-extrabold text-navy-900 mb-6">Tambah Pengguna</h1>
<div class="bg-white border border-slate-200 rounded-xl shadow-sm p-6 max-w-3xl">
    <form action="{{ route('users.store') }}" method="POST">
        @include('users._form')
    </form>
</div>
@endsection
