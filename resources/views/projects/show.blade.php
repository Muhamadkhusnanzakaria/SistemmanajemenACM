@extends('layouts.app')
@section('title', 'Detail Project')

@section('content')
<a href="{{ route('projects.index') }}" class="text-xs text-slate-400 hover:text-navy-800">&larr; Kembali ke daftar project</a>
<div class="flex items-center justify-between mt-1 mb-6">
    <div>
        <h1 class="text-xl font-extrabold text-navy-900">{{ $project->name }}</h1>
        <p class="text-sm text-slate-500 font-mono">{{ $project->project_code }} &middot; {{ $project->client->company_name }}</p>
    </div>
    <a href="{{ route('projects.edit', $project) }}" class="border border-slate-300 text-sm font-bold px-4 py-2 rounded-lg hover:border-slate-400">Edit Project</a>
</div>

<div class="grid grid-cols-3 gap-6">
    <div class="col-span-2 space-y-6">
        <div class="bg-white border border-slate-200 rounded-xl shadow-sm p-5">
            <div class="flex items-center justify-between mb-3">
                <h3 class="text-sm font-bold text-navy-900">Status Project</h3>
                <form action="{{ route('projects.status', $project) }}" method="POST">
                    @csrf
                    <select name="status" onchange="this.form.submit()" class="text-sm border border-slate-300 rounded-lg px-3 py-1.5">
                        @php $statusOptions = ['planning'=>'Perencanaan','in_progress'=>'Berjalan','review'=>'Review','revision'=>'Revisi','completed'=>'Selesai','cancelled'=>'Dibatalkan']; @endphp
                        @foreach ($statusOptions as $val => $label)
                            <option value="{{ $val }}" @selected($project->status === $val)>{{ $label }}</option>
                        @endforeach
                    </select>
                </form>
            </div>
            <div class="w-full bg-slate-100 rounded-full h-2 mb-1">
                <div class="bg-navy-700 h-2 rounded-full" style="width: {{ $project->progressPercent() }}%"></div>
            </div>
            <div class="text-xs text-slate-400">{{ $project->progressPercent() }}% task selesai</div>
            @if ($project->description)
                <p class="text-sm text-slate-600 mt-4 pt-4 border-t border-slate-100">{{ $project->description }}</p>
            @endif
        </div>

        <div class="bg-white border border-slate-200 rounded-xl shadow-sm p-5">
            <div class="flex items-center justify-between mb-3">
                <h3 class="text-sm font-bold text-navy-900">Task</h3>
                <a href="{{ route('tasks.create', $project) }}" class="text-xs font-bold text-navy-800 hover:underline">+ Tambah Task</a>
            </div>
            <div class="space-y-2">
                @forelse ($project->tasks as $task)
                @php
                    $tCls = ['todo'=>'bg-slate-100 text-slate-500','in_progress'=>'bg-blue-50 text-blue-700','review'=>'bg-amber-50 text-amber-700','done'=>'bg-emerald-50 text-emerald-700'];
                    $pCls = ['low'=>'text-slate-400','normal'=>'text-slate-500','high'=>'text-red-600 font-bold'];
                @endphp
                <div class="border border-slate-200 rounded-lg p-3">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <a href="{{ route('tasks.edit', $task) }}" class="font-semibold text-navy-900 hover:underline">{{ $task->title }}</a>
                            <div class="text-xs {{ $pCls[$task->priority] }}">Prioritas: {{ ucfirst($task->priority) }}</div>
                            <div class="text-xs text-slate-400">
                                {{ $task->assignee->full_name ?? 'Belum ditugaskan' }}
                                @if ($task->due_date)
                                    &middot; Deadline {{ $task->due_date->format('d M Y') }}
                                    @if ($task->isOverdue()) <span class="text-red-600 font-bold">(Terlambat)</span> @endif
                                @endif
                            </div>
                        </div>
                        <form action="{{ route('tasks.status', $task) }}" method="POST">
                            @csrf @method('PATCH')
                            <select name="status" onchange="this.form.submit()" class="text-xs border border-slate-300 rounded-lg px-2 py-1 {{ $tCls[$task->status] }}">
                                <option value="todo" @selected($task->status==='todo')>Belum Dikerjakan</option>
                                <option value="in_progress" @selected($task->status==='in_progress')>Dikerjakan</option>
                                <option value="review" @selected($task->status==='review')>Review</option>
                                <option value="done" @selected($task->status==='done')>Selesai</option>
                            </select>
                        </form>
                    </div>
                </div>
                @empty
                <p class="text-sm text-slate-400">Belum ada task untuk project ini.</p>
                @endforelse
            </div>
        </div>
    </div>

    <div class="space-y-6">
        <div class="bg-white border border-slate-200 rounded-xl shadow-sm p-5">
            <h3 class="text-sm font-bold text-navy-900 mb-3">Informasi</h3>
            <dl class="text-sm space-y-2">
                <div><dt class="text-slate-500 text-xs">Project Manager</dt><dd class="font-semibold">{{ $project->projectManager->full_name ?? '-' }}</dd></div>
                <div><dt class="text-slate-500 text-xs">Mulai</dt><dd class="font-semibold">{{ optional($project->start_date)->format('d M Y') ?? '-' }}</dd></div>
                <div><dt class="text-slate-500 text-xs">Deadline</dt><dd class="font-semibold">{{ optional($project->deadline)->format('d M Y') ?? '-' }}</dd></div>
                <div><dt class="text-slate-500 text-xs">Budget</dt><dd class="font-semibold">{{ $project->budget ? 'Rp ' . number_format($project->budget, 0, ',', '.') : '-' }}</dd></div>
            </dl>
        </div>

        <div class="bg-white border border-slate-200 rounded-xl shadow-sm p-5">
            <h3 class="text-sm font-bold text-navy-900 mb-3">Anggota Tim</h3>
            <div class="space-y-2 mb-4">
                @forelse ($project->members as $member)
                <div class="flex items-center justify-between text-sm">
                    <div>
                        <div class="font-semibold text-navy-900">{{ $member->employee->full_name }}</div>
                        <div class="text-xs text-slate-400">{{ $member->role ?? '-' }}</div>
                    </div>
                    <form action="{{ route('projects.members.destroy', [$project, $member]) }}" method="POST" onsubmit="return confirm('Hapus anggota ini dari project?')">
                        @csrf @method('DELETE')
                        <button class="text-red-600 text-xs font-semibold hover:underline">Hapus</button>
                    </form>
                </div>
                @empty
                <p class="text-sm text-slate-400">Belum ada anggota tim.</p>
                @endforelse
            </div>
            <form action="{{ route('projects.members.store', $project) }}" method="POST" class="border-t border-slate-100 pt-4">
                @csrf
                <select name="employee_id" required class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm mb-2">
                    <option value="">— Pilih karyawan —</option>
                    @foreach ($employees as $emp)
                        <option value="{{ $emp->id }}">{{ $emp->full_name }}</option>
                    @endforeach
                </select>
                <input type="text" name="role" placeholder="Peran (mis. Designer)" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm mb-2">
                <button class="w-full bg-navy-800 hover:bg-navy-700 text-white text-sm font-bold px-4 py-2 rounded-lg">Tambah Anggota</button>
            </form>
        </div>
    </div>
</div>
@endsection
