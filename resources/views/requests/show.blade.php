@extends('layouts.app')
@section('title', 'Detail Pengajuan')

@section('content')
<a href="{{ route('requests.index') }}" class="text-xs text-slate-400 hover:text-navy-800">&larr; Kembali ke Pengajuan Saya</a>
<div class="flex items-center justify-between mt-1 mb-6">
    <div>
        <h1 class="text-xl font-extrabold text-navy-900">{{ $req->title }}</h1>
        <p class="text-sm text-slate-500 font-mono">{{ $req->request_number }}</p>
    </div>
    @if ($req->status === 'returned')
        <form action="{{ route('requests.resubmit', $req) }}" method="POST">
            @csrf
            <button class="bg-navy-800 hover:bg-navy-700 text-white text-sm font-bold px-4 py-2 rounded-lg">Ajukan Ulang</button>
        </form>
    @endif
</div>

<div class="grid grid-cols-3 gap-6">
    <div class="col-span-2 space-y-6">
        @if ($leave)
        <div class="bg-white border border-slate-200 rounded-xl shadow-sm p-5">
            <h3 class="text-sm font-bold text-navy-900 mb-3">Detail Cuti / Izin</h3>
            <dl class="grid grid-cols-2 gap-y-3 text-sm">
                <dt class="text-slate-500">Jenis</dt><dd class="font-semibold">{{ $leave->leave_type }}</dd>
                <dt class="text-slate-500">Durasi</dt><dd class="font-semibold">{{ $leave->start_date->format('d M Y') }} — {{ $leave->end_date->format('d M Y') }} ({{ $leave->totalDays() }} hari)</dd>
            </dl>
            @if ($leave->reason)
                <div class="mt-4 pt-4 border-t border-slate-100 text-sm text-slate-600">{{ $leave->reason }}</div>
            @endif
        </div>
        @endif

        @if ($procurement)
        <div class="bg-white border border-slate-200 rounded-xl shadow-sm p-5">
            <div class="flex items-center justify-between mb-3">
                <h3 class="text-sm font-bold text-navy-900">Detail Pengadaan Barang</h3>
                <a href="{{ route('procurement-requests.show', $procurement) }}" class="text-xs font-bold text-navy-800 hover:underline">Lihat halaman Procurement &rarr;</a>
            </div>
            <p class="text-sm text-slate-600 mb-3">{{ $procurement->purpose }}</p>
            <table class="w-full text-sm">
                <thead class="text-xs uppercase text-slate-400">
                    <tr><th class="text-left py-1">Item</th><th class="text-left py-1">Qty</th><th class="text-right py-1">Estimasi</th></tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($procurement->items as $item)
                    <tr>
                        <td class="py-2">{{ $item->item_name }}</td>
                        <td class="py-2">{{ $item->quantity }} {{ $item->unit }}</td>
                        <td class="py-2 text-right font-mono">Rp {{ number_format($item->subtotal(), 0, ',', '.') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="text-right text-sm font-bold text-navy-900 mt-2 pt-2 border-t border-slate-100">
                Total Estimasi: Rp {{ number_format($procurement->total_estimate, 0, ',', '.') }}
            </div>
        </div>
        @endif

        <div class="bg-white border border-slate-200 rounded-xl shadow-sm p-5">
            <h3 class="text-sm font-bold text-navy-900 mb-3">Timeline Approval</h3>
            <div class="space-y-3">
                @foreach ($req->approvalSteps as $step)
                @php
                    $cfg = [
                        'pending' => ['Menunggu', 'bg-slate-100 text-slate-500', 'border-slate-200'],
                        'approved' => ['Disetujui', 'bg-emerald-50 text-emerald-700', 'border-emerald-200'],
                        'rejected' => ['Ditolak', 'bg-red-50 text-red-600', 'border-red-200'],
                        'returned' => ['Dikembalikan', 'bg-orange-50 text-orange-700', 'border-orange-200'],
                        'skipped' => ['Dilewati', 'bg-slate-50 text-slate-400', 'border-slate-100'],
                    ];
                    [$label, $cls, $borderCls] = $cfg[$step->status];
                @endphp
                <div class="border {{ $borderCls }} rounded-lg p-3 flex items-start justify-between gap-3">
                    <div>
                        <div class="text-xs text-slate-400">Langkah {{ $step->step_order }}</div>
                        <div class="font-semibold text-navy-900">{{ $step->approver->username }}</div>
                        @if ($step->note)
                            <div class="text-xs text-slate-500 mt-1">Catatan: {{ $step->note }}</div>
                        @endif
                        @if ($step->approved_at)
                            <div class="text-xs text-slate-400 mt-1">{{ $step->approved_at->format('d M Y, H:i') }}</div>
                        @endif
                    </div>
                    <span class="px-2 py-1 rounded-full text-xs font-bold whitespace-nowrap {{ $cls }}">{{ $label }}</span>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <div>
        <div class="bg-white border border-slate-200 rounded-xl shadow-sm p-5">
            <h3 class="text-sm font-bold text-navy-900 mb-3">Status Pengajuan</h3>
            @php
                $statusCls = ['draft'=>'bg-slate-100 text-slate-500','submitted'=>'bg-blue-50 text-blue-700','in_review'=>'bg-amber-50 text-amber-700','approved'=>'bg-emerald-50 text-emerald-700','rejected'=>'bg-red-50 text-red-600','returned'=>'bg-orange-50 text-orange-700','completed'=>'bg-emerald-50 text-emerald-700'];
            @endphp
            <span class="px-3 py-1.5 rounded-full text-sm font-bold {{ $statusCls[$req->status] }}">{{ $req->statusLabel() }}</span>
            @if ($req->description)
                <p class="text-sm text-slate-500 mt-4">{{ $req->description }}</p>
            @endif
        </div>
    </div>
</div>
@endsection
