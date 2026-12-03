@csrf
<div class="grid grid-cols-2 gap-4">
    <div>
        <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Nama Jabatan</label>
        <input type="text" name="name" value="{{ old('name', $position->name ?? '') }}" required
               class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
    </div>
    <div>
        <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Kode</label>
        <input type="text" name="code" value="{{ old('code', $position->code ?? '') }}" required
               class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm font-mono">
    </div>
    <div>
        <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Level (1–20, makin besar makin senior)</label>
        <input type="number" name="level" min="1" max="20" value="{{ old('level', $position->level ?? 1) }}" required
               class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
    </div>
    <div>
        <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Status</label>
        <select name="status" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
            <option value="active" @selected(old('status', $position->status ?? 'active') === 'active')>Aktif</option>
            <option value="inactive" @selected(old('status', $position->status ?? '') === 'inactive')>Nonaktif</option>
        </select>
    </div>
    <div class="col-span-2">
        <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Deskripsi</label>
        <textarea name="description" rows="3" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">{{ old('description', $position->description ?? '') }}</textarea>
    </div>
</div>

<div class="mt-6 flex justify-end gap-2">
    <a href="{{ route('positions.index') }}" class="px-4 py-2 rounded-lg border border-slate-300 text-sm font-semibold">Batal</a>
    <button type="submit" class="px-4 py-2 rounded-lg bg-navy-800 hover:bg-navy-700 text-white text-sm font-bold">Simpan</button>
</div>
