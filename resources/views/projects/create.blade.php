@extends('layouts.app')
@section('title', 'Buat Project')

@section('content')
<h1 class="text-xl font-extrabold text-navy-900 mb-6">Buat Project</h1>
<div class="bg-white border border-slate-200 rounded-xl shadow-sm p-6 max-w-2xl">
    <form action="{{ route('projects.store') }}" method="POST">
        @include('projects._form')
    </form>
</div>
@endsection
