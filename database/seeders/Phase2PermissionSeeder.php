<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class Phase2PermissionSeeder extends Seeder
{
    /**
     * Modul baru Phase 2: document, disposition, employee_document.
     * 'letter.*' sudah pernah diseed di Phase 1 (PermissionSeeder) sebagai
     * placeholder, jadi di sini tinggal dipastikan ada (idempotent) dan
     * di-assign ke role yang relevan.
     */
    public function run(): void
    {
        $modules = [
            'letter'            => ['view', 'create', 'update', 'delete', 'approve'],
            'disposition'       => ['view', 'create', 'update', 'delete'],
            'document'          => ['view', 'create', 'update', 'delete'],
            'employee_document' => ['view', 'create', 'delete'],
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

        $assign = [
            'Admin' => [
                'letter.view', 'letter.create', 'letter.update', 'letter.delete',
                'disposition.view', 'disposition.create',
                'document.view', 'document.create', 'document.update', 'document.delete',
                'employee_document.view', 'employee_document.create',
            ],
            'Director' => [
                'letter.view', 'letter.approve',
                'disposition.view', 'disposition.create', 'disposition.update',
                'document.view',
            ],
            'HR' => [
                'employee_document.view', 'employee_document.create', 'employee_document.delete',
                'document.view',
            ],
            'Staff' => [
                'letter.view',
                'disposition.view', 'disposition.update', // tandai disposisi selesai
                'document.view',
            ],
        ];

        foreach ($assign as $roleName => $permissionNames) {
            $role = Role::where('name', $roleName)->first();
            if (! $role) {
                continue;
            }
            $ids = Permission::whereIn('name', $permissionNames)->pluck('id');
            $role->permissions()->syncWithoutDetaching($ids);
        }

        // Super Admin selalu dapat semua permission (termasuk yang baru).
        $superAdmin = Role::where('name', 'Super Admin')->first();
        if ($superAdmin) {
            $superAdmin->permissions()->sync(Permission::pluck('id'));
        }
    }
}
