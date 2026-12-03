<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            // Phase 1
            PermissionSeeder::class,
            RoleSeeder::class,
            DepartmentPositionSeeder::class,
            SuperAdminSeeder::class,

            // Phase 2
            Phase2PermissionSeeder::class,
            DocumentCategorySeeder::class,

            // Phase 3
            Phase3PermissionSeeder::class,

            // Phase 4
            Phase4PermissionSeeder::class,

            // Phase 5
            Phase5PermissionSeeder::class,
            Phase5CategorySeeder::class,

            // Phase 6
            Phase6PermissionSeeder::class,
        ]);
    }
}
