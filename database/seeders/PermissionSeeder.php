<?php

namespace Database\Seeders;

use App\Models\Permission;
use Illuminate\Database\Seeder;

class PermissionSeeder extends Seeder
{
    /**
     * Daftar permission Phase 1 (Auth, Role/Permission, Employee, Department/Position).
     * Modul lain (letter, request, invoice, project, asset, audit, dst) sudah
     * disiapkan formatnya di sini mengikuti blueprint pasal 5, tinggal
     * diaktifkan modul Eloquent-nya pada Phase 2 dan seterusnya.
     */
    public function run(): void
    {
        $modules = [
            'employee'   => ['view', 'create', 'update', 'delete'],
            'department' => ['view', 'create', 'update', 'delete'],
            'position'   => ['view', 'create', 'update', 'delete'],
            'user'       => ['view', 'create', 'update', 'delete'],
            'role'       => ['view', 'create', 'update', 'delete'],
            // disiapkan untuk Phase berikutnya (belum ada modelnya):
            'letter'     => ['view', 'create', 'update', 'delete', 'approve'],
            'request'    => ['view', 'create', 'approve'],
            'invoice'    => ['view', 'create', 'update'],
            'project'    => ['view', 'create', 'update'],
            'asset'      => ['view', 'approve'],
            'audit'      => ['view'],
        ];

        foreach ($modules as $module => $actions) {
            foreach ($actions as $action) {
                Permission::updateOrCreate(
                    ['name' => "{$module}.{$action}"],
                    [
                        'module' => $module,
                        'action' => $action,
                        'description' => ucfirst($action) . ' ' . str_replace('_', ' ', $module),
                    ]
                );
            }
        }
    }
}
