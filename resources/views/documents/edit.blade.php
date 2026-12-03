@extends('layouts.app')
@section('title', 'Edit Dokumen')

@section('content')
<h1 class="text-xl font-extrabold text-navy-900 mb-6">Edit Dokumen</h1>
<div class="bg-white border border-slate-200 rounded-xl shadow-sm p-6 max-w-3xl">
    <form action="{{ route('documents.update', $document) }}" method="POST" enctype="multipart/form-data">
        @method('PUT')
        @include('documents._form')
    </form>
</div>
@endsection
