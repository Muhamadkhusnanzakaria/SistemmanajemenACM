@extends('layouts.app')
@section('title', 'Laporan')

@section('content')
<h1 class="text-xl font-extrabold text-navy-900 mb-2">Laporan</h1>
<p class="text-sm text-slate-500 mb-6">Ringkasan data lintas modul, bisa diunduh sebagai CSV.</p>

<div class="flex gap-2 mb-6 border-b border-slate-200">
    @foreach (['financial' => 'Keuangan', 'project' => 'Project', 'employee' => 'Karyawan', 'asset' => 'Aset'] as $key => $label)
    <a href="{{ route('reports.index', ['type' => $key]) }}"
       class="px-4 py-2 text-sm font-bold border-b-2 {{ $type === $key ? 'border-navy-800 text-navy-900' : 'border-transparent text-slate-400' }}">
        {{ $label }}
    </a>
    @endforeach
</div>

{{-- ================= KEUANGAN ================= --}}
@if ($type === 'financial')
<form method="GET" class="flex items-end gap-3 mb-4">
    <input type="hidden" name="type" value="financial">
    <div>
        <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Tahun</label>
        <input type="number" name="year" value="{{ $year }}" class="border border-slate-300 rounded-lg px-3 py-2 text-sm w-28">
    </div>
    <button class="bg-navy-800 hover:bg-navy-700 text-white text-sm font-bold px-4 py-2 rounded-lg">Tampilkan</button>
    <a href="{{ route('reports.index', ['type' => 'financial', 'year' => $year, 'export' => 'csv']) }}" class="border border-slate-300 text-sm font-bold px-4 py-2 rounded-lg hover:border-slate-400">Unduh CSV</a>
</form>

<div class="grid grid-cols-3 gap-4 mb-4">
    <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-sm">
        <div class="text-xs font-bold uppercase text-slate-500">Total Pemasukan {{ $year }}</div>
        <div class="text-xl font-mono font-bold text-emerald-600 mt-1">Rp {{ number_format($totalIncome, 0, ',', '.') }}</div>
    </div>
    <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-sm">
        <div class="text-xs font-bold uppercase text-slate-500">Total Pengeluaran {{ $year }}</div>
        <div class="text-xl font-mono font-bold text-red-600 mt-1">Rp {{ number_format($totalExpense, 0, ',', '.') }}</div>
    </div>
    <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-sm">
        <div class="text-xs font-bold uppercase text-slate-500">Selisih</div>
        <div class="text-xl font-mono font-bold text-navy-900 mt-1">Rp {{ number_format($totalIncome - $totalExpense, 0, ',', '.') }}</div>
    </div>
</div>

<div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-slate-50 text-xs uppercase text-slate-500">
            <tr><th class="text-left px-4 py-3">Bulan</th><th class="text-right px-4 py-3">Pemasukan</th><th class="text-right px-4 py-3">Pengeluaran</th><th class="text-right px-4 py-3">Selisih</th></tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @foreach ($rows as $r)
            <tr>
                <td class="px-4 py-3 font-semibold text-navy-900">{{ $r['bulan'] }}</td>
                <td class="px-4 py-3 text-right font-mono">{{ number_format($r['pemasukan'], 0, ',', '.') }}</td>
                <td class="px-4 py-3 text-right font-mono">{{ number_format($r['pengeluaran'], 0, ',', '.') }}</td>
                <td class="px-4 py-3 text-right font-mono {{ $r['selisih'] < 0 ? 'text-red-600' : 'text-emerald-600' }}">{{ number_format($r['selisih'], 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endif

{{-- ================= PROJECT ================= --}}
@if ($type === 'project')
<div class="flex items-center justify-between mb-4">
    <form method="GET" class="flex items-end gap-3">
        <input type="hidden" name="type" value="project">
        <select name="status" onchange="this.form.submit()" class="border border-slate-300 rounded-lg px-3 py-2 text-sm">
            <option value="">— Semua Status —</option>
            @foreach (['planning'=>'Perencanaan','in_progress'=>'Berjalan','review'=>'Review','revision'=>'Revisi','completed'=>'Selesai','cancelled'=>'Dibatalkan'] as $k => $v)
                <option value="{{ $k }}" @selected(request('status')===$k)>{{ $v }}</option>
            @endforeach
        </select>
    </form>
    <a href="{{ route('reports.index', array_merge(['type'=>'project','export'=>'csv'], request()->only('status'))) }}" class="border border-slate-300 text-sm font-bold px-4 py-2 rounded-lg hover:border-slate-400">Unduh CSV</a>
</div>

<div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-slate-50 text-xs uppercase text-slate-500">
            <tr><th class="text-left px-4 py-3">Kode</th><th class="text-left px-4 py-3">Nama</th><th class="text-left px-4 py-3">Client</th><th class="text-left px-4 py-3">PM</th><th class="text-left px-4 py-3">Status</th><th class="text-left px-4 py-3">Progress</th><th class="text-left px-4 py-3">Deadline</th></tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse ($projects as $p)
            <tr>
                <td class="px-4 py-3 font-mono">{{ $p->project_code }}</td>
                <td class="px-4 py-3 font-semibold text-navy-900">{{ $p->name }}</td>
                <td class="px-4 py-3">{{ $p->client->company_name ?? '-' }}</td>
                <td class="px-4 py-3">{{ $p->projectManager->full_name ?? '-' }}</td>
                <td class="px-4 py-3">{{ $p->statusLabel() }}</td>
                <td class="px-4 py-3">
                    <div class="w-24 bg-slate-100 rounded-full h-2">
                        <div class="bg-navy-800 h-2 rounded-full" style="width: {{ $p->progressPercent() }}%"></div>
                    </div>
                    <span class="text-xs text-slate-400">{{ $p->progressPercent() }}%</span>
                </td>
                <td class="px-4 py-3">{{ optional($p->deadline)->format('d M Y') ?? '-' }}</td>
            </tr>
            @empty
            <tr><td colspan="7" class="text-center px-4 py-10 text-slate-400">Belum ada project.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endif

{{-- ================= KARYAWAN ================= --}}
@if ($type === 'employee')
<div class="flex items-center justify-between mb-4">
    <form method="GET" class="flex items-end gap-3">
        <input type="hidden" name="type" value="employee">
        <select name="department_id" onchange="this.form.submit()" class="border border-slate-300 rounded-lg px-3 py-2 text-sm">
            <option value="">— Semua Departemen —</option>
            @foreach ($departments as $d)
                <option value="{{ $d->id }}" @selected(request('department_id')==$d->id)>{{ $d->name }}</option>
            @endforeach
        </select>
        <select name="status" onchange="this.form.submit()" class="border border-slate-300 rounded-lg px-3 py-2 text-sm">
            <option value="">— Semua Status —</option>
            <option value="active" @selected(request('status')==='active')>Aktif</option>
            <option value="resigned" @selected(request('status')==='resigned')>Resign</option>
            <option value="on_leave" @selected(request('status')==='on_leave')>Cuti</option>
        </select>
    </form>
    <a href="{{ route('reports.index', array_merge(['type'=>'employee','export'=>'csv'], request()->only('department_id','status'))) }}" class="border border-slate-300 text-sm font-bold px-4 py-2 rounded-lg hover:border-slate-400">Unduh CSV</a>
</div>

<div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-slate-50 text-xs uppercase text-slate-500">
            <tr><th class="text-left px-4 py-3">No. Induk</th><th class="text-left px-4 py-3">Nama</th><th class="text-left px-4 py-3">Departemen</th><th class="text-left px-4 py-3">Jabatan</th><th class="text-left px-4 py-3">Status</th></tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse ($employees as $e)
            <tr>
                <td class="px-4 py-3 font-mono">{{ $e->employee_number }}</td>
                <td class="px-4 py-3 font-semibold text-navy-900">{{ $e->full_name }}</td>
                <td class="px-4 py-3">{{ $e->department->name ?? '-' }}</td>
                <td class="px-4 py-3">{{ $e->position->name ?? '-' }}</td>
                <td class="px-4 py-3">{{ $e->employment_status }}</td>
            </tr>
            @empty
            <tr><td colspan="5" class="text-center px-4 py-10 text-slate-400">Tidak ada data.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endif

{{-- ================= ASET ================= --}}
@if ($type === 'asset')
<div class="flex items-center justify-between mb-4">
    <form method="GET" class="flex items-end gap-3">
        <input type="hidden" name="type" value="asset">
        <select name="status" onchange="this.form.submit()" class="border border-slate-300 rounded-lg px-3 py-2 text-sm">
            <option value="">— Semua Status —</option>
            <option value="available" @selected(request('status')==='available')>Tersedia</option>
            <option value="in_use" @selected(request('status')==='in_use')>Dipakai</option>
            <option value="maintenance" @selected(request('status')==='maintenance')>Maintenance</option>
            <option value="disposed" @selected(request('status')==='disposed')>Dilepas</option>
        </select>
    </form>
    <a href="{{ route('reports.index', array_merge(['type'=>'asset','export'=>'csv'], request()->only('status'))) }}" class="border border-slate-300 text-sm font-bold px-4 py-2 rounded-lg hover:border-slate-400">Unduh CSV</a>
</div>

<div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-slate-50 text-xs uppercase text-slate-500">
            <tr><th class="text-left px-4 py-3">Kode</th><th class="text-left px-4 py-3">Nama</th><th class="text-left px-4 py-3">Kategori</th><th class="text-left px-4 py-3">Kondisi</th><th class="text-left px-4 py-3">Status</th><th class="text-left px-4 py-3">Dipinjam Oleh</th></tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse ($assets as $a)
            <tr>
                <td class="px-4 py-3 font-mono">{{ $a->asset_code }}</td>
                <td class="px-4 py-3 font-semibold text-navy-900">{{ $a->name }}</td>
                <td class="px-4 py-3">{{ $a->category->name ?? '-' }}</td>
                <td class="px-4 py-3">{{ $a->conditionLabel() }}</td>
                <td class="px-4 py-3">{{ $a->statusLabel() }}</td>
                <td class="px-4 py-3">{{ optional($a->assignments->first())->employee->full_name ?? '-' }}</td>
            </tr>
            @empty
            <tr><td colspan="6" class="text-center px-4 py-10 text-slate-400">Tidak ada data.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endif
@endsection
