@extends('layouts.app')
@section('title', 'Invoice')

@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-xl font-extrabold text-navy-900">Invoice</h1>
    <a href="{{ route('invoices.create') }}" class="bg-navy-800 hover:bg-navy-700 text-white text-sm font-bold px-4 py-2 rounded-lg">+ Buat Invoice</a>
</div>

<form method="GET" class="flex gap-3 mb-4">
    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nomor invoice..." class="border border-slate-300 rounded-lg px-3 py-2 text-sm">
    <select name="status" onchange="this.form.submit()" class="border border-slate-300 rounded-lg px-3 py-2 text-sm">
        <option value="">— Semua Status —</option>
        <option value="draft" @selected(request('status')==='draft')>Draft</option>
        <option value="sent" @selected(request('status')==='sent')>Terkirim</option>
        <option value="paid" @selected(request('status')==='paid')>Lunas</option>
        <option value="cancelled" @selected(request('status')==='cancelled')>Dibatalkan</option>
    </select>
</form>

<div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-slate-50 text-xs uppercase text-slate-500">
            <tr>
                <th class="text-left px-4 py-3">No. Invoice</th>
                <th class="text-left px-4 py-3">Client</th>
                <th class="text-left px-4 py-3">Jatuh Tempo</th>
                <th class="text-left px-4 py-3">Total</th>
                <th class="text-left px-4 py-3">Sisa</th>
                <th class="text-left px-4 py-3">Status</th>
                <th class="px-4 py-3"></th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse ($invoices as $inv)
            <tr>
                <td class="px-4 py-3 font-mono"><a href="{{ route('invoices.show', $inv) }}" class="hover:underline text-navy-900 font-semibold">{{ $inv->invoice_number }}</a></td>
                <td class="px-4 py-3">{{ $inv->client->company_name }}</td>
                <td class="px-4 py-3">
                    {{ $inv->due_date->format('d M Y') }}
                    @if ($inv->isOverdue()) <span class="text-red-600 text-xs font-bold">(Jatuh Tempo)</span> @endif
                </td>
                <td class="px-4 py-3 font-mono">Rp {{ number_format($inv->total, 0, ',', '.') }}</td>
                <td class="px-4 py-3 font-mono">Rp {{ number_format($inv->remaining(), 0, ',', '.') }}</td>
                <td class="px-4 py-3">
                    @php $cls = ['draft'=>'bg-slate-100 text-slate-500','sent'=>'bg-blue-50 text-blue-700','paid'=>'bg-emerald-50 text-emerald-700','cancelled'=>'bg-red-50 text-red-600']; @endphp
                    <span class="px-2 py-1 rounded-full text-xs font-bold {{ $cls[$inv->status] }}">{{ $inv->statusLabel() }}</span>
                </td>
                <td class="px-4 py-3 text-right"><a href="{{ route('invoices.show', $inv) }}" class="text-navy-800 font-semibold hover:underline">Detail</a></td>
            </tr>
            @empty
            <tr><td colspan="7" class="text-center px-4 py-10 text-slate-400">Belum ada invoice.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $invoices->links() }}</div>
@endsection
