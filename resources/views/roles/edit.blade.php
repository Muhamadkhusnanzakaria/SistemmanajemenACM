@extends('layouts.app')
@section('title', 'Edit Role')

@section('content')
<h1 class="text-xl font-extrabold text-navy-900 mb-6">Edit Role — {{ $role->name }}</h1>
<div class="bg-white border border-slate-200 rounded-xl shadow-sm p-6 max-w-3xl">
    <form action="{{ route('roles.update', $role) }}" method="POST">
        @method('PUT')
        @include('roles._form')
    </form>
</div>
@endsection
