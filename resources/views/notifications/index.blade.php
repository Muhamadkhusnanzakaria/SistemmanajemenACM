@extends('layouts.app')
@section('title', 'Notifikasi')

@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-xl font-extrabold text-navy-900">Notifikasi</h1>
    <form action="{{ route('notifications.read-all') }}" method="POST">
        @csrf
        <button class="text-sm font-semibold text-navy-800 hover:underline">Tandai semua sudah dibaca</button>
    </form>
</div>

<div class="space-y-2">
    @forelse ($notifications as $notif)
    <div class="bg-white border {{ $notif->isRead() ? 'border-slate-200' : 'border-navy-300 bg-amber-50/30' }} rounded-xl shadow-sm p-4 flex items-start justify-between gap-4">
        <div>
            <div class="font-bold text-navy-900 text-sm">{{ $notif->title }}</div>
            <div class="text-sm text-slate-600 mt-1">{{ $notif->message }}</div>
            <div class="text-xs text-slate-400 mt-2">{{ $notif->created_at->diffForHumans() }}</div>
        </div>
        @if (! $notif->isRead())
        <form action="{{ route('notifications.read', $notif) }}" method="POST">
            @csrf
            <button class="text-xs font-semibold text-navy-800 hover:underline whitespace-nowrap">Tandai dibaca</button>
        </form>
        @endif
    </div>
    @empty
    <div class="bg-white border border-slate-200 rounded-xl shadow-sm p-10 text-center text-slate-400">
        Belum ada notifikasi.
    </div>
    @endforelse
</div>

<div class="mt-4">{{ $notifications->links() }}</div>
@endsection
