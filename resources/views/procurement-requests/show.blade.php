@extends('layouts.app')
@section('title', 'Detail Pengajuan Barang')

@section('content')
<a href="{{ route('procurement-requests.index') }}" class="text-xs text-slate-400 hover:text-navy-800">&larr; Kembali ke Pengajuan Barang Saya</a>
<div class="flex items-center justify-between mt-1 mb-6">
    <div>
        <h1 class="text-xl font-extrabold text-navy-900 font-mono">{{ $proc->request_number }}</h1>
        <p class="text-sm text-slate-500">{{ $proc->requester->full_name }} &middot; {{ $proc->department->name ?? '-' }}</p>
    </div>
    <div class="flex gap-2">
        @if ($proc->status === 'approved')
        <form action="{{ route('procurement-requests.purchasing', $proc) }}" method="POST">
            @csrf
            <button class="bg-navy-800 hover:bg-navy-700 text-white text-sm font-bold px-4 py-2 rounded-lg">Mulai Proses Pembelian</button>
        </form>
        @endif
        @if ($proc->status === 'purchasing')
        <form action="{{ route('procurement-requests.complete', $proc) }}" method="POST">
            @csrf
            <button class="bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold px-4 py-2 rounded-lg">Tandai Selesai</button>
        </form>
        @endif
    </div>
</div>

<div class="grid grid-cols-3 gap-6">
    <div class="col-span-2 space-y-6">
        <div class="bg-white border border-slate-200 rounded-xl shadow-sm p-5">
            <h3 class="text-sm font-bold text-navy-900 mb-3">Tujuan Pengajuan</h3>
            <p class="text-sm text-slate-600">{{ $proc->purpose }}</p>
        </div>

        <div class="bg-white border border-slate-200 rounded-xl shadow-sm p-5">
            <h3 class="text-sm font-bold text-navy-900 mb-3">Item Barang</h3>
            <table class="w-full text-sm">
                <thead class="text-xs uppercase text-slate-500 border-b border-slate-100">
                    <tr><th class="text-left py-2">Barang</th><th class="text-left py-2">Qty</th><th class="text-left py-2">Vendor</th><th class="text-right py-2">Subtotal</th></tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($proc->items as $item)
                    <tr>
                        <td class="py-2">{{ $item->item_name }} @if($item->notes) <div class="text-xs text-slate-400">{{ $item->notes }}</div> @endif</td>
                        <td class="py-2">{{ $item->quantity }} {{ $item->unit }}</td>
                        <td class="py-2">{{ $item->vendor->name ?? '-' }}</td>
                        <td class="py-2 text-right font-mono">Rp {{ number_format($item->subtotal(), 0, ',', '.') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="text-right font-bold text-navy-900 mt-3 pt-3 border-t border-slate-100">
                Total Estimasi: Rp {{ number_format($proc->total_estimate, 0, ',', '.') }}
            </div>
        </div>

        @if ($proc->request)
        <div class="bg-white border border-slate-200 rounded-xl shadow-sm p-5">
            <h3 class="text-sm font-bold text-navy-900 mb-3">Timeline Approval</h3>
            <div class="space-y-3">
                @foreach ($proc->request->approvalSteps as $step)
                @php
                    $cfg = ['pending'=>['Menunggu','bg-slate-100 text-slate-500','border-slate-200'],'approved'=>['Disetujui','bg-emerald-50 text-emerald-700','border-emerald-200'],'rejected'=>['Ditolak','bg-red-50 text-red-600','border-red-200'],'returned'=>['Dikembalikan','bg-orange-50 text-orange-700','border-orange-200'],'skipped'=>['Dilewati','bg-slate-50 text-slate-400','border-slate-100']];
                    [$label, $cls, $borderCls] = $cfg[$step->status];
                @endphp
                <div class="border {{ $borderCls }} rounded-lg p-3 flex items-center justify-between">
                    <div>
                        <div class="text-xs text-slate-400">Langkah {{ $step->step_order }}</div>
                        <div class="font-semibold text-navy-900">{{ $step->approver->username }}</div>
                        @if ($step->note)<div class="text-xs text-slate-500 mt-1">{{ $step->note }}</div>@endif
                    </div>
                    <span class="px-2 py-1 rounded-full text-xs font-bold {{ $cls }}">{{ $label }}</span>
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>

    <div>
        <div class="bg-white border border-slate-200 rounded-xl shadow-sm p-5">
            <h3 class="text-sm font-bold text-navy-900 mb-3">Status</h3>
            @php $cls = ['draft'=>'bg-slate-100 text-slate-500','submitted'=>'bg-blue-50 text-blue-700','in_review'=>'bg-amber-50 text-amber-700','approved'=>'bg-emerald-50 text-emerald-700','rejected'=>'bg-red-50 text-red-600','returned'=>'bg-orange-50 text-orange-700','purchasing'=>'bg-purple-50 text-purple-700','completed'=>'bg-emerald-50 text-emerald-700']; @endphp
            <span class="px-3 py-1.5 rounded-full text-sm font-bold {{ $cls[$proc->status] }}">{{ $proc->statusLabel() }}</span>
            @if ($proc->status === 'completed')
                <p class="text-xs text-slate-500 mt-4">Kalau ada barang yang jadi aset tetap, catat lewat menu <a href="{{ route('assets.create') }}" class="text-navy-800 underline">Data Aset</a>.</p>
            @endif
        </div>
    </div>
</div>
@endsection
