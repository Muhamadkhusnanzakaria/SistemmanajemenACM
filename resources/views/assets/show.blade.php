@extends('layouts.app')
@section('title', 'Detail Aset')

@section('content')
<a href="{{ route('assets.index') }}" class="text-xs text-slate-400 hover:text-navy-800">&larr; Kembali ke Data Aset</a>
<div class="flex items-center justify-between mt-1 mb-6">
    <div>
        <h1 class="text-xl font-extrabold text-navy-900">{{ $asset->name }}</h1>
        <p class="text-sm text-slate-500 font-mono">{{ $asset->asset_code }}</p>
    </div>
    <a href="{{ route('assets.edit', $asset) }}" class="border border-slate-300 text-sm font-bold px-4 py-2 rounded-lg hover:border-slate-400">Edit Aset</a>
</div>

<div class="grid grid-cols-3 gap-6">
    <div class="col-span-2 space-y-6">
        <div class="bg-white border border-slate-200 rounded-xl shadow-sm p-5">
            <h3 class="text-sm font-bold text-navy-900 mb-3">Informasi Aset</h3>
            <dl class="grid grid-cols-2 gap-y-3 text-sm">
                <dt class="text-slate-500">Kategori</dt><dd class="font-semibold">{{ $asset->category->name ?? '-' }}</dd>
                <dt class="text-slate-500">Kondisi</dt><dd class="font-semibold">{{ $asset->conditionLabel() }}</dd>
                <dt class="text-slate-500">Lokasi</dt><dd class="font-semibold">{{ $asset->location ?? '-' }}</dd>
                <dt class="text-slate-500">Nomor Seri</dt><dd class="font-semibold">{{ $asset->serial_number ?? '-' }}</dd>
                <dt class="text-slate-500">Tanggal Beli</dt><dd class="font-semibold">{{ optional($asset->purchase_date)->format('d M Y') ?? '-' }}</dd>
                <dt class="text-slate-500">Harga Beli</dt><dd class="font-semibold">{{ $asset->purchase_price ? 'Rp ' . number_format($asset->purchase_price, 0, ',', '.') : '-' }}</dd>
            </dl>
        </div>

        <div class="bg-white border border-slate-200 rounded-xl shadow-sm p-5">
            <h3 class="text-sm font-bold text-navy-900 mb-3">Riwayat Peminjaman</h3>
            <div class="space-y-2">
                @forelse ($asset->assignments as $a)
                <div class="border border-slate-200 rounded-lg p-3 text-sm">
                    <div class="flex items-center justify-between">
                        <span class="font-semibold text-navy-900">{{ $a->employee->full_name }}</span>
                        <span class="px-2 py-0.5 rounded-full text-xs font-bold {{ $a->isActive() ? 'bg-blue-50 text-blue-700' : 'bg-slate-100 text-slate-500' }}">
                            {{ $a->isActive() ? 'Sedang Dipinjam' : 'Sudah Dikembalikan' }}
                        </span>
                    </div>
                    <div class="text-xs text-slate-400 mt-1">
                        Dipinjam {{ $a->assigned_date->format('d M Y') }}
                        @if ($a->returned_date) &middot; Dikembalikan {{ $a->returned_date->format('d M Y') }} @endif
                    </div>
                    @if ($a->notes)
                        <div class="text-xs text-slate-500 mt-1">{{ $a->notes }}</div>
                    @endif
                </div>
                @empty
                <p class="text-sm text-slate-400">Belum ada riwayat peminjaman.</p>
                @endforelse
            </div>
        </div>
    </div>

    <div class="space-y-6">
        <div class="bg-white border border-slate-200 rounded-xl shadow-sm p-5">
            <h3 class="text-sm font-bold text-navy-900 mb-3">Status</h3>
            @php $cls = ['available'=>'bg-emerald-50 text-emerald-700','in_use'=>'bg-blue-50 text-blue-700','maintenance'=>'bg-amber-50 text-amber-700','disposed'=>'bg-slate-100 text-slate-500']; @endphp
            <span class="px-3 py-1.5 rounded-full text-sm font-bold {{ $cls[$asset->status] }}">{{ $asset->statusLabel() }}</span>
        </div>

        @if ($asset->status === 'available')
        <div class="bg-white border border-slate-200 rounded-xl shadow-sm p-5">
            <h3 class="text-sm font-bold text-navy-900 mb-3">Pinjamkan Aset</h3>
            <form action="{{ route('assets.assign', $asset) }}" method="POST">
                @csrf
                <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Karyawan</label>
                <select name="employee_id" required class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm mb-3">
                    <option value="">— Pilih —</option>
                    @foreach ($employees as $emp)
                        <option value="{{ $emp->id }}">{{ $emp->full_name }}</option>
                    @endforeach
                </select>
                <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Tanggal Pinjam</label>
                <input type="date" name="assigned_date" required value="{{ now()->format('Y-m-d') }}" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm mb-3">
                <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Kondisi Saat Dipinjamkan</label>
                <select name="condition_before" required class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm mb-3">
                    <option value="baru">Baru</option>
                    <option value="baik" selected>Baik</option>
                    <option value="rusak_ringan">Rusak Ringan</option>
                    <option value="rusak_berat">Rusak Berat</option>
                </select>
                <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Catatan (opsional)</label>
                <input type="text" name="notes" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm mb-4">
                <button class="w-full bg-navy-800 hover:bg-navy-700 text-white text-sm font-bold px-4 py-2 rounded-lg">Pinjamkan</button>
            </form>
        </div>
        @elseif ($asset->status === 'in_use' && $asset->currentAssignment())
        <div class="bg-white border border-slate-200 rounded-xl shadow-sm p-5">
            <h3 class="text-sm font-bold text-navy-900 mb-1">Sedang Dipinjam</h3>
            <p class="text-sm text-slate-500 mb-3">{{ $asset->currentAssignment()->employee->full_name }}</p>
            <form action="{{ route('assets.assignments.return', [$asset, $asset->currentAssignment()]) }}" method="POST">
                @csrf
                <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Tanggal Dikembalikan</label>
                <input type="date" name="returned_date" required value="{{ now()->format('Y-m-d') }}" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm mb-3">
                <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Kondisi Saat Dikembalikan</label>
                <select name="condition_after" required class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm mb-3">
                    <option value="baru">Baru</option>
                    <option value="baik" selected>Baik</option>
                    <option value="rusak_ringan">Rusak Ringan</option>
                    <option value="rusak_berat">Rusak Berat</option>
                </select>
                <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Catatan (opsional)</label>
                <input type="text" name="notes" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm mb-4">
                <button class="w-full bg-navy-800 hover:bg-navy-700 text-white text-sm font-bold px-4 py-2 rounded-lg">Tandai Dikembalikan</button>
            </form>
        </div>
        @endif
    </div>
</div>
@endsection
