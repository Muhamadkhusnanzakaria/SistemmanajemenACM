@extends('layouts.app')
@section('title', 'Approval')

@section('content')
<h1 class="text-xl font-extrabold text-navy-900 mb-2">Approval</h1>
<p class="text-sm text-slate-500 mb-6">Pengajuan yang menunggu keputusan kamu.</p>

<div class="space-y-4">
    @forelse ($steps as $step)
    <div class="bg-white border border-slate-200 rounded-xl shadow-sm p-5">
        <div class="flex items-start justify-between gap-4 mb-3">
            <div>
                <div class="text-xs text-slate-400 font-mono">{{ $step->request->request_number }} &middot; Langkah {{ $step->step_order }}</div>
                <a href="{{ route('requests.show', $step->request) }}" class="font-bold text-navy-900 hover:underline">{{ $step->request->title }}</a>
                <div class="text-sm text-slate-500">Diajukan oleh {{ $step->request->requester->full_name }} &middot; {{ $step->request->created_at->format('d M Y') }}</div>
            </div>
        </div>

        <form action="{{ route('approvals.decide', $step) }}" method="POST" class="border-t border-slate-100 pt-4">
            @csrf
            <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Catatan (opsional)</label>
            <textarea name="note" rows="2" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm mb-3"></textarea>
            <div class="flex gap-2">
                <button type="submit" name="decision" value="approved" class="bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold px-4 py-2 rounded-lg">Setujui</button>
                <button type="submit" name="decision" value="returned" class="bg-amber-500 hover:bg-amber-600 text-white text-sm font-bold px-4 py-2 rounded-lg">Kembalikan untuk Revisi</button>
                <button type="submit" name="decision" value="rejected" class="bg-red-600 hover:bg-red-700 text-white text-sm font-bold px-4 py-2 rounded-lg">Tolak</button>
            </div>
        </form>
    </div>
    @empty
    <div class="bg-white border border-slate-200 rounded-xl shadow-sm p-10 text-center text-slate-400">
        Tidak ada pengajuan yang menunggu keputusan kamu saat ini.
    </div>
    @endforelse
</div>

<div class="mt-4">{{ $steps->links() }}</div>
@endsection
