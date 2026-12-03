@extends('layouts.app')
@section('title', 'Detail Surat')

@section('content')
<div class="flex items-center justify-between mb-6">
    <div>
        <a href="{{ route('letters.index', ['type' => $letter->type]) }}" class="text-xs text-slate-400 hover:text-navy-800">&larr; Kembali ke daftar surat {{ $letter->isIncoming() ? 'masuk' : 'keluar' }}</a>
        <h1 class="text-xl font-extrabold text-navy-900 mt-1">{{ $letter->subject }}</h1>
        <p class="text-sm text-slate-500 font-mono">{{ $letter->letter_number ?? '— belum bernomor —' }}</p>
    </div>
    <div class="flex gap-2">
        @if ($letter->isOutgoing())
            @if (!$letter->letter_number && in_array($letter->status, ['draft','review']))
                <form action="{{ route('letters.approve', $letter) }}" method="POST" onsubmit="return confirm('Setujui surat ini dan buat nomor surat resmi?')">
                    @csrf
                    <button class="bg-navy-800 hover:bg-navy-700 text-white text-sm font-bold px-4 py-2 rounded-lg">Setujui & Buat Nomor Surat</button>
                </form>
            @elseif ($letter->status === 'approved')
                <form action="{{ route('letters.send', $letter) }}" method="POST">
                    @csrf
                    <button class="bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold px-4 py-2 rounded-lg">Tandai Terkirim</button>
                </form>
            @endif
        @else
            @if (!in_array($letter->status, ['completed','archived']))
                <form action="{{ route('letters.complete', $letter) }}" method="POST">
                    @csrf
                    <button class="bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold px-4 py-2 rounded-lg">Tandai Selesai</button>
                </form>
            @endif
        @endif
        @if ($letter->status !== 'archived')
            <form action="{{ route('letters.archive', $letter) }}" method="POST">
                @csrf
                <button class="border border-slate-300 text-sm font-bold px-4 py-2 rounded-lg hover:border-slate-400">Arsipkan</button>
            </form>
        @endif
    </div>
</div>

<div class="grid grid-cols-3 gap-6">
    <div class="col-span-2 space-y-6">
        <div class="bg-white border border-slate-200 rounded-xl shadow-sm p-5">
            <h3 class="text-sm font-bold text-navy-900 mb-3">Informasi Surat</h3>
            <dl class="grid grid-cols-2 gap-y-3 text-sm">
                <dt class="text-slate-500">Tanggal Surat</dt><dd class="font-semibold">{{ $letter->letter_date->format('d M Y') }}</dd>
                @if ($letter->isIncoming())
                    <dt class="text-slate-500">Tanggal Diterima</dt><dd class="font-semibold">{{ optional($letter->received_date)->format('d M Y') ?? '-' }}</dd>
                    <dt class="text-slate-500">Pengirim</dt><dd class="font-semibold">{{ $letter->sender }}</dd>
                @else
                    <dt class="text-slate-500">Tujuan</dt><dd class="font-semibold">{{ $letter->recipient }}</dd>
                    <dt class="text-slate-500">Jenis / Divisi</dt><dd class="font-semibold">{{ $letter->jenis_kode }} / {{ $letter->division_code }}</dd>
                @endif
                <dt class="text-slate-500">Dicatat oleh</dt><dd class="font-semibold">{{ $letter->creator->username ?? '-' }}</dd>
                <dt class="text-slate-500">Status</dt><dd class="font-semibold">{{ $letter->statusLabel() }}</dd>
            </dl>
            @if ($letter->description)
                <div class="mt-4 pt-4 border-t border-slate-100 text-sm text-slate-600">{{ $letter->description }}</div>
            @endif
            @if ($letter->file_path)
                <a href="{{ \Illuminate\Support\Facades\Storage::url($letter->file_path) }}" target="_blank" class="inline-block mt-4 text-sm text-navy-800 font-semibold underline">Lihat File Surat</a>
            @endif
        </div>

        @if ($letter->isIncoming())
        <div class="bg-white border border-slate-200 rounded-xl shadow-sm p-5">
            <h3 class="text-sm font-bold text-navy-900 mb-3">Disposisi</h3>

            <div class="space-y-3 mb-5">
                @forelse ($letter->dispositions as $disp)
                <div class="border border-slate-200 rounded-lg p-3">
                    <div class="flex items-center justify-between text-xs text-slate-500 mb-1">
                        <span>{{ $disp->fromUser->username ?? '-' }} &rarr; {{ $disp->toUser->username ?? '-' }}</span>
                        <span>{{ $disp->deadline?->format('d M Y') ?? 'Tanpa deadline' }}</span>
                    </div>
                    <p class="text-sm text-slate-700 mb-2">{{ $disp->instruction }}</p>
                    <div class="flex items-center justify-between">
                        @php
                            $dStatus = ['pending'=>['Menunggu','bg-slate-100 text-slate-500'],'in_progress'=>['Diproses','bg-amber-50 text-amber-700'],'completed'=>['Selesai','bg-emerald-50 text-emerald-700']];
                            [$dLabel,$dCls] = $dStatus[$disp->status];
                        @endphp
                        <span class="px-2 py-1 rounded-full text-xs font-bold {{ $dCls }}">{{ $dLabel }}</span>
                        <form action="{{ route('dispositions.update', $disp) }}" method="POST" class="flex items-center gap-2">
                            @csrf @method('PATCH')
                            <select name="status" onchange="this.form.submit()" class="text-xs border border-slate-300 rounded-lg px-2 py-1">
                                <option value="pending" @selected($disp->status==='pending')>Menunggu</option>
                                <option value="in_progress" @selected($disp->status==='in_progress')>Diproses</option>
                                <option value="completed" @selected($disp->status==='completed')>Selesai</option>
                            </select>
                        </form>
                    </div>
                </div>
                @empty
                <p class="text-sm text-slate-400">Belum ada disposisi untuk surat ini.</p>
                @endforelse
            </div>

            <form action="{{ route('dispositions.store', $letter) }}" method="POST" class="border-t border-slate-100 pt-4">
                @csrf
                <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Disposisikan ke</label>
                <select name="to_user_id" required class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm mb-2">
                    <option value="">— Pilih pengguna —</option>
                    @foreach (\App\Models\User::orderBy('username')->get() as $u)
                        <option value="{{ $u->id }}">{{ $u->username }}</option>
                    @endforeach
                </select>
                <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Instruksi</label>
                <textarea name="instruction" rows="2" required class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm mb-2"></textarea>
                <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Deadline (opsional)</label>
                <input type="date" name="deadline" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm mb-3">
                <button class="bg-navy-800 hover:bg-navy-700 text-white text-sm font-bold px-4 py-2 rounded-lg">Kirim Disposisi</button>
            </form>
        </div>
        @endif
    </div>

    <div class="space-y-6">
        <div class="bg-white border border-slate-200 rounded-xl shadow-sm p-5">
            <h3 class="text-sm font-bold text-navy-900 mb-3">Alur Status</h3>
            <p class="text-xs text-slate-500 leading-relaxed">
                @if ($letter->isOutgoing())
                    Draft &rarr; Review &rarr; Disetujui (nomor dibuat) &rarr; Terkirim &rarr; Diarsipkan
                @else
                    Diterima &rarr; Didisposisikan &rarr; Diproses &rarr; Selesai &rarr; Diarsipkan
                @endif
            </p>
        </div>
    </div>
</div>
@endsection
