<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Blog;
use App\Models\Category;
use Illuminate\Support\Str;

class BlogSeeder extends Seeder
{
    public function run(): void
    {
        $categories = Category::all()->keyBy('slug');

        $blogs = [
            [
                'title' => '10 Tren Web Development yang Perlu Diketahui di 2026',
                'category_slug' => 'technology',
                'short_description' => 'Simak tren terbaru dalam dunia web development yang akan mendominasi tahun 2026.',
                'content' => '
                    <p>Industri web development terus berkembang dengan cepat. Berikut adalah 10 tren yang perlu Anda ketahui:</p>
                    <h3>1. AI-Powered Development</h3>
                    <p>Kecerdasan buatan semakin terintegrasi dalam proses development, dari code generation hingga testing otomatis.</p>
                    <h3>2. Progressive Web Apps (PWA)</h3>
                    <p>PWA terus gaining traction dengan kemampuan offline-first dan pengalaman mirip aplikasi native.</p>
                    <h3>3. Serverless Architecture</h3>
                    <p>Arsitektur serverless memungkinkan developer fokus pada kode tanpa memikirkan infrastruktur.</p>
                    <h3>4. Jamstack</h3>
                    <p>Pendekatan Jamstack dengan pre-rendering dan CDN menjadi pilihan untuk performa optimal.</p>
                    <h3>5. Web Components</h3>
                    <p>Komponen web yang reusable dan framework-agnostic semakin banyak diadopsi.</p>
                    <p>Dengan memahami tren ini, Anda dapat tetap kompetitif dalam industri yang terus berkembang.</p>
                ',
                'image' => 'blogs/web-development-trends-2026.jpg',
                'is_published' => true,
                'order' => 1,
            ],
            [
                'title' => 'Cara Memilih Tech Stack yang Tepat untuk Startup',
                'category_slug' => 'business',
                'short_description' => 'Panduan lengkap memilih teknologi yang sesuai untuk startup Anda.',
                'content' => '
                    <p>Memilih tech stack yang tepat adalah keputusan kritis untuk startup. Berikut faktor-faktor yang perlu dipertimbangkan:</p>
                    <h3>1. Skalabilitas</h3>
                    <p>Pastikan teknologi yang dipilih dapat menangani pertumbuhan user dan data.</p>
                    <h3>2. Talent Availability</h3>
                    <p>Pilih teknologi dengan pool developer yang cukup untuk memudahkan rekrutmen.</p>
                    <h3>3. Community Support</h3>
                    <p>Community yang aktif berarti lebih banyak resource, library, dan bantuan yang tersedia.</p>
                    <h3>4. Time to Market</h3>
                    <p>Framework dengan developer experience baik dapat mempercepat development.</p>
                    <h3>5. Budget</h3>
                    <p>Pertimbangkan biaya licensing, hosting, dan maintenance jangka panjang.</p>
                    <p>Kesalahan dalam memilih tech stack bisa berakibat fatal, jadi lakukan riset mendalam sebelum memutuskan.</p>
                ',
                'image' => 'blogs/tech-stack-startup.jpg',
                'is_published' => true,
                'order' => 2,
            ],
            [
                'title' => 'Tutorial: Membuat REST API dengan Laravel 11',
                'category_slug' => 'tutorial',
                'short_description' => 'Step-by-step membuat REST API yang secure dan scalable dengan Laravel 11.',
                'content' => '
                    <p>Laravel 11 membawa banyak improvement untuk API development. Berikut tutorial lengkapnya:</p>
                    <h3>1. Instalasi Laravel</h3>
                    <p>Mulai dengan instalasi Laravel menggunakan Composer: <code>composer create-project laravel/laravel api-project</code></p>
                    <h3>2. Setup Database</h3>
                    <p>Konfigurasi koneksi database di file .env sesuai dengan database Anda.</p>
                    <h3>3. Membuat Model dan Migration</h3>
                    <p>Gunakan artisan command: <code>php artisan make:model Product -m</code></p>
                    <h3>4. Membuat API Resource</h3>
                    <p>API Resource membantu formatting response: <code>php artisan make:resource ProductResource</code></p>
                    <h3>5. Authentication dengan Sanctum</h3>
                    <p>Install Sanctum untuk API authentication yang simple dan secure.</p>
                    <h3>6. Testing API</h3>
                    <p>Gunakan Postman atau Insomnia untuk menguji endpoint API Anda.</p>
                    <p>Dengan mengikuti tutorial ini, Anda akan memiliki REST API yang production-ready.</p>
                ',
                'image' => 'blogs/laravel-rest-api-tutorial.jpg',
                'is_published' => true,
                'order' => 3,
            ],
            [
                'title' => 'Keamanan Aplikasi Web: Best Practices 2026',
                'category_slug' => 'technology',
                'short_description' => 'Panduan lengkap mengamankan aplikasi web dari ancaman cyber terkini.',
                'content' => '
                    <p>Keamanan aplikasi web semakin penting di era digital. Berikut best practices yang harus diterapkan:</p>
                    <h3>1. Input Validation</h3>
                    <p>Validasi semua input user untuk mencegah SQL injection dan XSS attacks.</p>
                    <h3>2. Authentication & Authorization</h3>
                    <p>Implementasi multi-factor authentication dan role-based access control.</p>
                    <h3>3. HTTPS Everywhere</h3>
                    <p>Gunakan SSL/TLS untuk semua komunikasi, termasuk internal services.</p>
                    <h3>4. Security Headers</h3>
                    <p>Implementasi CSP, HSTS, dan security headers lainnya.</p>
                    <h3>5. Regular Updates</h3>
                    <p>Keep semua dependencies dan framework tetap up-to-date dengan security patches.</p>
                    <h3>6. Security Testing</h3>
                    <p>Lakukan penetration testing dan vulnerability scanning secara berkala.</p>
                    <p>Keamanan bukan fitur, tapi proses berkelanjutan yang harus menjadi prioritas.</p>
                ',
                'image' => 'blogs/web-security-best-practices.jpg',
                'is_published' => true,
                'order' => 4,
            ],
            [
                'title' => 'Optimasi Performa Database MySQL untuk Aplikasi Besar',
                'category_slug' => 'tutorial',
                'short_description' => 'Teknik optimasi database MySQL untuk menangani traffic tinggi.',
                'content' => '
                    <p>Database performance adalah kunci aplikasi yang responsif. Berikut teknik optimasi MySQL:</p>
                    <h3>1. Indexing Strategy</h3>
                    <p>Buat index pada kolom yang sering di-query, tapi hindari over-indexing.</p>
                    <h3>2. Query Optimization</h3>
                    <p>Gunakan EXPLAIN untuk menganalisis query dan hindari N+1 queries.</p>
                    <h3>3. Connection Pooling</h3>
                    <p>Implementasi connection pooling untuk efisiensi koneksi database.</p>
                    <h3>4. Caching Layer</h3>
                    <p>Gunakan Redis atau Memcached untuk mengurangi beban database.</p>
                    <h3>5. Database Sharding</h3>
                    <p>Untuk skala sangat besar, pertimbangkan horizontal partitioning.</p>
                    <h3>6. Monitoring</h3>
                    <p>Setup monitoring untuk slow queries, connections, dan resource usage.</p>
                    <p>Optimasi database adalah investasi yang akan memberikan ROI signifikan untuk aplikasi Anda.</p>
                ',
                'image' => 'blogs/mysql-performance-optimization.jpg',
                'is_published' => true,
                'order' => 5,
            ],
            [
                'title' => 'Transformasi Digital: Mengapa Bisnis Harus Beradaptasi',
                'category_slug' => 'business',
                'short_description' => 'Pentingnya transformasi digital untuk keberlangsungan bisnis di era modern.',
                'content' => '
                    <p>Transformasi digital bukan lagi pilihan, tapi keharusan untuk bisnis yang ingin bertahan.</p>
                    <h3>Mengapa Transformasi Digital Penting?</h3>
                    <p>Konsumen semakin digital-savvy dan mengharapkan pengalaman yang seamless across all channels.</p>
                    <h3>Key Benefits:</h3>
                    <ul>
                        <li>Operational efficiency melalui automation</li>
                        <li>Better customer experience dengan personalization</li>
                        <li>Data-driven decision making</li>
                        <li>Increased agility dan innovation</li>
                    </ul>
                    <h3>Langkah Awal:</h3>
                    <ol>
                        <li>Assess current state dan identify gaps</li>
                        <li>Define digital vision dan strategy</li>
                        <li>Start with quick wins untuk build momentum</li>
                        <li>Invest in talent dan culture change</li>
                    </ol>
                    <p>Transformasi digital adalah journey, bukan destination. Mulai sekarang atau tertinggal.</p>
                ',
                'image' => 'blogs/digital-transformation.jpg',
                'is_published' => true,
                'order' => 6,
            ],
        ];

        foreach ($blogs as $index => $blog) {
            $category = $categories->get($blog['category_slug']);

            Blog::updateOrCreate(
                ['slug' => Str::slug($blog['title'])],
                [
                    'title' => $blog['title'],
                    'category_id' => $category?->id,
                    'author' => 'Admin',
                    'image' => $blog['image'],
                    'short_description' => $blog['short_description'],
                    'content' => $blog['content'],
                    'is_published' => $blog['is_published'],
                    'order' => $blog['order'],
                    'published_at' => $blog['is_published'] ? now() : null,
                ]
            );
        }
    }
}
