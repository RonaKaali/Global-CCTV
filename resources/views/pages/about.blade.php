@extends('layouts.app')

@php
    use Illuminate\Support\Str;
@endphp

@section('title', __('messages.about'))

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
                    {{ __('messages.about_us') ?? 'About Us' }}
                </span>
                <h1 class="text-3xl md:text-4xl lg:text-5xl font-bold text-white mb-6 leading-tight" data-aos="fade-up" data-aos-delay="100">
                    {{ $settings->about_page_title ?? 'Tentang' }} <span class="gradient-text">{{ __('messages.about_title_highlight') ?? 'Global CCTV' }}</span>
                </h1>
                <p class="text-base md:text-lg text-white/80 leading-relaxed" data-aos="fade-up" data-aos-delay="200">
                    {{ $settings->about_page_description ?? 'Spesialis sistem keamanan elektronik terpercaya di Kalimantan Selatan' }}
                </p>
            </div>
        </div>
    </section>

    <!-- Main Content -->
    <section class="py-20 lg:py-24 relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-2 gap-12 lg:gap-20 items-center">
                <!-- Image Grid -->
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
                    <h2 class="text-3xl lg:text-4xl font-bold text-dark-900 mb-6 leading-tight">
                        {{ $settings->about_heading ?? __('messages.about_heading') }}
                    </h2>

                    <!-- Features List -->
                    <div class="space-y-4 mb-8">
                        <div class="flex items-center gap-3">
                            <div class="w-6 h-6 rounded-full bg-gradient-to-br from-primary-500 to-accent-500 flex items-center justify-center flex-shrink-0">
                                <svg class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                                </svg>
                            </div>
                            <span class="text-dark-700 font-medium">{{ $settings->about_feature_1_title ?? __('messages.about_feature_1') }}</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <div class="w-6 h-6 rounded-full bg-gradient-to-br from-primary-500 to-accent-500 flex items-center justify-center flex-shrink-0">
                                <svg class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                                </svg>
                            </div>
                            <span class="text-dark-700 font-medium">{{ $settings->about_feature_2_title ?? __('messages.about_feature_2') }}</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <div class="w-6 h-6 rounded-full bg-gradient-to-br from-primary-500 to-accent-500 flex items-center justify-center flex-shrink-0">
                                <svg class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                                </svg>
                            </div>
                            <span class="text-dark-700 font-medium">{{ $settings->about_feature_3_title ?? __('messages.about_feature_3') }}</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <div class="w-6 h-6 rounded-full bg-gradient-to-br from-primary-500 to-accent-500 flex items-center justify-center flex-shrink-0">
                                <svg class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                                </svg>
                            </div>
                            <span class="text-dark-700 font-medium">{{ $settings->about_feature_4_title ?? __('messages.about_feature_4') }}</span>
                        </div>
                    </div>

                    <!-- Stats Grid -->
                    <div class="grid grid-cols-3 gap-4 lg:gap-6">
                        <div class="glass-card rounded-2xl p-4 lg:p-6 text-center hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
                            <div class="text-3xl lg:text-4xl font-bold gradient-text mb-2">{{ $settings->about_stats_projects ?? '50+' }}</div>
                            <div class="text-xs lg:text-sm text-dark-500">{{ $settings->about_stats_projects_label ?? __('messages.about_stats_label_projects') }}</div>
                        </div>
                        <div class="glass-card rounded-2xl p-4 lg:p-6 text-center hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
                            <div class="text-3xl lg:text-4xl font-bold gradient-text mb-2">{{ $settings->about_stats_clients ?? '30+' }}</div>
                            <div class="text-xs lg:text-sm text-dark-500">{{ $settings->about_stats_clients_label ?? __('messages.about_stats_label_clients') }}</div>
                        </div>
                        <div class="glass-card rounded-2xl p-4 lg:p-6 text-center hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
                            <div class="text-3xl lg:text-4xl font-bold gradient-text mb-2">{{ $settings->about_stats_experience ?? '5+' }}</div>
                            <div class="text-xs lg:text-sm text-dark-500">{{ $settings->about_stats_experience_label ?? __('messages.about_stats_label_experience') }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Values Section -->
    <section class="py-20 lg:py-24 bg-dark-50 relative overflow-hidden">
        <!-- Background Decorations -->
        <div class="absolute top-0 left-1/4 w-96 h-96 bg-primary-200 rounded-full blur-3xl opacity-20"></div>
        <div class="absolute bottom-0 right-1/4 w-80 h-80 bg-accent-200 rounded-full blur-3xl opacity-20"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
            <!-- Section Header -->
            <div class="text-center mb-16" data-aos="fade-up">
                <span class="inline-block px-4 py-2 rounded-full bg-primary-100 text-primary-700 text-sm font-semibold mb-4">
                    {{ $settings->values_title ?? 'Our Values' }}
                </span>
                <h2 class="text-3xl md:text-4xl lg:text-5xl font-bold text-dark-900 mb-4">
                    Why Choose Us
                </h2>
                <p class="text-xl text-dark-500 max-w-3xl mx-auto">
                    {{ $settings->values_commitment ?? __('messages.about_commitment') }}
                </p>
            </div>

            <!-- Values Grid -->
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-8">
                @php
                    $values = [
                        [
                            'icon' => 'M13 10V3L4 14h7v7l9-11h-7z',
                            'title' => $settings->values_item_1_title ?? __('messages.value_innovation_title'),
                            'desc' => $settings->values_item_1_desc ?? __('messages.value_innovation_desc')
                        ],
                        [
                            'icon' => 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z',
                            'title' => $settings->values_item_2_title ?? __('messages.value_quality_title'),
                            'desc' => $settings->values_item_2_desc ?? __('messages.value_quality_desc')
                        ],
                        [
                            'icon' => 'M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z',
                            'title' => $settings->values_item_3_title ?? __('messages.value_collaboration_title'),
                            'desc' => $settings->values_item_3_desc ?? __('messages.value_collaboration_desc')
                        ],
                        [
                            'icon' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z',
                            'title' => $settings->values_item_4_title ?? __('messages.value_efficiency_title'),
                            'desc' => $settings->values_item_4_desc ?? __('messages.value_efficiency_desc')
                        ],
                        [
                            'icon' => 'M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z',
                            'title' => $settings->values_item_5_title ?? __('messages.value_support_title'),
                            'desc' => $settings->values_item_5_desc ?? __('messages.value_support_desc')
                        ],
                        [
                            'icon' => 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253',
                            'title' => $settings->values_item_6_title ?? __('messages.value_expertise_title'),
                            'desc' => $settings->values_item_6_desc ?? __('messages.value_expertise_desc')
                        ],
                    ];
                @endphp

                @foreach($values as $index => $value)
                    <div class="group relative" data-aos="fade-up" data-aos-delay="{{ $index * 100 }}">
                        <div class="relative h-full bg-white rounded-3xl p-8 shadow-lg hover:shadow-2xl transition-all duration-500 overflow-hidden border border-dark-100">
                            
                            <!-- Icon -->
                            <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-primary-500 to-accent-500 flex items-center justify-center mb-6 shadow-lg">
                                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $value['icon'] }}"/>
                                </svg>
                            </div>

                            <!-- Content -->
                            <h3 class="text-2xl font-bold text-dark-900 mb-3">
                                {{ $value['title'] }}
                            </h3>
                            <p class="text-dark-500 leading-relaxed">
                                {{ $value['desc'] }}
                            </p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    @forelse($teamMembers as $member)
        @if($loop->first)
    <!-- Team Section -->
    <section class="py-20 lg:py-24 relative overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Section Header -->
            <div class="text-center mb-16" data-aos="fade-up">
                <span class="inline-block px-4 py-2 rounded-full bg-primary-100 text-primary-700 text-sm font-semibold mb-4">
                    Kepemimpinan
                </span>
                <h2 class="text-3xl md:text-4xl lg:text-5xl font-bold text-dark-900 mb-4">
                    Direktur Utama
                </h2>
                <p class="text-lg text-dark-500 max-w-2xl mx-auto">
                    Dipimpin oleh profesional berpengalaman di bidang sistem keamanan elektronik
                </p>
            </div>

            <!-- Team Grid - centered single card -->
            <div class="flex justify-center">
        @endif
                    <div class="group w-80" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                        <div class="relative bg-white rounded-3xl overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-500">
                            <div class="aspect-square overflow-hidden">
                                @if($member->image && file_exists(public_path('uploads/' . $member->image)))
                                    <img src="{{ asset('uploads/' . $member->image) }}"
                                         alt="{{ $member->name }}"
                                         class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-700">
                                @else
                                    <div class="w-full h-full bg-gradient-to-br from-primary-500 to-accent-500 flex items-center justify-center text-white">
                                        <svg class="w-16 h-16 text-white/40" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                        </svg>
                                    </div>
                                @endif
                                <div class="absolute inset-0 bg-gradient-to-t from-dark-900/80 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                            </div>
                            <div class="p-6">
                                <h3 class="text-xl font-bold text-dark-900 mb-1">{{ $member->name }}</h3>
                                <p class="text-primary-600 text-sm font-medium">{{ $member->role }}</p>

                                <!-- Social Links -->
                                <div class="flex gap-3 mt-4 pt-4 border-t border-dark-100">
                                    @if($member->linkedin)
                                    <a href="{{ $member->linkedin }}" target="_blank" rel="noopener noreferrer" class="text-dark-400 hover:text-primary-600 transition-colors">
                                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
                                    </a>
                                    @endif
                                    @if($member->twitter)
                                    <a href="{{ $member->twitter }}" target="_blank" rel="noopener noreferrer" class="text-dark-400 hover:text-primary-600 transition-colors">
                                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z"/></svg>
                                    </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
        @if($loop->last)
            </div>
        </div>
    </section>
        @endif
    @empty
    @endforelse



    <x-footer />
@endsection
