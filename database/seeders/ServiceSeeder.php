<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Service;
use Illuminate\Support\Str;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            [
                'title' => 'Web Development',
                'short_description' => 'Pengembangan website modern, responsive, dan optimal untuk bisnis Anda.',
                'description' => 'Kami menyediakan layanan pengembangan website dengan teknologi terkini seperti Laravel, React, dan Vue.js. Website yang kami bangun dirancang untuk performa tinggi, SEO friendly, dan mudah dikelola. Tim kami yang berpengalaman akan memastikan website Anda tidak hanya terlihat menarik, tetapi juga fungsional dan dapat meningkatkan kredibilitas bisnis Anda di dunia digital.',
            ],
            [
                'title' => 'Mobile App Development',
                'short_description' => 'Aplikasi mobile cross-platform dengan performa tinggi dan UX yang baik.',
                'description' => 'Pengembangan aplikasi mobile untuk iOS dan Android menggunakan Flutter dan React Native. Kami memastikan aplikasi Anda berjalan lancar di berbagai perangkat dengan fitur-fitur canggih seperti push notification, offline mode, dan integrasi dengan API pihak ketiga. Solusi mobile yang kami tawarkan dirancang untuk memberikan pengalaman terbaik bagi pengguna Anda.',
            ],
            [
                'title' => 'UI/UX Design',
                'short_description' => 'Desain UI/UX yang menarik dan intuitif untuk pengalaman pengguna terbaik.',
                'description' => 'Tim desain kami akan menciptakan interface yang menarik dan user-friendly untuk produk digital Anda, dengan fokus pada pengalaman pengguna yang optimal. Kami menggunakan pendekatan user-centered design dengan melakukan riset pengguna, wireframing, prototyping, dan usability testing untuk memastikan desain yang dihasilkan tidak hanya estetis tetapi juga fungsional.',
            ],
            [
                'title' => 'IT Consulting',
                'short_description' => 'Konsultasi IT profesional untuk transformasi digital bisnis Anda.',
                'description' => 'Kami memberikan konsultasi strategis untuk membantu bisnis Anda memanfaatkan teknologi secara optimal, dari perencanaan hingga implementasi. Layanan kami mencakup audit IT, perencanaan infrastruktur, rekomendasi teknologi, hingga pendampingan dalam transformasi digital. Dengan pengalaman bertahun-tahun, kami siap menjadi partner terpercaya dalam pengembangan bisnis Anda.',
            ],
            [
                'title' => 'Cloud Solutions',
                'short_description' => 'Solusi cloud computing yang scalable dan aman untuk infrastruktur bisnis Anda.',
                'description' => 'Kami menyediakan layanan migrasi, deployment, dan manajemen infrastruktur cloud di berbagai platform seperti AWS, Google Cloud, dan Azure. Solusi cloud yang kami tawarkan dirancang untuk skalabilitas, keamanan, dan efisiensi biaya. Tim kami akan membantu Anda memilih dan mengimplementasikan strategi cloud yang paling sesuai dengan kebutuhan bisnis Anda.',
            ],
            [
                'title' => 'API Development',
                'short_description' => 'Pengembangan API yang robust dan terdokumentasi dengan baik untuk integrasi sistem.',
                'description' => 'Kami mengembangkan RESTful API dan GraphQL yang aman, scalable, dan terdokumentasi dengan baik untuk kebutuhan integrasi sistem Anda. API yang kami bangun mengikuti best practices industri dengan fitur authentication, rate limiting, versioning, dan comprehensive documentation untuk memudahkan developer dalam melakukan integrasi.',
            ],
        ];

        foreach ($services as $index => $service) {
            Service::updateOrCreate(
                ['slug' => Str::slug($service['title'])],
                [
                    'title' => $service['title'],
                    'short_description' => $service['short_description'],
                    'description' => $service['description'],
                    'order' => $index + 1,
                    'is_active' => true,
                ]
            );
        }
    }
}
