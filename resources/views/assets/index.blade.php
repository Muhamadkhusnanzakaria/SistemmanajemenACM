@extends('layouts.app')
@section('title', 'Data Aset')

@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-xl font-extrabold text-navy-900">Data Aset</h1>
    <a href="{{ route('assets.create') }}" class="bg-navy-800 hover:bg-navy-700 text-white text-sm font-bold px-4 py-2 rounded-lg">+ Tambah Aset</a>
</div>

<form method="GET" class="flex gap-3 mb-4">
    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama / kode aset..." class="border border-slate-300 rounded-lg px-3 py-2 text-sm">
    <select name="status" onchange="this.form.submit()" class="border border-slate-300 rounded-lg px-3 py-2 text-sm">
        <option value="">— Semua Status —</option>
        <option value="available" @selected(request('status')==='available')>Tersedia</option>
        <option value="in_use" @selected(request('status')==='in_use')>Dipakai</option>
        <option value="maintenance" @selected(request('status')==='maintenance')>Maintenance</option>
        <option value="disposed" @selected(request('status')==='disposed')>Dilepas</option>
    </select>
</form>

<div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-slate-50 text-xs uppercase text-slate-500">
            <tr>
                <th class="text-left px-4 py-3">Kode</th>
                <th class="text-left px-4 py-3">Nama</th>
                <th class="text-left px-4 py-3">Kategori</th>
                <th class="text-left px-4 py-3">Kondisi</th>
                <th class="text-left px-4 py-3">Dipakai Oleh</th>
                <th class="text-left px-4 py-3">Status</th>
                <th class="px-4 py-3"></th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse ($assets as $asset)
            @php $activeAssign = $asset->assignments->firstWhere('returned_date', null); @endphp
            <tr>
                <td class="px-4 py-3 font-mono"><a href="{{ route('assets.show', $asset) }}" class="hover:underline text-navy-900 font-semibold">{{ $asset->asset_code }}</a></td>
                <td class="px-4 py-3">{{ $asset->name }}</td>
                <td class="px-4 py-3">{{ $asset->category->name ?? '-' }}</td>
                <td class="px-4 py-3">{{ $asset->conditionLabel() }}</td>
                <td class="px-4 py-3">{{ $activeAssign->employee->full_name ?? '-' }}</td>
                <td class="px-4 py-3">
                    @php $cls = ['available'=>'bg-emerald-50 text-emerald-700','in_use'=>'bg-blue-50 text-blue-700','maintenance'=>'bg-amber-50 text-amber-700','disposed'=>'bg-slate-100 text-slate-500']; @endphp
                    <span class="px-2 py-1 rounded-full text-xs font-bold {{ $cls[$asset->status] }}">{{ $asset->statusLabel() }}</span>
                </td>
                <td class="px-4 py-3 text-right space-x-2 whitespace-nowrap">
                    <a href="{{ route('assets.show', $asset) }}" class="text-navy-800 font-semibold hover:underline">Detail</a>
                    <a href="{{ route('assets.edit', $asset) }}" class="text-navy-800 font-semibold hover:underline">Edit</a>
                </td>
            </tr>
            @empty
            <tr><td colspan="7" class="text-center px-4 py-10 text-slate-400">Belum ada data aset.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $assets->links() }}</div>
@endsection
