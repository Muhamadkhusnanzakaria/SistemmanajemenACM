@extends('layouts.app')
@section('title', 'Dokumen')

@section('content')
<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-xl font-extrabold text-navy-900">Dokumen</h1>
        <p class="text-sm text-slate-500">Arsip dokumen perusahaan (legal, kontrak, SOP, dll).</p>
    </div>
    <a href="{{ route('documents.create') }}" class="bg-navy-800 hover:bg-navy-700 text-white text-sm font-bold px-4 py-2 rounded-lg">+ Tambah Dokumen</a>
</div>

<form method="GET" class="mb-4">
    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul / nomor dokumen..."
           class="w-full max-w-sm border border-slate-300 rounded-lg px-3 py-2 text-sm">
</form>

<div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-slate-50 text-xs uppercase text-slate-500">
            <tr>
                <th class="text-left px-4 py-3">No. Dokumen</th>
                <th class="text-left px-4 py-3">Judul</th>
                <th class="text-left px-4 py-3">Kategori</th>
                <th class="text-left px-4 py-3">Pemilik</th>
                <th class="text-left px-4 py-3">Versi</th>
                <th class="text-left px-4 py-3">Akses</th>
                <th class="text-left px-4 py-3">Status</th>
                <th class="px-4 py-3"></th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse ($documents as $doc)
            <tr>
                <td class="px-4 py-3 font-mono">{{ $doc->document_number }}</td>
                <td class="px-4 py-3 font-semibold text-navy-900">
                    {{ $doc->title }}
                    @if ($doc->file_path)
                        <a href="{{ \Illuminate\Support\Facades\Storage::url($doc->file_path) }}" target="_blank" class="ml-1 text-xs text-navy-800 underline">lihat</a>
                    @endif
                </td>
                <td class="px-4 py-3">{{ $doc->category?->name ?? '-' }}</td>
                <td class="px-4 py-3">{{ $doc->owner?->full_name ?? '-' }}</td>
                <td class="px-4 py-3 font-mono">v{{ $doc->version }}</td>
                <td class="px-4 py-3">
                    @php $accessCls = ['public'=>'bg-emerald-50 text-emerald-700','internal'=>'bg-blue-50 text-blue-700','confidential'=>'bg-red-50 text-red-600']; @endphp
                    <span class="px-2 py-1 rounded-full text-xs font-bold {{ $accessCls[$doc->access_level] }}">{{ ucfirst($doc->access_level) }}</span>
                </td>
                <td class="px-4 py-3">
                    @php $statusCls = ['draft'=>'bg-slate-100 text-slate-500','active'=>'bg-emerald-50 text-emerald-700','archived'=>'bg-slate-100 text-slate-500']; @endphp
                    <span class="px-2 py-1 rounded-full text-xs font-bold {{ $statusCls[$doc->status] }}">{{ ucfirst($doc->status) }}</span>
                </td>
                <td class="px-4 py-3 text-right space-x-2 whitespace-nowrap">
                    <a href="{{ route('documents.edit', $doc) }}" class="text-navy-800 font-semibold hover:underline">Edit</a>
                    <form action="{{ route('documents.destroy', $doc) }}" method="POST" class="inline" onsubmit="return confirm('Hapus dokumen ini?')">
                        @csrf @method('DELETE')
                        <button class="text-red-600 font-semibold hover:underline">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="8" class="text-center px-4 py-10 text-slate-400">Belum ada dokumen.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $documents->links() }}</div>
@endsection
