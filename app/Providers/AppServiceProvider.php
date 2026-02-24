<?php

namespace App\Providers;

use App\Models\Setting;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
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
        $defaultName = 'BrightSteps Playschool';
        $defaults = [
            'site_name' => $defaultName,
            'footer_tagline' => 'A joyful learning space where every child feels safe, seen, and celebrated.',
            'footer_address' => '12 Sunshine Street, Happy Town',
            'footer_phone' => '+1 555 234 5678',
            'footer_email' => 'hello@brightsteps.com',
            'footer_hours' => 'Mon - Fri: 8:30 AM - 4:00 PM',
            'footer_copyright' => 'All rights reserved.',
            'footer_instagram' => '#',
            'footer_facebook' => '#',
            'footer_youtube' => '#',
        ];

        $settings = $defaults;

        if (Schema::hasTable('settings')) {
            foreach ($defaults as $key => $value) {
                $settings[$key] = Setting::getValue($key, $value) ?: $value;
            }
        }

        View::share('siteName', $settings['site_name']);
        View::share('footerSettings', $settings);
    }
}
