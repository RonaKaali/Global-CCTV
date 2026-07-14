@extends('layouts.app')

@section('title', __('messages.services'))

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
                    How We Work
                </span>
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold text-white mb-6 leading-tight" data-aos="fade-up" data-aos-delay="100">
                    How We Work
                </h1>
                <p class="text-xl text-white/80 leading-relaxed" data-aos="fade-up" data-aos-delay="200">
                    Metodologi kerja yang terstruktur untuk hasil terbaik
                </p>
            </div>
        </div>
    </section>

    </section>

    <!-- Layanan Kami Section -->
    <section class="py-20 lg:py-24 relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16" data-aos="fade-up">
                <span class="inline-block px-4 py-2 rounded-full bg-primary-100 text-primary-700 text-sm font-semibold mb-4">
                    Layanan Kami
                </span>
                <h2 class="text-3xl md:text-4xl lg:text-5xl font-bold text-dark-900 mb-4">
                    Solusi Lengkap untuk Bisnis Anda
                </h2>
                <p class="text-lg md:text-xl text-dark-500 max-w-3xl mx-auto">
                    Berbagai layanan profesional untuk memenuhi kebutuhan digital dan keamanan Anda
                </p>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-8">
                @php
                    $layanan = [
                        ['title' => 'Web Development', 'icon' => 'M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z', 'desc' => 'Pengembangan website modern, responsive, dan optimal untuk bisnis Anda.'],
                        ['title' => 'Mobile Development', 'icon' => 'M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z', 'desc' => 'Aplikasi mobile cross-platform dengan performa tinggi dan UX yang baik.'],
                        ['title' => 'UI/UX Design', 'icon' => 'M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01', 'desc' => 'Desain UI/UX yang menarik dan intuitif untuk pengalaman pengguna terbaik.'],
                        ['title' => 'Cloud Solutions', 'icon' => 'M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z', 'desc' => 'Solusi cloud yang scalable dan aman untuk infrastruktur digital Anda.'],
                        ['title' => 'IT Consulting', 'icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z', 'desc' => 'Konsultasi IT profesional untuk strategi teknologi bisnis Anda.'],
                        ['title' => 'Digital Marketing', 'icon' => 'M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z', 'desc' => 'Strategi digital marketing untuk meningkatkan visibilitas bisnis Anda.'],
                    ];
                @endphp

                @foreach($layanan as $index => $item)
                    <div class="group relative" data-aos="fade-up" data-aos-delay="{{ $index * 100 }}">
                        <div class="relative h-full bg-white rounded-3xl p-8 shadow-lg hover:shadow-2xl transition-all duration-500 overflow-hidden border border-dark-100">
                            <div class="mb-6">
                                <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-primary-500 to-accent-500 flex items-center justify-center shadow-lg transform group-hover:scale-110 group-hover:rotate-6 transition-all duration-500">
                                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $item['icon'] }}"/>
                                    </svg>
                                </div>
                            </div>

                            <h3 class="text-2xl font-bold text-dark-900 mb-3 group-hover:text-primary-600 transition-colors">
                                {{ $item['title'] }}
                            </h3>
                            <p class="text-dark-500 leading-relaxed">
                                {{ $item['desc'] }}
                            </p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- How We Work -->
    <section class="py-20 lg:py-24 bg-dark-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16" data-aos="fade-up">
                <span class="inline-block px-4 py-2 rounded-full bg-primary-100 text-primary-700 text-sm font-semibold mb-4">
                    Our Process
                </span>
                <h2 class="text-3xl md:text-4xl lg:text-5xl font-bold text-dark-900 mb-4">
                    How We Work
                </h2>
                <p class="text-lg md:text-xl text-dark-500 max-w-3xl mx-auto">
                    Metodologi kerja yang terstruktur untuk hasil terbaik
                </p>
            </div>

            <div class="grid md:grid-cols-3 gap-8 lg:gap-12 max-w-5xl mx-auto">
                <!-- Step 1: Discovery -->
                <div class="group relative" data-aos="fade-up" data-aos-delay="0">
                    <div class="relative h-full bg-white rounded-3xl p-8 lg:p-10 shadow-lg hover:shadow-2xl transition-all duration-500 overflow-hidden border border-dark-100">
                        <div class="absolute -top-6 -right-6 w-24 h-24 bg-gradient-to-br from-primary-500/10 to-accent-500/10 rounded-full flex items-center justify-center">
                            <span class="text-6xl font-black text-primary-500/20">01</span>
                        </div>
                        
                        <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-primary-500 to-accent-500 flex items-center justify-center mb-6 shadow-lg transform group-hover:scale-110 group-hover:rotate-6 transition-all duration-500">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                        </div>

                        <h3 class="text-2xl font-bold text-dark-900 mb-3 group-hover:text-primary-600 transition-colors">
                            Discovery
                        </h3>
                        <p class="text-dark-500 leading-relaxed">
                            Memahami kebutuhan dan tujuan bisnis Anda
                        </p>

                        <div class="mt-6 inline-flex items-center gap-2 px-3 py-1.5 bg-primary-50 text-primary-600 text-xs font-semibold rounded-full">
                            <span class="w-1.5 h-1.5 bg-primary-500 rounded-full"></span>
                            Tahap 1
                        </div>
                    </div>
                </div>

                <!-- Step 2: Planning -->
                <div class="group relative" data-aos="fade-up" data-aos-delay="100">
                    <div class="relative h-full bg-white rounded-3xl p-8 lg:p-10 shadow-lg hover:shadow-2xl transition-all duration-500 overflow-hidden border border-dark-100">
                        <div class="absolute -top-6 -right-6 w-24 h-24 bg-gradient-to-br from-primary-500/10 to-accent-500/10 rounded-full flex items-center justify-center">
                            <span class="text-6xl font-black text-primary-500/20">02</span>
                        </div>
                        
                        <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-primary-500 to-accent-500 flex items-center justify-center mb-6 shadow-lg transform group-hover:scale-110 group-hover:rotate-6 transition-all duration-500">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                            </svg>
                        </div>

                        <h3 class="text-2xl font-bold text-dark-900 mb-3 group-hover:text-primary-600 transition-colors">
                            Planning
                        </h3>
                        <p class="text-dark-500 leading-relaxed">
                            Merencanakan strategi dan solusi terbaik
                        </p>

                        <div class="mt-6 inline-flex items-center gap-2 px-3 py-1.5 bg-primary-50 text-primary-600 text-xs font-semibold rounded-full">
                            <span class="w-1.5 h-1.5 bg-primary-500 rounded-full"></span>
                            Tahap 2
                        </div>
                    </div>
                </div>

                <!-- Step 3: Development -->
                <div class="group relative" data-aos="fade-up" data-aos-delay="200">
                    <div class="relative h-full bg-white rounded-3xl p-8 lg:p-10 shadow-lg hover:shadow-2xl transition-all duration-500 overflow-hidden border border-dark-100">
                        <div class="absolute -top-6 -right-6 w-24 h-24 bg-gradient-to-br from-primary-500/10 to-accent-500/10 rounded-full flex items-center justify-center">
                            <span class="text-6xl font-black text-primary-500/20">03</span>
                        </div>
                        
                        <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-primary-500 to-accent-500 flex items-center justify-center mb-6 shadow-lg transform group-hover:scale-110 group-hover:rotate-6 transition-all duration-500">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/>
                            </svg>
                        </div>

                        <h3 class="text-2xl font-bold text-dark-900 mb-3 group-hover:text-primary-600 transition-colors">
                            Development
                        </h3>
                        <p class="text-dark-500 leading-relaxed">
                            Pemasangan Produk dengan teknologi terbaik
                        </p>

                        <div class="mt-6 inline-flex items-center gap-2 px-3 py-1.5 bg-primary-50 text-primary-600 text-xs font-semibold rounded-full">
                            <span class="w-1.5 h-1.5 bg-primary-500 rounded-full"></span>
                            Tahap 3
                        </div>
                    </div>
                </div>
            </div>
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
                Ready to Start Your <br/>
                <span class="gradient-text">Project?</span>
            </h2>

            <!-- Description -->
            <p class="text-xl text-white/80 mb-10 leading-relaxed"
               data-aos="fade-up"
               data-aos-delay="200">
                {{ $settings->services_cta_description ?? __('messages.services_cta_description') }}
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
                <a href="tel:{{ str_replace([' ', '-'], '', $settings->phone ?? '+622112345678') }}"
                   class="px-8 py-4 glass-dark text-white font-semibold rounded-2xl hover:bg-white/10 transition-all duration-300 border border-white/20 flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                    </svg>
                    <span>{{ $settings->phone ?? '+62 21 1234 5678' }}</span>
                </a>
            </div>
        </div>
    </section>

    <x-footer />
@endsection
