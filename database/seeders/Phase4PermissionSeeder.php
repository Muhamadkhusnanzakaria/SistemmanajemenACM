<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class Phase4PermissionSeeder extends Seeder
{
    /**
     * 'project.view/create/update' sudah pernah diseed di Phase 1 sebagai
     * placeholder — di sini ditambahkan 'project.delete', plus modul baru
     * 'client' dan 'task'.
     */
    public function run(): void
    {
        $modules = [
            'client' => ['view', 'create', 'update', 'delete'],
            'project' => ['view', 'create', 'update', 'delete'],
            'task' => ['view', 'create', 'update', 'delete'],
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
            'Admin' => ['client.view', 'client.create', 'client.update', 'project.view'],
            'Director' => ['client.view', 'project.view', 'task.view'],
            'Project Manager' => [
                'client.view',
                'project.view', 'project.create', 'project.update',
                'task.view', 'task.create', 'task.update', 'task.delete',
            ],
            'Staff' => ['project.view', 'task.view', 'task.update'],
            'HR' => ['client.view', 'project.view'],
            'Finance' => ['client.view', 'project.view'],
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
