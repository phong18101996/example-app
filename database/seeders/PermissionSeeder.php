<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        /* ============================
           CORE PERMISSIONS
        ============================= */
        Permission::firstOrCreate(['name' => 'manage users']);
        Permission::firstOrCreate(['name' => 'manage roles']);
        Permission::firstOrCreate(['name' => 'manage permissions']);
        Permission::firstOrCreate(['name' => 'manage project']);
        Permission::firstOrCreate(['name' => 'manage task']);

        /* ============================
           PROJECT PERMISSIONS
        ============================= */
        $projectPermissions = [
            'project.view',
            'project.create',
            'project.edit',
            'project.delete',
            'project.manage',
        ];

        foreach ($projectPermissions as $perm) {
            Permission::firstOrCreate(['name' => $perm]);
        }

        /* ============================
           TASK PERMISSIONS
        ============================= */
        $taskPermissions = [
            'task.view',
            'task.create',
            'task.edit',
            'task.delete',
            'task.manage',
        ];

        foreach ($taskPermissions as $perm) {
            Permission::firstOrCreate(['name' => $perm]);
        }
    }
}
