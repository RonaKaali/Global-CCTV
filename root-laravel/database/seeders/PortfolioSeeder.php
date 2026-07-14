<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Portfolio;
use Illuminate\Support\Str;

class PortfolioSeeder extends Seeder
{
    public function run(): void
    {
        $portfolios = [
            [
                'title' => 'E-Commerce Platform',
                'client' => 'PT. Retail Indonesia',
                'short_description' => 'Platform e-commerce lengkap dengan fitur manajemen inventori dan pembayaran.',
                'description' => 'Kami mengembangkan platform e-commerce yang komprehensif dengan fitur manajemen produk, inventori, order, dan integrasi payment gateway. Platform ini mendukung multi-vendor dengan dashboard admin yang lengkap untuk monitoring penjualan, manajemen stok, dan analitik bisnis. Sistem ini dirancang untuk menangani ribuan transaksi per hari dengan performa optimal.',
                'image' => 'portfolio/ecommerce.jpg',
                'technologies_used' => 'Laravel, React, MySQL, Redis',
                'project_url' => 'https://example-ecommerce.com',
                'order' => 1,
            ],
            [
                'title' => 'Company Profile System',
                'client' => 'PT. Mitra Solusindo',
                'short_description' => 'Website company profile dengan CMS custom dan desain modern.',
                'description' => 'Pengembangan website company profile dengan CMS custom yang memungkinkan klien mengelola konten secara mandiri. Website ini dilengkapi dengan desain responsive, optimasi SEO, dan integrasi dengan media sosial. Fitur utama meliputi manajemen konten dinamis, galeri portfolio, form kontak, dan multi-language support.',
                'image' => 'portfolio/company-profile.jpg',
                'technologies_used' => 'Laravel, Bootstrap, MySQL',
                'project_url' => 'https://example-company.com',
                'order' => 2,
            ],
            [
                'title' => 'Mobile Banking App',
                'client' => 'Bank Digital Nusantara',
                'short_description' => 'Aplikasi mobile banking dengan fitur lengkap dan keamanan tinggi.',
                'description' => 'Pengembangan aplikasi mobile banking cross-platform dengan fitur transfer, pembayaran bill, top-up e-wallet, dan investasi. Aplikasi ini dilengkapi dengan biometric authentication, enkripsi end-to-end, dan real-time notification. Kami memastikan aplikasi memenuhi standar keamanan industri perbankan dan regulasi OJK.',
                'image' => 'portfolio/mobile-banking.jpg',
                'technologies_used' => 'Flutter, Node.js, PostgreSQL, Redis',
                'project_url' => null,
                'order' => 3,
            ],
            [
                'title' => 'HR Management System',
                'client' => 'PT. Sumber Daya Prima',
                'short_description' => 'Sistem manajemen SDM terintegrasi untuk enterprise.',
                'description' => 'Sistem HR management yang mencakup modul recruitment, employee database, attendance tracking, payroll, performance review, dan training management. Sistem ini terintegrasi dengan mesin fingerprint dan mendukung workflow approval bertingkat. Dashboard analitik menyediakan insights real-time untuk pengambilan keputusan strategis.',
                'image' => 'portfolio/hr-system.jpg',
                'technologies_used' => 'Vue.js, Laravel, MySQL, Chart.js',
                'project_url' => null,
                'order' => 4,
            ],
            [
                'title' => 'Food Delivery Platform',
                'client' => 'PT. Kuliner Digital',
                'short_description' => 'Platform delivery makanan dengan fitur real-time tracking.',
                'description' => 'Platform delivery makanan yang terdiri dari customer app, restaurant partner app, dan driver app. Fitur utama meliputi real-time order tracking, multiple payment methods, promo system, rating & review, dan customer support chat. Sistem ini dirancang untuk skalabilitas tinggi dengan arsitektur microservices.',
                'image' => 'portfolio/food-delivery.jpg',
                'technologies_used' => 'React Native, Node.js, MongoDB, Socket.io',
                'project_url' => 'https://example-fooddelivery.com',
                'order' => 5,
            ],
            [
                'title' => 'Learning Management System',
                'client' => 'Institut Teknologi Pendidikan',
                'short_description' => 'Platform e-learning dengan fitur interactive learning.',
                'description' => 'Pengembangan LMS dengan fitur video streaming, quiz system, assignment submission, discussion forum, dan certificate generation. Platform ini mendukung berbagai tipe konten pembelajaran termasuk video, PDF, dan interactive content. Fitur progress tracking dan analytics membantu instructor memantau perkembangan siswa secara efektif.',
                'image' => 'portfolio/lms.jpg',
                'technologies_used' => 'React, Django, PostgreSQL, AWS S3',
                'project_url' => 'https://example-lms.com',
                'order' => 6,
            ],
        ];

        foreach ($portfolios as $index => $portfolio) {
            Portfolio::updateOrCreate(
                ['slug' => Str::slug($portfolio['title'])],
                [
                    'title' => $portfolio['title'],
                    'client' => $portfolio['client'],
                    'short_description' => $portfolio['short_description'],
                    'description' => $portfolio['description'],
                    'image' => $portfolio['image'],
                    'technologies_used' => $portfolio['technologies_used'],
                    'project_url' => $portfolio['project_url'],
                    'order' => $portfolio['order'],
                    'is_active' => true,
                ]
            );
        }
    }
}
