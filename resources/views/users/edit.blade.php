@extends('layouts.app')
@section('title', 'Edit Pengguna')

@section('content')
<h1 class="text-xl font-extrabold text-navy-900 mb-6">Edit Pengguna — {{ $user->username }}</h1>
<div class="bg-white border border-slate-200 rounded-xl shadow-sm p-6 max-w-3xl">
    <form action="{{ route('users.update', $user) }}" method="POST">
        @method('PUT')
        @include('users._form')
    </form>
</div>
@endsection
