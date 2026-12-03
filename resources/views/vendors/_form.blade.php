@csrf
<div class="grid grid-cols-2 gap-4">
    <div class="col-span-2">
        <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Nama Vendor</label>
        <input type="text" name="name" value="{{ old('name', $vendor->name ?? '') }}" required class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
    </div>
    <div>
        <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Kontak Person</label>
        <input type="text" name="contact_person" value="{{ old('contact_person', $vendor->contact_person ?? '') }}" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
    </div>
    <div>
        <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Telepon</label>
        <input type="text" name="phone" value="{{ old('phone', $vendor->phone ?? '') }}" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
    </div>
    <div>
        <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Email</label>
        <input type="email" name="email" value="{{ old('email', $vendor->email ?? '') }}" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
    </div>
    <div>
        <label class="block text-xs font-bold uppercase text-slate-500 mb-1">NPWP</label>
        <input type="text" name="tax_number" value="{{ old('tax_number', $vendor->tax_number ?? '') }}" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
    </div>
    @if (isset($vendor))
    <div>
        <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Status</label>
        <select name="status" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
            <option value="active" @selected($vendor->status==='active')>Aktif</option>
            <option value="inactive" @selected($vendor->status==='inactive')>Nonaktif</option>
        </select>
    </div>
    @endif
    <div class="col-span-2">
        <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Alamat</label>
        <textarea name="address" rows="2" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">{{ old('address', $vendor->address ?? '') }}</textarea>
    </div>
</div>

<div class="mt-6 flex justify-end gap-2">
    <a href="{{ route('vendors.index') }}" class="px-4 py-2 rounded-lg border border-slate-300 text-sm font-semibold">Batal</a>
    <button type="submit" class="px-4 py-2 rounded-lg bg-navy-800 hover:bg-navy-700 text-white text-sm font-bold">Simpan</button>
</div>
