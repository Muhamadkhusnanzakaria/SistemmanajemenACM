@extends('layouts.app')
@section('title', 'Edit Task')

@section('content')
<a href="{{ route('projects.show', $project) }}" class="text-xs text-slate-400 hover:text-navy-800">&larr; Kembali ke {{ $project->name }}</a>
<h1 class="text-xl font-extrabold text-navy-900 mt-1 mb-6">Edit Task</h1>

<div class="bg-white border border-slate-200 rounded-xl shadow-sm p-6 max-w-xl">
    <form action="{{ route('tasks.update-details', $task) }}" method="POST">
        @csrf @method('PUT')
        <div class="mb-4">
            <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Judul Task</label>
            <input type="text" name="title" value="{{ old('title', $task->title) }}" required class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
        </div>
        <div class="grid grid-cols-2 gap-4 mb-4">
            <div>
                <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Ditugaskan ke</label>
                <select name="assigned_to" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
                    <option value="">— Belum ditugaskan —</option>
                    @foreach ($project->members as $member)
                        <option value="{{ $member->employee_id }}" @selected(old('assigned_to', $task->assigned_to) == $member->employee_id)>{{ $member->employee->full_name }}</option>
                    @endforeach
                    @if ($project->projectManager)
                        <option value="{{ $project->project_manager_id }}" @selected(old('assigned_to', $task->assigned_to) == $project->project_manager_id)>{{ $project->projectManager->full_name }} (PM)</option>
                    @endif
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Prioritas</label>
                <select name="priority" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
                    @php $pr = old('priority', $task->priority); @endphp
                    <option value="low" @selected($pr==='low')>Low</option>
                    <option value="normal" @selected($pr==='normal')>Normal</option>
                    <option value="high" @selected($pr==='high')>High</option>
                </select>
            </div>
        </div>
        <div class="grid grid-cols-2 gap-4 mb-4">
            <div>
                <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Tanggal Mulai</label>
                <input type="date" name="start_date" value="{{ old('start_date', optional($task->start_date)->format('Y-m-d')) }}" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Deadline</label>
                <input type="date" name="due_date" value="{{ old('due_date', optional($task->due_date)->format('Y-m-d')) }}" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
            </div>
        </div>
        <div class="mb-5">
            <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Deskripsi</label>
            <textarea name="description" rows="3" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">{{ old('description', $task->description) }}</textarea>
        </div>
        <div class="flex justify-between items-center">
            <form action="{{ route('tasks.destroy', $task) }}" method="POST" onsubmit="return confirm('Hapus task ini?')">
                @csrf @method('DELETE')
                <button class="text-red-600 text-sm font-semibold hover:underline">Hapus Task</button>
            </form>
            <div class="flex gap-2">
                <a href="{{ route('projects.show', $project) }}" class="px-4 py-2 rounded-lg border border-slate-300 text-sm font-semibold">Batal</a>
                <button type="submit" class="px-4 py-2 rounded-lg bg-navy-800 hover:bg-navy-700 text-white text-sm font-bold">Simpan</button>
            </div>
        </div>
    </form>
</div>
@endsection
