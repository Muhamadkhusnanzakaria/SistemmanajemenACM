@extends('layouts.app')
@section('title', 'Departemen')

@section('content')
<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-xl font-extrabold text-navy-900">Departemen</h1>
        <p class="text-sm text-slate-500">Struktur organisasi perusahaan.</p>
    </div>
    <a href="{{ route('departments.create') }}" class="bg-navy-800 hover:bg-navy-700 text-white text-sm font-bold px-4 py-2 rounded-lg">+ Tambah Departemen</a>
</div>

<div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-slate-50 text-xs uppercase text-slate-500">
            <tr>
                <th class="text-left px-4 py-3">Nama</th>
                <th class="text-left px-4 py-3">Kode</th>
                <th class="text-left px-4 py-3">Manager</th>
                <th class="text-left px-4 py-3">Status</th>
                <th class="px-4 py-3"></th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse ($departments as $dept)
            <tr>
                <td class="px-4 py-3 font-semibold text-navy-900">{{ $dept->name }}</td>
                <td class="px-4 py-3 font-mono">{{ $dept->code }}</td>
                <td class="px-4 py-3">{{ $dept->manager?->full_name ?? '-' }}</td>
                <td class="px-4 py-3">
                    <span class="px-2 py-1 rounded-full text-xs font-bold {{ $dept->status === 'active' ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">
                        {{ $dept->status === 'active' ? 'Aktif' : 'Nonaktif' }}
                    </span>
                </td>
                <td class="px-4 py-3 text-right space-x-2 whitespace-nowrap">
                    <a href="{{ route('departments.edit', $dept) }}" class="text-navy-800 font-semibold hover:underline">Edit</a>
                    <form action="{{ route('departments.destroy', $dept) }}" method="POST" class="inline" onsubmit="return confirm('Hapus departemen ini?')">
                        @csrf @method('DELETE')
                        <button class="text-red-600 font-semibold hover:underline">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="5" class="text-center px-4 py-10 text-slate-400">Belum ada data departemen.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $departments->links() }}</div>
@endsection
