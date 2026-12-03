@extends('layouts.app')
@section('title', 'Task Saya')

@section('content')
<h1 class="text-xl font-extrabold text-navy-900 mb-2">Task Saya</h1>
<p class="text-sm text-slate-500 mb-6">Semua task yang ditugaskan ke kamu, lintas project.</p>

<div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-slate-50 text-xs uppercase text-slate-500">
            <tr>
                <th class="text-left px-4 py-3">Task</th>
                <th class="text-left px-4 py-3">Project</th>
                <th class="text-left px-4 py-3">Prioritas</th>
                <th class="text-left px-4 py-3">Deadline</th>
                <th class="text-left px-4 py-3">Status</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse ($tasks as $task)
            <tr>
                <td class="px-4 py-3 font-semibold text-navy-900">{{ $task->title }}</td>
                <td class="px-4 py-3">
                    <a href="{{ route('projects.show', $task->project) }}" class="text-navy-700 hover:underline">{{ $task->project->name }}</a>
                </td>
                <td class="px-4 py-3">
                    @php $pCls = ['low'=>'text-slate-400','normal'=>'text-slate-500','high'=>'text-red-600 font-bold']; @endphp
                    <span class="{{ $pCls[$task->priority] }}">{{ ucfirst($task->priority) }}</span>
                </td>
                <td class="px-4 py-3">
                    @if ($task->due_date)
                        {{ $task->due_date->format('d M Y') }}
                        @if ($task->isOverdue()) <span class="text-red-600 font-bold text-xs">(Terlambat)</span> @endif
                    @else
                        <span class="text-slate-400">-</span>
                    @endif
                </td>
                <td class="px-4 py-3">
                    <form action="{{ route('tasks.status', $task) }}" method="POST">
                        @csrf @method('PATCH')
                        @php $tCls = ['todo'=>'bg-slate-100 text-slate-500','in_progress'=>'bg-blue-50 text-blue-700','review'=>'bg-amber-50 text-amber-700','done'=>'bg-emerald-50 text-emerald-700']; @endphp
                        <select name="status" onchange="this.form.submit()" class="text-xs border border-slate-300 rounded-lg px-2 py-1 {{ $tCls[$task->status] }}">
                            <option value="todo" @selected($task->status==='todo')>Belum Dikerjakan</option>
                            <option value="in_progress" @selected($task->status==='in_progress')>Dikerjakan</option>
                            <option value="review" @selected($task->status==='review')>Review</option>
                            <option value="done" @selected($task->status==='done')>Selesai</option>
                        </select>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="5" class="text-center px-4 py-10 text-slate-400">Belum ada task yang ditugaskan ke kamu.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $tasks->links() }}</div>
@endsection
