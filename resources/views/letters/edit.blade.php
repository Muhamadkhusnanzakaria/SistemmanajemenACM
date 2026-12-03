@extends('layouts.app')
@section('title', 'Edit Surat')

@php $type = $letter->type; @endphp

@section('content')
<h1 class="text-xl font-extrabold text-navy-900 mb-6">Edit Surat {{ $type === 'incoming' ? 'Masuk' : 'Keluar' }}</h1>
<div class="bg-white border border-slate-200 rounded-xl shadow-sm p-6 max-w-3xl">
    <form action="{{ route('letters.update', $letter) }}" method="POST" enctype="multipart/form-data">
        @method('PUT')
        @include('letters._form')
    </form>
</div>
@endsection
