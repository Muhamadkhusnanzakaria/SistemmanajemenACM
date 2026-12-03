@extends('layouts.app')
@section('title', 'Edit Project')

@section('content')
<h1 class="text-xl font-extrabold text-navy-900 mb-6">Edit Project</h1>
<div class="bg-white border border-slate-200 rounded-xl shadow-sm p-6 max-w-2xl">
    <form action="{{ route('projects.update', $project) }}" method="POST">
        @method('PUT')
        @include('projects._form')
    </form>
</div>
@endsection
