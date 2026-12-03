@extends('layouts.app')
@section('title', 'Buat Pengajuan Barang')

@section('content')
<h1 class="text-xl font-extrabold text-navy-900 mb-2">Buat Pengajuan Barang</h1>
<p class="text-sm text-slate-500 mb-6">Pengajuan akan dikirim ke Atasan &rarr; Director &rarr; Finance untuk disetujui.</p>

<div class="bg-white border border-slate-200 rounded-xl shadow-sm p-6 max-w-3xl">
    <form action="{{ route('procurement-requests.store') }}" method="POST">
        @csrf
        <div class="mb-5">
            <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Tujuan / Alasan Pengajuan</label>
            <textarea name="purpose" rows="2" required class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm"></textarea>
        </div>

        <label class="block text-xs font-bold uppercase text-slate-500 mb-2">Item Barang</label>
        <div id="item-rows" class="space-y-3 mb-3"></div>
        <button type="button" id="add-item" class="text-sm font-bold text-navy-800 hover:underline mb-5">+ Tambah Item</button>

        <div class="bg-slate-50 border border-dashed border-slate-300 rounded-lg p-3 text-xs text-slate-500 mb-5">
            Estimasi total akan dihitung otomatis dari qty &times; harga estimasi tiap item.
        </div>

        <div class="flex justify-end gap-2">
            <a href="{{ route('procurement-requests.index') }}" class="px-4 py-2 rounded-lg border border-slate-300 text-sm font-semibold">Batal</a>
            <button type="submit" class="px-4 py-2 rounded-lg bg-navy-800 hover:bg-navy-700 text-white text-sm font-bold">Kirim Pengajuan</button>
        </div>
    </form>
</div>

<template id="item-row-template">
    <div class="item-row border border-slate-200 rounded-lg p-3 grid grid-cols-12 gap-2 items-end">
        <div class="col-span-4">
            <label class="block text-[10px] font-bold uppercase text-slate-500 mb-1">Nama Barang</label>
            <input type="text" name="items[__i__][item_name]" required class="w-full border border-slate-300 rounded-lg px-2 py-1.5 text-sm">
        </div>
        <div class="col-span-2">
            <label class="block text-[10px] font-bold uppercase text-slate-500 mb-1">Qty</label>
            <input type="number" name="items[__i__][quantity]" min="1" value="1" required class="qty w-full border border-slate-300 rounded-lg px-2 py-1.5 text-sm">
        </div>
        <div class="col-span-2">
            <label class="block text-[10px] font-bold uppercase text-slate-500 mb-1">Satuan</label>
            <input type="text" name="items[__i__][unit]" placeholder="pcs" class="w-full border border-slate-300 rounded-lg px-2 py-1.5 text-sm">
        </div>
        <div class="col-span-3">
            <label class="block text-[10px] font-bold uppercase text-slate-500 mb-1">Estimasi Harga (Rp)</label>
            <input type="number" name="items[__i__][estimated_price]" min="0" step="1000" required class="price w-full border border-slate-300 rounded-lg px-2 py-1.5 text-sm">
        </div>
        <div class="col-span-1 text-right">
            <button type="button" class="remove-item text-red-600 text-xs font-bold">Hapus</button>
        </div>
        <div class="col-span-6">
            <label class="block text-[10px] font-bold uppercase text-slate-500 mb-1">Vendor (opsional)</label>
            <select name="items[__i__][vendor_id]" class="w-full border border-slate-300 rounded-lg px-2 py-1.5 text-sm">
                <option value="">— Belum ditentukan —</option>
                @foreach ($vendors as $v)
                    <option value="{{ $v->id }}">{{ $v->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-span-6">
            <label class="block text-[10px] font-bold uppercase text-slate-500 mb-1">Catatan (opsional)</label>
            <input type="text" name="items[__i__][notes]" class="w-full border border-slate-300 rounded-lg px-2 py-1.5 text-sm">
        </div>
    </div>
</template>

<script>
let itemIndex = 0;
const rowsContainer = document.getElementById('item-rows');
const template = document.getElementById('item-row-template');

function addRow() {
    const html = template.innerHTML.replaceAll('__i__', itemIndex);
    const wrapper = document.createElement('div');
    wrapper.innerHTML = html;
    rowsContainer.appendChild(wrapper.firstElementChild);
    itemIndex++;
}

document.getElementById('add-item').addEventListener('click', addRow);

rowsContainer.addEventListener('click', function (e) {
    if (e.target.classList.contains('remove-item')) {
        e.target.closest('.item-row').remove();
    }
});

// minimal 1 baris saat halaman dibuka
addRow();
</script>
@endsection
