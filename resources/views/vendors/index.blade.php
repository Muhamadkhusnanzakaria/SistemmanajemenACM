@extends('layouts.app')
@section('title', 'Vendor')

@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-xl font-extrabold text-navy-900">Vendor</h1>
    <a href="{{ route('vendors.create') }}" class="bg-navy-800 hover:bg-navy-700 text-white text-sm font-bold px-4 py-2 rounded-lg">+ Tambah Vendor</a>
</div>

<form method="GET" class="mb-4">
    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama vendor..." class="w-full max-w-sm border border-slate-300 rounded-lg px-3 py-2 text-sm">
</form>

<div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-slate-50 text-xs uppercase text-slate-500">
            <tr>
                <th class="text-left px-4 py-3">Nama</th>
                <th class="text-left px-4 py-3">Kontak</th>
                <th class="text-left px-4 py-3">NPWP</th>
                <th class="text-left px-4 py-3">Status</th>
                <th class="px-4 py-3"></th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse ($vendors as $v)
            <tr>
                <td class="px-4 py-3 font-semibold text-navy-900">{{ $v->name }}</td>
                <td class="px-4 py-3">
                    {{ $v->contact_person ?? '-' }}
                    @if ($v->phone) <div class="text-xs text-slate-400">{{ $v->phone }}</div> @endif
                </td>
                <td class="px-4 py-3 font-mono text-xs">{{ $v->tax_number ?? '-' }}</td>
                <td class="px-4 py-3">
                    <span class="px-2 py-1 rounded-full text-xs font-bold {{ $v->status === 'active' ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">{{ $v->status === 'active' ? 'Aktif' : 'Nonaktif' }}</span>
                </td>
                <td class="px-4 py-3 text-right space-x-2 whitespace-nowrap">
                    <a href="{{ route('vendors.edit', $v) }}" class="text-navy-800 font-semibold hover:underline">Edit</a>
                    <form action="{{ route('vendors.destroy', $v) }}" method="POST" class="inline" onsubmit="return confirm('Hapus vendor ini?')">
                        @csrf @method('DELETE')
                        <button class="text-red-600 font-semibold hover:underline">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="5" class="text-center px-4 py-10 text-slate-400">Belum ada data vendor.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $vendors->links() }}</div>
@endsection
