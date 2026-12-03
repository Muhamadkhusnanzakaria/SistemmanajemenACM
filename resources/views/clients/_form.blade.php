@csrf
<div class="grid grid-cols-2 gap-4">
    <div class="col-span-2">
        <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Nama Perusahaan</label>
        <input type="text" name="company_name" value="{{ old('company_name', $client->company_name ?? '') }}" required
               class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
    </div>
    <div>
        <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Contact Person</label>
        <input type="text" name="contact_person" value="{{ old('contact_person', $client->contact_person ?? '') }}"
               class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
    </div>
    <div>
        <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Industri</label>
        <input type="text" name="industry" value="{{ old('industry', $client->industry ?? '') }}"
               class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
    </div>
    <div>
        <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Email</label>
        <input type="email" name="email" value="{{ old('email', $client->email ?? '') }}"
               class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
    </div>
    <div>
        <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Telepon</label>
        <input type="text" name="phone" value="{{ old('phone', $client->phone ?? '') }}"
               class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
    </div>
    <div>
        <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Status</label>
        <select name="status" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
            @php $st = old('status', $client->status ?? 'prospect'); @endphp
            <option value="prospect" @selected($st==='prospect')>Prospek</option>
            <option value="active" @selected($st==='active')>Aktif</option>
            <option value="inactive" @selected($st==='inactive')>Tidak Aktif</option>
        </select>
    </div>
    <div class="col-span-2">
        <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Alamat</label>
        <textarea name="address" rows="2" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">{{ old('address', $client->address ?? '') }}</textarea>
    </div>
    <div class="col-span-2">
        <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Catatan</label>
        <textarea name="notes" rows="2" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">{{ old('notes', $client->notes ?? '') }}</textarea>
    </div>
</div>

<div class="mt-6 flex justify-end gap-2">
    <a href="{{ route('clients.index') }}" class="px-4 py-2 rounded-lg border border-slate-300 text-sm font-semibold">Batal</a>
    <button type="submit" class="px-4 py-2 rounded-lg bg-navy-800 hover:bg-navy-700 text-white text-sm font-bold">Simpan</button>
</div>
