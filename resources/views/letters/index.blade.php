@extends('layouts.app')
@section('title', 'Administrasi Surat')

@section('content')
<div class="flex items-center justify-between mb-4">
    <div>
        <h1 class="text-xl font-extrabold text-navy-900">Administrasi Surat</h1>
        <p class="text-sm text-slate-500">Surat keluar mendapat nomor otomatis saat disetujui Director.</p>
    </div>
    <a href="{{ route('letters.create', ['type' => $type]) }}" class="bg-navy-800 hover:bg-navy-700 text-white text-sm font-bold px-4 py-2 rounded-lg">
        + Tambah Surat {{ $type === 'incoming' ? 'Masuk' : 'Keluar' }}
    </a>
</div>

<div class="flex gap-2 mb-4 border-b border-slate-200">
    <a href="{{ route('letters.index', ['type' => 'outgoing']) }}"
       class="px-4 py-2 text-sm font-bold border-b-2 {{ $type === 'outgoing' ? 'border-navy-800 text-navy-900' : 'border-transparent text-slate-400' }}">
        Surat Keluar
    </a>
    <a href="{{ route('letters.index', ['type' => 'incoming']) }}"
       class="px-4 py-2 text-sm font-bold border-b-2 {{ $type === 'incoming' ? 'border-navy-800 text-navy-900' : 'border-transparent text-slate-400' }}">
        Surat Masuk
    </a>
</div>

<form method="GET" class="mb-4">
    <input type="hidden" name="type" value="{{ $type }}">
    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari perihal / nomor surat..."
           class="w-full max-w-sm border border-slate-300 rounded-lg px-3 py-2 text-sm">
</form>

<div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-slate-50 text-xs uppercase text-slate-500">
            <tr>
                <th class="text-left px-4 py-3">{{ $type === 'incoming' ? 'No. Agenda' : 'Nomor Surat' }}</th>
                <th class="text-left px-4 py-3">Tanggal</th>
                <th class="text-left px-4 py-3">Perihal</th>
                <th class="text-left px-4 py-3">{{ $type === 'incoming' ? 'Pengirim' : 'Tujuan' }}</th>
                <th class="text-left px-4 py-3">Status</th>
                <th class="px-4 py-3"></th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse ($letters as $letter)
            <tr>
                <td class="px-4 py-3 font-mono">{{ $letter->letter_number ?? '— belum bernomor —' }}</td>
                <td class="px-4 py-3">{{ $letter->letter_date->format('d M Y') }}</td>
                <td class="px-4 py-3 font-semibold text-navy-900">{{ $letter->subject }}</td>
                <td class="px-4 py-3">{{ $type === 'incoming' ? $letter->sender : $letter->recipient }}</td>
                <td class="px-4 py-3">
                    @php
                        $statusColors = [
                            'draft' => 'bg-slate-100 text-slate-500', 'review' => 'bg-amber-50 text-amber-700',
                            'approved' => 'bg-blue-50 text-blue-700', 'sent' => 'bg-emerald-50 text-emerald-700',
                            'received' => 'bg-blue-50 text-blue-700', 'dispositioned' => 'bg-purple-50 text-purple-700',
                            'in_progress' => 'bg-amber-50 text-amber-700', 'completed' => 'bg-emerald-50 text-emerald-700',
                            'archived' => 'bg-slate-100 text-slate-500', 'rejected' => 'bg-red-50 text-red-600',
                        ];
                    @endphp
                    <span class="px-2 py-1 rounded-full text-xs font-bold {{ $statusColors[$letter->status] ?? 'bg-slate-100' }}">
                        {{ $letter->statusLabel() }}
                    </span>
                </td>
                <td class="px-4 py-3 text-right space-x-2 whitespace-nowrap">
                    <a href="{{ route('letters.show', $letter) }}" class="text-navy-800 font-semibold hover:underline">Detail</a>
                    <a href="{{ route('letters.edit', $letter) }}" class="text-navy-800 font-semibold hover:underline">Edit</a>
                    <form action="{{ route('letters.destroy', $letter) }}" method="POST" class="inline" onsubmit="return confirm('Hapus surat ini?')">
                        @csrf @method('DELETE')
                        <button class="text-red-600 font-semibold hover:underline">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="6" class="text-center px-4 py-10 text-slate-400">Belum ada surat {{ $type === 'incoming' ? 'masuk' : 'keluar' }}.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $letters->links() }}</div>
@endsection
