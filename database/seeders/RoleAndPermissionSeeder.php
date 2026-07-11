<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\PermissionRegistrar;

class RoleAndPermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // Create roles
        $adminRole = Role::create(['name' => 'admin']);
        $penulisRole = Role::create(['name' => 'penulis']);
        $userRole = Role::create(['name' => 'user']);

        // Create Admin User
        $adminUser = User::create([
            'name' => 'Admin Account',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
        ]);
        $adminUser->assignRole($adminRole);

        // Create Penulis User
        $penulisUser = User::create([
            'name' => 'Penulis Account',
            'email' => 'penulis@example.com',
            'password' => Hash::make('password'),
        ]);
        $penulisUser->assignRole($penulisRole);

        // Create Regular User
        $regularUser = User::create([
            'name' => 'Regular User Account',
            'email' => 'user@example.com',
            'password' => Hash::make('password'),
        ]);
        $regularUser->assignRole($userRole);
    }
}
