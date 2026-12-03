<?php

namespace App\Services;

use App\Models\Asset;
use App\Models\Client;
use App\Models\Invoice;
use App\Models\ProcurementRequest;
use App\Models\Project;
use Carbon\Carbon;

/**
 * Menghasilkan kode Client, Project (Phase 4), Invoice, Procurement, dan
 * Asset (Phase 5) secara otomatis — semuanya mengikuti pola yang sama
 * dengan nomor surat/pengajuan: urut per tahun.
 */
class CodeGeneratorService
{
    public function clientCode(): string
    {
        $year = Carbon::now()->year;
        $count = Client::whereYear('created_at', $year)->count();
        $urut = str_pad((string) ($count + 1), 3, '0', STR_PAD_LEFT);

        return "CLI/{$urut}/{$year}";
    }

    public function projectCode(): string
    {
        $year = Carbon::now()->year;
        $count = Project::whereYear('created_at', $year)->count();
        $urut = str_pad((string) ($count + 1), 3, '0', STR_PAD_LEFT);

        return "PRJ/{$urut}/{$year}";
    }

    public function invoiceNumber(): string
    {
        $year = Carbon::now()->year;
        $count = Invoice::whereYear('created_at', $year)->count();
        $urut = str_pad((string) ($count + 1), 3, '0', STR_PAD_LEFT);

        return "INV/{$urut}/{$year}";
    }

    public function procurementNumber(): string
    {
        $year = Carbon::now()->year;
        $count = ProcurementRequest::whereYear('created_at', $year)->count();
        $urut = str_pad((string) ($count + 1), 3, '0', STR_PAD_LEFT);

        return "PO/{$urut}/{$year}";
    }

    public function assetCode(): string
    {
        $year = Carbon::now()->year;
        $count = Asset::whereYear('created_at', $year)->count();
        $urut = str_pad((string) ($count + 1), 4, '0', STR_PAD_LEFT);

        return "AST/{$year}/{$urut}";
    }
}
