<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SettingsController extends Controller
{
    /**
     * Display the settings page
     */
    public function index()
    {
        $setting = Setting::allSettings();
        return view('admin.settings.index', compact('setting'));
    }

    /**
     * Update the settings
     */
    public function update(Request $request)
    {
        $validated = $request->validate([
            // General Settings
            'site_name' => 'nullable|string|max:255',
            'site_tagline' => 'nullable|string|max:255',
            'site_description' => 'nullable|string|max:500',

            // Theme Colors
            'primary_color' => 'nullable|string|max:50',
            'primary_color_hover' => 'nullable|string|max:50',
            'accent_color' => 'nullable|string|max:50',
            'accent_color_hover' => 'nullable|string|max:50',
            'dark_color' => 'nullable|string|max:50',
            
            // Logo validation - PNG, JPG, JPEG, SVG max 2MB
            'logo' => 'nullable|image|mimes:png,jpg,jpeg,svg|max:2048|dimensions:min_width=100,min_height=50',
            
            // Favicon validation - ICO, PNG max 512KB, recommended size 16x16 to 64x64
            'favicon' => 'nullable|image|mimes:ico,png,jpg,jpeg|max:512|dimensions:min_width=16,min_height=16',
            
            // Logo footer validation - PNG, JPG, JPEG, SVG max 2MB
            'logo_footer' => 'nullable|image|mimes:png,jpg,jpeg,svg|max:2048|dimensions:min_width=100,min_height=50',

            // Contact Information
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:50',
            'whatsapp' => 'nullable|string|max:50',
            'address' => 'nullable|string|max:500',
            'city' => 'nullable|string|max:100',
            'country' => 'nullable|string|max:100',
            'postal_code' => 'nullable|string|max:20',
            'map_embed_url' => 'nullable|url|max:1000',
            'map_height' => 'nullable|string|max:20',
            'map_enabled' => 'nullable|boolean',

            // Social Media
            'facebook' => 'nullable|url|max:255',
            'twitter' => 'nullable|url|max:255',
            'instagram' => 'nullable|url|max:255',
            'linkedin' => 'nullable|url|max:255',
            'youtube' => 'nullable|url|max:255',
            'tiktok' => 'nullable|url|max:255',
            'github' => 'nullable|url|max:255',

            // SEO Settings
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'meta_keywords' => 'nullable|string|max:500',
            'meta_author' => 'nullable|string|max:255',
            
            // OG Image validation - PNG, JPG, JPEG max 2MB
            'og_image' => 'nullable|image|mimes:png,jpg,jpeg|max:2048|dimensions:min_width=600,min_height=315',
            
            'twitter_card' => 'nullable|in:summary,summary_large_image',

            // Analytics
            'google_analytics_id' => 'nullable|string|max:50',
            'google_tag_manager' => 'nullable|string',
            'facebook_pixel' => 'nullable|string',

            // Other Settings
            'timezone' => 'nullable|string|max:50',
            'date_format' => 'nullable|string|max:50',
            'currency' => 'nullable|string|max:10',

            // Custom Code
            'custom_css' => 'nullable|string',
            'custom_js' => 'nullable|string',
            'header_code' => 'nullable|string',
            'footer_code' => 'nullable|string',
        ], [
            // Custom error messages
            'logo.mimes' => 'Logo must be a PNG, JPG, JPEG, or SVG file.',
            'logo.max' => 'Logo must not exceed 2MB.',
            'logo.dimensions' => 'Logo dimensions must be at least 100x50 pixels.',
            
            'favicon.mimes' => 'Favicon must be an ICO or PNG file.',
            'favicon.max' => 'Favicon must not exceed 512KB.',
            'favicon.dimensions' => 'Favicon dimensions must be at least 16x16 pixels.',
            
            'logo_footer.mimes' => 'Footer logo must be a PNG, JPG, JPEG, or SVG file.',
            'logo_footer.max' => 'Footer logo must not exceed 2MB.',
            'logo_footer.dimensions' => 'Footer logo dimensions must be at least 100x50 pixels.',
            
            'og_image.mimes' => 'OG Image must be a PNG or JPG file.',
            'og_image.max' => 'OG Image must not exceed 2MB.',
            'og_image.dimensions' => 'OG Image dimensions must be at least 600x315 pixels.',
        ]);

        // Handle file uploads
        if ($request->hasFile('logo')) {
            $oldLogo = Setting::get('logo');
            \App\Helpers\FileUploadHelper::delete($oldLogo);
            $validated['logo'] = \App\Helpers\FileUploadHelper::upload($request->file('logo'), 'settings/logo');
        }

        if ($request->hasFile('favicon')) {
            $oldFavicon = Setting::get('favicon');
            \App\Helpers\FileUploadHelper::delete($oldFavicon);
            $validated['favicon'] = \App\Helpers\FileUploadHelper::upload($request->file('favicon'), 'settings/favicon');
        }

        if ($request->hasFile('logo_footer')) {
            $oldLogoFooter = Setting::get('logo_footer');
            \App\Helpers\FileUploadHelper::delete($oldLogoFooter);
            $validated['logo_footer'] = \App\Helpers\FileUploadHelper::upload($request->file('logo_footer'), 'settings/logo');
        }

        if ($request->hasFile('og_image')) {
            $oldOgImage = Setting::get('og_image');
            \App\Helpers\FileUploadHelper::delete($oldOgImage);
            $validated['og_image'] = \App\Helpers\FileUploadHelper::upload($request->file('og_image'), 'settings/og_image');
        }

        // Save each setting as key-value pair
        foreach ($validated as $key => $value) {
            Setting::set($key, $value);
        }

        return redirect()->route('admin.settings.index')
            ->with('success', 'Settings updated successfully!');
    }

    /**
     * Delete a logo/image
     */
    public function deleteImage(Request $request, $type)
    {
        $field = null;
        switch ($type) {
            case 'logo':
                $field = 'logo';
                break;
            case 'favicon':
                $field = 'favicon';
                break;
            case 'logo_footer':
                $field = 'logo_footer';
                break;
            case 'og_image':
                $field = 'og_image';
                break;
            default:
                return response()->json(['success' => false], 400);
        }

        $value = Setting::get($field);
        \App\Helpers\FileUploadHelper::delete($value);
        Setting::set($field, null);

        return response()->json(['success' => true]);
    }
}
