@extends('layouts.app')
@section('title', 'Karyawan')

@section('content')
<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-xl font-extrabold text-navy-900">Karyawan</h1>
        <p class="text-sm text-slate-500">Data induk karyawan perusahaan.</p>
    </div>
    <a href="{{ route('employees.create') }}" class="bg-navy-800 hover:bg-navy-700 text-white text-sm font-bold px-4 py-2 rounded-lg">+ Tambah Karyawan</a>
</div>

<form method="GET" class="mb-4">
    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama / nomor induk..."
           class="w-full max-w-sm border border-slate-300 rounded-lg px-3 py-2 text-sm">
</form>

<div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-slate-50 text-xs uppercase text-slate-500">
            <tr>
                <th class="text-left px-4 py-3">No. Induk</th>
                <th class="text-left px-4 py-3">Nama</th>
                <th class="text-left px-4 py-3">Departemen</th>
                <th class="text-left px-4 py-3">Jabatan</th>
                <th class="text-left px-4 py-3">Atasan</th>
                <th class="text-left px-4 py-3">Status</th>
                <th class="px-4 py-3"></th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse ($employees as $emp)
            <tr>
                <td class="px-4 py-3 font-mono">{{ $emp->employee_number }}</td>
                <td class="px-4 py-3 font-semibold text-navy-900">{{ $emp->full_name }}</td>
                <td class="px-4 py-3">{{ $emp->department?->name ?? '-' }}</td>
                <td class="px-4 py-3">{{ $emp->position?->name ?? '-' }}</td>
                <td class="px-4 py-3">{{ $emp->supervisor?->full_name ?? '-' }}</td>
                <td class="px-4 py-3">
                    @php
                        $statusMap = [
                            'active' => ['Aktif', 'bg-emerald-50 text-emerald-700'],
                            'resigned' => ['Resign', 'bg-slate-100 text-slate-500'],
                            'terminated' => ['Diberhentikan', 'bg-red-50 text-red-600'],
                            'on_leave' => ['Cuti', 'bg-amber-50 text-amber-700'],
                        ];
                        [$label, $cls] = $statusMap[$emp->employment_status] ?? [$emp->employment_status, 'bg-slate-100'];
                    @endphp
                    <span class="px-2 py-1 rounded-full text-xs font-bold {{ $cls }}">{{ $label }}</span>
                </td>
                <td class="px-4 py-3 text-right space-x-2 whitespace-nowrap">
                    <a href="{{ route('employees.edit', $emp) }}" class="text-navy-800 font-semibold hover:underline">Edit</a>
                    <form action="{{ route('employees.destroy', $emp) }}" method="POST" class="inline" onsubmit="return confirm('Hapus data karyawan ini?')">
                        @csrf @method('DELETE')
                        <button class="text-red-600 font-semibold hover:underline">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="7" class="text-center px-4 py-10 text-slate-400">Belum ada data karyawan.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $employees->links() }}</div>
@endsection
