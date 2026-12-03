<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class Phase5PermissionSeeder extends Seeder
{
    /**
     * 'invoice.*' dan 'asset.*' sudah pernah diseed sebagian di Phase 1
     * sebagai placeholder — di sini dilengkapi, plus modul baru: expense,
     * vendor, procurement (untuk aksi lifecycle setelah approval, bukan
     * untuk approve itu sendiri — approve procurement lewat Approval Engine
     * generik di Phase 3, otorisasinya berbasis approver_id, bukan permission).
     */
    public function run(): void
    {
        $modules = [
            'invoice' => ['view', 'create', 'update'],
            'expense' => ['view', 'create', 'approve', 'delete'],
            'vendor' => ['view', 'create', 'update', 'delete'],
            'procurement' => ['view', 'create', 'manage'],
            'asset' => ['view', 'create', 'update', 'delete', 'assign'],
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
            'Finance' => [
                'invoice.view', 'invoice.create', 'invoice.update',
                'expense.view', 'expense.approve',
                'procurement.view', 'procurement.manage',
                'vendor.view', 'vendor.create', 'vendor.update',
            ],
            'Admin' => [
                'expense.view', 'expense.create',
                'vendor.view', 'vendor.create', 'vendor.update', 'vendor.delete',
                'asset.view', 'asset.create', 'asset.update', 'asset.assign',
                'procurement.view',
            ],
            'Director' => [
                'invoice.view', 'expense.view', 'procurement.view', 'asset.view',
            ],
            'Staff' => [
                'expense.view', 'expense.create',
                'procurement.view', 'procurement.create',
                'asset.view',
            ],
            'HR' => ['asset.view', 'asset.assign'],
            'Project Manager' => ['invoice.view', 'expense.view', 'expense.create'],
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
