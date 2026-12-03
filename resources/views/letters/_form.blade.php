@csrf
<input type="hidden" name="type" value="{{ $type }}">

<div class="grid grid-cols-2 gap-4">
    <div class="col-span-2">
        <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Perihal</label>
        <input type="text" name="subject" value="{{ old('subject', $letter->subject ?? '') }}" required
               class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
    </div>

    <div>
        <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Tanggal Surat</label>
        <input type="date" name="letter_date" value="{{ old('letter_date', optional($letter->letter_date ?? null)->format('Y-m-d')) }}" required
               class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
    </div>

    @if ($type === 'incoming')
        <div>
            <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Tanggal Diterima</label>
            <input type="date" name="received_date" value="{{ old('received_date', optional($letter->received_date ?? null)->format('Y-m-d')) }}" required
                   class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
        </div>
        <div class="col-span-2">
            <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Pengirim</label>
            <input type="text" name="sender" value="{{ old('sender', $letter->sender ?? '') }}" required
                   class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
        </div>
    @else
        <div>
            <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Jenis Surat</label>
            <select name="jenis_kode" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm" {{ isset($letter) && $letter->letter_number ? 'disabled' : 'required' }}>
                @php
                    $jenisOptions = ['SP'=>'Penawaran','SPK'=>'Perjanjian Kerja Sama','ST'=>'Surat Tugas','SK'=>'Surat Keputusan','SKET'=>'Surat Keterangan','SU'=>'Undangan','SPB'=>'Pemberitahuan','ND'=>'Nota Dinas','UM'=>'Umum'];
                    $curJenis = old('jenis_kode', $letter->jenis_kode ?? 'SP');
                @endphp
                @foreach ($jenisOptions as $code => $label)
                    <option value="{{ $code }}" @selected($curJenis === $code)>{{ $label }} ({{ $code }})</option>
                @endforeach
            </select>
            @if (isset($letter) && $letter->letter_number)
                <input type="hidden" name="jenis_kode" value="{{ $letter->jenis_kode }}">
                <p class="text-xs text-slate-400 mt-1">Sudah bernomor, jenis surat tidak bisa diubah lagi.</p>
            @endif
        </div>
        <div>
            <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Divisi Pengirim</label>
            <select name="division_code" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm" {{ isset($letter) && $letter->letter_number ? 'disabled' : 'required' }}>
                @php
                    $divisiOptions = ['DIR'=>'Direktur Utama','OPS'=>'Divisi Operasional & Layanan','KRP'=>'Divisi Kreatif & Produksi','SEK'=>'Sekretariat / Administrasi'];
                    $curDivisi = old('division_code', $letter->division_code ?? 'OPS');
                @endphp
                @foreach ($divisiOptions as $code => $label)
                    <option value="{{ $code }}" @selected($curDivisi === $code)>{{ $label }} ({{ $code }})</option>
                @endforeach
            </select>
            @if (isset($letter) && $letter->letter_number)
                <input type="hidden" name="division_code" value="{{ $letter->division_code }}">
            @endif
        </div>
        <div class="col-span-2">
            <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Tujuan Surat</label>
            <input type="text" name="recipient" value="{{ old('recipient', $letter->recipient ?? '') }}" required
                   class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
        </div>
    @endif

    <div class="col-span-2">
        <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Deskripsi / Catatan</label>
        <textarea name="description" rows="3" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">{{ old('description', $letter->description ?? '') }}</textarea>
    </div>

    <div class="col-span-2">
        <label class="block text-xs font-bold uppercase text-slate-500 mb-1">
            File Surat (PDF/gambar/dokumen) {{ isset($letter) && $letter->file_path ? '— kosongkan jika tidak ingin mengganti' : '' }}
        </label>
        <input type="file" name="file" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm bg-white">
        @if (isset($letter) && $letter->file_path)
            <a href="{{ \Illuminate\Support\Facades\Storage::url($letter->file_path) }}" target="_blank" class="text-xs text-navy-800 underline">Lihat file saat ini</a>
        @endif
    </div>
</div>

<div class="mt-6 flex justify-end gap-2">
    <a href="{{ route('letters.index', ['type' => $type]) }}" class="px-4 py-2 rounded-lg border border-slate-300 text-sm font-semibold">Batal</a>
    <button type="submit" class="px-4 py-2 rounded-lg bg-navy-800 hover:bg-navy-700 text-white text-sm font-bold">Simpan</button>
</div>
