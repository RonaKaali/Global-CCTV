<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\LandingPageSetting;

class ContactSettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Contact Information
        LandingPageSetting::set('contact_address', 'Jakarta, Indonesia');
        LandingPageSetting::set('contact_email', 'info@comprof.com');
        LandingPageSetting::set('contact_phone', '+62 21 1234 5678');
        
        // Social Media Links
        LandingPageSetting::set('social_twitter', '#');
        LandingPageSetting::set('social_facebook', '#');
        LandingPageSetting::set('social_linkedin', '#');
        LandingPageSetting::set('social_github', '#');
        LandingPageSetting::set('social_instagram', '#');
        
        // Contact Page Settings
        LandingPageSetting::set('contact_page_title', 'Hubungi Kami');
        LandingPageSetting::set('contact_page_subtitle', 'Kami siap membantu kebutuhan digital Anda');
        LandingPageSetting::set('contact_page_description', 'Jangan ragu untuk menghubungi kami. Tim kami akan merespons secepat mungkin.');
        
        // Map Settings
        LandingPageSetting::set('map_enabled', true);
        LandingPageSetting::set('map_embed_url', '');
        LandingPageSetting::set('map_height', '450px');
    }
}
