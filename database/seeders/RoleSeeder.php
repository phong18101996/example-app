<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        
        $admin   = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $user    = Role::firstOrCreate(['name' => 'user', 'guard_name' => 'web']);
        $manager = Role::firstOrCreate(['name' => 'project_manager', 'guard_name' => 'web']);

        $allPermissions = Permission::all();

        $admin->syncPermissions($allPermissions);

        $manager->syncPermissions([
            // Project
            'project.view',
            'project.create',
            'project.edit',
            'project.delete',
            'project.manage',

            // Task
            'task.view',
            'task.create',
            'task.edit',
            'task.delete',
            'task.manage',
        ]);

        $user->syncPermissions([
            'project.view', 

            // Task 
            'task.view',
            'task.create',
            'task.edit',
        ]);
    }
}
