@props(['sliders' => [], 'settings' => null])

@php
    // Use settings if available, otherwise use sliders
    $useSettings = $settings && ($settings->hero_title || $settings->hero_subtitle || $settings->hero_cta_text);
    
    // Check if slider is enabled (only if we have sliders and setting allows it)
    $sliderEnabled = count($sliders) > 0 && ($settings->hero_slider_enabled ?? true);
@endphp

@if($sliderEnabled)
    <!-- SLIDER MODE -->
    <section class="relative min-h-screen overflow-hidden pt-20"
             x-data="{ activeSlide: 0, autoPlay: true }"
             x-init="if (autoPlay) { setInterval(() => { activeSlide = (activeSlide + 1) % {{ count($sliders) ?: 1 }} }, 8000); }">

        <!-- Animated Background Mesh -->
        <div class="absolute inset-0 mesh-gradient"></div>

        <!-- Animated Grid Pattern -->
        <div class="absolute inset-0 opacity-[0.03]"
             style="background-image:
                    linear-gradient(rgba({{ hexdec(substr($settings['primary_color'] ?? '#0ea5e9', 1, 2)) }}, {{ hexdec(substr($settings['primary_color'] ?? '#0ea5e9', 3, 2)) }}, {{ hexdec(substr($settings['primary_color'] ?? '#0ea5e9', 5, 2)) }}, 0.15) 1px, transparent 1px),
                    linear-gradient(90deg, rgba({{ hexdec(substr($settings['primary_color'] ?? '#0ea5e9', 1, 2)) }}, {{ hexdec(substr($settings['primary_color'] ?? '#0ea5e9', 3, 2)) }}, {{ hexdec(substr($settings['primary_color'] ?? '#0ea5e9', 5, 2)) }}, 0.15) 1px, transparent 1px);
                    background-size: 60px 60px;">
        </div>

        <!-- Animated Blobs -->
        <div class="absolute inset-0 overflow-hidden pointer-events-none">
            <div class="blob w-[500px] h-[500px] -top-40 -left-40 animate-float blur-3xl" style="background: radial-gradient(circle, rgba(255,255,255,0.15) 0%, {{ $settings['primary_color'] ?? '#0ea5e9' }} 70%); opacity: 0.5;"></div>
            <div class="blob w-[400px] h-[400px] -bottom-32 -right-32 animate-float-delayed blur-3xl" style="background: radial-gradient(circle, rgba(255,255,255,0.15) 0%, {{ $settings['accent_color'] ?? '#d946ef' }} 70%); opacity: 0.5;"></div>
            <div class="blob w-[300px] h-[300px] top-1/2 left-1/2 animate-float blur-3xl" style="background: radial-gradient(circle, rgba(255,255,255,0.2) 0%, {{ $settings['primary_color'] ?? '#0ea5e9' }} 70%); opacity: 0.4;"></div>
        </div>

        <!-- Light Rays Effect -->
        <div class="absolute inset-0 pointer-events-none">
            <div class="absolute top-0 left-1/4 w-[600px] h-[600px] rounded-full blur-3xl" style="background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, {{ $settings['primary_color'] ?? '#0ea5e9' }} 70%);"></div>
            <div class="absolute bottom-0 right-1/4 w-[500px] h-[500px] rounded-full blur-3xl" style="background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, {{ $settings['accent_color'] ?? '#d946ef' }} 70%);"></div>
        </div>

    @forelse($sliders as $slider)
        <div x-show="activeSlide === {{ $loop->index }}"
             x-transition:enter="transition ease-out duration-1000"
             x-transition:enter-start="opacity-0 translate-y-8"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-700"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="absolute inset-0"
             x-cloak>

            <!-- Background Image with Overlay -->
            @php
                $imageUrl = asset('uploads/' . $slider->image);
                $imagePath = public_path('uploads/' . $slider->image);
                if (!file_exists($imagePath)) {
                    $imageUrl = '';
                }
                $hasTitle = !empty($slider->title);
            @endphp
            @if($imageUrl)
            <div class="absolute inset-0 bg-cover bg-center bg-no-repeat transition-transform duration-[2000ms] ease-out"
                 :class="activeSlide === {{ $loop->index }} ? 'scale-100' : 'scale-105'"
                 style="background-image: url('{{ $imageUrl }}')">
                @if($hasTitle)
                <!-- Dark overlay for better text visibility (with title) -->
                <div class="absolute inset-0" style="background: linear-gradient(to bottom, rgba({{ hexdec(substr($settings['dark_color'] ?? '#0f172a', 1, 2)) }}, {{ hexdec(substr($settings['dark_color'] ?? '#0f172a', 3, 2)) }}, {{ hexdec(substr($settings['dark_color'] ?? '#0f172a', 5, 2)) }}, 0.9) 0%, rgba({{ hexdec(substr($settings['dark_color'] ?? '#0f172a', 1, 2)) }}, {{ hexdec(substr($settings['dark_color'] ?? '#0f172a', 3, 2)) }}, {{ hexdec(substr($settings['dark_color'] ?? '#0f172a', 5, 2)) }}, 0.8) 50%, rgba({{ hexdec(substr($settings['dark_color'] ?? '#0f172a', 1, 2)) }}, {{ hexdec(substr($settings['dark_color'] ?? '#0f172a', 3, 2)) }}, {{ hexdec(substr($settings['dark_color'] ?? '#0f172a', 5, 2)) }}, 0.95) 100%);"></div>
                <!-- Gradient overlay -->
                <div class="absolute inset-0" style="background: linear-gradient(135deg, rgba({{ hexdec(substr($settings['primary_color'] ?? '#0ea5e9', 1, 2)) }}, {{ hexdec(substr($settings['primary_color'] ?? '#0ea5e9', 3, 2)) }}, {{ hexdec(substr($settings['primary_color'] ?? '#0ea5e9', 5, 2)) }}, 0.6) 0%, transparent 50%, rgba({{ hexdec(substr($settings['accent_color'] ?? '#d946ef', 1, 2)) }}, {{ hexdec(substr($settings['accent_color'] ?? '#d946ef', 3, 2)) }}, {{ hexdec(substr($settings['accent_color'] ?? '#d946ef', 5, 2)) }}, 0.4) 100%);"></div>
                @else
                <!-- Very light overlay (no title - show image clearly) -->
                <div class="absolute inset-0" style="background: linear-gradient(to bottom, rgba({{ hexdec(substr($settings['dark_color'] ?? '#0f172a', 1, 2)) }}, {{ hexdec(substr($settings['dark_color'] ?? '#0f172a', 3, 2)) }}, {{ hexdec(substr($settings['dark_color'] ?? '#0f172a', 5, 2)) }}, 0.1) 0%, rgba({{ hexdec(substr($settings['dark_color'] ?? '#0f172a', 1, 2)) }}, {{ hexdec(substr($settings['dark_color'] ?? '#0f172a', 3, 2)) }}, {{ hexdec(substr($settings['dark_color'] ?? '#0f172a', 5, 2)) }}, 0.05) 50%, rgba({{ hexdec(substr($settings['dark_color'] ?? '#0f172a', 1, 2)) }}, {{ hexdec(substr($settings['dark_color'] ?? '#0f172a', 3, 2)) }}, {{ hexdec(substr($settings['dark_color'] ?? '#0f172a', 5, 2)) }}, 0.15) 100%);"></div>
                <!-- Very subtle gradient overlay -->
                <div class="absolute inset-0" style="background: linear-gradient(135deg, rgba({{ hexdec(substr($settings['primary_color'] ?? '#0ea5e9', 1, 2)) }}, {{ hexdec(substr($settings['primary_color'] ?? '#0ea5e9', 3, 2)) }}, {{ hexdec(substr($settings['primary_color'] ?? '#0ea5e9', 5, 2)) }}, 0.05) 0%, transparent 60%, rgba({{ hexdec(substr($settings['accent_color'] ?? '#d946ef', 1, 2)) }}, {{ hexdec(substr($settings['accent_color'] ?? '#d946ef', 3, 2)) }}, {{ hexdec(substr($settings['accent_color'] ?? '#d946ef', 5, 2)) }}, 0.03) 100%);"></div>
                @endif
                <!-- Vignette effect -->
                <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_center,transparent_0%,rgba(0,0,0,{{ $hasTitle ? '0.4' : '0.05' }})_100%)]"></div>
            </div>
            @else
            <div class="absolute inset-0 bg-gradient-to-br from-primary-500 via-primary-600 to-accent-500 transition-transform duration-[2000ms] ease-out"
                 :class="activeSlide === {{ $loop->index }} ? 'scale-100' : 'scale-105'">
                <!-- Gradient overlay -->
                <div class="absolute inset-0" style="background: linear-gradient(135deg, rgba(255,255,255,0.1) 0%, transparent 50%, rgba(0,0,0,0.2) 100%);"></div>
                <!-- Vignette effect -->
                <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_center,transparent_0%,rgba(0,0,0,0.3)_100%)]"></div>
            </div>
            @endif

            <!-- Content -->
            <div class="relative h-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center">
                <div class="w-full text-center">
                    <!-- Badge with glow effect -->
                    @if($slider->subtitle)
                        <div class="inline-flex items-center gap-2.5 px-4 py-2 rounded-full glass-dark border border-white/20 mb-6 shadow-2xl shadow-primary-500/20"
                             data-aos="fade-down"
                             data-aos-delay="200">
                            <span class="w-2.5 h-2.5 bg-primary-400 rounded-full animate-pulse shadow-[0_0_10px_rgba(14,165,233,0.8)]"></span>
                            <span class="text-sm font-medium text-white/90 tracking-wide">{{ $slider->subtitle }}</span>
                        </div>
                    @endif

                    <!-- Title with gradient text effect -->
                    <h1 class="text-3xl xs:text-4xl sm:text-5xl md:text-6xl lg:text-7xl font-black text-white mb-6 leading-tight tracking-tight"
                        data-aos="fade-up"
                        data-aos-delay="300">
                        <span class="bg-gradient-to-r from-white via-white to-white/80 bg-clip-text text-transparent">{{ $slider->title }}</span>
                    </h1>

                    <!-- Description with backdrop -->
                    @if($slider->description)
                        <p class="text-lg sm:text-xl md:text-2xl text-white/85 mb-8 sm:mb-10 max-w-3xl mx-auto leading-relaxed glass-dark/50 backdrop-blur-sm p-6 rounded-2xl border border-white/10"
                           data-aos="fade-up"
                           data-aos-delay="400">
                            {{ $slider->description }}
                        </p>
                    @endif

                    <!-- CTA Buttons with modern styling -->
                    @if($slider->link_url)
                        <div class="flex flex-col sm:flex-row flex-wrap justify-center gap-4" data-aos="fade-up" data-aos-delay="500">
                            <a href="{{ $slider->link_url }}"
                               class="group relative px-8 py-4 bg-gradient-to-r from-primary-500 via-primary-600 to-accent-500 text-white font-semibold rounded-2xl hover:shadow-2xl hover:shadow-primary-500/40 transform hover:scale-105 transition-all duration-300 flex items-center justify-center gap-2 overflow-hidden">
                                <span class="absolute inset-0 bg-gradient-to-r from-accent-500 via-primary-600 to-primary-500 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></span>
                                <span class="relative flex items-center gap-2">
                                    {{ $slider->link_text ?: __('messages.hero_cta') }}
                                    <svg class="w-5 h-5 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                                    </svg>
                                </span>
                            </a>
                            <a href="{{ route('about') }}"
                               class="group px-8 py-4 glass-dark text-white font-semibold rounded-2xl hover:bg-white/15 transition-all duration-300 border border-white/20 flex items-center justify-center gap-2 hover:border-white/40">
                                <span>{{ __('messages.learn_more') }}</span>
                                <svg class="w-5 h-5 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>
                                </svg>
                            </a>
                        </div>
                    @endif
                </div>
            </div>

            </div>
        </div>
    @empty
        <!-- Default Hero with Settings -->
        <div class="absolute inset-0" style="background: linear-gradient(135deg, {{ $settings['primary_color'] ?? '#0ea5e9' }} 0%, {{ $settings['primary_color_hover'] ?? '#0284c7' }} 50%, {{ $settings['accent_color'] ?? '#d946ef' }} 100%);">
            <!-- Animated grid pattern -->
            <div class="absolute inset-0 opacity-[0.04]"
                 style="background-image:
                        linear-gradient(rgba({{ hexdec(substr($settings['primary_color'] ?? '#0ea5e9', 1, 2)) }}, {{ hexdec(substr($settings['primary_color'] ?? '#0ea5e9', 3, 2)) }}, {{ hexdec(substr($settings['primary_color'] ?? '#0ea5e9', 5, 2)) }}, 0.15) 1px, transparent 1px),
                        linear-gradient(90deg, rgba({{ hexdec(substr($settings['primary_color'] ?? '#0ea5e9', 1, 2)) }}, {{ hexdec(substr($settings['primary_color'] ?? '#0ea5e9', 3, 2)) }}, {{ hexdec(substr($settings['primary_color'] ?? '#0ea5e9', 5, 2)) }}, 0.15) 1px, transparent 1px);
                        background-size: 60px 60px;">
            </div>
            
            <!-- Animated light effects -->
            <div class="absolute inset-0 overflow-hidden pointer-events-none">
                <div class="absolute -top-40 -left-40 w-[600px] h-[600px] rounded-full blur-3xl animate-float" style="background: radial-gradient(circle, rgba(255,255,255,0.15) 0%, {{ $settings['primary_color'] ?? '#0ea5e9' }} 70%); opacity: 0.5;"></div>
                <div class="absolute -bottom-40 -right-40 w-[500px] h-[500px] rounded-full blur-3xl animate-float-delayed" style="background: radial-gradient(circle, rgba(255,255,255,0.15) 0%, {{ $settings['accent_color'] ?? '#d946ef' }} 70%); opacity: 0.5;"></div>
            </div>

            @if($useSettings && $settings->hero_background)
                <div class="absolute inset-0 bg-cover bg-center" style="background-image: url('{{ asset('storage/' . $settings->hero_background) }}')"></div>
                <div class="absolute inset-0" style="background: linear-gradient(to bottom, rgba({{ hexdec(substr($settings['dark_color'] ?? '#0f172a', 1, 2)) }}, {{ hexdec(substr($settings['dark_color'] ?? '#0f172a', 3, 2)) }}, {{ hexdec(substr($settings['dark_color'] ?? '#0f172a', 5, 2)) }}, 0.9) 0%, rgba({{ hexdec(substr($settings['dark_color'] ?? '#0f172a', 1, 2)) }}, {{ hexdec(substr($settings['dark_color'] ?? '#0f172a', 3, 2)) }}, {{ hexdec(substr($settings['dark_color'] ?? '#0f172a', 5, 2)) }}, 0.85) 50%, rgba({{ hexdec(substr($settings['dark_color'] ?? '#0f172a', 1, 2)) }}, {{ hexdec(substr($settings['dark_color'] ?? '#0f172a', 3, 2)) }}, {{ hexdec(substr($settings['dark_color'] ?? '#0f172a', 5, 2)) }}, 0.95) 100%);"></div>
            @endif

            <!-- Gradient overlay -->
            <div class="absolute inset-0" style="background: linear-gradient(135deg, rgba({{ hexdec(substr($settings['primary_color'] ?? '#0ea5e9', 1, 2)) }}, {{ hexdec(substr($settings['primary_color'] ?? '#0ea5e9', 3, 2)) }}, {{ hexdec(substr($settings['primary_color'] ?? '#0ea5e9', 5, 2)) }}, 0.5) 0%, transparent 50%, rgba({{ hexdec(substr($settings['accent_color'] ?? '#d946ef', 1, 2)) }}, {{ hexdec(substr($settings['accent_color'] ?? '#d946ef', 3, 2)) }}, {{ hexdec(substr($settings['accent_color'] ?? '#d946ef', 5, 2)) }}, 0.3) 100%);"></div>

            <div class="relative h-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center">
                <div class="w-full text-center">
                    @if($settings->hero_subtitle)
                        <div class="inline-flex items-center gap-2.5 px-4 py-2 rounded-full glass-dark border border-white/20 mb-6 shadow-2xl shadow-primary-500/20"
                             data-aos="fade-down"
                             data-aos-delay="200">
                            <span class="w-2.5 h-2.5 bg-primary-400 rounded-full animate-pulse shadow-[0_0_10px_rgba(14,165,233,0.8)]"></span>
                            <span class="text-sm font-medium text-white/90 tracking-wide">{{ $settings->hero_subtitle }}</span>
                        </div>
                    @else
                        <div class="inline-flex items-center gap-2.5 px-4 py-2 rounded-full glass-dark border border-white/20 mb-6 shadow-2xl shadow-primary-500/20"
                             data-aos="fade-down"
                             data-aos-delay="200">
                            <span class="w-2.5 h-2.5 bg-primary-400 rounded-full animate-pulse shadow-[0_0_10px_rgba(14,165,233,0.8)]"></span>
                            <span class="text-sm font-medium text-white tracking-wide">Welcome to {{ $settings->site_name }}</span>
                        </div>
                    @endif

                    <h1 class="text-3xl xs:text-4xl sm:text-5xl md:text-6xl lg:text-7xl font-black text-white mb-6 leading-tight tracking-tight"
                        data-aos="fade-up"
                        data-aos-delay="300">
                        <span class="bg-gradient-to-r from-white via-white to-white/90 bg-clip-text text-transparent">
                            {!! $settings->hero_title ?? 'Transform Your <span class="bg-gradient-to-r from-primary-300 to-accent-300 bg-clip-text text-transparent">Digital Future</span>' !!}
                        </span>
                    </h1>

                    <p class="text-base sm:text-lg md:text-xl text-white/90 mb-8 sm:mb-10 max-w-3xl mx-auto leading-relaxed glass-dark/50 backdrop-blur-sm p-6 rounded-2xl border border-white/10"
                       data-aos="fade-up"
                       data-aos-delay="400">
                        {{ $settings->hero_description ?? 'Kami menciptakan solusi digital inovatif yang membantu bisnis Anda berkembang di era modern.' }}
                    </p>

                    <div class="flex flex-col sm:flex-row flex-wrap justify-center gap-4" data-aos="fade-up" data-aos-delay="500">
                        <a href="{{ $settings->hero_cta_link ?? route('contact') }}"
                           class="group relative px-8 py-4 bg-gradient-to-r from-primary-500 via-primary-600 to-accent-500 text-white font-semibold rounded-2xl hover:shadow-2xl hover:shadow-primary-500/40 transform hover:scale-105 transition-all duration-300 flex items-center justify-center gap-2 overflow-hidden">
                            <span class="absolute inset-0 bg-gradient-to-r from-accent-500 via-primary-600 to-primary-500 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></span>
                            <span class="relative flex items-center gap-2">
                                {{ $settings->hero_cta_text ?? __('messages.get_started') }}
                                <svg class="w-5 h-5 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                                </svg>
                            </span>
                        </a>
                        <a href="{{ route('portfolio') }}"
                           class="group px-8 py-4 glass-dark text-white font-semibold rounded-2xl hover:bg-white/15 transition-all duration-300 border border-white/20 flex items-center justify-center gap-2 hover:border-white/40">
                            <span>{{ __('messages.view_all') }} {{ __('messages.portfolio') }}</span>
                            <svg class="w-5 h-5 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Scroll Indicator -->
            <div class="absolute bottom-6 sm:bottom-10 left-0 right-0 z-10 flex justify-center"
                 data-aos="fade-up"
                 data-aos-delay="800">
                <div class="flex flex-col items-center gap-2 text-white/60">
                    <span class="text-xs sm:text-sm font-medium tracking-wider uppercase">Scroll to explore</span>
                    <div class="w-6 h-10 border-2 border-white/30 rounded-full flex justify-center pt-2 backdrop-blur-sm">
                        <div class="w-1.5 h-3 bg-gradient-to-b from-white to-white/60 rounded-full animate-bounce"></div>
                    </div>
                </div>
            </div>
        </div>
    @endforelse

    <!-- Navigation Dots -->
    @if(count($sliders) > 1)
        <div class="absolute bottom-4 sm:bottom-10 right-1/2 translate-x-1/2 sm:right-10 sm:translate-x-0 flex gap-2 sm:gap-3 z-10">
            @foreach($sliders as $index => $slider)
                <button @click="activeSlide = {{ $index }}"
                        class="group relative w-10 h-10 sm:w-12 sm:h-12 rounded-full transition-all duration-500 ease-out overflow-hidden glass-dark border border-white/20 hover:border-white/40"
                        :class="activeSlide === {{ $index }} ? 'bg-white shadow-2xl shadow-primary-500/30 scale-110' : 'bg-white/10 hover:bg-white/20'">
                    <span class="absolute inset-0 flex items-center justify-center">
                        <span class="w-2.5 h-2.5 rounded-full transition-all duration-500 ease-out"
                              :class="activeSlide === {{ $index }} ? 'bg-gradient-to-r from-primary-500 to-accent-500 scale-125 shadow-[0_0_10px_rgba(14,165,233,0.8)]' : 'bg-white/60'"></span>
                    </span>
                </button>
            @endforeach
        </div>
    @endif

    <!-- Navigation Arrows -->
    @if(count($sliders) > 1)
        <button @click="activeSlide = (activeSlide - 1 + {{ count($sliders) }}) % {{ count($sliders) }}"
                class="hidden sm:block absolute left-6 top-1/2 -translate-y-1/2 p-4 glass-dark rounded-full hover:bg-white/20 transition-all duration-500 ease-out group z-10 border border-white/20 hover:border-white/40 hover:shadow-2xl hover:shadow-primary-500/20"
                data-aos="fade-right"
                data-aos-delay="1000">
            <svg class="w-6 h-6 text-white group-hover:-translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/>
            </svg>
        </button>
        <button @click="activeSlide = (activeSlide + 1) % {{ count($sliders) }}"
                class="hidden sm:block absolute right-6 top-1/2 -translate-y-1/2 p-4 glass-dark rounded-full hover:bg-white/20 transition-all duration-500 ease-out group z-10 border border-white/20 hover:border-white/40 hover:shadow-2xl hover:shadow-primary-500/20"
                data-aos="fade-left"
                data-aos-delay="1000">
            <svg class="w-6 h-6 text-white group-hover:translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/>
            </svg>
        </button>
    @endif
</section>

@else
    <!-- STATIC MODERN GRID MODE -->
    <section class="relative min-h-screen overflow-hidden pt-20" style="background: linear-gradient(135deg, {{ $settings['primary_color'] ?? '#0ea5e9' }} 0%, {{ $settings['primary_color_hover'] ?? '#0284c7' }} 50%, {{ $settings['accent_color'] ?? '#d946ef' }} 100%);">
        <!-- Background Effects -->
        <div class="absolute inset-0 mesh-gradient"></div>
        <div class="absolute inset-0 opacity-[0.04]"
             style="background-image:
                    linear-gradient(rgba({{ hexdec(substr($settings['primary_color'] ?? '#0ea5e9', 1, 2)) }}, {{ hexdec(substr($settings['primary_color'] ?? '#0ea5e9', 3, 2)) }}, {{ hexdec(substr($settings['primary_color'] ?? '#0ea5e9', 5, 2)) }}, 0.15) 1px, transparent 1px),
                    linear-gradient(90deg, rgba({{ hexdec(substr($settings['primary_color'] ?? '#0ea5e9', 1, 2)) }}, {{ hexdec(substr($settings['primary_color'] ?? '#0ea5e9', 3, 2)) }}, {{ hexdec(substr($settings['primary_color'] ?? '#0ea5e9', 5, 2)) }}, 0.15) 1px, transparent 1px);
                    background-size: 60px 60px;">
        </div>

        <!-- Animated Orbs -->
        <div class="absolute inset-0 overflow-hidden pointer-events-none">
            <div class="absolute -top-40 -left-40 w-[700px] h-[700px] rounded-full blur-3xl animate-float" style="background: radial-gradient(circle, rgba(255,255,255,0.15) 0%, {{ $settings['primary_color'] ?? '#0ea5e9' }} 70%); opacity: 0.5;"></div>
            <div class="absolute -bottom-40 -right-40 w-[600px] h-[600px] rounded-full blur-3xl animate-float-delayed" style="background: radial-gradient(circle, rgba(255,255,255,0.15) 0%, {{ $settings['accent_color'] ?? '#d946ef' }} 70%); opacity: 0.5;"></div>
            <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[400px] h-[400px] rounded-full blur-3xl animate-pulse-slow" style="background: radial-gradient(circle, rgba(255,255,255,0.2) 0%, {{ $settings['primary_color'] ?? '#0ea5e9' }} 70%); opacity: 0.4;"></div>
        </div>

        @if($useSettings && $settings->hero_background)
            <div class="absolute inset-0 bg-cover bg-center opacity-20" style="background-image: url('{{ asset('storage/' . $settings->hero_background) }}')"></div>
            <div class="absolute inset-0" style="background: linear-gradient(to bottom, rgba({{ hexdec(substr($settings['dark_color'] ?? '#0f172a', 1, 2)) }}, {{ hexdec(substr($settings['dark_color'] ?? '#0f172a', 3, 2)) }}, {{ hexdec(substr($settings['dark_color'] ?? '#0f172a', 5, 2)) }}, 0.9) 0%, rgba({{ hexdec(substr($settings['dark_color'] ?? '#0f172a', 1, 2)) }}, {{ hexdec(substr($settings['dark_color'] ?? '#0f172a', 3, 2)) }}, {{ hexdec(substr($settings['dark_color'] ?? '#0f172a', 5, 2)) }}, 0.85) 50%, rgba({{ hexdec(substr($settings['dark_color'] ?? '#0f172a', 1, 2)) }}, {{ hexdec(substr($settings['dark_color'] ?? '#0f172a', 3, 2)) }}, {{ hexdec(substr($settings['dark_color'] ?? '#0f172a', 5, 2)) }}, 0.95) 100%);"></div>
        @endif

        <div class="relative h-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-2 gap-8 lg:gap-12 h-full min-h-screen items-center">
                <!-- Left Column: Content -->
                <div class="flex flex-col justify-center order-1 lg:order-1">
                    <div class="w-full text-center lg:text-left">
                        @if($settings->hero_subtitle)
                            <div class="inline-flex items-center gap-2.5 px-4 py-2 rounded-full glass-dark border border-white/20 mb-6 shadow-2xl shadow-primary-500/20"
                                 data-aos="fade-right"
                                 data-aos-delay="200">
                                <span class="w-2.5 h-2.5 bg-primary-400 rounded-full animate-pulse shadow-[0_0_10px_rgba(14,165,233,0.8)]"></span>
                                <span class="text-sm font-medium text-white/90 tracking-wide">{{ $settings->hero_subtitle }}</span>
                            </div>
                        @else
                            <div class="inline-flex items-center gap-2.5 px-4 py-2 rounded-full glass-dark border border-white/20 mb-6 shadow-2xl shadow-primary-500/20"
                                 data-aos="fade-right"
                                 data-aos-delay="200">
                                <span class="w-2.5 h-2.5 bg-primary-400 rounded-full animate-pulse shadow-[0_0_10px_rgba(14,165,233,0.8)]"></span>
                                <span class="text-sm font-medium text-white tracking-wide">Welcome to {{ $settings->site_name }}</span>
                            </div>
                        @endif

                        <h1 class="text-4xl xs:text-5xl sm:text-6xl md:text-7xl lg:text-8xl font-black text-white mb-6 leading-tight tracking-tight"
                            data-aos="fade-right"
                            data-aos-delay="300">
                            <span class="bg-gradient-to-r from-white via-white to-white/90 bg-clip-text text-transparent">
                                {!! $settings->hero_title ?? 'Transform Your <span class="bg-gradient-to-r from-primary-300 to-accent-300 bg-clip-text text-transparent">Digital Future</span>' !!}
                            </span>
                        </h1>

                        <p class="text-base sm:text-lg md:text-xl text-white/90 mb-8 sm:mb-10 max-w-2xl mx-auto lg:mx-0 leading-relaxed glass-dark/50 backdrop-blur-sm p-6 rounded-2xl border border-white/10"
                           data-aos="fade-right"
                           data-aos-delay="400">
                            {{ $settings->hero_description ?? 'Kami menciptakan solusi digital inovatif yang membantu bisnis Anda berkembang di era modern.' }}
                        </p>

                        <div class="flex flex-col sm:flex-row flex-wrap justify-center lg:justify-start gap-4" data-aos="fade-right" data-aos-delay="500">
                            <a href="{{ $settings->hero_cta_link ?? route('contact') }}"
                               class="group relative px-8 py-4 bg-gradient-to-r from-primary-500 via-primary-600 to-accent-500 text-white font-semibold rounded-2xl hover:shadow-2xl hover:shadow-primary-500/40 transform hover:scale-105 transition-all duration-300 flex items-center justify-center gap-2 overflow-hidden">
                                <span class="absolute inset-0 bg-gradient-to-r from-accent-500 via-primary-600 to-primary-500 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></span>
                                <span class="relative flex items-center gap-2">
                                    {{ $settings->hero_cta_text ?? __('messages.get_started') }}
                                    <svg class="w-5 h-5 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                                    </svg>
                                </span>
                            </a>
                            <a href="{{ route('portfolio') }}"
                               class="group px-8 py-4 glass-dark text-white font-semibold rounded-2xl hover:bg-white/15 transition-all duration-300 border border-white/20 flex items-center justify-center gap-2 hover:border-white/40">
                                <span>{{ __('messages.view_all') }} {{ __('messages.portfolio') }}</span>
                                <svg class="w-5 h-5 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Animated Visuals -->
                <div class="flex items-center justify-center order-2 lg:order-2 relative" data-aos="fade-left" data-aos-delay="400">
                    <div class="relative w-full max-w-lg aspect-square">
                        <!-- Background Container with Glass Effect -->
                        <div class="absolute inset-0 bg-white/5 backdrop-blur-xl rounded-3xl border border-white/10 shadow-2xl"></div>
                        
                        <!-- Animated Ring System -->
                        <div class="absolute inset-0 flex items-center justify-center">
                            <!-- Outer Ring -->
                            <div class="absolute w-full h-full border-2 border-white/40 rounded-full animate-[spin_20s_linear_infinite]"></div>

                            <!-- Second Ring -->
                            <div class="absolute w-[85%] h-[85%] border-2 border-white/50 rounded-full animate-[spin_15s_linear_infinite_reverse]"></div>

                            <!-- Third Ring -->
                            <div class="absolute w-[70%] h-[70%] border-2 border-white/60 rounded-full animate-[spin_12s_linear_infinite]"></div>

                            <!-- Fourth Ring -->
                            <div class="absolute w-[55%] h-[55%] border-2 border-white/70 rounded-full animate-[spin_10s_linear_infinite_reverse]"></div>

                            <!-- Center Glow -->
                            <div class="absolute w-[40%] h-[40%] bg-gradient-radial from-white/60 to-white/30 rounded-full blur-2xl animate-pulse-slow"></div>

                            <!-- Center Icon/Logo -->
                            <div class="absolute w-[30%] h-[30%] bg-gradient-to-br from-primary-500 via-primary-600 to-accent-500 rounded-2xl flex items-center justify-center shadow-2xl shadow-primary-500/50 animate-float">
                                <svg class="w-12 h-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                </svg>
                            </div>

                            <!-- Orbiting Dots -->
                            <div class="absolute w-full h-full animate-[spin_8s_linear_infinite]">
                                <div class="absolute top-0 left-1/2 -translate-x-1/2 w-4 h-4 rounded-full shadow-[0_0_20px_rgba(255,255,255,0.8)]" style="background-color: {{ $settings['primary_color'] ?? '#0ea5e9' }};"></div>
                            </div>

                            <div class="absolute w-[80%] h-[80%] animate-[spin_12s_linear_infinite_reverse]">
                                <div class="absolute bottom-0 left-1/2 -translate-x-1/2 w-3 h-3 rounded-full shadow-[0_0_15px_rgba(255,255,255,0.8)]" style="background-color: {{ $settings['accent_color'] ?? '#d946ef' }};"></div>
                            </div>

                            <div class="absolute w-[60%] h-[60%] animate-[spin_10s_linear_infinite]">
                                <div class="absolute top-0 left-1/2 -translate-x-1/2 w-2.5 h-2.5 rounded-full shadow-[0_0_12px_rgba(255,255,255,0.6)]" style="background-color: {{ $settings['primary_color'] ?? '#0ea5e9' }};"></div>
                            </div>
                        </div>

                        <!-- Floating Code Cards -->
                        <div class="absolute top-10 right-0 bg-white/10 backdrop-blur-md rounded-xl p-4 border border-white/20 shadow-2xl animate-float" style="animation-delay: 0.5s;">
                            <div class="flex items-center gap-2">
                                <div class="w-3 h-3 rounded-full bg-red-500"></div>
                                <div class="w-3 h-3 rounded-full bg-yellow-500"></div>
                                <div class="w-3 h-3 rounded-full bg-green-500"></div>
                            </div>
                            <div class="mt-2 space-y-1">
                                <div class="w-24 h-2 bg-white/60 rounded"></div>
                                <div class="w-16 h-2 bg-white/50 rounded"></div>
                                <div class="w-20 h-2 bg-white/40 rounded"></div>
                            </div>
                        </div>

                        <div class="absolute bottom-20 left-0 bg-white/10 backdrop-blur-md rounded-xl p-4 border border-white/20 shadow-2xl animate-float-delayed">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-primary-500 via-primary-600 to-accent-500 flex items-center justify-center shadow-lg">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                    </svg>
                                </div>
                                <div>
                                    <div class="text-sm font-semibold text-white">Quality First</div>
                                    <div class="text-xs text-white/60">100% Guaranteed</div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Corner Decorations -->
                        <div class="absolute -top-4 -left-4 w-20 h-20 border-l-4 border-t-4 border-white/60 rounded-tl-3xl"></div>
                        <div class="absolute -bottom-4 -right-4 w-20 h-20 border-r-4 border-b-4 border-white/60 rounded-br-3xl"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endif
