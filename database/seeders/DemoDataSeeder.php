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

            $this->command->info('Super Admin Created Successfully!');
            $this->command->info('Email: admin@dineflo.com');
            $this->command->info('Password: password');

            // 3. Create Test Owner & Demo Restaurant
            $this->command->info('Creating Demo Restaurant and Owner...');
            $owner = User::firstOrCreate(
                ['email' => 'owner@dineflo.com'],
                [
                    'name' => 'Demo Owner',
                    'password' => bcrypt('password'),
                    'email_verified_at' => now(),
                ]
            );

            $restaurant = \App\Models\Restaurant::firstOrCreate(
                ['slug' => 'demo-resto'],
                [
                    'name' => 'Demo Restaurant',
                    'user_id' => $owner->id,
                    'opening_hours' => [
                        ['day' => 'monday', 'open' => '08:00', 'close' => '22:00', 'is_closed' => false],
                        ['day' => 'tuesday', 'open' => '08:00', 'close' => '22:00', 'is_closed' => false],
                        ['day' => 'wednesday', 'open' => '08:00', 'close' => '22:00', 'is_closed' => false],
                        ['day' => 'thursday', 'open' => '08:00', 'close' => '22:00', 'is_closed' => false],
                        ['day' => 'friday', 'open' => '08:00', 'close' => '22:00', 'is_closed' => false],
                        ['day' => 'saturday', 'open' => '08:00', 'close' => '22:00', 'is_closed' => false],
                        ['day' => 'sunday', 'open' => '08:00', 'close' => '22:00', 'is_closed' => false],
                    ],
                ]
            );

            // Assign role for the specific tenant
            setPermissionsTeamId($restaurant->id);
            $owner->assignRole('restaurant_owner');

            // 4. Create Active Subscription for Demo (Premium Plan)
            $plan = \App\Models\SubscriptionPlan::where('slug', 'premium')->first();
            if ($plan) {
                \App\Models\Subscription::firstOrCreate(
                    ['user_id' => $owner->id, 'subscription_plan_id' => $plan->id],
                    [
                        'status' => 'active',
                        'starts_at' => now(),
                        'expires_at' => now()->addDays(30),
                    ]
                );
            }

            $this->command->info('Demo Owner Created: owner@dineflo.com / password');
            $this->command->info('Permissions updated successfully for restaurant_owner.');
            
            // 5. Default Settings
            $this->createDefaultSettings();

        } catch (\Exception $e) {
            $this->command->error('Seeder Failed. Check laravel.log for details.');
            \Illuminate\Support\Facades\Log::error('Seeder Failed: ' . $e->getMessage());
            \Illuminate\Support\Facades\Log::error($e);
        }
    }

    private function createGlobalRoles()
    {
        // Global Roles (Super Admin & Base Owner)
        $superAdmin = Role::firstOrCreate(['name' => 'super_admin', 'guard_name' => 'web']);
        $ownerRole = Role::firstOrCreate(['name' => 'restaurant_owner', 'guard_name' => 'web']);

        // Base Tenant Roles (Global Templates)
        $tenantRoles = ['restaurant_admin', 'staff', 'waiter', 'kitchen', 'delivery'];
        foreach ($tenantRoles as $role) {
             Role::firstOrCreate(['name' => $role, 'guard_name' => 'web']);
        }

        // --- DEFINE ALL PERMISSIONS ---
        // 1. Basic Resources
        $basicPerms = [
            'view_any_restaurant', 'create_restaurant', 'update_restaurant', 'delete_restaurant',
            'view_restaurant',
            'manage_payment_settings', 'manage_whatsapp_settings', 'manage_email_marketing', 'manage_feedback_rewards',
        ];

        // 2. Menu Category (Match Shield naming)
        $menuCategoryPerms = [
            'view_any_menu::category', 'view_menu::category', 'create_menu::category', 
            'update_menu::category', 'delete_menu::category', 'delete_any_menu::category',
            'restore_menu::category', 'restore_any_menu::category', 
            'force_delete_menu::category', 'force_delete_any_menu::category',
            'replicate_menu::category', 'reorder_menu::category',
        ];

        // 3. Menu Item (Match Shield naming)
        $menuItemPerms = [
            'view_any_menu::item', 'view_menu::item', 'create_menu::item', 
            'update_menu::item', 'delete_menu::item', 'delete_any_menu::item',
            'restore_menu::item', 'restore_any_menu::item', 
            'force_delete_menu::item', 'force_delete_any_menu::item',
            'replicate_menu::item', 'reorder_menu::item',
        ];

        // 4. Table (Simple Resource)
        $tablePerms = [
            'view_any_table', 'view_table', 'create_table', 
            'update_table', 'delete_table', 'delete_any_table',
            'restore_table', 'restore_any_table', 
            'force_delete_table', 'force_delete_any_table',
            'replicate_table', 'reorder_table',
        ];

        // 5. Waiter Call (Match Shield naming)
        $waiterCallPerms = [
            'view_any_waiter::call', 'view_waiter::call', 'create_waiter::call', 
            'update_waiter::call', 'delete_waiter::call', 'delete_any_waiter::call',
            'restore_waiter::call', 'restore_any_waiter::call', 
            'force_delete_waiter::call', 'force_delete_any_waiter::call',
            'replicate_waiter::call', 'reorder_waiter::call',
        ];

        // 6. Order
        $orderPerms = [
             'view_any_order', 'view_order', 'create_order', 'update_order', 'delete_order',
        ];

        // 7. Member
        $memberPerms = [
            'view_any_member', 'view_member', 'create_member', 
            'update_member', 'delete_member', 'delete_any_member',
            'restore_member', 'restore_any_member', 
            'force_delete_member', 'force_delete_any_member',
            'replicate_member', 'reorder_member',
        ];

        // 8. Pages
        $pagePerms = [
            'page_Pos', 'page_Reports', 'page_MySubscription', 'page_KitchenDisplay'
        ];

        // 9. User & Role Management
        $userRolePerms = [
            'view_any_user', 'create_user', 'update_user', 'delete_user', 'view_user',
            'view_any_role', 'view_role'
        ];

        // Merge all
        $allPerms = array_merge(
            $basicPerms, 
            $menuCategoryPerms, 
            $menuItemPerms, 
            $tablePerms,
            $waiterCallPerms,
            $orderPerms,
            $memberPerms,
            $pagePerms,
            $userRolePerms
        );

        // Create Permissions in DB
        foreach ($allPerms as $p) {
            Permission::firstOrCreate(['name' => $p, 'guard_name' => 'web']);
        }

        // --- ASSIGN PERMISSIONS TO OWNER ---
        // Owner needs access to Menus, Tables, Waiter Calls, Orders, User(Staff)
        $ownerPerms = array_merge(
            $menuCategoryPerms,
            $menuItemPerms,
            $tablePerms,
            $waiterCallPerms,
            $orderPerms,
            $memberPerms,
            $pagePerms,
            $userRolePerms,
            ['view_restaurant', 'update_restaurant', 'manage_payment_settings', 'manage_whatsapp_settings', 'manage_email_marketing', 'manage_feedback_rewards'] // Restaurant Settings
        );

        $ownerRole->givePermissionTo($ownerPerms);
        
        // Super Admin gets everything (usually handled by Gate::before, but good to have)
        // $superAdmin->givePermissionTo($allPerms); 
    }

    private function createDefaultSettings()
    {
        $this->command->info('Creating Default SEO & Branding Settings...');
        
        $settings = [
            'site_name' => 'DineFlow',
            'site_description' => 'Tinggalkan cara manual..! Dineflo, Platform All-in-one terintegrasi untuk QR ordering, POS, KDS, dan analytics real-time untuk operasional restoran modern.',
            'site_keywords' => [
                'restaurant management system', 
                'restaurant POS', 
                'QR ordering system', 
                'kitchen display system', 
                'restaurant SaaS', 
                'restaurant operating system', 
                'multi tenant restaurant software', 
                'restaurant analytics', 
                'cloud POS restaurant'
            ],
            'site_author' => '3FLO',
            'site_twitter_handle' => '@dineflow',
            'site_og_image' => null,
            'site_favicon' => null,
            'site_logo' => null,
            'site_address' => 'Jakarta, Indonesia',
            'site_phone' => null,
        ];

        foreach ($settings as $key => $value) {
            try {
                \Spatie\LaravelSettings\Models\SettingsProperty::updateOrCreate(
                    ['group' => 'general', 'name' => $key],
                    ['payload' => json_encode($value)]
                );
            } catch (\Exception $e) {
                // Ignore if table not ready or other issue
            }
        }
    }
}
