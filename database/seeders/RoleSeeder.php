<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * 7 role dari blueprint pasal 2 (tabel Role Pengguna).
     * Super Admin tidak perlu di-assign permission karena middleware
     * CheckPermission otomatis meloloskan role ini.
     */
    public function run(): void
    {
        $roles = [
            'Super Admin' => [
                'description' => 'Mengelola sistem, user, role, permission, konfigurasi.',
                'permissions' => 'all',
            ],
            'Director' => [
                'description' => 'Pengambilan keputusan, approval, monitoring, laporan.',
                'permissions' => [
                    'employee.view', 'department.view', 'position.view',
                    'letter.view', 'letter.approve',
                    'request.view', 'request.approve',
                    'invoice.view', 'project.view', 'asset.approve', 'audit.view',
                ],
            ],
            'Admin' => [
                'description' => 'Administrasi surat, dokumen, arsip, dan operasional administrasi.',
                'permissions' => [
                    'employee.view', 'department.view', 'position.view',
                    'letter.view', 'letter.create', 'letter.update', 'letter.delete',
                ],
            ],
            'HR' => [
                'description' => 'Pengelolaan karyawan, absensi, cuti, dan dokumen SDM.',
                'permissions' => [
                    'employee.view', 'employee.create', 'employee.update', 'employee.delete',
                    'department.view', 'position.view',
                ],
            ],
            'Finance' => [
                'description' => 'Invoice, pemasukan, pengeluaran, dan laporan keuangan.',
                'permissions' => [
                    'invoice.view', 'invoice.create', 'invoice.update',
                    'employee.view', 'department.view',
                ],
            ],
            'Project Manager' => [
                'description' => 'Mengelola project, tim, task, dan progres.',
                'permissions' => [
                    'project.view', 'project.create', 'project.update',
                    'employee.view',
                ],
            ],
            'Staff' => [
                'description' => 'Melaksanakan pekerjaan, membuat pengajuan, dan mengakses data sesuai permission.',
                'permissions' => [
                    'request.view', 'request.create',
                ],
            ],
        ];

        foreach ($roles as $name => $cfg) {
            $role = Role::updateOrCreate(
                ['name' => $name],
                ['description' => $cfg['description']]
            );

            if ($cfg['permissions'] === 'all') {
                $role->permissions()->sync(Permission::pluck('id'));
            } else {
                $ids = Permission::whereIn('name', $cfg['permissions'])->pluck('id');
                $role->permissions()->sync($ids);
            }
        }
    }
}
