<?php

namespace App\Http\Controllers;

use App\Models\ExpenseCategory;
use App\Models\ExpenseTransaction;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ExpenseTransactionController extends Controller
{
    public function index(Request $request)
    {
        $expenses = ExpenseTransaction::with(['category', 'project', 'creator'])
            ->when($request->category_id, fn ($q, $id) => $q->where('category_id', $id))
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->latest('transaction_date')
            ->paginate(20)
            ->withQueryString();

        $categories = ExpenseCategory::where('status', 'active')->orderBy('name')->get();
        $totalThisMonth = ExpenseTransaction::where('status', 'approved')
            ->whereMonth('transaction_date', now()->month)
            ->whereYear('transaction_date', now()->year)
            ->sum('amount');

        return view('expense-transactions.index', compact('expenses', 'categories', 'totalThisMonth'));
    }

    public function create()
    {
        return view('expense-transactions.create', $this->formOptions());
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        if ($request->hasFile('receipt')) {
            $data['receipt_path'] = $request->file('receipt')->store('receipts', 'public');
        }

        $data['created_by'] = auth()->id();
        $data['status'] = 'pending';

        ExpenseTransaction::create($data);

        return redirect()->route('expense-transactions.index')->with('success', 'Pengeluaran berhasil dicatat, menunggu persetujuan Finance.');
    }

    /**
     * Finance/Director menyetujui atau menolak pengeluaran secara langsung
     * (tidak melalui Approval Engine bertingkat seperti cuti/pengadaan,
     * karena pengeluaran operasional butuh keputusan cepat satu langkah).
     */
    public function decide(Request $request, ExpenseTransaction $expenseTransaction)
    {
        $data = $request->validate(['decision' => ['required', 'in:approved,rejected']]);
        $expenseTransaction->update(['status' => $data['decision']]);

        return back()->with('success', 'Status pengeluaran berhasil diperbarui.');
    }

    public function destroy(ExpenseTransaction $expenseTransaction)
    {
        if ($expenseTransaction->receipt_path) {
            Storage::disk('public')->delete($expenseTransaction->receipt_path);
        }
        $expenseTransaction->delete();

        return back()->with('success', 'Pengeluaran berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'category_id' => ['required', 'exists:expense_categories,id'],
            'project_id' => ['nullable', 'exists:projects,id'],
            'amount' => ['required', 'numeric', 'min:0'],
            'transaction_date' => ['required', 'date'],
            'description' => ['nullable', 'string'],
            'receipt' => ['nullable', 'file', 'max:5120', 'mimes:pdf,jpg,jpeg,png'],
        ]);
    }

    private function formOptions(): array
    {
        return [
            'categories' => ExpenseCategory::where('status', 'active')->orderBy('name')->get(),
            'projects' => Project::orderBy('name')->get(),
        ];
    }
}
