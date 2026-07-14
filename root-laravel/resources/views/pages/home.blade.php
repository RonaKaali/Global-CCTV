@extends('layouts.app')

@section('title', __('messages.home'))

@section('content')
    <x-navigation :sliders="$sliders" />

    <x-hero-slider :sliders="$sliders" :settings="$settings" />

    <x-about-section :settings="$settings" />

    <x-services-section :services="$services" :settings="$settings" />

    <x-technologies-section :technologies="$technologies" :settings="$settings" />

    <x-portfolio-section :portfolios="$portfolios" :settings="$settings" />

    <!-- Modern CTA Section -->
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
                <span class="text-sm font-medium text-white/90">{{ $settings->home_cta_badge ?? __('messages.let_work_together') }}</span>
            </div>

            <!-- Heading -->
            <h2 class="text-4xl md:text-5xl lg:text-6xl font-bold text-white mb-6 leading-tight"
                data-aos="fade-up"
                data-aos-delay="100">
                {{ $settings->home_cta_title ?? __('messages.home_cta_title') }}
            </h2>

            <!-- Description -->
            <p class="text-xl text-white/80 mb-10 leading-relaxed"
               data-aos="fade-up"
               data-aos-delay="200">
                {{ $settings->home_cta_description ?? __('messages.home_cta_description') }}
            </p>

            <!-- CTA Buttons -->
            <div class="flex flex-wrap justify-center gap-4"
                 data-aos="fade-up"
                 data-aos-delay="300">
                <a href="{{ route('contact') }}"
                   class="group px-8 py-4 bg-gradient-to-r from-primary-500 to-accent-500 text-white font-semibold rounded-2xl hover:shadow-2xl hover:shadow-primary-500/30 transform hover:scale-105 transition-all duration-300 flex items-center gap-2">
                    <span>{{ $settings->home_cta_button_text ?? __('messages.get_started') }}</span>
                    <svg class="w-5 h-5 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                    </svg>
                </a>
                <a href="tel:{{ $settings->home_cta_phone ?? '+622112345678' }}"
                   class="px-8 py-4 glass-dark text-white font-semibold rounded-2xl hover:bg-white/10 transition-all duration-300 border border-white/20 flex items-center gap-2"
                   data-aos="fade-up"
                   data-aos-delay="400">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                    </svg>
                    <span>{{ $settings->home_cta_phone ?? '+62 21 1234 5678' }}</span>
                </a>
            </div>

            <!-- Trust Indicators -->
            <div class="grid grid-cols-3 gap-8 mt-16 pt-8 border-t border-white/10"
                 data-aos="fade-up"
                 data-aos-delay="500">
                <div>
                    <div class="text-3xl md:text-4xl font-bold text-white mb-1">{{ $settings->home_cta_stat_1_value ?? '100%' }}</div>
                    <div class="text-sm text-white/60">{{ $settings->home_cta_stat_1_label ?? __('messages.client_satisfaction') }}</div>
                </div>
                <div>
                    <div class="text-3xl md:text-4xl font-bold text-white mb-1">{{ $settings->home_cta_stat_2_value ?? '24/7' }}</div>
                    <div class="text-sm text-white/60">{{ $settings->home_cta_stat_2_label ?? __('messages.support_available') }}</div>
                </div>
                <div>
                    <div class="text-3xl md:text-4xl font-bold text-white mb-1">{{ $settings->home_cta_stat_3_value ?? '50+' }}</div>
                    <div class="text-sm text-white/60">{{ $settings->home_cta_stat_3_label ?? __('messages.projects_completed') }}</div>
                </div>
            </div>
        </div>
    </section>

    <x-footer />
@endsection
