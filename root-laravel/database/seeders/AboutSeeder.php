<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\LandingPageSetting;

class AboutSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // ============================================
        // ABOUT PAGE HERO SECTION
        // ============================================
        LandingPageSetting::set('about_page_title', 'Kami Menciptakan');
        LandingPageSetting::set('about_page_title_highlight', 'Pengalaman Digital');
        LandingPageSetting::set('about_page_description', 'Partner terpercaya untuk transformasi digital bisnis Anda');
        
        // ============================================
        // ABOUT SECTION - MAIN HEADING & SUBHEADING
        // ============================================
        LandingPageSetting::set('about_heading', 'Solusi teknologi inovatif untuk pertumbuhan bisnis Anda');
        LandingPageSetting::set('about_subheading', 'Kami memberikan solusi teknologi terbaik untuk bisnis Anda.');
        
        // ============================================
        // ABOUT SECTION - MAIN CONTENT
        // ============================================
        LandingPageSetting::set('about_title', 'Kami Menciptakan');
        LandingPageSetting::set('about_subtitle', 'Pengalaman Digital');
        LandingPageSetting::set('about_description', 'Kami memberikan solusi teknologi terbaik untuk mengembangkan bisnis Anda.');
        
        // ============================================
        // ABOUT SECTION - FEATURES (4 items)
        // ============================================
        LandingPageSetting::set('about_feature_1_title', 'Tim Ahli');
        LandingPageSetting::set('about_feature_1_desc', 'Profesional berpengalaman di bidangnya');
        
        LandingPageSetting::set('about_feature_2_title', 'Teknologi Terkini');
        LandingPageSetting::set('about_feature_2_desc', 'Menggunakan stack teknologi modern');
        
        LandingPageSetting::set('about_feature_3_title', 'Dukungan 24/7');
        LandingPageSetting::set('about_feature_3_desc', 'Support kapan saja Anda butuhkan');
        
        LandingPageSetting::set('about_feature_4_title', 'Pengembangan Agile');
        LandingPageSetting::set('about_feature_4_desc', 'Proses development yang cepat dan efisien');
        
        // ============================================
        // ABOUT SECTION - IMAGES
        // Note: Images should be uploaded via Admin Panel
        // Images are stored in: public/uploads/landing-page/about/
        // ============================================
        // LandingPageSetting::set('about_image_1', 'landing-page/about/image1.jpg');
        // LandingPageSetting::set('about_image_2', 'landing-page/about/image2.jpg');
        // LandingPageSetting::set('about_image_3', 'landing-page/about/image3.jpg');
        
        // ============================================
        // ABOUT SECTION - STATS BADGE (Bottom Right)
        // ============================================
        LandingPageSetting::set('about_stats_value', '5+');
        LandingPageSetting::set('about_stats_label', 'Years of<br/>Excellence');
        
        // ============================================
        // ABOUT SECTION - FLOATING BADGE
        // ============================================
        LandingPageSetting::set('about_badge_text', '100% Client Satisfaction');
        
        // ============================================
        // ABOUT PAGE - STATS GRID (3 items)
        // ============================================
        LandingPageSetting::set('about_stats_projects', '50+');
        LandingPageSetting::set('about_stats_clients', '30+');
        LandingPageSetting::set('about_stats_experience', '5+');
        
        // ============================================
        // ABOUT SECTION - COMMITMENT
        // ============================================
        LandingPageSetting::set('about_commitment', 'Kami berkomitmen untuk memberikan yang terbaik bagi setiap klien');
        
        // ============================================
        // ABOUT PAGE - ADDITIONAL CONTENT
        // ============================================
        LandingPageSetting::set('about_page_content', 'Kami adalah tim profesional yang berdedikasi untuk memberikan solusi teknologi terbaik bagi bisnis Anda. Dengan pengalaman bertahun-tahun dan komitmen terhadap kualitas, kami siap membantu transformasi digital Anda.');
    }
}
