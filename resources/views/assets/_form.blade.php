@csrf
<div class="grid grid-cols-2 gap-4">
    <div class="col-span-2">
        <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Nama Aset</label>
        <input type="text" name="name" value="{{ old('name', $asset->name ?? '') }}" required
               class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
    </div>
    <div>
        <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Kategori</label>
        <select name="category_id" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
            <option value="">— Pilih —</option>
            @foreach ($categories as $cat)
                <option value="{{ $cat->id }}" @selected(old('category_id', $asset->category_id ?? null) == $cat->id)>{{ $cat->name }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Kondisi</label>
        <select name="condition" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
            @php $cond = old('condition', $asset->condition ?? 'baru'); @endphp
            <option value="baru" @selected($cond==='baru')>Baru</option>
            <option value="baik" @selected($cond==='baik')>Baik</option>
            <option value="rusak_ringan" @selected($cond==='rusak_ringan')>Rusak Ringan</option>
            <option value="rusak_berat" @selected($cond==='rusak_berat')>Rusak Berat</option>
        </select>
    </div>
    <div>
        <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Tanggal Pembelian</label>
        <input type="date" name="purchase_date" value="{{ old('purchase_date', optional($asset->purchase_date ?? null)->format('Y-m-d')) }}"
               class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
    </div>
    <div>
        <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Harga Beli (Rp)</label>
        <input type="number" name="purchase_price" min="0" step="1000" value="{{ old('purchase_price', $asset->purchase_price ?? '') }}"
               class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
    </div>
    <div>
        <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Lokasi</label>
        <input type="text" name="location" value="{{ old('location', $asset->location ?? '') }}" placeholder="Kantor Pusat, Gudang, dst"
               class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
    </div>
    <div>
        <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Nomor Seri</label>
        <input type="text" name="serial_number" value="{{ old('serial_number', $asset->serial_number ?? '') }}"
               class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
    </div>
</div>

<div class="mt-6 flex justify-end gap-2">
    <a href="{{ route('assets.index') }}" class="px-4 py-2 rounded-lg border border-slate-300 text-sm font-semibold">Batal</a>
    <button type="submit" class="px-4 py-2 rounded-lg bg-navy-800 hover:bg-navy-700 text-white text-sm font-bold">Simpan</button>
</div>
