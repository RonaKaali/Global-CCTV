@props(['settings' => null])

<section id="about" class="py-24 lg:py-32 relative overflow-hidden">
    <!-- Background Decorations -->
    <div class="absolute inset-0 mesh-gradient opacity-50"></div>
    <div class="absolute top-0 right-0 w-96 h-96 bg-primary-200 rounded-full blur-3xl opacity-30 -translate-y-1/2 translate-x-1/2"></div>
    <div class="absolute bottom-0 left-0 w-80 h-80 bg-accent-200 rounded-full blur-3xl opacity-30 translate-y-1/2 -translate-x-1/2"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
        <!-- Section Header -->
        <div class="text-center mb-12" data-aos="fade-up">
            <span class="inline-block px-4 py-2 rounded-full bg-primary-100 text-primary-700 text-sm font-semibold mb-3">
                Tentang Kami
            </span>
            <h2 class="text-2xl md:text-3xl font-bold text-dark-900 mb-3 leading-tight">
                CV. Global Fajar Utama
            </h2>
            <p class="text-xs md:text-sm text-dark-500 max-w-2xl mx-auto leading-relaxed">
                Berdiri lebih dari 10 tahun, CV. Global Fajar Utama telah menjadi mitra terpercaya dalam pengadaan dan pemasangan sistem keamanan elektronik untuk ratusan klien dari berbagai sektor bisnis di Kalimantan Selatan.
            </p>
        </div>

        <div class="grid lg:grid-cols-2 gap-12 lg:gap-20 items-center">
            <!-- Image Grid - Foto Bukti -->
            <div class="relative" data-aos="fade-right" data-aos-delay="200">
                <div class="grid grid-cols-2 gap-4">
                    <div class="space-y-4">
                        <div class="aspect-square rounded-3xl overflow-hidden shadow-2xl transform hover:scale-105 transition duration-500">
                            @if($settings->about_image_1)
                                <img src="{{ asset('uploads/' . $settings->about_image_1) }}" alt="About Image 1" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full bg-gradient-to-br from-primary-100 to-accent-100 flex items-center justify-center">
                                    <svg class="w-16 h-16 text-primary-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                </div>
                            @endif
                        </div>
                        <div class="aspect-square rounded-3xl overflow-hidden shadow-2xl transform hover:scale-105 transition duration-500">
                            @if($settings->about_image_2)
                                <img src="{{ asset('uploads/' . $settings->about_image_2) }}" alt="About Image 2" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full bg-gradient-to-br from-primary-100 to-accent-100 flex items-center justify-center">
                                    <svg class="w-16 h-16 text-primary-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                </div>
                            @endif
                        </div>
                    </div>
                    <div class="space-y-4 pt-8">
                        <div class="aspect-square rounded-3xl overflow-hidden shadow-2xl transform hover:scale-105 transition duration-500">
                            @if($settings->about_image_3)
                                <img src="{{ asset('uploads/' . $settings->about_image_3) }}" alt="About Image 3" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full bg-gradient-to-br from-primary-100 to-accent-100 flex items-center justify-center">
                                    <svg class="w-16 h-16 text-primary-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                </div>
                            @endif
                        </div>
                        <div class="aspect-square rounded-3xl overflow-hidden shadow-2xl transform hover:scale-105 transition duration-500">
                            @if($settings->about_image_4 && file_exists(public_path('uploads/' . $settings->about_image_4)))
                                <img src="{{ asset('uploads/' . $settings->about_image_4) }}" alt="About Image 4" class="w-full h-full object-cover">
                            @elseif(file_exists(public_path('assets/images/BUKTI 4.jpg')))
                                <img src="{{ asset('assets/images/BUKTI 4.jpg') }}" alt="Bukti Pengerjaan 4" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full bg-gradient-to-br from-primary-100 to-accent-100 flex items-center justify-center">
                                    <svg class="w-16 h-16 text-primary-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Floating Badge -->
                <div class="absolute -bottom-6 -right-6 lg:bottom-8 lg:-right-8 glass-card rounded-2xl p-6 shadow-2xl animate-float">
                    <div class="flex items-center gap-4">
                        <div class="w-14 h-14 rounded-full bg-gradient-to-br from-primary-500 to-accent-500 flex items-center justify-center">
                            <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                        </div>
                        <div>
                            <div class="text-2xl font-bold text-dark-900">{{ Str::before($settings->about_badge_text ?? '100%', '%') }}%</div>
                            <div class="text-sm text-dark-500">{{ Str::after($settings->about_badge_text ?? 'Client Satisfaction', '% ') }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Content -->
            <div data-aos="fade-left" data-aos-delay="300">
                <h3 class="text-xl lg:text-2xl font-bold text-dark-900 mb-3 leading-tight">
                    {{ $settings->about_heading ?? 'CV. Global Fajar Utama - Solusi Keamanan Terpercaya' }}
                </h3>

                <p class="text-sm text-dark-500 mb-5 leading-relaxed">
                    {{ $settings->about_page_content ?? 'Berdiri lebih dari 10 tahun, CV. Global Fajar Utama telah menjadi mitra terpercaya dalam pengadaan dan pemasangan sistem keamanan elektronik untuk ratusan klien dari berbagai sektor bisnis di Kalimantan Selatan.' }}
                </p>

                <!-- Features List -->
                <div class="space-y-3 mb-6">
                    <div class="flex items-center gap-3">
                        <div class="w-6 h-6 rounded-full bg-gradient-to-br from-primary-500 to-accent-500 flex items-center justify-center flex-shrink-0">
                            <svg class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                        </div>
                        <span class="text-dark-700 font-medium">{{ $settings->about_feature_1_title ?? 'Dealer Resmi' }}</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="w-6 h-6 rounded-full bg-gradient-to-br from-primary-500 to-accent-500 flex items-center justify-center flex-shrink-0">
                            <svg class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                        </div>
                        <span class="text-dark-700 font-medium">{{ $settings->about_feature_2_title ?? 'Teknisi Berpengalaman' }}</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="w-6 h-6 rounded-full bg-gradient-to-br from-primary-500 to-accent-500 flex items-center justify-center flex-shrink-0">
                            <svg class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                        </div>
                        <span class="text-dark-700 font-medium">{{ $settings->about_feature_3_title ?? 'Garansi Resmi' }}</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="w-6 h-6 rounded-full bg-gradient-to-br from-primary-500 to-accent-500 flex items-center justify-center flex-shrink-0">
                            <svg class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                        </div>
                        <span class="text-dark-700 font-medium">{{ $settings->about_feature_4_title ?? 'After-Sales Support' }}</span>
                    </div>
                </div>

                <!-- Stats Grid -->
                <div class="grid grid-cols-3 gap-4 lg:gap-6">
                    <div class="glass-card rounded-2xl p-4 lg:p-6 text-center hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
                        <div class="text-3xl lg:text-4xl font-bold gradient-text mb-2">{{ $settings->about_stats_projects ?? '500+' }}</div>
                        <div class="text-xs lg:text-sm text-dark-500">{{ $settings->about_stats_projects_label ?? 'Proyek Selesai' }}</div>
                    </div>
                    <div class="glass-card rounded-2xl p-4 lg:p-6 text-center hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
                        <div class="text-3xl lg:text-4xl font-bold gradient-text mb-2">{{ $settings->about_stats_clients ?? '200+' }}</div>
                        <div class="text-xs lg:text-sm text-dark-500">{{ $settings->about_stats_clients_label ?? 'Klien Puas' }}</div>
                    </div>
                    <div class="glass-card rounded-2xl p-4 lg:p-6 text-center hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
                        <div class="text-3xl lg:text-4xl font-bold gradient-text mb-2">{{ $settings->about_stats_experience ?? '10+' }}</div>
                        <div class="text-xs lg:text-sm text-dark-500">{{ $settings->about_stats_experience_label ?? 'Tahun Pengalaman' }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
