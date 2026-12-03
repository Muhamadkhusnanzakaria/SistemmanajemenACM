<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class Phase6PermissionSeeder extends Seeder
{
    /**
     * Phase 6 tidak menambah tabel baru — cuma satu permission baru untuk
     * mengakses halaman Laporan (agregasi data dari phase-phase sebelumnya).
     */
    public function run(): void
    {
        Permission::updateOrCreate(
            ['name' => 'report.view'],
            ['module' => 'report', 'action' => 'view', 'description' => 'Lihat halaman Laporan']
        );

        $assign = [
            'Director' => ['report.view'],
            'Finance' => ['report.view'],
            'Admin' => ['report.view'],
            'Project Manager' => ['report.view'],
            'HR' => ['report.view'],
        ];

        foreach ($assign as $roleName => $permissionNames) {
            $role = Role::where('name', $roleName)->first();
            if (! $role) {
                continue;
            }
            $ids = Permission::whereIn('name', $permissionNames)->pluck('id');
            $role->permissions()->syncWithoutDetaching($ids);
        }

        $superAdmin = Role::where('name', 'Super Admin')->first();
        if ($superAdmin) {
            $superAdmin->permissions()->sync(Permission::pluck('id'));
        }
    }
}
