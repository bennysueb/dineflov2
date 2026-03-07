<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        \Illuminate\Support\Facades\Gate::before(function ($user, $ability) {
            return $user->hasRole('super_admin') ? true : null;
        });

        \App\Models\Restaurant::observe(\App\Observers\RestaurantObserver::class);
        \App\Models\Order::observe(\App\Observers\OrderObserver::class);
        \App\Models\MenuItem::observe(\App\Observers\MenuItemObserver::class);
        \App\Models\Ingredient::observe(\App\Observers\IngredientObserver::class);
        \App\Models\Reservation::observe(\App\Observers\ReservationObserver::class);
        \App\Models\Member::observe(\App\Observers\MemberObserver::class);

        try {
            if (class_exists(\App\Settings\GeneralSettings::class)) {
                $settings = app(\App\Settings\GeneralSettings::class);

                // Override SMTP
                if ($settings->smtp_host) {
                    config([
                        'mail.mailers.smtp.host' => $settings->smtp_host,
                        'mail.mailers.smtp.port' => $settings->smtp_port,
                        'mail.mailers.smtp.username' => $settings->smtp_username,
                        'mail.mailers.smtp.password' => $settings->smtp_password,
                        'mail.mailers.smtp.encryption' => $settings->smtp_encryption,
                        'mail.from.address' => $settings->smtp_from_address,
                        'mail.from.name' => $settings->smtp_from_name,
                    ]);
                }

                // Override Midtrans
                if ($settings->midtrans_server_key) {
                    config([
                        'midtrans.is_production' => $settings->midtrans_is_production,
                        'midtrans.merchant_id' => $settings->midtrans_merchant_id,
                        'midtrans.server_key' => $settings->midtrans_server_key,
                        'midtrans.client_key' => $settings->midtrans_client_key,
                    ]);
                }

                // Site Name
                if ($settings->site_name) {
                    config(['app.name' => $settings->site_name]);
                }
            }
        } catch (\Exception $e) {
            // Settings table not migrated yet
        }
    }
}
