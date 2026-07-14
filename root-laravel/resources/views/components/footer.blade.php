<footer class="relative bg-dark-900 text-white pt-20 pb-10 overflow-hidden">
    @php
        $footerSiteName = \App\Models\Setting::get('site_name', 'ComProf');
        $footerLogo = \App\Models\Setting::get('logo_footer', '');
        $footerDesc = \App\Models\Setting::get('site_description', '');

        $footerEmail = \App\Models\Setting::get('email', 'arief@globalcctv.web.id');
        $footerPhone = \App\Models\Setting::get('phone', '082352818010');
        $footerAddress = \App\Models\Setting::get('address', 'Jl. Benua Anyar RT.07 No.27, Banjarmasin');

        $socialFacebook = \App\Models\Setting::get('social_facebook', '');
        $socialInstagram = \App\Models\Setting::get('social_instagram', '');

        // Google Maps embed - Jl. Benua Anyar No.27 Banjarmasin
        $mapsEmbedUrl = 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3983.1152790759963!2d114.5872380749647!3d-3.3204863395645775!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2de421f99c62a831%3A0xacdb2ccb97df400!2sBenua%20Anyar%2C%20Banjarmasin%20Timur%2C%20Kota%20Banjarmasin%2C%20Kalimantan%20Selatan!5e0!3m2!1sid!2sid!4v1';
        
        // Evidence images
        $buktiImages = ['BUKTI 1.jpg','BUKTI 2.jpg','BUKTI 3.jpg','BUKTI 4.jpg','BUKTI 5.jpg','BUKTI 6.jpg','BUKTI 7.jpg','BUKTI 8.jpg'];
    @endphp

    <!-- Background Decorations -->
    <div class="absolute inset-0 opacity-5" style="background-image: radial-gradient(circle at 1px 1px, rgba(15, 23, 42, 0.3) 1px, transparent 0); background-size: 40px 40px;"></div>
    <div class="absolute top-0 left-1/4 w-96 h-96 bg-primary-500 rounded-full blur-3xl opacity-10"></div>
    <div class="absolute bottom-0 right-1/4 w-80 h-80 bg-accent-500 rounded-full blur-3xl opacity-10"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
        <!-- Main Footer Content -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10 mb-16">
            <!-- Company Info -->
            <div class="lg:col-span-1" data-aos="fade-right" data-aos-delay="100">
                <!-- Logo -->
                <div class="mb-4">
                    @if($footerLogo && file_exists(public_path('uploads/' . $footerLogo)))
                        <img src="{{ asset('uploads/' . $footerLogo) }}" alt="{{ $footerSiteName }}" class="h-12 w-auto object-contain">
                    @else
                        <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-primary-500 to-accent-500 flex items-center justify-center shadow-lg glow">
                            <span class="text-white font-bold text-xl">{{ substr($footerSiteName, 0, 1) }}</span>
                        </div>
                    @endif
                </div>

                <!-- Name -->
                <p class="text-white font-bold text-base mb-2">{{ $footerSiteName }}</p>

                <!-- Description -->
                <p class="text-white/60 text-sm leading-relaxed mb-5">
                    {{ $footerDesc ?: 'Spesialis pengadaan dan pemasangan sistem keamanan elektronik terpercaya di Kalimantan Selatan. Dealer resmi CCTV dengan pengalaman lebih dari 10 tahun.' }}
                </p>

                <!-- Social Links -->
                <div class="flex space-x-3">
                    @if($socialFacebook)
                    <a href="{{ $socialFacebook }}" target="_blank" class="group w-9 h-9 rounded-xl bg-gradient-to-br from-primary-500 to-accent-500 flex items-center justify-center hover:shadow-xl hover:shadow-primary-500/40 transition-all duration-300 transform hover:scale-110">
                        <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                    </a>
                    @endif
                    @if($socialInstagram)
                    <a href="{{ $socialInstagram }}" target="_blank" class="group w-9 h-9 rounded-xl bg-gradient-to-br from-primary-500 to-accent-500 flex items-center justify-center hover:shadow-xl hover:shadow-primary-500/40 transition-all duration-300 transform hover:scale-110">
                        <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073z"/></svg>
                    </a>
                    @endif
                </div>
            </div>

            <!-- Quick Links -->
            <div data-aos="fade-up" data-aos-delay="200">
                <h4 class="text-lg font-bold mb-6 flex items-center gap-2">
                    <span class="w-1 h-6 bg-gradient-to-b from-primary-500 to-accent-500 rounded-full"></span>
                    Menu
                </h4>
                <ul class="space-y-3">
                    <li><a href="{{ route('home') }}" class="text-white/80 hover:text-primary-400 transition-colors duration-300 flex items-center gap-2 group"><svg class="w-4 h-4 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg> Beranda</a></li>
                    <li><a href="{{ route('about') }}" class="text-white/80 hover:text-primary-400 transition-colors duration-300 flex items-center gap-2 group"><svg class="w-4 h-4 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg> Tentang</a></li>
                    <li><a href="{{ route('services') }}" class="text-white/80 hover:text-primary-400 transition-colors duration-300 flex items-center gap-2 group"><svg class="w-4 h-4 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg> Layanan</a></li>
                    <li><a href="{{ route('technologies') }}" class="text-white/80 hover:text-primary-400 transition-colors duration-300 flex items-center gap-2 group"><svg class="w-4 h-4 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg> Produk Kami</a></li>
                    <li><a href="{{ route('portfolio') }}" class="text-white/80 hover:text-primary-400 transition-colors duration-300 flex items-center gap-2 group"><svg class="w-4 h-4 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg> Portfolio</a></li>
                    <li><a href="{{ route('contact') }}" class="text-white/80 hover:text-primary-400 transition-colors duration-300 flex items-center gap-2 group"><svg class="w-4 h-4 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg> Kontak</a></li>
                </ul>
            </div>

            <!-- Layanan -->
            <div data-aos="fade-up" data-aos-delay="300">
                <h4 class="text-lg font-bold mb-6 flex items-center gap-2">
                    <span class="w-1 h-6 bg-gradient-to-b from-primary-500 to-accent-500 rounded-full"></span>
                    Layanan
                </h4>
                <ul class="space-y-3">
                    <li><a href="{{ route('services') }}" class="text-white/80 hover:text-primary-400 transition-colors duration-300 flex items-center gap-2 group"><svg class="w-4 h-4 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg> CCTV & Surveillance</a></li>
                    <li><a href="{{ route('services') }}" class="text-white/80 hover:text-primary-400 transition-colors duration-300 flex items-center gap-2 group"><svg class="w-4 h-4 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg> Access Control</a></li>
                    <li><a href="{{ route('services') }}" class="text-white/80 hover:text-primary-400 transition-colors duration-300 flex items-center gap-2 group"><svg class="w-4 h-4 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg> Alarm Sistem</a></li>
                    <li><a href="{{ route('services') }}" class="text-white/80 hover:text-primary-400 transition-colors duration-300 flex items-center gap-2 group"><svg class="w-4 h-4 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg> Jaringan IT</a></li>
                    <li><a href="{{ route('services') }}" class="text-white/80 hover:text-primary-400 transition-colors duration-300 flex items-center gap-2 group"><svg class="w-4 h-4 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg> Maintenance</a></li>
                </ul>
            </div>

            <!-- Contact Info -->
            <div data-aos="fade-left" data-aos-delay="400">
                <h4 class="text-lg font-bold mb-6 flex items-center gap-2">
                    <span class="w-1 h-6 bg-gradient-to-b from-primary-500 to-accent-500 rounded-full"></span>
                    Kontak
                </h4>
                <ul class="space-y-4">
                    @if($footerAddress)
                    <li class="flex items-start gap-3">
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-primary-500 to-accent-500 flex items-center justify-center flex-shrink-0 shadow-lg shadow-primary-500/30">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        </div>
                        <span class="text-white/80 text-sm">{{ $footerAddress }}</span>
                    </li>
                    @endif
                    @if($footerEmail)
                    <li class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-primary-500 to-accent-500 flex items-center justify-center flex-shrink-0 shadow-lg shadow-primary-500/30">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        </div>
                        <a href="mailto:{{ $footerEmail }}" class="text-white/80 hover:text-primary-400 transition-colors text-sm">{{ $footerEmail }}</a>
                    </li>
                    @endif
                    @if($footerPhone)
                    <li class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-primary-500 to-accent-500 flex items-center justify-center flex-shrink-0 shadow-lg shadow-primary-500/30">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                        </div>
                        <a href="tel:{{ str_replace([' ', '-'], '', $footerPhone) }}" class="text-white/80 hover:text-primary-400 transition-colors text-sm">{{ $footerPhone }}</a>
                    </li>
                    @endif
                </ul>
            </div>
        </div>

        <!-- Google Maps Full Width -->
        <div class="mb-8 rounded-2xl overflow-hidden shadow-lg border border-white/10" data-aos="fade-up">
            <iframe 
                src="{{ $mapsEmbedUrl }}"
                width="100%" 
                height="350" 
                style="border:0;" 
                allowfullscreen="" 
                loading="lazy" 
                referrerpolicy="no-referrer-when-downgrade"
                class="grayscale opacity-80 hover:opacity-100 transition-opacity duration-300">
            </iframe>
        </div>

        <!-- Bottom Bar -->
        <div class="pt-8 border-t border-white/10">
            <div class="flex flex-col md:flex-row justify-between items-center gap-4">
                <p class="text-white/80 text-sm text-center md:text-left">
                    &copy; {{ date('Y') }} {{ $footerSiteName }}. All Rights Reserved.
                </p>
                <div class="flex gap-6">
                    <a href="{{ route('contact') }}" class="text-white/80 hover:text-primary-400 text-sm transition-colors duration-300">Hubungi Kami</a>
                    <a href="{{ route('admin.login') }}" class="text-white/80 hover:text-primary-400 text-sm transition-colors duration-300">Admin</a>
                </div>
            </div>
        </div>
    </div>
</footer>
