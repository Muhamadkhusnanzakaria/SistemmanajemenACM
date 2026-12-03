<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\Department;
use App\Models\Employee;
use App\Models\ExpenseTransaction;
use App\Models\IncomeTransaction;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    /**
     * Halaman Laporan berbentuk tab (?type=financial|project|employee|asset).
     * Tidak butuh tabel baru — murni agregasi dari data yang sudah ada.
     */
    public function index(Request $request)
    {
        $type = $request->query('type', 'financial');

        return match ($type) {
            'project' => $this->projectReport($request),
            'employee' => $this->employeeReport($request),
            'asset' => $this->assetReport($request),
            default => $this->financialReport($request),
        };
    }

    private function financialReport(Request $request)
    {
        $year = (int) $request->query('year', now()->year);

        $monthNames = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Ags','Sep','Okt','Nov','Des'];
        $rows = [];
        for ($m = 1; $m <= 12; $m++) {
            $income = IncomeTransaction::whereYear('transaction_date', $year)
                ->whereMonth('transaction_date', $m)->sum('amount');
            $expense = ExpenseTransaction::whereYear('transaction_date', $year)
                ->whereMonth('transaction_date', $m)->where('status', 'approved')->sum('amount');
            $rows[] = [
                'bulan' => $monthNames[$m - 1],
                'pemasukan' => $income,
                'pengeluaran' => $expense,
                'selisih' => $income - $expense,
            ];
        }

        $totalIncome = array_sum(array_column($rows, 'pemasukan'));
        $totalExpense = array_sum(array_column($rows, 'pengeluaran'));

        if ($request->query('export') === 'csv') {
            return $this->csvResponse("laporan-keuangan-{$year}.csv", ['Bulan', 'Pemasukan', 'Pengeluaran', 'Selisih'],
                array_map(fn ($r) => [$r['bulan'], $r['pemasukan'], $r['pengeluaran'], $r['selisih']], $rows));
        }

        return view('reports.index', [
            'type' => 'financial', 'year' => $year, 'rows' => $rows,
            'totalIncome' => $totalIncome, 'totalExpense' => $totalExpense,
        ]);
    }

    private function projectReport(Request $request)
    {
        $projects = Project::with(['client', 'projectManager', 'tasks'])
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->orderBy('deadline')
            ->get();

        if ($request->query('export') === 'csv') {
            return $this->csvResponse('laporan-project.csv',
                ['Kode', 'Nama', 'Client', 'PM', 'Status', 'Progress (%)', 'Deadline', 'Budget'],
                $projects->map(fn ($p) => [
                    $p->project_code, $p->name, $p->client->company_name ?? '-',
                    $p->projectManager->full_name ?? '-', $p->statusLabel(),
                    $p->progressPercent(), optional($p->deadline)->format('Y-m-d'), $p->budget,
                ])->toArray());
        }

        return view('reports.index', ['type' => 'project', 'projects' => $projects]);
    }

    private function employeeReport(Request $request)
    {
        $employees = Employee::with(['department', 'position'])
            ->when($request->department_id, fn ($q, $d) => $q->where('department_id', $d))
            ->when($request->status, fn ($q, $s) => $q->where('employment_status', $s))
            ->orderBy('full_name')->get();

        $departments = Department::orderBy('name')->get();

        if ($request->query('export') === 'csv') {
            return $this->csvResponse('laporan-karyawan.csv',
                ['No. Induk', 'Nama', 'Departemen', 'Jabatan', 'Status', 'Tanggal Bergabung'],
                $employees->map(fn ($e) => [
                    $e->employee_number, $e->full_name, $e->department->name ?? '-',
                    $e->position->name ?? '-', $e->employment_status, optional($e->join_date)->format('Y-m-d'),
                ])->toArray());
        }

        return view('reports.index', ['type' => 'employee', 'employees' => $employees, 'departments' => $departments]);
    }

    private function assetReport(Request $request)
    {
        $assets = Asset::with(['category', 'assignments' => fn ($q) => $q->whereNull('returned_date')->with('employee')])
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->orderBy('name')->get();

        if ($request->query('export') === 'csv') {
            return $this->csvResponse('laporan-aset.csv',
                ['Kode', 'Nama', 'Kategori', 'Kondisi', 'Status', 'Sedang Dipinjam Oleh'],
                $assets->map(fn ($a) => [
                    $a->asset_code, $a->name, $a->category->name ?? '-', $a->conditionLabel(),
                    $a->statusLabel(), optional($a->assignments->first())->employee->full_name ?? '-',
                ])->toArray());
        }

        return view('reports.index', ['type' => 'asset', 'assets' => $assets]);
    }

    private function csvResponse(string $filename, array $header, array $rows)
    {
        return response()->streamDownload(function () use ($header, $rows) {
            $out = fopen('php://output', 'w');
            fputcsv($out, $header);
            foreach ($rows as $row) {
                fputcsv($out, $row);
            }
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv']);
    }
}
