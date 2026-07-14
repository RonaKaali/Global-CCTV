<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LandingPageSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LandingPageSettingController extends Controller
{
    /**
     * Display the landing page settings
     */
    public function index()
    {
        $settings = LandingPageSetting::getSettings();
        return view('admin.landing-page-settings.index', compact('settings'));
    }

    /**
     * Update the landing page settings
     */
    public function update(Request $request)
    {
        $validated = $request->validate([
            // Hero Section
            'hero_title' => 'nullable|string|max:255',
            'hero_subtitle' => 'nullable|string|max:255',
            'hero_description' => 'nullable|string|max:500',
            'hero_cta_text' => 'nullable|string|max:100',
            'hero_cta_link' => 'nullable|string|max:255',
            'hero_slider_enabled' => 'nullable|boolean',
            'hero_background' => 'nullable|image|mimes:png,jpg,jpeg|max:2048',

            // About Section
            'about_title' => 'nullable|string|max:255',
            'about_subtitle' => 'nullable|string|max:255',
            'about_description' => 'nullable|string',
            'about_feature_1_title' => 'nullable|string|max:100',
            'about_feature_1_desc' => 'nullable|string|max:255',
            'about_feature_2_title' => 'nullable|string|max:100',
            'about_feature_2_desc' => 'nullable|string|max:255',
            'about_feature_3_title' => 'nullable|string|max:100',
            'about_feature_3_desc' => 'nullable|string|max:255',
            'about_feature_4_title' => 'nullable|string|max:100',
            'about_feature_4_desc' => 'nullable|string|max:255',
            'about_image_1' => 'nullable|image|mimes:png,jpg,jpeg,webp|max:2048',
            'about_image_2' => 'nullable|image|mimes:png,jpg,jpeg,webp|max:2048',
            'about_image_3' => 'nullable|image|mimes:png,jpg,jpeg,webp|max:2048',
            'about_stats_value' => 'nullable|string|max:50',
            'about_stats_label' => 'nullable|string|max:100',
            'about_badge_text' => 'nullable|string|max:100',
            'about_stats_projects' => 'nullable|string|max:50',
            'about_stats_projects_label' => 'nullable|string|max:100',
            'about_stats_clients' => 'nullable|string|max:50',
            'about_stats_clients_label' => 'nullable|string|max:100',
            'about_stats_experience' => 'nullable|string|max:50',
            'about_stats_experience_label' => 'nullable|string|max:100',

            // CTA Section
            'cta_title' => 'nullable|string|max:255',
            'cta_subtitle' => 'nullable|string|max:500',
            'cta_button_text' => 'nullable|string|max:100',
            'cta_button_link' => 'nullable|string|max:255',

            // Services Section
            'services_title' => 'nullable|string|max:255',
            'services_subtitle' => 'nullable|string|max:255',
            'services_cta_title' => 'nullable|string|max:255',
            'services_cta_description' => 'nullable|string',

            // Technologies Section
            'technologies_title' => 'nullable|string|max:255',
            'technologies_subtitle' => 'nullable|string|max:255',
            'technologies_commitment' => 'nullable|string|max:500',
            'technologies_cta_description' => 'nullable|string',

            // Portfolio Section
            'portfolio_title' => 'nullable|string|max:255',
            'portfolio_subtitle' => 'nullable|string|max:255',
            'portfolio_cta_title' => 'nullable|string|max:255',
            'portfolio_cta_description' => 'nullable|string',
            'portfolio_team_description' => 'nullable|string',

            // Blog Section
            'blog_title' => 'nullable|string|max:255',
            'blog_subtitle' => 'nullable|string|max:255',
            'blog_cta_title' => 'nullable|string|max:255',
            'blog_cta_description' => 'nullable|string',

            // Home CTA Section
            'home_cta_badge' => 'nullable|string|max:100',
            'home_cta_title' => 'nullable|string|max:255',
            'home_cta_description' => 'nullable|string',
            'home_cta_button_text' => 'nullable|string|max:100',
            'home_cta_phone' => 'nullable|string|max:50',
            'home_cta_stat_1_value' => 'nullable|string|max:50',
            'home_cta_stat_1_label' => 'nullable|string|max:100',
            'home_cta_stat_2_value' => 'nullable|string|max:50',
            'home_cta_stat_2_label' => 'nullable|string|max:100',
            'home_cta_stat_3_value' => 'nullable|string|max:50',
            'home_cta_stat_3_label' => 'nullable|string|max:100',

            // About Page
            'about_page_title' => 'nullable|string|max:255',
            'about_page_description' => 'nullable|string',
            'about_page_content' => 'nullable|string',

            // Contact Page
            'contact_page_title' => 'nullable|string|max:255',
            'contact_page_subtitle' => 'nullable|string|max:255',
            'contact_email' => 'nullable|email|max:255',
            'contact_phone' => 'nullable|string|max:50',
            'contact_address' => 'nullable|string',

            // Values / Why Choose Us Section
            'values_title' => 'nullable|string|max:255',
            'values_subtitle' => 'nullable|string|max:255',
            'values_commitment' => 'nullable|string',
            'values_item_1_title' => 'nullable|string|max:100',
            'values_item_1_desc' => 'nullable|string',
            'values_item_2_title' => 'nullable|string|max:100',
            'values_item_2_desc' => 'nullable|string',
            'values_item_3_title' => 'nullable|string|max:100',
            'values_item_3_desc' => 'nullable|string',
            'values_item_4_title' => 'nullable|string|max:100',
            'values_item_4_desc' => 'nullable|string',
            'values_item_5_title' => 'nullable|string|max:100',
            'values_item_5_desc' => 'nullable|string',
            'values_item_6_title' => 'nullable|string|max:100',
            'values_item_6_desc' => 'nullable|string',

            // Expertise / Technology Section
            'expertise_title' => 'nullable|string|max:255',
            'expertise_subtitle' => 'nullable|string|max:255',
            'expertise_commitment' => 'nullable|string',
            'expertise_item_1_title' => 'nullable|string|max:100',
            'expertise_item_1_desc' => 'nullable|string',
            'expertise_item_1_techs' => 'nullable|string|max:500',
            'expertise_item_2_title' => 'nullable|string|max:100',
            'expertise_item_2_desc' => 'nullable|string',
            'expertise_item_2_techs' => 'nullable|string|max:500',
            'expertise_item_3_title' => 'nullable|string|max:100',
            'expertise_item_3_desc' => 'nullable|string',
            'expertise_item_3_techs' => 'nullable|string|max:500',
        ]);

        try {
            // Handle file uploads
            if ($request->hasFile('hero_background')) {
                $oldBg = LandingPageSetting::get('hero_background');
                \App\Helpers\FileUploadHelper::delete($oldBg);
                $validated['hero_background'] = \App\Helpers\FileUploadHelper::upload($request->file('hero_background'), 'landing-page/hero');
            }

            // Handle about images
            foreach (['about_image_1', 'about_image_2', 'about_image_3'] as $imageField) {
                if ($request->hasFile($imageField)) {
                    $oldImage = LandingPageSetting::get($imageField);
                    \App\Helpers\FileUploadHelper::delete($oldImage);
                    $validated[$imageField] = \App\Helpers\FileUploadHelper::upload($request->file($imageField), 'landing-page/about');
                }
            }

            // Save each setting as key-value pair
            foreach ($validated as $key => $value) {
                LandingPageSetting::set($key, $value);
            }

            return redirect()->route('admin.landing-page-settings.index')
                ->with('success', 'Landing page settings updated successfully!');
        } catch (\Exception $e) {
            return redirect()->route('admin.landing-page-settings.index')
                ->with('error', 'Failed to save settings: ' . $e->getMessage());
        }
    }

    /**
     * Delete an image
     */
    public function deleteImage(Request $request, $type)
    {
        $field = null;
        if ($type === 'hero_background') {
            $field = 'hero_background';
        } elseif (in_array($type, ['about_image_1', 'about_image_2', 'about_image_3'])) {
            $field = $type;
        } else {
            return response()->json(['success' => false], 400);
        }

        $value = LandingPageSetting::get($field);
        \App\Helpers\FileUploadHelper::delete($value);
        LandingPageSetting::set($field, null);

        return response()->json(['success' => true]);
    }
}
