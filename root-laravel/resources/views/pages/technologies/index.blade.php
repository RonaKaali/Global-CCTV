@extends('layouts.app')

@section('title', __('messages.technologies'))

@section('content')
    <x-navigation :sliders="[]" />

    <!-- Hero Section -->
    <section class="relative pt-32 pb-20 lg:pt-40 lg:pb-32 overflow-hidden bg-dark-900">
        <!-- Background -->
        <div class="absolute inset-0 bg-gradient-to-br from-dark-900 via-primary-900 to-dark-900"></div>
        <div class="absolute top-0 right-1/4 w-96 h-96 bg-primary-500 rounded-full blur-3xl opacity-20"></div>
        <div class="absolute bottom-0 left-1/4 w-80 h-80 bg-accent-500 rounded-full blur-3xl opacity-20"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
            <div class="text-center max-w-4xl mx-auto" data-aos="fade-up">
                <span class="inline-block px-4 py-2 rounded-full bg-white/20 backdrop-blur-sm text-white text-sm font-semibold mb-4" data-aos="fade-down">
                    Produk Kami
                </span>
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold text-white mb-6 leading-tight" data-aos="fade-up" data-aos-delay="100">
                    Merek Produk CCTV & Keamanan
                </h1>
                <p class="text-xl text-white/80 leading-relaxed" data-aos="fade-up" data-aos-delay="200">
                    Kami adalah dealer resmi merek-merek keamanan ternama yang menjamin produk original dan bergaransi resmi
                </p>
            </div>
        </div>
    </section>

    <!-- Technologies Grid -->
    <section class="py-20 lg:py-24 relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="space-y-6 max-w-5xl mx-auto">
                @forelse($technologies as $tech)
                    <div class="group relative bg-white rounded-3xl p-6 lg:p-8 border border-dark-100 shadow-lg hover:shadow-2xl transition-all duration-500" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                        <div class="flex flex-col md:flex-row items-center gap-6 lg:gap-10">
                            <!-- Brand Logo Container -->
                            <div class="w-32 h-32 md:w-40 md:h-40 rounded-2xl bg-white p-4 flex items-center justify-center flex-shrink-0 shadow-md border border-dark-50 transform group-hover:scale-105 transition-all duration-500">
                                @if($tech->logo && file_exists(public_path('uploads/' . $tech->logo)))
                                    <img src="{{ asset('uploads/' . $tech->logo) }}" alt="{{ $tech->name }}" class="w-full h-full object-contain">
                                @else
                                    <div class="text-dark-900 font-bold text-lg">{{ $tech->name }}</div>
                                @endif
                            </div>

                            <!-- Brand Content -->
                            <div class="flex-grow text-center md:text-left">
                                <h3 class="text-2xl font-bold text-dark-900 mb-3 group-hover:text-primary-500 transition-colors duration-300">
                                    {{ $tech->name }}
                                </h3>
                                <p class="text-dark-600 text-sm md:text-base leading-relaxed">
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
                                'desc' => 'EZVIZ berkomitmen untuk menghadirkan “penglihatan mudah” di setiap rumah – yaitu, kami berupaya keras untuk membangun perangkat dan peralatan rumah pintar yang sederhana tetapi canggih untuk memberikan perlindungan visual dan kegembiram nyata bagi setiap keluarga.'
                            ]
                        ];
                    @endphp

                    @foreach($fallbackBrands as $index => $brand)
                        <div class="group relative bg-white rounded-3xl p-6 lg:p-8 border border-dark-100 shadow-lg hover:shadow-2xl transition-all duration-500" data-aos="fade-up" data-aos-delay="{{ $index * 100 }}">
                            <div class="flex flex-col md:flex-row items-center gap-6 lg:gap-10">
                                <div class="w-32 h-32 md:w-40 md:h-40 rounded-2xl bg-white p-4 flex items-center justify-center flex-shrink-0 shadow-md border border-dark-50 transform group-hover:scale-105 transition-all duration-500">
                                    @if(file_exists(public_path('uploads/' . $brand['img'])))
                                        <img src="{{ asset('uploads/' . $brand['img']) }}" alt="{{ $brand['name'] }}" class="w-full h-full object-contain">
                                    @else
                                        <div class="text-dark-900 font-bold text-lg">{{ $brand['name'] }}</div>
                                    @endif
                                </div>
                                <div class="flex-grow text-center md:text-left">
                                    <h3 class="text-2xl font-bold text-dark-900 mb-3 group-hover:text-primary-500 transition-colors duration-300">
                                        {{ $brand['name'] }}
                                    </h3>
                                    <p class="text-dark-600 text-sm md:text-base leading-relaxed">
                                        {{ $brand['desc'] }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @endforelse
            </div>

            <!-- Pagination -->
            @if($technologies->hasPages())
                <div class="mt-16" data-aos="fade-up">
                    {{ $technologies->links('pagination::tailwind') }}
                </div>
            @endif
        </div>
    </section>



    <!-- CTA Section -->
    <section class="py-24 lg:py-32 relative overflow-hidden">
        <!-- Background -->
        <div class="absolute inset-0 gradient-bg"></div>
        <div class="absolute inset-0 bg-dark-900/80"></div>
        
        <!-- Decorative Elements -->
        <div class="absolute top-0 left-1/4 w-96 h-96 bg-primary-500 rounded-full blur-3xl opacity-30 animate-float"></div>
        <div class="absolute bottom-0 right-1/4 w-80 h-80 bg-accent-500 rounded-full blur-3xl opacity-30 animate-float-delayed"></div>

        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 relative text-center">
            <!-- Badge -->
            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full glass-dark border border-white/20 mb-6"
                 data-aos="fade-down">
                <span class="w-2 h-2 bg-primary-400 rounded-full animate-pulse"></span>
                <span class="text-sm font-medium text-white/90">Let's Work Together</span>
            </div>

            <!-- Heading -->
            <h2 class="text-4xl md:text-5xl lg:text-6xl font-bold text-white mb-6 leading-tight"
                data-aos="fade-up"
                data-aos-delay="100">
                Need a <span class="gradient-text">Tech Solution?</span>
            </h2>

            <!-- Description -->
            <p class="text-xl text-white/80 mb-10 leading-relaxed"
               data-aos="fade-up"
               data-aos-delay="200">
                {{ $settings->technologies_cta_description ?? __('messages.technologies_cta_description') }}
            </p>

            <!-- CTA Buttons -->
            <div class="flex flex-wrap justify-center gap-4"
                 data-aos="fade-up"
                 data-aos-delay="300">
                <a href="{{ route('contact') }}"
                   class="group px-8 py-4 bg-gradient-to-r from-primary-500 to-accent-500 text-white font-semibold rounded-2xl hover:shadow-2xl hover:shadow-primary-500/30 transform hover:scale-105 transition-all duration-300 flex items-center gap-2">
                    <span>{{ __('messages.get_started') }}</span>
                    <svg class="w-5 h-5 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                    </svg>
                </a>
            </div>
        </div>
    </section>

    <x-footer />
@endsection
