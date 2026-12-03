<?php

namespace App\Http\Controllers;

use App\Models\LeaveRequest;
use App\Models\ProcurementRequest;
use App\Models\Request as RequestModel;
use App\Services\ApprovalService;
use Illuminate\Http\Request;

class RequestController extends Controller
{
    public function __construct(private ApprovalService $approvalService)
    {
    }

    /**
     * "Pengajuan Saya" — daftar pengajuan milik karyawan yang login,
     * lintas jenis (cuti, pengadaan, dst).
     */
    public function index()
    {
        $employee = auth()->user()->employee;

        $requests = RequestModel::with('approvalSteps.approver')
            ->when($employee, fn ($q) => $q->where('requester_id', $employee->id))
            ->when(! $employee, fn ($q) => $q->whereRaw('1 = 0'))
            ->latest()
            ->paginate(15);

        return view('requests.index', compact('requests'));
    }

    public function create()
    {
        if (! auth()->user()->employee) {
            return redirect()->route('requests.index')
                ->with('error', 'Akun Anda belum terhubung ke data karyawan, hubungi Admin/HR.');
        }

        return view('requests.create');
    }

    /**
     * Form generik ini khusus jenis pengajuan "Cuti". Jenis lain (Pengadaan
     * Barang) punya form & controller sendiri (ProcurementRequestController)
     * karena strukturnya beda (ada multi-item), tapi keduanya sama-sama
     * lewat ApprovalService::submit() yang sama.
     */
    public function store(Request $request)
    {
        $employee = auth()->user()->employee;
        if (! $employee) {
            return back()->with('error', 'Akun Anda belum terhubung ke data karyawan.');
        }

        $data = $request->validate([
            'leave_type' => ['required', 'string', 'max:100'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'reason' => ['nullable', 'string'],
        ]);

        $requestModel = RequestModel::create([
            'request_number' => $this->approvalService->generateRequestNumber(),
            'request_type' => 'leave',
            'title' => 'Pengajuan ' . $data['leave_type'],
            'description' => $data['reason'] ?? null,
            'requester_id' => $employee->id,
            'status' => 'draft',
            'priority' => 'normal',
        ]);

        $leave = LeaveRequest::create([
            'employee_id' => $employee->id,
            'leave_type' => $data['leave_type'],
            'start_date' => $data['start_date'],
            'end_date' => $data['end_date'],
            'reason' => $data['reason'] ?? null,
            'status' => 'draft',
            'request_id' => $requestModel->id,
        ]);

        $requestModel->update(['reference_type' => 'leave', 'reference_id' => $leave->id]);

        $this->approvalService->submit($requestModel, auth()->user());

        return redirect()->route('requests.index')->with('success', 'Pengajuan berhasil dikirim untuk disetujui.');
    }

    public function show(RequestModel $requestModel)
    {
        $requestModel->load(['approvalSteps.approver', 'requester']);

        $leave = null;
        $procurement = null;

        if ($requestModel->request_type === 'leave') {
            $leave = LeaveRequest::find($requestModel->reference_id);
        } elseif ($requestModel->request_type === 'procurement') {
            $procurement = ProcurementRequest::with('items.vendor')->find($requestModel->reference_id);
        }

        return view('requests.show', ['req' => $requestModel, 'leave' => $leave, 'procurement' => $procurement]);
    }

    /**
     * Ajukan ulang pengajuan yang statusnya "returned" (dikembalikan untuk revisi).
     */
    public function resubmit(RequestModel $requestModel)
    {
        if ($requestModel->status !== 'returned') {
            return back()->with('error', 'Hanya pengajuan berstatus "Dikembalikan" yang bisa diajukan ulang.');
        }

        $this->approvalService->submit($requestModel, auth()->user());

        return back()->with('success', 'Pengajuan berhasil diajukan ulang.');
    }
}
