@extends('layouts.app')
@section('title', 'Pengajuan Barang Saya')

@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-xl font-extrabold text-navy-900">Pengajuan Barang Saya</h1>
    <a href="{{ route('procurement-requests.create') }}" class="bg-navy-800 hover:bg-navy-700 text-white text-sm font-bold px-4 py-2 rounded-lg">+ Buat Pengajuan Barang</a>
</div>

<div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-slate-50 text-xs uppercase text-slate-500">
            <tr>
                <th class="text-left px-4 py-3">No. Pengajuan</th>
                <th class="text-left px-4 py-3">Tujuan</th>
                <th class="text-left px-4 py-3">Jml. Item</th>
                <th class="text-left px-4 py-3">Estimasi Total</th>
                <th class="text-left px-4 py-3">Status</th>
                <th class="px-4 py-3"></th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse ($procurements as $proc)
            <tr>
                <td class="px-4 py-3 font-mono">{{ $proc->request_number }}</td>
                <td class="px-4 py-3 font-semibold text-navy-900">{{ \Illuminate\Support\Str::limit($proc->purpose, 50) }}</td>
                <td class="px-4 py-3 font-mono">{{ $proc->items->count() }}</td>
                <td class="px-4 py-3 font-mono">Rp {{ number_format($proc->total_estimate, 0, ',', '.') }}</td>
                <td class="px-4 py-3">
                    @php $cls = ['draft'=>'bg-slate-100 text-slate-500','submitted'=>'bg-blue-50 text-blue-700','in_review'=>'bg-amber-50 text-amber-700','approved'=>'bg-emerald-50 text-emerald-700','rejected'=>'bg-red-50 text-red-600','returned'=>'bg-orange-50 text-orange-700','purchasing'=>'bg-purple-50 text-purple-700','completed'=>'bg-emerald-50 text-emerald-700']; @endphp
                    <span class="px-2 py-1 rounded-full text-xs font-bold {{ $cls[$proc->status] }}">{{ $proc->statusLabel() }}</span>
                </td>
                <td class="px-4 py-3 text-right"><a href="{{ route('procurement-requests.show', $proc) }}" class="text-navy-800 font-semibold hover:underline">Detail</a></td>
            </tr>
            @empty
            <tr><td colspan="6" class="text-center px-4 py-10 text-slate-400">Belum ada pengajuan barang.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $procurements->links() }}</div>
@endsection
