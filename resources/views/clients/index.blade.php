@extends('layouts.app')
@section('title', 'Data Client')

@section('content')
<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-xl font-extrabold text-navy-900">Data Client</h1>
        <p class="text-sm text-slate-500">Daftar client perusahaan.</p>
    </div>
    <a href="{{ route('clients.create') }}" class="bg-navy-800 hover:bg-navy-700 text-white text-sm font-bold px-4 py-2 rounded-lg">+ Tambah Client</a>
</div>

<form method="GET" class="mb-4">
    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama perusahaan / kode client..."
           class="w-full max-w-sm border border-slate-300 rounded-lg px-3 py-2 text-sm">
</form>

<div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-slate-50 text-xs uppercase text-slate-500">
            <tr>
                <th class="text-left px-4 py-3">Kode</th>
                <th class="text-left px-4 py-3">Perusahaan</th>
                <th class="text-left px-4 py-3">Kontak</th>
                <th class="text-left px-4 py-3">Jml. Project</th>
                <th class="text-left px-4 py-3">Status</th>
                <th class="px-4 py-3"></th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse ($clients as $client)
            <tr>
                <td class="px-4 py-3 font-mono">{{ $client->client_code }}</td>
                <td class="px-4 py-3 font-semibold text-navy-900">
                    <a href="{{ route('clients.show', $client) }}" class="hover:underline">{{ $client->company_name }}</a>
                </td>
                <td class="px-4 py-3">
                    {{ $client->contact_person ?? '-' }}
                    @if ($client->phone) <div class="text-xs text-slate-400">{{ $client->phone }}</div> @endif
                </td>
                <td class="px-4 py-3 font-mono">{{ $client->projects_count }}</td>
                <td class="px-4 py-3">
                    @php $cls = ['prospect'=>'bg-amber-50 text-amber-700','active'=>'bg-emerald-50 text-emerald-700','inactive'=>'bg-slate-100 text-slate-500']; @endphp
                    <span class="px-2 py-1 rounded-full text-xs font-bold {{ $cls[$client->status] }}">{{ $client->statusLabel() }}</span>
                </td>
                <td class="px-4 py-3 text-right space-x-2 whitespace-nowrap">
                    <a href="{{ route('clients.edit', $client) }}" class="text-navy-800 font-semibold hover:underline">Edit</a>
                    <form action="{{ route('clients.destroy', $client) }}" method="POST" class="inline" onsubmit="return confirm('Hapus client ini?')">
                        @csrf @method('DELETE')
                        <button class="text-red-600 font-semibold hover:underline">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="6" class="text-center px-4 py-10 text-slate-400">Belum ada data client.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $clients->links() }}</div>
@endsection
