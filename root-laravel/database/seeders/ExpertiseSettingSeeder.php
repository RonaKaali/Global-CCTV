<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\LandingPageSetting;

class ExpertiseSettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Expertise Section Settings
        LandingPageSetting::set('expertise_title', 'Our Expertise');
        LandingPageSetting::set('expertise_subtitle', 'Technology We Master');
        LandingPageSetting::set('expertise_commitment', 'Kami terus mempelajari dan menguasai teknologi terbaru untuk memberikan solusi terbaik');
        LandingPageSetting::set('expertise_enabled', true);

        // Expertise Item 1 - Frontend
        LandingPageSetting::set('expertise_item_1_title', 'Frontend Development');
        LandingPageSetting::set('expertise_item_1_desc', 'Menciptakan antarmuka yang menarik dan responsif dengan React, Vue, dan TailwindCSS');
        LandingPageSetting::set('expertise_item_1_techs', 'React, Vue.js, TailwindCSS, Next.js');
        LandingPageSetting::set('expertise_item_1_icon', 'code');

        // Expertise Item 2 - Backend
        LandingPageSetting::set('expertise_item_2_title', 'Backend Development');
        LandingPageSetting::set('expertise_item_2_desc', 'Membangun server yang handal dan scalable dengan Laravel dan Node.js');
        LandingPageSetting::set('expertise_item_2_techs', 'Laravel, Node.js, Express, Python');
        LandingPageSetting::set('expertise_item_2_icon', 'server');

        // Expertise Item 3 - Database
        LandingPageSetting::set('expertise_item_3_title', 'Database');
        LandingPageSetting::set('expertise_item_3_desc', 'Mengelola data dengan efisien menggunakan MySQL, PostgreSQL, dan MongoDB');
        LandingPageSetting::set('expertise_item_3_techs', 'MySQL, PostgreSQL, MongoDB, Redis');
        LandingPageSetting::set('expertise_item_3_icon', 'database');
    }
}
