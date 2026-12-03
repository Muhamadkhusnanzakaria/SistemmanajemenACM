@extends('layouts.app')
@section('title', 'Pengeluaran')

@section('content')
<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-xl font-extrabold text-navy-900">Pengeluaran</h1>
        <p class="text-sm text-slate-500">Total disetujui bulan ini: <b>Rp {{ number_format($totalThisMonth, 0, ',', '.') }}</b></p>
    </div>
    <a href="{{ route('expense-transactions.create') }}" class="bg-navy-800 hover:bg-navy-700 text-white text-sm font-bold px-4 py-2 rounded-lg">+ Catat Pengeluaran</a>
</div>

<form method="GET" class="flex gap-3 mb-4">
    <select name="category_id" onchange="this.form.submit()" class="border border-slate-300 rounded-lg px-3 py-2 text-sm">
        <option value="">— Semua Kategori —</option>
        @foreach ($categories as $cat)
            <option value="{{ $cat->id }}" @selected(request('category_id') == $cat->id)>{{ $cat->name }}</option>
        @endforeach
    </select>
    <select name="status" onchange="this.form.submit()" class="border border-slate-300 rounded-lg px-3 py-2 text-sm">
        <option value="">— Semua Status —</option>
        <option value="pending" @selected(request('status')==='pending')>Menunggu</option>
        <option value="approved" @selected(request('status')==='approved')>Disetujui</option>
        <option value="rejected" @selected(request('status')==='rejected')>Ditolak</option>
    </select>
</form>

<div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-slate-50 text-xs uppercase text-slate-500">
            <tr>
                <th class="text-left px-4 py-3">Tanggal</th>
                <th class="text-left px-4 py-3">Kategori</th>
                <th class="text-left px-4 py-3">Project</th>
                <th class="text-left px-4 py-3">Deskripsi</th>
                <th class="text-left px-4 py-3">Jumlah</th>
                <th class="text-left px-4 py-3">Dicatat oleh</th>
                <th class="text-left px-4 py-3">Status</th>
                <th class="px-4 py-3"></th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse ($expenses as $exp)
            <tr>
                <td class="px-4 py-3 whitespace-nowrap">{{ $exp->transaction_date->format('d M Y') }}</td>
                <td class="px-4 py-3">{{ $exp->category->name }}</td>
                <td class="px-4 py-3">{{ $exp->project->name ?? '-' }}</td>
                <td class="px-4 py-3">
                    {{ $exp->description ?? '-' }}
                    @if ($exp->receipt_path)
                        <a href="{{ \Illuminate\Support\Facades\Storage::url($exp->receipt_path) }}" target="_blank" class="ml-1 text-xs text-navy-800 underline">nota</a>
                    @endif
                </td>
                <td class="px-4 py-3 font-mono">Rp {{ number_format($exp->amount, 0, ',', '.') }}</td>
                <td class="px-4 py-3">{{ $exp->creator->username ?? '-' }}</td>
                <td class="px-4 py-3">
                    @php $cls = ['pending'=>'bg-amber-50 text-amber-700','approved'=>'bg-emerald-50 text-emerald-700','rejected'=>'bg-red-50 text-red-600']; @endphp
                    <span class="px-2 py-1 rounded-full text-xs font-bold {{ $cls[$exp->status] }}">{{ $exp->statusLabel() }}</span>
                </td>
                <td class="px-4 py-3 text-right whitespace-nowrap">
                    @if ($exp->status === 'pending')
                        <form action="{{ route('expense-transactions.decide', $exp) }}" method="POST" class="inline">
                            @csrf
                            <button name="decision" value="approved" class="text-emerald-600 font-semibold hover:underline text-xs mr-2">Setujui</button>
                            <button name="decision" value="rejected" class="text-red-600 font-semibold hover:underline text-xs mr-2">Tolak</button>
                        </form>
                    @endif
                    <form action="{{ route('expense-transactions.destroy', $exp) }}" method="POST" class="inline" onsubmit="return confirm('Hapus pengeluaran ini?')">
                        @csrf @method('DELETE')
                        <button class="text-slate-400 font-semibold hover:underline text-xs">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="8" class="text-center px-4 py-10 text-slate-400">Belum ada data pengeluaran.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $expenses->links() }}</div>
@endsection
