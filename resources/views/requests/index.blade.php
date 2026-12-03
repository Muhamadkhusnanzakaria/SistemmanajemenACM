@extends('layouts.app')
@section('title', 'Pengajuan Saya')

@section('content')
<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-xl font-extrabold text-navy-900">Pengajuan Saya</h1>
        <p class="text-sm text-slate-500">Semua pengajuan yang pernah kamu buat, beserta status approval-nya.</p>
    </div>
    <a href="{{ route('requests.create') }}" class="bg-navy-800 hover:bg-navy-700 text-white text-sm font-bold px-4 py-2 rounded-lg">+ Buat Pengajuan</a>
</div>

<div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-slate-50 text-xs uppercase text-slate-500">
            <tr>
                <th class="text-left px-4 py-3">No. Pengajuan</th>
                <th class="text-left px-4 py-3">Judul</th>
                <th class="text-left px-4 py-3">Diajukan</th>
                <th class="text-left px-4 py-3">Progres Approval</th>
                <th class="text-left px-4 py-3">Status</th>
                <th class="px-4 py-3"></th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse ($requests as $req)
            <tr>
                <td class="px-4 py-3 font-mono">{{ $req->request_number }}</td>
                <td class="px-4 py-3 font-semibold text-navy-900">{{ $req->title }}</td>
                <td class="px-4 py-3">{{ $req->created_at->format('d M Y') }}</td>
                <td class="px-4 py-3">
                    <div class="flex gap-1">
                        @foreach ($req->approvalSteps as $step)
                            @php
                                $dotCls = ['pending'=>'bg-slate-300','approved'=>'bg-emerald-500','rejected'=>'bg-red-500','returned'=>'bg-amber-500','skipped'=>'bg-slate-200'];
                            @endphp
                            <span class="w-3 h-3 rounded-full {{ $dotCls[$step->status] }}" title="{{ $step->approver->username }}: {{ $step->status }}"></span>
                        @endforeach
                    </div>
                </td>
                <td class="px-4 py-3">
                    @php
                        $statusCls = ['draft'=>'bg-slate-100 text-slate-500','submitted'=>'bg-blue-50 text-blue-700','in_review'=>'bg-amber-50 text-amber-700','approved'=>'bg-emerald-50 text-emerald-700','rejected'=>'bg-red-50 text-red-600','returned'=>'bg-orange-50 text-orange-700','completed'=>'bg-emerald-50 text-emerald-700'];
                    @endphp
                    <span class="px-2 py-1 rounded-full text-xs font-bold {{ $statusCls[$req->status] }}">{{ $req->statusLabel() }}</span>
                </td>
                <td class="px-4 py-3 text-right">
                    <a href="{{ route('requests.show', $req) }}" class="text-navy-800 font-semibold hover:underline">Detail</a>
                </td>
            </tr>
            @empty
            <tr><td colspan="6" class="text-center px-4 py-10 text-slate-400">Belum ada pengajuan.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $requests->links() }}</div>
@endsection
