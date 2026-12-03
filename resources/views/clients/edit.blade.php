@extends('layouts.app')
@section('title', 'Edit Client')

@section('content')
<h1 class="text-xl font-extrabold text-navy-900 mb-6">Edit Client</h1>
<div class="bg-white border border-slate-200 rounded-xl shadow-sm p-6 max-w-2xl">
    <form action="{{ route('clients.update', $client) }}" method="POST">
        @method('PUT')
        @include('clients._form')
    </form>
</div>
@endsection
