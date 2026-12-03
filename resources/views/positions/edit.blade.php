@extends('layouts.app')
@section('title', 'Edit Jabatan')

@section('content')
<h1 class="text-xl font-extrabold text-navy-900 mb-6">Edit Jabatan</h1>
<div class="bg-white border border-slate-200 rounded-xl shadow-sm p-6 max-w-2xl">
    <form action="{{ route('positions.update', $position) }}" method="POST">
        @method('PUT')
        @include('positions._form')
    </form>
</div>
@endsection
