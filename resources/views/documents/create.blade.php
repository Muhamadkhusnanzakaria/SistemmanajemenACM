@extends('layouts.app')
@section('title', 'Tambah Dokumen')

@section('content')
<h1 class="text-xl font-extrabold text-navy-900 mb-6">Tambah Dokumen</h1>
<div class="bg-white border border-slate-200 rounded-xl shadow-sm p-6 max-w-3xl">
    <form action="{{ route('documents.store') }}" method="POST" enctype="multipart/form-data">
        @include('documents._form')
    </form>
</div>
@endsection
