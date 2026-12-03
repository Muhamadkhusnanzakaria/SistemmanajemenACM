@extends('layouts.app')
@section('title', 'Dokumen Karyawan')

@section('content')
<h1 class="text-xl font-extrabold text-navy-900 mb-6">Dokumen Karyawan</h1>

<div class="grid grid-cols-3 gap-6">
    <div class="col-span-2">
        <form method="GET" class="mb-4">
            <select name="employee_id" onchange="this.form.submit()" class="border border-slate-300 rounded-lg px-3 py-2 text-sm">
                <option value="">— Semua karyawan —</option>
                @foreach ($employees as $emp)
                    <option value="{{ $emp->id }}" @selected(request('employee_id') == $emp->id)>{{ $emp->full_name }}</option>
                @endforeach
            </select>
        </form>

        <div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
            <table class="w-full text-sm">
                <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                    <tr>
                        <th class="text-left px-4 py-3">Karyawan</th>
                        <th class="text-left px-4 py-3">Jenis Dokumen</th>
                        <th class="text-left px-4 py-3">No. Dokumen</th>
                        <th class="text-left px-4 py-3">Masa Berlaku</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($documents as $doc)
                    <tr>
                        <td class="px-4 py-3 font-semibold text-navy-900">{{ $doc->employee->full_name ?? '-' }}</td>
                        <td class="px-4 py-3">
                            {{ $doc->document_type }}
                            @if ($doc->file_path)
                                <a href="{{ \Illuminate\Support\Facades\Storage::url($doc->file_path) }}" target="_blank" class="ml-1 text-xs text-navy-800 underline">lihat</a>
                            @endif
                        </td>
                        <td class="px-4 py-3 font-mono">{{ $doc->document_number ?? '-' }}</td>
                        <td class="px-4 py-3">
                            @if ($doc->expiry_date)
                                <span class="{{ $doc->isExpired() ? 'text-red-600 font-bold' : ($doc->isExpiringSoon() ? 'text-amber-600 font-bold' : '') }}">
                                    {{ $doc->expiry_date->format('d M Y') }}
                                    @if ($doc->isExpired()) (Kedaluwarsa) @elseif ($doc->isExpiringSoon()) (Segera habis) @endif
                                </span>
                            @else
                                <span class="text-slate-400">Tidak ada</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-right">
                            <form action="{{ route('employee-documents.destroy', $doc) }}" method="POST" onsubmit="return confirm('Hapus dokumen ini?')">
                                @csrf @method('DELETE')
                                <button class="text-red-600 font-semibold hover:underline text-xs">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center px-4 py-10 text-slate-400">Belum ada dokumen karyawan.</td></tr>
                    @endforelse
                </tbody>
            </table>
            <div class="p-4">{{ $documents->links() }}</div>
        </div>
    </div>

    <div class="bg-white border border-slate-200 rounded-xl shadow-sm p-5 h-fit">
        <h3 class="text-sm font-bold text-navy-900 mb-3">Tambah Dokumen</h3>
        <form action="{{ route('employee-documents.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Karyawan</label>
            <select name="employee_id" required class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm mb-3">
                <option value="">— Pilih —</option>
                @foreach ($employees as $emp)
                    <option value="{{ $emp->id }}">{{ $emp->full_name }}</option>
                @endforeach
            </select>
            <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Jenis Dokumen</label>
            <input type="text" name="document_type" required placeholder="KTP, Ijazah, Kontrak Kerja, dst"
                   class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm mb-3">
            <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Nomor Dokumen</label>
            <input type="text" name="document_number" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm mb-3">
            <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Masa Berlaku (opsional)</label>
            <input type="date" name="expiry_date" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm mb-3">
            <label class="block text-xs font-bold uppercase text-slate-500 mb-1">File</label>
            <input type="file" name="file" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm mb-3 bg-white">
            <button class="w-full bg-navy-800 hover:bg-navy-700 text-white text-sm font-bold px-4 py-2 rounded-lg">Tambah</button>
        </form>
    </div>
</div>
@endsection
