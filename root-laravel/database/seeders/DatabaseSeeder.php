<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Slider;
use App\Models\Technology;
use App\Models\Category;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create admin user
        User::updateOrCreate(
            ['email' => 'admin@comprof.com'],
            [
                'name' => 'Administrator',
                'full_name' => 'Administrator',
                'phone' => null,
                'birth_date' => null,
                'gender' => null,
                'bio' => null,
                'password' => Hash::make('admin123'),
                'is_admin' => true,
            ]
        );

        // Create sliders
        Slider::updateOrCreate(
            ['order' => 1],
            [
                'title' => 'Solusi Digital untuk Bisnis Anda',
                'subtitle' => 'Kami membantu transformasi bisnis Anda dengan teknologi terkini',
                'image' => 'sliders/hero1.jpg',
                'link_text' => 'Mulai Sekarang',
                'link_url' => '/contact',
                'is_active' => true,
            ]
        );

        // Create technologies
        $technologies = ['Laravel', 'React', 'Vue.js', 'TailwindCSS', 'Node.js', 'Flutter', 'MySQL', 'PostgreSQL', 'Docker', 'AWS', 'Git', 'Figma'];

        foreach ($technologies as $index => $tech) {
            Technology::updateOrCreate(
                ['name' => $tech],
                [
                    'order' => $index + 1,
                    'is_active' => true,
                ]
            );
        }

        // Create categories
        $categories = ['Technology', 'Business', 'Tutorial', 'News'];

        foreach ($categories as $index => $cat) {
            Category::updateOrCreate(
                ['slug' => Str::slug($cat)],
                [
                    'name' => $cat,
                    'order' => $index + 1,
                    'is_active' => true,
                ]
            );
        }

        // Call all seeders
        $this->call([
            SiteSettingSeeder::class,
            ContactSettingSeeder::class,
            LandingPageSettingsSeeder::class,
            AboutSeeder::class,
            ValuesSettingSeeder::class,
            ExpertiseSettingSeeder::class,
            ServiceSeeder::class,
            PortfolioSeeder::class,
            BlogSeeder::class,
        ]);
    }
}
