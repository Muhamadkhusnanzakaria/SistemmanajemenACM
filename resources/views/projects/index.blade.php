@extends('layouts.app')
@section('title', 'Project')

@section('content')
<div class="flex items-center justify-between mb-4">
    <div>
        <h1 class="text-xl font-extrabold text-navy-900">{{ $scope === 'mine' ? 'Project Saya' : 'Semua Project' }}</h1>
        <p class="text-sm text-slate-500">Kelola project client dari perencanaan sampai selesai.</p>
    </div>
    <a href="{{ route('projects.create') }}" class="bg-navy-800 hover:bg-navy-700 text-white text-sm font-bold px-4 py-2 rounded-lg">+ Buat Project</a>
</div>

<div class="flex gap-2 mb-4 border-b border-slate-200">
    <a href="{{ route('projects.index', ['scope' => 'all']) }}"
       class="px-4 py-2 text-sm font-bold border-b-2 {{ $scope !== 'mine' ? 'border-navy-800 text-navy-900' : 'border-transparent text-slate-400' }}">
        Semua Project
    </a>
    <a href="{{ route('projects.index', ['scope' => 'mine']) }}"
       class="px-4 py-2 text-sm font-bold border-b-2 {{ $scope === 'mine' ? 'border-navy-800 text-navy-900' : 'border-transparent text-slate-400' }}">
        Project Saya
    </a>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
    @forelse ($projects as $project)
    @php
        $statusCls = ['planning'=>'bg-slate-100 text-slate-500','in_progress'=>'bg-blue-50 text-blue-700','review'=>'bg-amber-50 text-amber-700','revision'=>'bg-orange-50 text-orange-700','completed'=>'bg-emerald-50 text-emerald-700','cancelled'=>'bg-red-50 text-red-600'];
    @endphp
    <a href="{{ route('projects.show', $project) }}" class="bg-white border border-slate-200 rounded-xl shadow-sm p-5 hover:border-navy-300 block">
        <div class="flex items-start justify-between gap-2 mb-2">
            <div class="text-xs text-slate-400 font-mono">{{ $project->project_code }}</div>
            <span class="px-2 py-1 rounded-full text-xs font-bold whitespace-nowrap {{ $statusCls[$project->status] }}">{{ $project->statusLabel() }}</span>
        </div>
        <div class="font-bold text-navy-900 mb-1">{{ $project->name }}</div>
        <div class="text-xs text-slate-500 mb-3">{{ $project->client->company_name }}</div>
        <div class="w-full bg-slate-100 rounded-full h-2 mb-1">
            <div class="bg-navy-700 h-2 rounded-full" style="width: {{ $project->progressPercent() }}%"></div>
        </div>
        <div class="text-xs text-slate-400">{{ $project->progressPercent() }}% task selesai &middot; PM: {{ $project->projectManager->full_name ?? '-' }}</div>
    </a>
    @empty
    <div class="col-span-3 bg-white border border-slate-200 rounded-xl shadow-sm p-10 text-center text-slate-400">
        Belum ada project.
    </div>
    @endforelse
</div>

<div class="mt-4">{{ $projects->links() }}</div>
@endsection
