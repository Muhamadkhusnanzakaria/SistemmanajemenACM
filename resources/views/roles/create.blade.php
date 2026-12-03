@extends('layouts.app')
@section('title', 'Tambah Role')

@section('content')
<h1 class="text-xl font-extrabold text-navy-900 mb-6">Tambah Role</h1>
<div class="bg-white border border-slate-200 rounded-xl shadow-sm p-6 max-w-3xl">
    <form action="{{ route('roles.store') }}" method="POST">
        @include('roles._form')
    </form>
</div>
@endsection
