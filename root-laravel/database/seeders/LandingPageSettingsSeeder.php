<?php

namespace Database\Seeders;

use App\Models\LandingPageSetting;
use Illuminate\Database\Seeder;

class LandingPageSettingsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Hero Section Settings
        LandingPageSetting::set('hero_slider_enabled', true);
        LandingPageSetting::set('hero_title', 'Transformasi Digital Anda');
        LandingPageSetting::set('hero_subtitle', 'Kami menciptakan solusi digital inovatif untuk bisnis Anda');
        LandingPageSetting::set('hero_cta_text', 'Mulai Proyek');
        LandingPageSetting::set('hero_cta_url', '/contact');
        
        // Home Page CTA Settings
        LandingPageSetting::set('home_cta_badge', 'Mari Bekerja Sama');
        LandingPageSetting::set('home_cta_title', 'Mari Wujudkan Sesuatu yang Luar Biasa');
        LandingPageSetting::set('home_cta_description', 'Ubah ide Anda menjadi solusi digital yang powerful. Tim ahli kami siap mewujudkan visi Anda dengan teknologi terkini.');
        LandingPageSetting::set('home_cta_button_text', 'Mulai Sekarang');
        LandingPageSetting::set('home_cta_phone', '+62 21 1234 5678');
        LandingPageSetting::set('home_cta_stat_1_value', '100%');
        LandingPageSetting::set('home_cta_stat_1_label', 'Kepuasan Klien');
        LandingPageSetting::set('home_cta_stat_2_value', '24/7');
        LandingPageSetting::set('home_cta_stat_2_label', 'Dukungan Tersedia');
        LandingPageSetting::set('home_cta_stat_3_value', '50+');
        LandingPageSetting::set('home_cta_stat_3_label', 'Proyek Selesai');
        
        // Services Page Settings
        LandingPageSetting::set('services_page_title', 'Layanan Kami');
        LandingPageSetting::set('services_page_subtitle', 'Solusi lengkap untuk kebutuhan digital Anda');
        LandingPageSetting::set('services_process_description', 'Metodologi kerja yang terstruktur untuk hasil terbaik');
        LandingPageSetting::set('services_need_help', 'Butuh solusi khusus untuk bisnis Anda?');
        LandingPageSetting::set('services_cta_description', 'Hubungi kami hari ini dan diskusikan ide-ide brilian Anda bersama tim ahli kami.');
        
        // Technologies Page Settings
        LandingPageSetting::set('technologies_page_title', 'Tech Stack');
        LandingPageSetting::set('technologies_page_subtitle', 'Teknologi modern untuk solusi terbaik');
        LandingPageSetting::set('technologies_commitment', 'Kami terus mempelajari dan menguasai teknologi terbaru untuk memberikan solusi terbaik');
        LandingPageSetting::set('technologies_work_method', 'Metodologi kerja yang terstruktur untuk hasil terbaik');
        LandingPageSetting::set('technologies_cta_description', 'Konsultasikan kebutuhan teknologi Anda dengan tim ahli kami.');
        
        // Portfolio Page Settings
        LandingPageSetting::set('portfolio_page_title', 'Karya Unggulan');
        LandingPageSetting::set('portfolio_page_subtitle', 'Proyek-proyek terbaik yang telah kami selesaikan');
        LandingPageSetting::set('portfolio_team_description', 'Tim profesional yang siap membantu mewujudkan visi digital Anda');
        LandingPageSetting::set('portfolio_cta_description', 'Wujudkan ide proyek digital Anda bersama tim ahli kami.');
        
        // Blog Page Settings
        LandingPageSetting::set('blog_page_title', 'Blog & Artikel');
        LandingPageSetting::set('blog_page_subtitle', 'Wawasan dan tips terbaru dari industri teknologi');
        LandingPageSetting::set('blog_newsletter_description', 'Dapatkan update terbaru tentang teknologi dan tips bisnis langsung di inbox Anda.');
        
        // Process Steps
        $processSteps = [
            1 => ['title' => 'Discovery', 'desc' => 'Memahami kebutuhan dan tujuan bisnis Anda'],
            2 => ['title' => 'Planning', 'desc' => 'Merencanakan strategi dan solusi terbaik'],
            3 => ['title' => 'Development', 'desc' => 'Mengembangkan solusi dengan teknologi terbaik'],
            4 => ['title' => 'Delivery', 'desc' => 'Mengirimkan hasil dan memberikan dukungan'],
        ];
        
        foreach ($processSteps as $index => $step) {
            LandingPageSetting::set("process_step_{$index}_title", $step['title']);
            LandingPageSetting::set("process_step_{$index}_desc", $step['desc']);
        }
    }
}
