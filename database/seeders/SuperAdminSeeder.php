<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Employee;
use App\Models\Position;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SuperAdminSeeder extends Seeder
{
    public function run(): void
    {
        $department = Department::where('code', 'DIR')->first();
        $position = Position::where('code', 'DIRUT')->first();

        $employee = Employee::updateOrCreate(
            ['employee_number' => 'EMP-0001'],
            [
                'full_name' => 'Super Administrator',
                'email' => 'superadmin@algoritmaciptamedia.com',
                'department_id' => $department?->id,
                'position_id' => $position?->id,
                'employment_status' => 'active',
                'join_date' => now(),
            ]
        );

        $user = User::updateOrCreate(
            ['username' => 'admin'],
            [
                'employee_id' => $employee->id,
                'email' => 'admin@algoritmaciptamedia.com',
                'password' => Hash::make('admin123'), // WAJIB diganti setelah login pertama kali
                'status' => 'active',
            ]
        );

        $role = Role::where('name', 'Super Admin')->first();
        if ($role) {
            $user->roles()->syncWithoutDetaching([$role->id]);
        }

        $this->command?->warn('Akun Super Admin dibuat — username: admin / password: admin123. Segera ganti password ini.');
    }
}
