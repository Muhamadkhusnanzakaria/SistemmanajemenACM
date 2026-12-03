@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<div class="mb-6">
    <h1 class="text-xl font-extrabold text-navy-900">Dashboard</h1>
    <p class="text-sm text-slate-500">Ringkasan seluruh modul — SDM, Surat, Pengajuan, Client/Project, Keuangan, Aset.</p>
</div>

@if ($isExecutive)
<div class="bg-navy-950 rounded-xl p-6 mb-8 text-white">
    <div class="flex items-center justify-between mb-4">
        <h2 class="font-extrabold text-lg">Ringkasan Direktur</h2>
        <span class="text-[11px] uppercase tracking-wide text-slate-400">Khusus Director / Super Admin</span>
    </div>

    <div class="grid grid-cols-4 gap-4 mb-6">
        <div class="bg-white/5 rounded-lg p-4">
            <div class="text-xs text-slate-400">Karyawan</div>
            <div class="text-xl font-mono font-bold text-gold-soft mt-1">{{ $totalEmployees }}</div>
        </div>
        <div class="bg-white/5 rounded-lg p-4">
            <div class="text-xs text-slate-400">Project Aktif</div>
            <div class="text-xl font-mono font-bold text-gold-soft mt-1">{{ $activeProjects }}</div>
        </div>
        <div class="bg-white/5 rounded-lg p-4">
            <div class="text-xs text-slate-400">Client Aktif</div>
            <div class="text-xl font-mono font-bold text-gold-soft mt-1">{{ $totalClients }}</div>
        </div>
        <div class="bg-white/5 rounded-lg p-4">
            <div class="text-xs text-slate-400">Approval Menunggu (Semua)</div>
            <div class="text-xl font-mono font-bold text-gold-soft mt-1">{{ $execPendingApprovalsCount }}</div>
        </div>
    </div>

    <div class="grid grid-cols-2 gap-6">
        <div>
            <h3 class="text-sm font-bold mb-2">Pengajuan Menunggu Approval</h3>
            <div class="bg-white/5 rounded-lg overflow-hidden">
                @forelse ($execPendingApprovalsList as $step)
                <div class="px-4 py-2.5 border-b border-white/5 text-sm flex items-center justify-between">
                    <div>
                        <div class="font-semibold">{{ $step->request->title }}</div>
                        <div class="text-xs text-slate-400">{{ $step->request->requester->full_name ?? '-' }} &rarr; menunggu {{ $step->approver->username }}</div>
                    </div>
                </div>
                @empty
                <div class="px-4 py-6 text-center text-sm text-slate-400">Tidak ada pengajuan menunggu.</div>
                @endforelse
            </div>
        </div>

        <div>
            <h3 class="text-sm font-bold mb-2">Project Aktif & Progres</h3>
            <div class="bg-white/5 rounded-lg overflow-hidden">
                @forelse ($execActiveProjects as $p)
                <div class="px-4 py-2.5 border-b border-white/5 text-sm">
                    <div class="flex items-center justify-between mb-1">
                        <span class="font-semibold">{{ $p->name }}</span>
                        <span class="text-xs text-slate-400">{{ $p->progressPercent() }}%</span>
                    </div>
                    <div class="w-full bg-white/10 rounded-full h-1.5">
                        <div class="bg-gold h-1.5 rounded-full" style="width: {{ $p->progressPercent() }}%"></div>
                    </div>
                </div>
                @empty
                <div class="px-4 py-6 text-center text-sm text-slate-400">Tidak ada project aktif.</div>
                @endforelse
            </div>
        </div>
    </div>

    <div class="grid grid-cols-3 gap-4 mt-6">
        <div class="bg-white/5 rounded-lg p-4">
            <div class="text-xs text-slate-400">Pemasukan Tahun Ini</div>
            <div class="text-lg font-mono font-bold text-emerald-400 mt-1">Rp {{ number_format($execIncomeThisYear, 0, ',', '.') }}</div>
        </div>
        <div class="bg-white/5 rounded-lg p-4">
            <div class="text-xs text-slate-400">Pengeluaran Tahun Ini</div>
            <div class="text-lg font-mono font-bold text-red-400 mt-1">Rp {{ number_format($execExpenseThisYear, 0, ',', '.') }}</div>
        </div>
        <div class="bg-white/5 rounded-lg p-4">
            <div class="text-xs text-slate-400">Piutang Belum Dibayar</div>
            <div class="text-lg font-mono font-bold text-amber-400 mt-1">Rp {{ number_format($execOutstandingReceivable, 0, ',', '.') }}</div>
        </div>
    </div>

    <div class="mt-6">
        <h3 class="text-sm font-bold mb-2">Aktivitas Terbaru</h3>
        <div class="bg-white/5 rounded-lg overflow-hidden">
            @forelse ($execRecentActivity as $log)
            <div class="px-4 py-2 border-b border-white/5 text-xs text-slate-300 flex items-center justify-between">
                <span>{{ $log->user->username ?? 'Sistem' }} — {{ $log->action }} {{ $log->module }}</span>
                <span class="text-slate-500">{{ $log->created_at->diffForHumans() }}</span>
            </div>
            @empty
            <div class="px-4 py-6 text-center text-sm text-slate-400">Belum ada aktivitas tercatat.</div>
            @endforelse
        </div>
    </div>

    <a href="{{ route('reports.index') }}" class="inline-block mt-5 text-sm font-bold text-gold-soft hover:underline">Lihat Laporan lengkap &rarr;</a>
</div>
@endif

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-sm">
        <div class="text-xs font-bold uppercase text-slate-500">Menunggu Approval Saya</div>
        <div class="text-2xl font-mono font-bold text-red-600 mt-1">{{ $myPendingApprovals }}</div>
    </div>
    <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-sm">
        <div class="text-xs font-bold uppercase text-slate-500">Piutang Belum Dibayar</div>
        <div class="text-xl font-mono font-bold text-amber-600 mt-1">Rp {{ number_format($outstandingInvoiceTotal, 0, ',', '.') }}</div>
        @if ($overdueInvoiceCount > 0)
            <div class="text-xs text-red-600 font-bold mt-1">{{ $overdueInvoiceCount }} invoice jatuh tempo</div>
        @endif
    </div>
    <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-sm">
        <div class="text-xs font-bold uppercase text-slate-500">Pengeluaran Bulan Ini</div>
        <div class="text-xl font-mono font-bold text-blue-700 mt-1">Rp {{ number_format($expenseThisMonth, 0, ',', '.') }}</div>
        @if ($pendingExpenseCount > 0)
            <div class="text-xs text-amber-600 font-bold mt-1">{{ $pendingExpenseCount }} menunggu persetujuan</div>
        @endif
    </div>
    <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-sm">
        <div class="text-xs font-bold uppercase text-slate-500">Notifikasi Belum Dibaca</div>
        <div class="text-2xl font-mono font-bold text-navy-900 mt-1">{{ $unreadNotifications }}</div>
    </div>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-sm">
        <div class="text-xs font-bold uppercase text-slate-500">Karyawan Aktif</div>
        <div class="text-xl font-mono font-bold text-navy-900 mt-1">{{ $totalEmployees }}</div>
    </div>
    <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-sm">
        <div class="text-xs font-bold uppercase text-slate-500">Client Aktif</div>
        <div class="text-xl font-mono font-bold text-navy-900 mt-1">{{ $totalClients }}</div>
    </div>
    <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-sm">
        <div class="text-xs font-bold uppercase text-slate-500">Project Berjalan</div>
        <div class="text-xl font-mono font-bold text-navy-900 mt-1">{{ $activeProjects }}</div>
    </div>
    <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-sm">
        <div class="text-xs font-bold uppercase text-slate-500">Aset Sedang Dipakai</div>
        <div class="text-xl font-mono font-bold text-navy-900 mt-1">{{ $assetsInUse }}</div>
    </div>
</div>

<div class="grid grid-cols-2 gap-6 mb-8">
    <div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
        <div class="px-5 py-3 border-b border-slate-100 font-bold text-sm text-navy-900">Surat Terbaru</div>
        <table class="w-full text-sm">
            <tbody class="divide-y divide-slate-100">
                @forelse ($recentLetters as $letter)
                <tr>
                    <td class="px-4 py-3">
                        <a href="{{ route('letters.show', $letter) }}" class="text-navy-800 hover:underline font-semibold">{{ $letter->subject }}</a>
                        <div class="text-xs text-slate-400">{{ $letter->letter_number ?? '—' }} &middot; {{ $letter->statusLabel() }}</div>
                    </td>
                </tr>
                @empty
                <tr><td class="text-center px-4 py-8 text-slate-400">Belum ada surat.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
        <div class="px-5 py-3 border-b border-slate-100 font-bold text-sm text-navy-900 flex items-center justify-between">
            Notifikasi Terbaru
            <a href="{{ route('notifications.index') }}" class="text-xs font-normal text-navy-700 hover:underline">Lihat semua</a>
        </div>
        <table class="w-full text-sm">
            <tbody class="divide-y divide-slate-100">
                @forelse ($recentNotifications as $notif)
                <tr class="{{ $notif->isRead() ? '' : 'bg-amber-50/40' }}">
                    <td class="px-4 py-3">
                        <div class="font-semibold text-navy-900">{{ $notif->title }}</div>
                        <div class="text-xs text-slate-500">{{ $notif->message }}</div>
                    </td>
                </tr>
                @empty
                <tr><td class="text-center px-4 py-8 text-slate-400">Belum ada notifikasi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
