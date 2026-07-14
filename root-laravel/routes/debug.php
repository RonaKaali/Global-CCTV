<?php

use Illuminate\Support\Facades\Route;

Route::get('/debug-settings', function() {
    $settings = \App\Models\Setting::allSettings();
    $lpSettings = \App\Models\LandingPageSetting::allSettings();
    $allSettings = array_merge($settings, $lpSettings);
    $settingsObj = new \App\Support\SettingsObject($allSettings);
    
    return response()->json([
        'site_name' => $settingsObj->site_name ?? 'NOT SET',
        'logo' => $settingsObj->logo ?? 'NOT SET',
        'logo_file_exists' => isset($settingsObj->logo) ? file_exists(public_path('uploads/' . $settingsObj->logo)) : false,
        'public_path' => public_path(),
        'all_settings' => $allSettings,
    ]);
});
