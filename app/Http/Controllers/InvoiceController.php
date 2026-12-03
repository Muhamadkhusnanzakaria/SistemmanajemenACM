<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\IncomeTransaction;
use App\Models\Invoice;
use App\Models\Project;
use App\Services\CodeGeneratorService;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    public function __construct(private CodeGeneratorService $codeGenerator)
    {
    }

    public function index(Request $request)
    {
        $invoices = Invoice::with(['client', 'project', 'incomeTransactions'])
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->when($request->search, fn ($q, $s) => $q->where('invoice_number', 'like', "%{$s}%"))
            ->latest('invoice_date')
            ->paginate(15)
            ->withQueryString();

        return view('invoices.index', compact('invoices'));
    }

    public function create()
    {
        return view('invoices.create', $this->formOptions());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'client_id' => ['required', 'exists:clients,id'],
            'project_id' => ['nullable', 'exists:projects,id'],
            'invoice_date' => ['required', 'date'],
            'due_date' => ['required', 'date', 'after_or_equal:invoice_date'],
            'subtotal' => ['required', 'numeric', 'min:0'],
            'tax' => ['nullable', 'numeric', 'min:0'],
        ]);

        $data['tax'] = $data['tax'] ?? 0;
        $data['total'] = $data['subtotal'] + $data['tax'];
        $data['invoice_number'] = $this->codeGenerator->invoiceNumber();
        $data['status'] = 'draft';
        $data['created_by'] = auth()->id();

        $invoice = Invoice::create($data);

        return redirect()->route('invoices.show', $invoice)->with('success', 'Invoice berhasil dibuat.');
    }

    public function show(Invoice $invoice)
    {
        $invoice->load(['client', 'project', 'incomeTransactions.creator']);

        return view('invoices.show', compact('invoice'));
    }

    public function markSent(Invoice $invoice)
    {
        if ($invoice->status !== 'draft') {
            return back()->with('error', 'Hanya invoice berstatus Draft yang bisa ditandai terkirim.');
        }
        $invoice->update(['status' => 'sent']);

        return back()->with('success', 'Invoice ditandai sudah terkirim ke client.');
    }

    public function cancel(Invoice $invoice)
    {
        $invoice->update(['status' => 'cancelled']);

        return back()->with('success', 'Invoice dibatalkan.');
    }

    /**
     * Catat pembayaran (income_transactions). Kalau total pembayaran sudah
     * menutupi nilai invoice, status otomatis jadi 'paid'.
     */
    public function recordPayment(Request $request, Invoice $invoice)
    {
        $data = $request->validate([
            'transaction_date' => ['required', 'date'],
            'amount' => ['required', 'numeric', 'min:1'],
            'payment_method' => ['required', 'string', 'max:100'],
            'reference_number' => ['nullable', 'string', 'max:100'],
            'notes' => ['nullable', 'string'],
        ]);
        $data['invoice_id'] = $invoice->id;
        $data['created_by'] = auth()->id();

        IncomeTransaction::create($data);

        $invoice->load('incomeTransactions');
        if ($invoice->remaining() <= 0) {
            $invoice->update(['status' => 'paid']);
        }

        return back()->with('success', 'Pembayaran berhasil dicatat.');
    }

    private function formOptions(): array
    {
        return [
            'clients' => Client::orderBy('company_name')->get(),
            'projects' => Project::orderBy('name')->get(),
        ];
    }
}
