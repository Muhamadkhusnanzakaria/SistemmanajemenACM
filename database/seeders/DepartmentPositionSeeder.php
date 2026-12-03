<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Position;
use Illuminate\Database\Seeder;

class DepartmentPositionSeeder extends Seeder
{
    public function run(): void
    {
        $departments = [
            ['name' => 'Direktur Utama', 'code' => 'DIR', 'description' => 'Pimpinan tertinggi perusahaan.'],
            ['name' => 'Divisi Operasional & Layanan', 'code' => 'OPS', 'description' => 'Affiliate marketing, digital marketing, advertising.'],
            ['name' => 'Divisi Kreatif & Produksi', 'code' => 'KRP', 'description' => 'Videografi, branding, AI content, website development.'],
            ['name' => 'Sekretariat / Administrasi', 'code' => 'SEK', 'description' => 'Administrasi umum dan kesekretariatan.'],
        ];

        foreach ($departments as $dept) {
            Department::updateOrCreate(['code' => $dept['code']], $dept + ['status' => 'active']);
        }

        $positions = [
            ['name' => 'Direktur Utama', 'code' => 'DIRUT', 'level' => 10],
            ['name' => 'Manajer', 'code' => 'MGR', 'level' => 7],
            ['name' => 'Supervisor', 'code' => 'SPV', 'level' => 5],
            ['name' => 'Staff', 'code' => 'STF', 'level' => 3],
            ['name' => 'Magang', 'code' => 'INTERN', 'level' => 1],
        ];

        foreach ($positions as $pos) {
            Position::updateOrCreate(['code' => $pos['code']], $pos + ['status' => 'active']);
        }
    }
}
