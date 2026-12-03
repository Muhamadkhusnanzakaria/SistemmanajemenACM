<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class Phase3PermissionSeeder extends Seeder
{
    /**
     * 'request.*' dan 'audit.view' sudah pernah diseed di Phase 1 sebagai
     * placeholder — di sini dipastikan ada (idempotent) dan di-assign ke
     * role yang relevan. Approval sendiri TIDAK digerbang lewat permission
     * (lihat ApprovalController) karena otorisasinya berbasis "apakah saya
     * approver step ini", bukan role — jadi lebih aman dan akurat.
     */
    public function run(): void
    {
        $modules = [
            'request' => ['view', 'create', 'approve'],
            'audit' => ['view'],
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
            'Staff' => ['request.view', 'request.create'],
            'HR' => ['request.view', 'request.create'],
            'Finance' => ['request.view', 'request.create'],
            'Project Manager' => ['request.view', 'request.create'],
            'Admin' => ['request.view', 'request.create'],
            'Director' => ['request.view', 'request.create', 'request.approve', 'audit.view'],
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
