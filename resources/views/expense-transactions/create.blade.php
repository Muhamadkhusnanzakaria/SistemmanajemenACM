@extends('layouts.app')
@section('title', 'Catat Pengeluaran')

@section('content')
<h1 class="text-xl font-extrabold text-navy-900 mb-6">Catat Pengeluaran</h1>

<div class="bg-white border border-slate-200 rounded-xl shadow-sm p-6 max-w-xl">
    <form action="{{ route('expense-transactions.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="grid grid-cols-2 gap-4 mb-4">
            <div>
                <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Kategori</label>
                <select name="category_id" required class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
                    <option value="">— Pilih —</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Project (opsional)</label>
                <select name="project_id" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
                    <option value="">— Tidak terkait project —</option>
                    @foreach ($projects as $p)
                        <option value="{{ $p->id }}">{{ $p->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Tanggal</label>
                <input type="date" name="transaction_date" required class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Jumlah (Rp)</label>
                <input type="number" name="amount" min="0" step="1000" required class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
            </div>
        </div>
        <div class="mb-4">
            <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Deskripsi</label>
            <textarea name="description" rows="2" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm"></textarea>
        </div>
        <div class="mb-5">
            <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Nota / Bukti (opsional)</label>
            <input type="file" name="receipt" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm bg-white">
        </div>

        <div class="bg-slate-50 border border-dashed border-slate-300 rounded-lg p-3 text-xs text-slate-500 mb-5">
            Pengeluaran ini akan berstatus "Menunggu" sampai disetujui oleh Finance/Director.
        </div>

        <div class="flex justify-end gap-2">
            <a href="{{ route('expense-transactions.index') }}" class="px-4 py-2 rounded-lg border border-slate-300 text-sm font-semibold">Batal</a>
            <button type="submit" class="px-4 py-2 rounded-lg bg-navy-800 hover:bg-navy-700 text-white text-sm font-bold">Simpan</button>
        </div>
    </form>
</div>
@endsection
