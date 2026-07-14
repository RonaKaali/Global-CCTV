@props(['technologies' => [], 'settings' => null])

<section id="technologies" class="py-24 lg:py-32 relative overflow-hidden bg-dark-950 text-white">
    <!-- Background -->
    <div class="absolute inset-0 bg-dark-950"></div>
    <div class="absolute inset-0 opacity-20" style="background-image: radial-gradient(circle at 1px 1px, rgba({{ hexdec(substr($settings['primary_color'] ?? '#0ea5e9', 1, 2)) }}, {{ hexdec(substr($settings['primary_color'] ?? '#0ea5e9', 3, 2)) }}, {{ hexdec(substr($settings['primary_color'] ?? '#0ea5e9', 5, 2)) }}, 0.3) 1px, transparent 0); background-size: 40px 40px;"></div>
    
    <!-- Gradient Orbs -->
    <div class="absolute top-1/4 left-1/4 w-96 h-96 bg-primary-500 rounded-full blur-3xl opacity-20 animate-pulse-slow"></div>
    <div class="absolute bottom-1/4 right-1/4 w-80 h-80 bg-accent-500 rounded-full blur-3xl opacity-20 animate-pulse-slow"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
        <!-- Section Header -->
        <div class="text-center mb-16 lg:mb-20" data-aos="fade-up">
            <span class="inline-block px-4 py-2 rounded-full bg-white/10 text-white text-sm font-semibold mb-4 backdrop-blur-sm border border-white/20">
                Produk Kami
            </span>
            <h2 class="text-3xl md:text-4xl lg:text-5xl font-bold text-white mb-6">
                Merek Produk Keamanan Utama
            </h2>
            <p class="text-sm md:text-base text-white/70 max-w-3xl mx-auto leading-relaxed">
                Kami adalah dealer resmi untuk merek-merek sistem keamanan terkemuka di dunia. Kami menjamin keaslian produk dan garansi resmi purna jual.
            </p>
        </div>

        <!-- Technologies/Brands List with descriptions -->
        <div class="space-y-6 max-w-5xl mx-auto">
            @forelse($technologies as $tech)
                <div class="group relative bg-white/5 backdrop-blur-md rounded-3xl p-6 lg:p-8 border border-white/10 hover:border-primary-500/50 hover:bg-white/10 transition-all duration-500" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                    <div class="flex flex-col md:flex-row items-center gap-6 lg:gap-10">
                        <!-- Brand Logo Container -->
                        <div class="w-32 h-32 md:w-40 md:h-40 rounded-2xl bg-white p-4 flex items-center justify-center flex-shrink-0 shadow-lg transform group-hover:scale-105 transition-all duration-500">
                            @if($tech->logo && file_exists(public_path('uploads/' . $tech->logo)))
                                <img src="{{ asset('uploads/' . $tech->logo) }}" alt="{{ $tech->name }}" class="w-full h-full object-contain">
                            @else
                                <div class="text-dark-900 font-bold text-lg">{{ $tech->name }}</div>
                            @endif
                        </div>

                        <!-- Brand Content -->
                        <div class="flex-grow text-center md:text-left">
                            <h3 class="text-2xl font-bold text-white mb-3 group-hover:text-primary-400 transition-colors duration-300">
                                {{ $tech->name }}
                            </h3>
                            <p class="text-white/80 text-sm md:text-base leading-relaxed">
                                {{ $tech->description }}
                            </p>
                        </div>
                    </div>
                </div>
            @empty
                <!-- Fallback Brands with default descriptions -->
                @php
                    $fallbackBrands = [
                        [
                            'name' => 'Hikvision', 
                            'img' => 'HIKVISION CCTV.jpg',
                            'desc' => 'Hikvision Co, Ltd, yang kini telah memantapkan posisi-nya sebagai Perusahaan CCTV terbesar di Dunia dan telah mencatat penjualan terbesar dan No. 1 di Dunia. Saat ini pula telah mempercayakan Global CCTV sebagai Dealer Area Banjarmasin – Kalimantan Selatan'
                        ],
                        [
                            'name' => 'Dahua', 
                            'img' => 'ALHUA TECH CCTV.png',
                            'desc' => 'Zhejiang Dahua Technology Co., Ltd. (Dahua Technology) adalah penyedia solusi dan layanan AIoT berbasis video terkemuka di dunia. Dengan strategi perusahaan ‘Dahua’ yang diluncurkan pada tahun 2021, Dahua Technology berfokus pada dua bisnis inti: Kota dan Perusahaan. Perusahaan ini secara tegas memperkuat strategi teknologinya yang mencakup platform kecerdasan digital AloT dan IoT, secara komprehensif mempromosikan peningkatan kecerdasan digital kota dan perusahaan berdasarkan kebutuhan pelanggan, dan menciptakan nilai lebih untuk transformasi cerdas digital berbagai industri.'
                        ],
                        [
                            'name' => 'Samsung Wisenet', 
                            'img' => 'WISENET SAMSUNG CCTV.jpg',
                            'desc' => 'Samsung Wisenet memiliki produk terjangkau sehingga setiap orang dapat memiliki CCTV System. Dengan lini produksi chipset mandiri, dan memberikan produk dengan harga pasar yang ekonomis dengan memiliki kinerja tinggi resolusi tinggi, dan stabilitas tinggi untuk menciptakan nilai sosial baru untuk keselamatan dan keandalan.'
                        ],
                        [
                            'name' => 'HiLook', 
                            'img' => 'HILOOK CCTV.png',
                            'desc' => 'HiLook - Merek turunan Hikvision yang sempurna untuk pengawasan video tingkat awal dengan produk serta layanan yang hemat biaya, mudah digunakan. HiLook yang dilengkapi solusi IP, analog, dan transmisi adalah pilihan yang ideal untuk beragam kebutuhan keamanan mendasar'
                        ],
                        [
                            'name' => 'EZVIZ', 
                            'img' => 'EZVIZ CCTV.jpg',
                            'desc' => 'EZVIZ berkomitmen untuk menghadirkan “penglihatan mudah” di setiap rumah – yaitu, kami berupaya keras untuk membangun perangkat dan peralatan rumah pintar yang sederhana tetapi canggih untuk memberikan perlindungan visual dan kegembiraan nyata bagi setiap keluarga.'
                        ]
                    ];
                @endphp

                @foreach($fallbackBrands as $index => $brand)
                    <div class="group relative bg-white/5 backdrop-blur-md rounded-3xl p-6 lg:p-8 border border-white/10 hover:border-primary-500/50 hover:bg-white/10 transition-all duration-500" data-aos="fade-up" data-aos-delay="{{ $index * 100 }}">
                        <div class="flex flex-col md:flex-row items-center gap-6 lg:gap-10">
                            <div class="w-32 h-32 md:w-40 md:h-40 rounded-2xl bg-white p-4 flex items-center justify-center flex-shrink-0 shadow-lg transform group-hover:scale-105 transition-all duration-500">
                                @if(file_exists(public_path('uploads/' . $brand['img'])))
                                    <img src="{{ asset('uploads/' . $brand['img']) }}" alt="{{ $brand['name'] }}" class="w-full h-full object-contain">
                                @else
                                    <div class="text-dark-900 font-bold text-lg">{{ $brand['name'] }}</div>
                                @endif
                            </div>
                            <div class="flex-grow text-center md:text-left">
                                <h3 class="text-2xl font-bold text-white mb-3 group-hover:text-primary-400 transition-colors duration-300">
                                    {{ $brand['name'] }}
                                </h3>
                                <p class="text-white/80 text-sm md:text-base leading-relaxed">
                                    {{ $brand['desc'] }}
                                </p>
                            </div>
                        </div>
                    </div>
                @endforeach
            @endforelse
        </div>

        <!-- CTA -->
        <div class="text-center mt-16" data-aos="fade-up" data-aos-delay="800">
            <a href="{{ route('contact') }}" 
               class="group inline-flex items-center gap-2 px-8 py-4 bg-gradient-to-r from-primary-500 to-accent-500 text-white font-semibold rounded-2xl hover:shadow-xl hover:shadow-primary-500/30 transform hover:scale-105 transition-all duration-300">
                <span>Konsultasi Gratis</span>
                <svg class="w-5 h-5 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                </svg>
            </a>
        </div>
    </div>
</section>
