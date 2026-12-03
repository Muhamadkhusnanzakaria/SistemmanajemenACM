<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function create(Project $project)
    {
        return view('tasks.create', compact('project'));
    }

    public function store(Request $request, Project $project)
    {
        $data = $request->validate([
            'assigned_to' => ['nullable', 'exists:employees,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'priority' => ['required', 'in:low,normal,high'],
            'start_date' => ['nullable', 'date'],
            'due_date' => ['nullable', 'date', 'after_or_equal:start_date'],
        ]);

        $data['project_id'] = $project->id;
        $data['status'] = 'todo';

        Task::create($data);

        return redirect()->route('projects.show', $project)->with('success', 'Task berhasil ditambahkan.');
    }

    /**
     * "Task Saya" — semua task yang assigned ke karyawan yang sedang login,
     * lintas project.
     */
    public function mine()
    {
        $employee = auth()->user()->employee;

        $tasks = Task::with('project')
            ->when($employee, fn ($q) => $q->where('assigned_to', $employee->id))
            ->when(! $employee, fn ($q) => $q->whereRaw('1 = 0'))
            ->orderByRaw("CASE status WHEN 'in_progress' THEN 1 WHEN 'review' THEN 2 WHEN 'todo' THEN 3 WHEN 'done' THEN 4 ELSE 5 END")
            ->orderBy('due_date')
            ->paginate(20);

        return view('tasks.mine', compact('tasks'));
    }

    /**
     * Update status task. Diizinkan untuk:
     *  - pengguna dengan permission task.update, ATAU
     *  - karyawan yang menjadi assignee task tsb (self-service, mirip disposisi).
     */
    public function update(Request $request, Task $task)
    {
        $user = auth()->user();
        $isAssignee = $user->employee && $task->assigned_to === $user->employee->id;

        if (! $isAssignee && ! $user->hasRole('Super Admin') && ! $user->hasPermission('task.update')) {
            abort(403, 'Anda tidak memiliki akses untuk mengubah task ini.');
        }

        $data = $request->validate([
            'status' => ['required', 'in:todo,in_progress,review,done'],
        ]);
        $data['completed_at'] = $data['status'] === 'done' ? now() : null;

        $task->update($data);

        return back()->with('success', 'Status task berhasil diperbarui.');
    }

    public function edit(Task $task)
    {
        $project = $task->project;

        return view('tasks.edit', compact('task', 'project'));
    }

    public function updateDetails(Request $request, Task $task)
    {
        $data = $request->validate([
            'assigned_to' => ['nullable', 'exists:employees,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'priority' => ['required', 'in:low,normal,high'],
            'start_date' => ['nullable', 'date'],
            'due_date' => ['nullable', 'date', 'after_or_equal:start_date'],
        ]);

        $task->update($data);

        return redirect()->route('projects.show', $task->project)->with('success', 'Task berhasil diperbarui.');
    }

    public function destroy(Task $task)
    {
        $project = $task->project;
        $task->delete();

        return redirect()->route('projects.show', $project)->with('success', 'Task berhasil dihapus.');
    }
}
