<?php

namespace Database\Seeders;

use App\Models\DocumentCategory;
use Illuminate\Database\Seeder;

class DocumentCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Legal & Perizinan', 'description' => 'Akta, NIB, izin usaha, dokumen legalitas perusahaan.'],
            ['name' => 'Kontrak & Perjanjian', 'description' => 'Kontrak kerja sama, MoU, perjanjian klien/vendor.'],
            ['name' => 'Keuangan', 'description' => 'Laporan keuangan, invoice, bukti transaksi.'],
            ['name' => 'SDM', 'description' => 'Dokumen kepegawaian non-personal (SOP, kebijakan HR).'],
            ['name' => 'Operasional', 'description' => 'SOP, panduan kerja, dokumen operasional harian.'],
        ];

        foreach ($categories as $cat) {
            DocumentCategory::firstOrCreate(['name' => $cat['name']], $cat);
        }
    }
}
