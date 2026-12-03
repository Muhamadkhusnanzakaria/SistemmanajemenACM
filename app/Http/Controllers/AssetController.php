<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\AssetAssignment;
use App\Models\AssetCategory;
use App\Models\Employee;
use App\Services\CodeGeneratorService;
use Illuminate\Http\Request;

class AssetController extends Controller
{
    public function __construct(private CodeGeneratorService $codeGenerator)
    {
    }

    public function index(Request $request)
    {
        $assets = Asset::with(['category', 'assignments' => fn ($q) => $q->whereNull('returned_date')->with('employee')])
            ->when($request->search, fn ($q, $s) => $q->where('name', 'like', "%{$s}%")
                ->orWhere('asset_code', 'like', "%{$s}%"))
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->orderBy('name')
            ->paginate(20)
            ->withQueryString();

        return view('assets.index', compact('assets'));
    }

    public function create()
    {
        return view('assets.create', $this->formOptions());
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['asset_code'] = $this->codeGenerator->assetCode();
        $data['status'] = 'available';

        Asset::create($data);

        return redirect()->route('assets.index')->with('success', 'Aset berhasil dicatat.');
    }

    public function show(Asset $asset)
    {
        $asset->load(['category', 'assignments.employee']);
        $employees = Employee::orderBy('full_name')->get();

        return view('assets.show', compact('asset', 'employees'));
    }

    public function edit(Asset $asset)
    {
        return view('assets.edit', array_merge(['asset' => $asset], $this->formOptions()));
    }

    public function update(Request $request, Asset $asset)
    {
        $asset->update($this->validated($request));

        return redirect()->route('assets.index')->with('success', 'Data aset berhasil diperbarui.');
    }

    public function destroy(Asset $asset)
    {
        $asset->delete();

        return redirect()->route('assets.index')->with('success', 'Aset berhasil dihapus.');
    }

    /**
     * Pinjamkan aset ke karyawan. Aset harus 'available' dulu.
     */
    public function assign(Request $request, Asset $asset)
    {
        if ($asset->status !== 'available') {
            return back()->with('error', 'Aset ini sedang tidak tersedia untuk dipinjamkan.');
        }

        $data = $request->validate([
            'employee_id' => ['required', 'exists:employees,id'],
            'assigned_date' => ['required', 'date'],
            'condition_before' => ['required', 'in:baru,baik,rusak_ringan,rusak_berat'],
            'notes' => ['nullable', 'string'],
        ]);

        AssetAssignment::create([
            'asset_id' => $asset->id,
            'employee_id' => $data['employee_id'],
            'assigned_date' => $data['assigned_date'],
            'condition_before' => $data['condition_before'],
            'notes' => $data['notes'] ?? null,
        ]);

        $asset->update(['status' => 'in_use', 'condition' => $data['condition_before']]);

        return back()->with('success', 'Aset berhasil dipinjamkan.');
    }

    /**
     * Kembalikan aset yang sedang dipinjam.
     */
    public function returnAsset(Request $request, Asset $asset, AssetAssignment $assignment)
    {
        if ($assignment->asset_id !== $asset->id || ! $assignment->isActive()) {
            abort(404);
        }

        $data = $request->validate([
            'returned_date' => ['required', 'date'],
            'condition_after' => ['required', 'in:baru,baik,rusak_ringan,rusak_berat'],
            'notes' => ['nullable', 'string'],
        ]);

        $assignment->update([
            'returned_date' => $data['returned_date'],
            'condition_after' => $data['condition_after'],
            'notes' => trim(($assignment->notes ?? '') . ' | Pengembalian: ' . ($data['notes'] ?? '-')),
        ]);

        $asset->update([
            'status' => 'available',
            'condition' => $data['condition_after'],
        ]);

        return back()->with('success', 'Aset berhasil ditandai dikembalikan.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category_id' => ['nullable', 'exists:asset_categories,id'],
            'purchase_date' => ['nullable', 'date'],
            'purchase_price' => ['nullable', 'numeric', 'min:0'],
            'condition' => ['required', 'in:baru,baik,rusak_ringan,rusak_berat'],
            'location' => ['nullable', 'string', 'max:255'],
            'serial_number' => ['nullable', 'string', 'max:255'],
        ]);
    }

    private function formOptions(): array
    {
        return [
            'categories' => AssetCategory::where('status', 'active')->orderBy('name')->get(),
        ];
    }
}
