@extends('layouts.app')
@section('title', 'Audit Log')

@section('content')
<h1 class="text-xl font-extrabold text-navy-900 mb-2">Audit Log</h1>
<p class="text-sm text-slate-500 mb-6">Riwayat aktivitas penting di sistem (khusus Director / Super Admin).</p>

<form method="GET" class="flex gap-3 mb-4">
    <select name="module" onchange="this.form.submit()" class="border border-slate-300 rounded-lg px-3 py-2 text-sm">
        <option value="">— Semua Modul —</option>
        @foreach ($modules as $m)
            <option value="{{ $m }}" @selected(request('module') === $m)>{{ ucfirst($m) }}</option>
        @endforeach
    </select>
</form>

<div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-slate-50 text-xs uppercase text-slate-500">
            <tr>
                <th class="text-left px-4 py-3">Waktu</th>
                <th class="text-left px-4 py-3">Pengguna</th>
                <th class="text-left px-4 py-3">Aksi</th>
                <th class="text-left px-4 py-3">Modul</th>
                <th class="text-left px-4 py-3">Referensi</th>
                <th class="text-left px-4 py-3">IP</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse ($logs as $log)
            <tr>
                <td class="px-4 py-3 whitespace-nowrap">{{ $log->created_at->format('d M Y, H:i') }}</td>
                <td class="px-4 py-3">{{ $log->user->username ?? 'Sistem' }}</td>
                <td class="px-4 py-3">
                    <span class="px-2 py-1 rounded-full text-xs font-bold bg-slate-100 text-slate-600">{{ $log->action }}</span>
                </td>
                <td class="px-4 py-3">{{ $log->module }}</td>
                <td class="px-4 py-3 font-mono text-xs">{{ $log->reference_type }} #{{ $log->reference_id }}</td>
                <td class="px-4 py-3 text-xs text-slate-400">{{ $log->ip_address }}</td>
            </tr>
            @empty
            <tr><td colspan="6" class="text-center px-4 py-10 text-slate-400">Belum ada aktivitas tercatat.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $logs->links() }}</div>
@endsection
