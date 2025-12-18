<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin1@example.com'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('admin123456'),
            ]
        );

        $adminRole = Role::firstOrCreate([
            'name' => 'admin',
            'guard_name' => 'web', 
        ]);

        $permissions = Permission::all();

        $adminRole->syncPermissions($permissions);

        if (! $admin->hasRole('admin')) {
            $admin->assignRole($adminRole);
        }

        $this->command->info('✅ Admin user created successfully!');
    }
}
