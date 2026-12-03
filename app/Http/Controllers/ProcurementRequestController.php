<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\ProcurementItem;
use App\Models\ProcurementRequest;
use App\Models\Request as RequestModel;
use App\Models\Vendor;
use App\Services\ApprovalService;
use App\Services\CodeGeneratorService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProcurementRequestController extends Controller
{
    public function __construct(
        private ApprovalService $approvalService,
        private CodeGeneratorService $codeGenerator,
    ) {
    }

    public function index()
    {
        $employee = auth()->user()->employee;

        $procurements = ProcurementRequest::with(['requester', 'items'])
            ->when($employee, fn ($q) => $q->where('requester_id', $employee->id))
            ->when(! $employee, fn ($q) => $q->whereRaw('1 = 0'))
            ->latest()
            ->paginate(15);

        return view('procurement-requests.index', compact('procurements'));
    }

    public function create()
    {
        if (! auth()->user()->employee) {
            return redirect()->route('procurement-requests.index')
                ->with('error', 'Akun Anda belum terhubung ke data karyawan, hubungi Admin/HR.');
        }

        $vendors = Vendor::where('status', 'active')->orderBy('name')->get();

        return view('procurement-requests.create', compact('vendors'));
    }

    public function store(Request $request)
    {
        $employee = auth()->user()->employee;
        if (! $employee) {
            return back()->with('error', 'Akun Anda belum terhubung ke data karyawan.');
        }

        $data = $request->validate([
            'purpose' => ['required', 'string'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.item_name' => ['required', 'string', 'max:255'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
            'items.*.unit' => ['nullable', 'string', 'max:50'],
            'items.*.estimated_price' => ['required', 'numeric', 'min:0'],
            'items.*.vendor_id' => ['nullable', 'exists:vendors,id'],
            'items.*.notes' => ['nullable', 'string'],
        ]);

        $totalEstimate = collect($data['items'])->sum(fn ($i) => $i['quantity'] * $i['estimated_price']);

        $procurement = DB::transaction(function () use ($data, $employee, $totalEstimate) {
            $procurement = ProcurementRequest::create([
                'request_number' => $this->codeGenerator->procurementNumber(),
                'requester_id' => $employee->id,
                'department_id' => $employee->department_id,
                'purpose' => $data['purpose'],
                'total_estimate' => $totalEstimate,
                'status' => 'draft',
            ]);

            foreach ($data['items'] as $item) {
                ProcurementItem::create([
                    'procurement_request_id' => $procurement->id,
                    'item_name' => $item['item_name'],
                    'quantity' => $item['quantity'],
                    'unit' => $item['unit'] ?? null,
                    'estimated_price' => $item['estimated_price'],
                    'vendor_id' => $item['vendor_id'] ?? null,
                    'notes' => $item['notes'] ?? null,
                ]);
            }

            $requestModel = RequestModel::create([
                'request_number' => $this->approvalService->generateRequestNumber(),
                'request_type' => 'procurement',
                'title' => 'Pengajuan Barang: ' . \Illuminate\Support\Str::limit($data['purpose'], 60),
                'description' => $data['purpose'],
                'requester_id' => $employee->id,
                'status' => 'draft',
                'priority' => 'normal',
                'reference_type' => 'procurement',
                'reference_id' => $procurement->id,
            ]);

            $procurement->update(['request_id' => $requestModel->id]);

            return $procurement;
        });

        $this->approvalService->submit($procurement->request, auth()->user());

        return redirect()->route('procurement-requests.index')->with('success', 'Pengajuan barang berhasil dikirim untuk disetujui.');
    }

    public function show(ProcurementRequest $procurementRequest)
    {
        $procurementRequest->load(['items.vendor', 'requester', 'department', 'request.approvalSteps.approver']);

        return view('procurement-requests.show', ['proc' => $procurementRequest]);
    }

    /**
     * Setelah lolos approval (status 'approved'), Finance/Procurement staff
     * menandai barang mulai dibeli.
     */
    public function markPurchasing(ProcurementRequest $procurementRequest)
    {
        if ($procurementRequest->status !== 'approved') {
            return back()->with('error', 'Hanya pengajuan berstatus Disetujui yang bisa masuk proses pembelian.');
        }
        $procurementRequest->update(['status' => 'purchasing']);

        return back()->with('success', 'Pengajuan ditandai masuk proses pembelian.');
    }

    /**
     * Barang sudah diterima. Sesuai blueprint: "Barang diterima -> Asset
     * dicatat" — staff diarahkan untuk mencatat aset baru secara manual
     * lewat menu Data Aset (link disediakan di halaman ini), karena tidak
     * semua item pengadaan berupa aset tetap (ada juga habis pakai).
     */
    public function markCompleted(ProcurementRequest $procurementRequest)
    {
        if ($procurementRequest->status !== 'purchasing') {
            return back()->with('error', 'Hanya pengajuan yang sedang dalam proses pembelian yang bisa diselesaikan.');
        }
        $procurementRequest->update(['status' => 'completed']);

        return back()->with('success', 'Pengajuan barang selesai. Jangan lupa catat barang yang jadi aset tetap di menu Data Aset.');
    }
}
