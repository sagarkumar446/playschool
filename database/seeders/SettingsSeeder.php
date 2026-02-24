<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Setting::setValue('site_name', 'BrightSteps Playschool');
        Setting::setValue('footer_tagline', 'A joyful learning space where every child feels safe, seen, and celebrated.');
        Setting::setValue('footer_address', '12 Sunshine Street, Happy Town');
        Setting::setValue('footer_phone', '+1 555 234 5678');
        Setting::setValue('footer_email', 'hello@brightsteps.com');
        Setting::setValue('footer_hours', 'Mon - Fri: 8:30 AM - 4:00 PM');
        Setting::setValue('footer_copyright', 'All rights reserved.');
        Setting::setValue('footer_instagram', '#');
        Setting::setValue('footer_facebook', '#');
        Setting::setValue('footer_youtube', '#');
    }
}
