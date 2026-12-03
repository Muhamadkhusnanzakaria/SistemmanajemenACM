@extends('layouts.app')
@section('title', 'Jabatan')

@section('content')
<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-xl font-extrabold text-navy-900">Jabatan</h1>
        <p class="text-sm text-slate-500">Level jabatan digunakan untuk urutan senioritas.</p>
    </div>
    <a href="{{ route('positions.create') }}" class="bg-navy-800 hover:bg-navy-700 text-white text-sm font-bold px-4 py-2 rounded-lg">+ Tambah Jabatan</a>
</div>

<div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-slate-50 text-xs uppercase text-slate-500">
            <tr>
                <th class="text-left px-4 py-3">Nama</th>
                <th class="text-left px-4 py-3">Kode</th>
                <th class="text-left px-4 py-3">Level</th>
                <th class="text-left px-4 py-3">Status</th>
                <th class="px-4 py-3"></th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse ($positions as $pos)
            <tr>
                <td class="px-4 py-3 font-semibold text-navy-900">{{ $pos->name }}</td>
                <td class="px-4 py-3 font-mono">{{ $pos->code }}</td>
                <td class="px-4 py-3 font-mono">{{ $pos->level }}</td>
                <td class="px-4 py-3">
                    <span class="px-2 py-1 rounded-full text-xs font-bold {{ $pos->status === 'active' ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">
                        {{ $pos->status === 'active' ? 'Aktif' : 'Nonaktif' }}
                    </span>
                </td>
                <td class="px-4 py-3 text-right space-x-2 whitespace-nowrap">
                    <a href="{{ route('positions.edit', $pos) }}" class="text-navy-800 font-semibold hover:underline">Edit</a>
                    <form action="{{ route('positions.destroy', $pos) }}" method="POST" class="inline" onsubmit="return confirm('Hapus jabatan ini?')">
                        @csrf @method('DELETE')
                        <button class="text-red-600 font-semibold hover:underline">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="5" class="text-center px-4 py-10 text-slate-400">Belum ada data jabatan.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $positions->links() }}</div>
@endsection
