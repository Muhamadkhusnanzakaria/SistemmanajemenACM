@extends('layouts.app')
@section('title', 'Buat Invoice')

@section('content')
<h1 class="text-xl font-extrabold text-navy-900 mb-6">Buat Invoice</h1>

<div class="bg-white border border-slate-200 rounded-xl shadow-sm p-6 max-w-xl">
    <form action="{{ route('invoices.store') }}" method="POST">
        @csrf
        <div class="grid grid-cols-2 gap-4 mb-4">
            <div>
                <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Client</label>
                <select name="client_id" required class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
                    <option value="">— Pilih —</option>
                    @foreach ($clients as $c)
                        <option value="{{ $c->id }}">{{ $c->company_name }}</option>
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
                <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Tanggal Invoice</label>
                <input type="date" name="invoice_date" required class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Jatuh Tempo</label>
                <input type="date" name="due_date" required class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Subtotal (Rp)</label>
                <input type="number" name="subtotal" min="0" step="1000" required class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Pajak (Rp, opsional)</label>
                <input type="number" name="tax" min="0" step="1000" value="0" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
            </div>
        </div>

        <div class="bg-slate-50 border border-dashed border-slate-300 rounded-lg p-3 text-xs text-slate-500 mb-5">
            Nomor invoice akan dibuat otomatis. Invoice tersimpan sebagai Draft — bisa ditandai "Terkirim" dari halaman detail.
        </div>

        <div class="flex justify-end gap-2">
            <a href="{{ route('invoices.index') }}" class="px-4 py-2 rounded-lg border border-slate-300 text-sm font-semibold">Batal</a>
            <button type="submit" class="px-4 py-2 rounded-lg bg-navy-800 hover:bg-navy-700 text-white text-sm font-bold">Simpan</button>
        </div>
    </form>
</div>
@endsection
