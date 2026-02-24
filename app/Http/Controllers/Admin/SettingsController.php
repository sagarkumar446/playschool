<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    public function edit()
    {
        $siteName = Setting::getValue('site_name', 'BrightSteps Playschool');
        $footerTagline = Setting::getValue('footer_tagline', 'A joyful learning space where every child feels safe, seen, and celebrated.');
        $footerAddress = Setting::getValue('footer_address', '12 Sunshine Street, Happy Town');
        $footerPhone = Setting::getValue('footer_phone', '+1 555 234 5678');
        $footerEmail = Setting::getValue('footer_email', 'hello@brightsteps.com');
        $footerHours = Setting::getValue('footer_hours', 'Mon - Fri: 8:30 AM - 4:00 PM');
        $footerCopyright = Setting::getValue('footer_copyright', 'All rights reserved.');
        $footerInstagram = Setting::getValue('footer_instagram', '#');
        $footerFacebook = Setting::getValue('footer_facebook', '#');
        $footerYoutube = Setting::getValue('footer_youtube', '#');

        return view('admin.settings.edit', compact(
            'siteName',
            'footerTagline',
            'footerAddress',
            'footerPhone',
            'footerEmail',
            'footerHours',
            'footerCopyright',
            'footerInstagram',
            'footerFacebook',
            'footerYoutube'
        ));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'site_name' => ['required', 'string', 'max:255'],
            'footer_tagline' => ['required', 'string', 'max:500'],
            'footer_address' => ['required', 'string', 'max:255'],
            'footer_phone' => ['required', 'string', 'max:50'],
            'footer_email' => ['required', 'email', 'max:255'],
            'footer_hours' => ['required', 'string', 'max:255'],
            'footer_copyright' => ['required', 'string', 'max:255'],
            'footer_instagram' => ['required', 'string', 'max:255'],
            'footer_facebook' => ['required', 'string', 'max:255'],
            'footer_youtube' => ['required', 'string', 'max:255'],
        ]);

        Setting::setValue('site_name', $validated['site_name']);
        Setting::setValue('footer_tagline', $validated['footer_tagline']);
        Setting::setValue('footer_address', $validated['footer_address']);
        Setting::setValue('footer_phone', $validated['footer_phone']);
        Setting::setValue('footer_email', $validated['footer_email']);
        Setting::setValue('footer_hours', $validated['footer_hours']);
        Setting::setValue('footer_copyright', $validated['footer_copyright']);
        Setting::setValue('footer_instagram', $validated['footer_instagram']);
        Setting::setValue('footer_facebook', $validated['footer_facebook']);
        Setting::setValue('footer_youtube', $validated['footer_youtube']);

        return back()->with('success', 'Settings updated successfully.');
    }
}
