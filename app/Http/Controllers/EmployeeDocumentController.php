<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\EmployeeDocument;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EmployeeDocumentController extends Controller
{
    public function index(Request $request)
    {
        $documents = EmployeeDocument::with('employee')
            ->when($request->employee_id, fn ($q, $id) => $q->where('employee_id', $id))
            ->latest('created_at')
            ->paginate(15)
            ->withQueryString();

        $employees = Employee::orderBy('full_name')->get();

        return view('employee-documents.index', compact('documents', 'employees'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'employee_id' => ['required', 'exists:employees,id'],
            'document_type' => ['required', 'string', 'max:255'],
            'document_number' => ['nullable', 'string', 'max:100'],
            'expiry_date' => ['nullable', 'date'],
            'file' => ['nullable', 'file', 'max:10240'],
        ]);

        if ($request->hasFile('file')) {
            $data['file_path'] = $request->file('file')->store('employee-documents', 'public');
        }

        EmployeeDocument::create($data);

        return back()->with('success', 'Dokumen karyawan berhasil ditambahkan.');
    }

    public function destroy(EmployeeDocument $employeeDocument)
    {
        if ($employeeDocument->file_path) {
            Storage::disk('public')->delete($employeeDocument->file_path);
        }
        $employeeDocument->delete();

        return back()->with('success', 'Dokumen karyawan berhasil dihapus.');
    }
}
