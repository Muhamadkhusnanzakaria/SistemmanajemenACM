<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Employee;
use App\Models\Project;
use App\Models\ProjectMember;
use App\Services\CodeGeneratorService;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function __construct(private CodeGeneratorService $codeGenerator)
    {
    }

    /**
     * scope=all -> "Semua Project" (butuh permission project.view)
     * scope=mine -> "Project Saya" (project di mana user adalah PM atau anggota tim)
     */
    public function index(Request $request)
    {
        $scope = $request->query('scope', 'all');
        $employee = auth()->user()->employee;

        $projects = Project::with(['client', 'projectManager', 'tasks'])
            ->when($scope === 'mine' && $employee, function ($q) use ($employee) {
                $q->where('project_manager_id', $employee->id)
                    ->orWhereHas('members', fn ($m) => $m->where('employee_id', $employee->id));
            })
            ->when($scope === 'mine' && ! $employee, fn ($q) => $q->whereRaw('1 = 0'))
            ->when($request->search, fn ($q, $s) => $q->where('name', 'like', "%{$s}%")
                ->orWhere('project_code', 'like', "%{$s}%"))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('projects.index', compact('projects', 'scope'));
    }

    public function create()
    {
        return view('projects.create', $this->formOptions());
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['project_code'] = $this->codeGenerator->projectCode();
        $data['status'] = 'planning';

        $project = Project::create($data);

        return redirect()->route('projects.show', $project)->with('success', 'Project berhasil dibuat. Tambahkan anggota tim & task berikutnya.');
    }

    public function show(Project $project)
    {
        $project->load(['client', 'projectManager', 'members.employee', 'tasks.assignee']);
        $employees = Employee::orderBy('full_name')->get();

        return view('projects.show', compact('project', 'employees'));
    }

    public function edit(Project $project)
    {
        return view('projects.edit', array_merge(['project' => $project], $this->formOptions()));
    }

    public function update(Request $request, Project $project)
    {
        $project->update($this->validated($request));

        return redirect()->route('projects.show', $project)->with('success', 'Project berhasil diperbarui.');
    }

    public function destroy(Project $project)
    {
        $project->delete();

        return redirect()->route('projects.index')->with('success', 'Project berhasil dihapus.');
    }

    public function updateStatus(Request $request, Project $project)
    {
        $data = $request->validate([
            'status' => ['required', 'in:planning,in_progress,review,revision,completed,cancelled'],
        ]);
        $project->update($data);

        return back()->with('success', 'Status project berhasil diperbarui.');
    }

    public function addMember(Request $request, Project $project)
    {
        $data = $request->validate([
            'employee_id' => ['required', 'exists:employees,id'],
            'role' => ['nullable', 'string', 'max:255'],
        ]);

        if ($project->members()->where('employee_id', $data['employee_id'])->exists()) {
            return back()->with('error', 'Karyawan ini sudah menjadi anggota project.');
        }

        ProjectMember::create([
            'project_id' => $project->id,
            'employee_id' => $data['employee_id'],
            'role' => $data['role'] ?? null,
        ]);

        return back()->with('success', 'Anggota tim berhasil ditambahkan.');
    }

    public function removeMember(Project $project, ProjectMember $member)
    {
        if ($member->project_id !== $project->id) {
            abort(404);
        }
        $member->delete();

        return back()->with('success', 'Anggota tim berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'client_id' => ['required', 'exists:clients,id'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'project_manager_id' => ['nullable', 'exists:employees,id'],
            'start_date' => ['nullable', 'date'],
            'deadline' => ['nullable', 'date', 'after_or_equal:start_date'],
            'budget' => ['nullable', 'numeric', 'min:0'],
        ]);
    }

    private function formOptions(): array
    {
        return [
            'clients' => Client::orderBy('company_name')->get(),
            'employees' => Employee::orderBy('full_name')->get(),
        ];
    }
}
