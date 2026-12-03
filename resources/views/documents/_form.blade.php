@csrf
<div class="grid grid-cols-2 gap-4">
    <div class="col-span-2">
        <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Judul Dokumen</label>
        <input type="text" name="title" value="{{ old('title', $document->title ?? '') }}" required
               class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
    </div>
    <div>
        <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Nomor Dokumen</label>
        <input type="text" name="document_number" value="{{ old('document_number', $document->document_number ?? '') }}" required
               class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm font-mono">
    </div>
    <div>
        <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Kategori</label>
        <select name="category_id" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
            <option value="">— Pilih —</option>
            @foreach ($categories as $cat)
                <option value="{{ $cat->id }}" @selected(old('category_id', $document->category_id ?? null) == $cat->id)>{{ $cat->name }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Pemilik (Karyawan)</label>
        <select name="owner_id" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
            <option value="">— Tidak ada —</option>
            @foreach ($employees as $emp)
                <option value="{{ $emp->id }}" @selected(old('owner_id', $document->owner_id ?? null) == $emp->id)>{{ $emp->full_name }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Tingkat Akses</label>
        <select name="access_level" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
            @php $al = old('access_level', $document->access_level ?? 'internal'); @endphp
            <option value="public" @selected($al==='public')>Public</option>
            <option value="internal" @selected($al==='internal')>Internal</option>
            <option value="confidential" @selected($al==='confidential')>Confidential</option>
        </select>
    </div>
    <div>
        <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Status</label>
        <select name="status" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
            @php $st = old('status', $document->status ?? 'draft'); @endphp
            <option value="draft" @selected($st==='draft')>Draft</option>
            <option value="active" @selected($st==='active')>Aktif</option>
            <option value="archived" @selected($st==='archived')>Diarsipkan</option>
        </select>
    </div>
    <div class="col-span-2">
        <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Deskripsi</label>
        <textarea name="description" rows="3" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">{{ old('description', $document->description ?? '') }}</textarea>
    </div>
    <div class="col-span-2">
        <label class="block text-xs font-bold uppercase text-slate-500 mb-1">
            File {{ isset($document) && $document->file_path ? '— unggah file baru untuk menaikkan versi' : '' }}
        </label>
        <input type="file" name="file" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm bg-white">
        @if (isset($document) && $document->file_path)
            <a href="{{ \Illuminate\Support\Facades\Storage::url($document->file_path) }}" target="_blank" class="text-xs text-navy-800 underline">Lihat file versi saat ini (v{{ $document->version }})</a>
        @endif
    </div>
</div>

<div class="mt-6 flex justify-end gap-2">
    <a href="{{ route('documents.index') }}" class="px-4 py-2 rounded-lg border border-slate-300 text-sm font-semibold">Batal</a>
    <button type="submit" class="px-4 py-2 rounded-lg bg-navy-800 hover:bg-navy-700 text-white text-sm font-bold">Simpan</button>
</div>
