@extends('layouts.app')
@section('title', 'Detail Client')

@section('content')
<a href="{{ route('clients.index') }}" class="text-xs text-slate-400 hover:text-navy-800">&larr; Kembali ke Data Client</a>
<div class="flex items-center justify-between mt-1 mb-6">
    <div>
        <h1 class="text-xl font-extrabold text-navy-900">{{ $client->company_name }}</h1>
        <p class="text-sm text-slate-500 font-mono">{{ $client->client_code }}</p>
    </div>
    <a href="{{ route('projects.create') }}?client_id={{ $client->id }}" class="bg-navy-800 hover:bg-navy-700 text-white text-sm font-bold px-4 py-2 rounded-lg">+ Buat Project</a>
</div>

<div class="grid grid-cols-3 gap-6">
    <div class="col-span-2">
        <div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
            <div class="px-5 py-3 border-b border-slate-100 font-bold text-sm text-navy-900">Project</div>
            <table class="w-full text-sm">
                <tbody class="divide-y divide-slate-100">
                    @forelse ($client->projects as $project)
                    <tr>
                        <td class="px-4 py-3">
                            <a href="{{ route('projects.show', $project) }}" class="font-semibold text-navy-900 hover:underline">{{ $project->name }}</a>
                            <div class="text-xs text-slate-400 font-mono">{{ $project->project_code }}</div>
                        </td>
                        <td class="px-4 py-3 text-right">{{ $project->statusLabel() }}</td>
                    </tr>
                    @empty
                    <tr><td class="text-center px-4 py-8 text-slate-400">Belum ada project untuk client ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="bg-white border border-slate-200 rounded-xl shadow-sm p-5 h-fit">
        <h3 class="text-sm font-bold text-navy-900 mb-3">Informasi Client</h3>
        <dl class="text-sm space-y-2">
            <div><dt class="text-slate-500 text-xs">Contact Person</dt><dd class="font-semibold">{{ $client->contact_person ?? '-' }}</dd></div>
            <div><dt class="text-slate-500 text-xs">Email</dt><dd class="font-semibold">{{ $client->email ?? '-' }}</dd></div>
            <div><dt class="text-slate-500 text-xs">Telepon</dt><dd class="font-semibold">{{ $client->phone ?? '-' }}</dd></div>
            <div><dt class="text-slate-500 text-xs">Industri</dt><dd class="font-semibold">{{ $client->industry ?? '-' }}</dd></div>
            <div><dt class="text-slate-500 text-xs">Alamat</dt><dd class="font-semibold">{{ $client->address ?? '-' }}</dd></div>
        </dl>
        @if ($client->notes)
            <div class="mt-4 pt-4 border-t border-slate-100 text-sm text-slate-600">{{ $client->notes }}</div>
        @endif
    </div>
</div>
@endsection
