<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\LandingPageSetting;

class SiteSettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Site Identity
        LandingPageSetting::set('site_name', 'ComProf');
        LandingPageSetting::set('site_description', 'Partner digital terpercaya Anda untuk transformasi bisnis. Kami menciptakan solusi inovatif yang mendorong pertumbuhan.');
        LandingPageSetting::set('site_tagline', 'Transformasi Digital Anda');
        
        // Logo Settings (paths will be updated when admin uploads)
        LandingPageSetting::set('logo', '');
        LandingPageSetting::set('logo_footer', '');
        LandingPageSetting::set('logo_favicon', '');
        
        // Brand Colors
        LandingPageSetting::set('brand_primary_color', '#6366f1');
        LandingPageSetting::set('brand_accent_color', '#8b5cf6');
        LandingPageSetting::set('brand_dark_color', '#0f172a');
        
        // Footer Settings
        LandingPageSetting::set('footer_description', 'Partner digital terpercaya Anda untuk transformasi bisnis. Kami menciptakan solusi inovatif yang mendorong pertumbuhan.');
        LandingPageSetting::set('footer_copyright_text', '© 2024 ComProf. Seluruh Hak Dilindungi.');
        
        // SEO Settings
        LandingPageSetting::set('seo_meta_description', 'ComProf - Partner terpercaya untuk transformasi digital bisnis Anda. Layanan: Web Development, Mobile App, UI/UX Design, IT Consulting.');
        LandingPageSetting::set('seo_keywords', 'web development, mobile app, ui ux design, it consulting, laravel, react, digital transformation');
        LandingPageSetting::set('seo_author', 'ComProf');
        
        // Analytics (empty by default, admin can add)
        LandingPageSetting::set('google_analytics_id', '');
        LandingPageSetting::set('facebook_pixel_id', '');
    }
}
