<?php

namespace Database\Seeders;

use App\Models\AssetCategory;
use App\Models\ExpenseCategory;
use Illuminate\Database\Seeder;

class Phase5CategorySeeder extends Seeder
{
    public function run(): void
    {
        $expenseCategories = [
            'Gaji & Tunjangan Karyawan', 'Sewa Kantor / Tempat Usaha', 'Listrik, Air & Internet',
            'Tools & Software Berlangganan', 'Iklan & Promosi (Paid Ads)', 'Transportasi & Akomodasi',
            'Peralatan Kantor & IT', 'Produksi Konten', 'Komisi Afiliator', 'Pajak & Retribusi',
            'Legalitas & Perizinan', 'Biaya Bank & Administrasi', 'Konsumsi & Rapat',
            'Pelatihan & Pengembangan SDM', 'Operasional Lain-lain',
        ];
        foreach ($expenseCategories as $name) {
            ExpenseCategory::firstOrCreate(['name' => $name], ['status' => 'active']);
        }

        $assetCategories = [
            'Elektronik & IT' => 'Laptop, PC, kamera, alat produksi digital',
            'Furniture' => 'Meja, kursi, lemari',
            'Kendaraan' => 'Kendaraan operasional',
            'Peralatan Kantor' => 'Printer, scanner, alat tulis kantor tahan lama',
        ];
        foreach ($assetCategories as $name => $desc) {
            AssetCategory::firstOrCreate(['name' => $name], ['description' => $desc, 'status' => 'active']);
        }
    }
}
