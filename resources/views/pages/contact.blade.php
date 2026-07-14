@extends('layouts.app')

@section('title', __('messages.contact'))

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
                    {{ __('messages.contact_us') ?? 'Contact Us' }}
                </span>
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold text-white mb-6 leading-tight" data-aos="fade-up" data-aos-delay="100">
                    {{ $settings->contact_page_title ?? __('messages.contact_title') }}
                </h1>
                <p class="text-xl text-white/80 leading-relaxed" data-aos="fade-up" data-aos-delay="200">
                    {{ $settings->contact_page_subtitle ?? __('messages.contact_subtitle') ?? 'Kami siap membantu kebutuhan digital Anda' }}
                </p>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="py-20 lg:py-24 relative">
        @php
            // Get contact info from settings (matching database keys)
            $contactEmail = $settings->email ?? 'arief@globalcctv.web.id';
            $contactPhone = $settings->phone ?? '082352818010';
            $contactAddress = $settings->address ?? 'Jl. Benua Anyar RT.07 No.27, Banjarmasin';
            $contactWhatsapp = $settings->whatsapp ?? '6282352818010';

            // Social settings
            $socialTwitter = $settings->twitter ?? '';
            $socialFacebook = $settings->facebook ?? '';
            $socialLinkedin = $settings->linkedin ?? '';
            $socialInstagram = $settings->instagram ?? '';
            $socialGithub = $settings->github ?? '';

            // Map settings
            $mapEnabled = $settings->map_enabled ?? true;
            $mapEmbedUrl = $settings->map_embed_url ?? '';
            $mapHeight = $settings->map_height ?? '450px';
        @endphp
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-3 gap-8 lg:gap-12">
                <!-- Contact Info -->
                <div class="lg:col-span-1 space-y-6" data-aos="fade-right">
                    <!-- Address -->
                    @if($contactAddress)
                    <div class="group p-6 bg-white rounded-3xl shadow-lg hover:shadow-xl transition-all duration-300">
                        <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-primary-500 to-accent-500 flex items-center justify-center mb-4 transform group-hover:scale-110 transition-transform duration-300">
                            <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </div>
                        <h3 class="text-lg font-bold text-dark-900 mb-2">Address</h3>
                        <p class="text-dark-500">{{ $contactAddress }}</p>
                    </div>
                    @endif

                    <!-- Email -->
                    @if($contactEmail)
                    <div class="group p-6 bg-white rounded-3xl shadow-lg hover:shadow-xl transition-all duration-300">
                        <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-primary-500 to-accent-500 flex items-center justify-center mb-4 transform group-hover:scale-110 transition-transform duration-300">
                            <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <h3 class="text-lg font-bold text-dark-900 mb-2">Email</h3>
                        <a href="mailto:{{ $contactEmail }}" class="text-dark-500 hover:text-primary-500 transition-colors">{{ $contactEmail }}</a>
                    </div>
                    @endif

                    <!-- Phone -->
                    @if($contactPhone)
                    <div class="group p-6 bg-white rounded-3xl shadow-lg hover:shadow-xl transition-all duration-300">
                        <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-primary-500 to-accent-500 flex items-center justify-center mb-4 transform group-hover:scale-110 transition-transform duration-300">
                            <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                            </svg>
                        </div>
                        <h3 class="text-lg font-bold text-dark-900 mb-2">Phone</h3>
                        <a href="tel:{{ str_replace([' ', '-'], '', $contactPhone) }}" class="text-dark-500 hover:text-primary-500 transition-colors">{{ $contactPhone }}</a>
                    </div>
                    @endif




                </div>

                <!-- WhatsApp CTA Panel -->
                <div class="lg:col-span-2" data-aos="fade-left">
                    <div class="relative rounded-3xl overflow-hidden shadow-2xl h-full min-h-96">
                        <!-- Dark gradient background matching hero -->
                        <div class="absolute inset-0 bg-gradient-to-br from-dark-900 via-primary-900 to-dark-900"></div>
                        <div class="absolute top-0 right-0 w-80 h-80 bg-primary-500 rounded-full blur-3xl opacity-25"></div>
                        <div class="absolute bottom-0 left-0 w-64 h-64 bg-accent-500 rounded-full blur-3xl opacity-25"></div>

                        <!-- Content -->
                        <div class="relative z-10 flex flex-col items-center justify-center h-full text-center p-10 lg:p-16 space-y-8">
                            <!-- WhatsApp Icon -->
                            <div class="w-24 h-24 bg-green-500 rounded-full flex items-center justify-center shadow-2xl shadow-green-500/40 animate-pulse">
                                <svg class="w-14 h-14 text-white" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                                </svg>
                            </div>

                            <!-- Heading -->
                            <div>
                                <h2 class="text-3xl md:text-4xl font-bold text-white mb-3">
                                    Hubungi Kami via WhatsApp
                                </h2>
                                <p class="text-white/70 text-lg leading-relaxed max-w-md mx-auto">
                                    Konsultasikan kebutuhan sistem keamanan Anda langsung dengan tim kami. Respon cepat, layanan profesional.
                                </p>
                            </div>

                            <!-- Features -->
                            <div class="grid grid-cols-3 gap-4 w-full max-w-sm">
                                <div class="text-center">
                                    <div class="text-2xl font-bold text-primary-400">Cepat</div>
                                    <div class="text-xs text-white/60 mt-1">Respon Kilat</div>
                                </div>
                                <div class="text-center border-x border-white/20">
                                    <div class="text-2xl font-bold text-primary-400">Gratis</div>
                                    <div class="text-xs text-white/60 mt-1">Konsultasi</div>
                                </div>
                                <div class="text-center">
                                    <div class="text-2xl font-bold text-primary-400">24/7</div>
                                    <div class="text-xs text-white/60 mt-1">Siap Membantu</div>
                                </div>
                            </div>

                            <!-- WhatsApp Button -->
                            <a href="https://wa.me/{{ str_replace([' ', '-', '+'], '', $contactWhatsapp ?? '6282352818010') }}?text=Halo%20Global%20CCTV%2C%20saya%20ingin%20berkonsultasi%20mengenai%20sistem%20keamanan"
                               target="_blank"
                               class="group inline-flex items-center gap-4 px-10 py-5 bg-green-500 hover:bg-green-400 text-white text-xl font-bold rounded-2xl shadow-2xl shadow-green-500/40 transform hover:scale-105 transition-all duration-300">
                                <svg class="w-7 h-7" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                                </svg>
                                <span>Chat WhatsApp Sekarang</span>
                                <svg class="w-6 h-6 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                                </svg>
                            </a>

                            <!-- Phone number display -->
                            <p class="text-white/50 text-sm">
                                {{ $contactWhatsapp ?? '082352818010' }}
                            </p>
                        </div>
                    </div>
                </div>
        </div>

        <!-- Map Section -->
        @if($mapEnabled && $mapEmbedUrl)
        <div class="mt-12" data-aos="fade-up">
            <div class="rounded-3xl overflow-hidden shadow-2xl border border-dark-100">
                <iframe src="{{ $mapEmbedUrl }}"
                    width="100%"
                    height="400"
                    style="border:0;"
                    allowfullscreen=""
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"
                    class="w-full">
                </iframe>
            </div>
            <div class="mt-3 text-center">
                <a href="https://maps.google.com/?q=-3.309833,114.608222"
                   target="_blank"
                   class="inline-flex items-center gap-2 text-sm text-primary-600 hover:text-primary-700 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    <span>3°18'35.4"S 114°36'29.6"E - Buka di Google Maps</span>
                </a>
        </div>
        @endif
    </section>

    <x-footer />
@endsection
