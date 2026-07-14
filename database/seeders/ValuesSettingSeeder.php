<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\LandingPageSetting;

class ValuesSettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Values Section Settings
        LandingPageSetting::set('values_title', 'Our Values');
        LandingPageSetting::set('values_subtitle', 'Why Choose Us');
        LandingPageSetting::set('values_commitment', 'Kami berkomitmen untuk memberikan yang terbaik bagi setiap klien');

        // Value Items
        $values = [
            1 => [
                'title' => 'Innovation',
                'desc' => 'Selalu menggunakan teknologi terbaru dan terbaik untuk solusi yang efektif.',
            ],
            2 => [
                'title' => 'Quality',
                'desc' => 'Menjaga standar kualitas tertinggi dalam setiap proyek yang kami kerjakan.',
            ],
            3 => [
                'title' => 'Collaboration',
                'desc' => 'Bekerja sama dengan klien sebagai partner untuk mencapai tujuan bersama.',
            ],
            4 => [
                'title' => 'Efficiency',
                'desc' => 'Mengirimkan proyek tepat waktu dengan efisiensi maksimal.',
            ],
            5 => [
                'title' => 'Support',
                'desc' => 'Dukungan berkelanjutan bahkan setelah proyek selesai.',
            ],
            6 => [
                'title' => 'Expertise',
                'desc' => 'Tim berpengalaman dengan keahlian di berbagai bidang teknologi.',
            ],
        ];

        foreach ($values as $index => $value) {
            LandingPageSetting::set("values_item_{$index}_title", $value['title']);
            LandingPageSetting::set("values_item_{$index}_desc", $value['desc']);
        }

        // Values section enabled flag
        LandingPageSetting::set('values_enabled', true);
    }
}
