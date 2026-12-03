@extends('layouts.app')
@section('title', 'Detail Invoice')

@section('content')
<a href="{{ route('invoices.index') }}" class="text-xs text-slate-400 hover:text-navy-800">&larr; Kembali ke daftar invoice</a>
<div class="flex items-center justify-between mt-1 mb-6">
    <div>
        <h1 class="text-xl font-extrabold text-navy-900 font-mono">{{ $invoice->invoice_number }}</h1>
        <p class="text-sm text-slate-500">{{ $invoice->client->company_name }} @if($invoice->project) &middot; {{ $invoice->project->name }} @endif</p>
    </div>
    <div class="flex gap-2">
        @if ($invoice->status === 'draft')
        <form action="{{ route('invoices.send', $invoice) }}" method="POST">
            @csrf
            <button class="bg-navy-800 hover:bg-navy-700 text-white text-sm font-bold px-4 py-2 rounded-lg">Tandai Terkirim</button>
        </form>
        @endif
        @if (! in_array($invoice->status, ['paid', 'cancelled']))
        <form action="{{ route('invoices.cancel', $invoice) }}" method="POST" onsubmit="return confirm('Batalkan invoice ini?')">
            @csrf
            <button class="border border-slate-300 text-sm font-bold px-4 py-2 rounded-lg hover:border-slate-400">Batalkan</button>
        </form>
        @endif
    </div>
</div>

<div class="grid grid-cols-3 gap-6">
    <div class="col-span-2 space-y-6">
        <div class="bg-white border border-slate-200 rounded-xl shadow-sm p-5">
            <h3 class="text-sm font-bold text-navy-900 mb-3">Rincian</h3>
            <dl class="grid grid-cols-2 gap-y-2 text-sm">
                <dt class="text-slate-500">Tanggal Invoice</dt><dd class="font-semibold">{{ $invoice->invoice_date->format('d M Y') }}</dd>
                <dt class="text-slate-500">Jatuh Tempo</dt><dd class="font-semibold">{{ $invoice->due_date->format('d M Y') }}</dd>
                <dt class="text-slate-500">Subtotal</dt><dd class="font-mono">Rp {{ number_format($invoice->subtotal, 0, ',', '.') }}</dd>
                <dt class="text-slate-500">Pajak</dt><dd class="font-mono">Rp {{ number_format($invoice->tax, 0, ',', '.') }}</dd>
                <dt class="text-slate-500 font-bold">Total</dt><dd class="font-mono font-bold">Rp {{ number_format($invoice->total, 0, ',', '.') }}</dd>
                <dt class="text-slate-500 font-bold">Sisa Tagihan</dt><dd class="font-mono font-bold text-red-600">Rp {{ number_format($invoice->remaining(), 0, ',', '.') }}</dd>
            </dl>
        </div>

        <div class="bg-white border border-slate-200 rounded-xl shadow-sm p-5">
            <h3 class="text-sm font-bold text-navy-900 mb-3">Riwayat Pembayaran</h3>
            <div class="space-y-2 mb-4">
                @forelse ($invoice->incomeTransactions as $tx)
                <div class="flex items-center justify-between text-sm border border-slate-100 rounded-lg p-3">
                    <div>
                        <div class="font-semibold text-navy-900">Rp {{ number_format($tx->amount, 0, ',', '.') }}</div>
                        <div class="text-xs text-slate-400">{{ $tx->transaction_date->format('d M Y') }} &middot; {{ $tx->payment_method }} @if($tx->reference_number) &middot; Ref: {{ $tx->reference_number }} @endif</div>
                    </div>
                    <div class="text-xs text-slate-400">oleh {{ $tx->creator->username ?? '-' }}</div>
                </div>
                @empty
                <p class="text-sm text-slate-400">Belum ada pembayaran tercatat.</p>
                @endforelse
            </div>

            @if ($invoice->status !== 'cancelled' && $invoice->remaining() > 0)
            <form action="{{ route('invoices.payments.store', $invoice) }}" method="POST" class="border-t border-slate-100 pt-4">
                @csrf
                <div class="grid grid-cols-2 gap-3 mb-3">
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Tanggal Bayar</label>
                        <input type="date" name="transaction_date" required class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Jumlah (Rp)</label>
                        <input type="number" name="amount" min="1" max="{{ $invoice->remaining() }}" step="1000" required class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Metode</label>
                        <select name="payment_method" required class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
                            <option>Transfer Bank</option>
                            <option>Cash / Tunai</option>
                            <option>QRIS</option>
                            <option>E-Wallet</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-500 mb-1">No. Referensi (opsional)</label>
                        <input type="text" name="reference_number" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
                    </div>
                </div>
                <button class="bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold px-4 py-2 rounded-lg">Catat Pembayaran</button>
            </form>
            @endif
        </div>
    </div>

    <div>
        <div class="bg-white border border-slate-200 rounded-xl shadow-sm p-5">
            <h3 class="text-sm font-bold text-navy-900 mb-3">Status</h3>
            @php $cls = ['draft'=>'bg-slate-100 text-slate-500','sent'=>'bg-blue-50 text-blue-700','paid'=>'bg-emerald-50 text-emerald-700','cancelled'=>'bg-red-50 text-red-600']; @endphp
            <span class="px-3 py-1.5 rounded-full text-sm font-bold {{ $cls[$invoice->status] }}">{{ $invoice->statusLabel() }}</span>
            <p class="text-xs text-slate-400 mt-4">Dibuat oleh {{ $invoice->creator->username ?? '-' }}</p>
        </div>
    </div>
</div>
@endsection
