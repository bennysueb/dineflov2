<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\Restaurant;
use App\Models\MenuCategory;
use App\Models\MenuItem;
use App\Models\Table;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Str;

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

            // 2. Create Create Super Admin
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

            // 3. Create Demo Restaurant Owner
            $this->command->info('Creating Demo Restaurant Owner...');
            $owner = User::firstOrCreate(
                ['email' => 'owner@dineflo.com'],
                [
                    'name' => 'Demo Owner',
                    'password' => bcrypt('password'),
                    'email_verified_at' => now(),
                ]
            );
            $owner->assignRole('restaurant_owner');

            // 4. Create Restaurant
            $this->command->info('Creating Restaurant...');
            $restaurant = Restaurant::firstOrCreate(
                ['slug' => 'dineflo-demo'],
                [
                    'user_id' => $owner->id,
                    'name' => 'DineFlo Demo Resto',
                    'description' => 'Best digital dining experience.',
                    'address' => 'Jl. Digital No. 1, Jakarta',
                    'phone' => '081234567890',
                    'email' => 'contact@dineflo.com',
                ]
            );
            
            // Link Owner to Restaurant as primary
            $owner->update(['restaurant_id' => $restaurant->id]);

            // 4b. Create Restaurant Roles & Assign Local Owner Role
            $this->command->info('Creating Restaurant Scoped Roles...');
            $this->createRestaurantRoles($restaurant);
            
            // Assign local owner role to owner user
            $localOwnerRole = Role::where('name', 'restaurant_admin')
                ->where('restaurant_id', $restaurant->id)
                ->first();
            if ($localOwnerRole) {
                $owner->assignRole($localOwnerRole);
            }


            // 5. Create Staff Accounts
            $this->command->info('Creating Staff Accounts...');
            $this->createStaff($restaurant, 'waiter', 'waiter@dineflo.com', 'Waiter One');
            $this->createStaff($restaurant, 'kitchen', 'chef@dineflo.com', 'Chef Gordon');
            $this->createStaff($restaurant, 'staff', 'cashier@dineflo.com', 'Cashier Maya');


            // 6. Create Menu Categories & Items
            $this->command->info('Creating Menu...');
            $this->createMenu($restaurant);


            // 7. Create Tables
            $this->command->info('Creating Tables...');
            $tables = [];
            for ($i = 1; $i <= 10; $i++) {
                $tables[] = Table::firstOrCreate(
                    ['restaurant_id' => $restaurant->id, 'name' => 'T' . str_pad($i, 2, '0', STR_PAD_LEFT)],
                    ['qr_code' => 'QR-T' . $i, 'capacity' => 4, 'is_active' => true]
                );
            }

            // 8. Create Dummy Orders
            $this->command->info('Creating Dummy Orders...');
            $this->createDummyOrders($restaurant, $tables);
            
            $this->command->info('Demo Data Seeding Completed!');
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
        
        // Ensure base permissions exist globally
        $perms = ['view_any_restaurant', 'create_restaurant', 'update_restaurant'];
        foreach($perms as $p) {
            Permission::firstOrCreate(['name' => $p, 'guard_name' => 'web']);
        }
    }

    private function createRestaurantRoles($restaurant)
    {
        // Local Roles Definition
        $roles = [
            'restaurant_admin' => [ 
                'view_any_user', 'create_user', 'update_user', 'delete_user', 'view_user',
                'view_any_menu_item', 'create_menu_item', 'update_menu_item', 'delete_menu_item',
                'view_any_menu_category', 'create_menu_category', 'update_menu_category',
                'view_any_order', 'update_order', 'delete_order',
                'view_any_table', 'create_table', 'update_table',
                'view_any_role',
            ],
            'waiter' => [
                'view_any_order', 'view_order', 'create_order', 'update_order',
                'view_any_table', 'view_table',
                'view_any_menu_item',
            ],
            'kitchen' => [
                'view_any_order', 'view_order', 'update_order',
                'view_any_menu_item',
            ],
            'staff' => [
                'view_any_order', 'update_order',
                'view_any_user',
            ],
            'delivery' => [
                'view_any_order', 'view_order', 'update_order',
            ]
        ];

        foreach ($roles as $roleName => $perms) {
            // Create Role scoped to Restaurant
            $role = Role::firstOrCreate([
                'name' => $roleName, 
                'guard_name' => 'web',
                'restaurant_id' => $restaurant->id
            ]);

            // Assign Global Permissions to Local Role
            foreach ($perms as $perm) {
                Permission::firstOrCreate(['name' => $perm, 'guard_name' => 'web']);
                $role->givePermissionTo($perm);
            }
        }
    }

    private function createStaff($restaurant, $roleName, $email, $name)
    {
        $user = User::firstOrCreate(
            ['email' => $email],
            [
                'name' => $name,
                'password' => bcrypt('password'),
                'restaurant_id' => $restaurant->id,
                'email_verified_at' => now(),
            ]
        );
        
        // Assign Local Role
        $role = Role::where('name', $roleName)
            ->where('restaurant_id', $restaurant->id)
            ->first();
            
        if ($role) {
            $user->assignRole($role);
        }
        
        return $user;
    }

    private function createMenu($restaurant)
    {
        // Categories
        $mainCourse = MenuCategory::firstOrCreate(
            ['restaurant_id' => $restaurant->id, 'name' => 'Main Course'],
            ['slug' => 'main-course', 'is_active' => true]
        );
        $beverages = MenuCategory::firstOrCreate(
            ['restaurant_id' => $restaurant->id, 'name' => 'Beverages'],
            ['slug' => 'beverages', 'is_active' => true]
        );
        
        // Items - Main Course
        MenuItem::firstOrCreate(['restaurant_id' => $restaurant->id, 'name' => 'Nasi Goreng Special'], [
            'slug' => Str::slug('Nasi Goreng Special'),
            'menu_category_id' => $mainCourse->id,
            'description' => 'Fried rice with chicken, egg, and special spices.',
            'price' => 35000,
            'is_available' => true,
            'manage_stock' => true,
            'stock_quantity' => 50,
        ]);

        MenuItem::firstOrCreate(['restaurant_id' => $restaurant->id, 'name' => 'Sate Ayam Madura'], [
            'slug' => Str::slug('Sate Ayam Madura'),
            'menu_category_id' => $mainCourse->id,
            'description' => 'Chicken satay with peanut sauce.',
            'price' => 30000,
            'is_available' => true,
            'manage_stock' => true,
            'stock_quantity' => 45,
        ]);

        // Items - Beverages
        MenuItem::firstOrCreate(['restaurant_id' => $restaurant->id, 'name' => 'Iced Coffee Gula Aren'], [
            'slug' => Str::slug('Iced Coffee Gula Aren'),
            'menu_category_id' => $beverages->id,
            'description' => 'Signature iced coffee with palm sugar.',
            'price' => 18000,
            'is_available' => true,
            'manage_stock' => true,
            'stock_quantity' => 100,
        ]);
        
        MenuItem::firstOrCreate(['restaurant_id' => $restaurant->id, 'name' => 'Lemon Tea'], [
            'slug' => Str::slug('Lemon Tea'),
            'menu_category_id' => $beverages->id,
            'description' => 'Fresh lemon tea, hot or cold.',
            'price' => 15000,
            'is_available' => true,
            'manage_stock' => false,
        ]);
    }

    private function createDummyOrders($restaurant, $tables)
    {
        // 1. Pending Order
        $order1 = Order::create([
            'restaurant_id' => $restaurant->id,
            'table_id' => $tables[0]->id,
            'customer_name' => 'Budi Santoso',
            'status' => 'pending',
            'payment_status' => 'unpaid',
            'total_amount' => 53000,
        ]);
        // Items for order 1 would be added here via OrderItem::create... (omitted for brevity, assume total is manual)

        // 2. Cooking Order
        $order2 = Order::create([
            'restaurant_id' => $restaurant->id,
            'table_id' => $tables[2]->id,
            'customer_name' => 'Siti Aminah',
            'status' => 'cooking',
            'payment_status' => 'unpaid',
            'total_amount' => 70000,
        ]);

        // 3. Ready to Serve
        $order3 = Order::create([
            'restaurant_id' => $restaurant->id,
            'table_id' => $tables[4]->id,
            'customer_name' => 'Joko Widodo',
            'status' => 'ready_to_serve',
            'payment_status' => 'paid',
            'payment_method' => 'cash',
            'total_amount' => 18000,
        ]);
    }
}
