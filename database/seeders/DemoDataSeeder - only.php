<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\Role;
use Spatie\Permission\Models\Permission;

class DemoDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        try {
            // 1. Create Global Roles & Permissions
            $this->command->info('Creating Global Roles & Permissions...');
            $this->createGlobalRoles();

            // 2. Create Super Admin
            $this->command->info('Creating Super Admin...');
            $admin = User::firstOrCreate(
                ['email' => 'admin@dineflo.com'],
                [
                    'name' => 'Super Admin',
                    'password' => bcrypt('password'),
                    'email_verified_at' => now(),
                ]
            );
            $admin->assignRole('super_admin');

            $this->command->info('Super Admin Created Successfully!');
            $this->command->info('Email: admin@dineflo.com');
            $this->command->info('Password: password');

        } catch (\Exception $e) {
            $this->command->error('Seeder Failed. Check laravel.log for details.');
            \Illuminate\Support\Facades\Log::error('Seeder Failed: ' . $e->getMessage());
            \Illuminate\Support\Facades\Log::error($e);
        }
    }

    private function createGlobalRoles()
    {
        // Global Roles (Super Admin & Base Owner)
        Role::firstOrCreate(['name' => 'super_admin', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'restaurant_owner', 'guard_name' => 'web']);

        // Base Tenant Roles (Global Templates)
        // These roles can be assigned globally or scoped per tenant later
        $tenantRoles = ['restaurant_admin', 'staff', 'waiter', 'kitchen', 'delivery'];
        foreach ($tenantRoles as $role) {
             Role::firstOrCreate(['name' => $role, 'guard_name' => 'web']);
        }

        // Ensure base permissions exist globally
        // Add more permissions as needed for the Super Admin to function correctly
        $perms = [
            'view_any_restaurant', 'create_restaurant', 'update_restaurant', 'delete_restaurant',
            'view_any_user', 'create_user', 'update_user', 'delete_user',
            'view_any_role', 'create_role', 'update_role', 'delete_role',
            'view_any_subscription', 'create_subscription', 'update_subscription',
        ];

        foreach ($perms as $p) {
            Permission::firstOrCreate(['name' => $p, 'guard_name' => 'web']);
        }
    }
}
