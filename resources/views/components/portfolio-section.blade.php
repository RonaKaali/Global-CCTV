@props(['portfolios' => [], 'settings' => null])

<section id="portfolio" class="py-24 lg:py-32 relative overflow-hidden bg-dark-50">
    <!-- Background Decorations -->
    <div class="absolute top-0 right-0 w-96 h-96 bg-primary-200 rounded-full blur-3xl opacity-20"></div>
    <div class="absolute bottom-0 left-0 w-80 h-80 bg-accent-200 rounded-full blur-3xl opacity-20"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
        <!-- Section Header -->
        <div class="text-center mb-16 lg:mb-24" data-aos="fade-up">
            <span class="inline-block px-4 py-2 rounded-full bg-primary-100 text-primary-700 text-sm font-semibold mb-4">
                {{ $settings->portfolio_title ?? __('messages.our_portfolio') ?? 'Our Portfolio' }}
            </span>
            <h2 class="text-4xl md:text-5xl lg:text-6xl font-bold text-dark-900 mb-6">
                {{ $settings->portfolio_subtitle ?? __('messages.portfolio_title') ?? 'Featured Work' }}
            </h2>
            <p class="text-xl text-dark-500 max-w-3xl mx-auto">
                {{ $settings->portfolio_cta_description ?? __('messages.portfolio_subtitle') ?? 'Proyek-proyek terbaik yang telah kami selesaikan' }}
            </p>
        </div>

        <!-- Portfolio Grid -->
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-8">
            @forelse($portfolios as $portfolio)
                <div class="group" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                    <div class="relative bg-white rounded-3xl overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-500">
                        <!-- Image Container -->
                        <div class="relative aspect-video overflow-hidden">
                            <div class="absolute inset-0 bg-gradient-to-t from-dark-900/80 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500 z-10"></div>
                            
                            @if($portfolio->image && file_exists(public_path('uploads/' . $portfolio->image)))
                                <img src="{{ asset('uploads/' . $portfolio->image) }}"
                                     alt="{{ $portfolio->title }}"
                                     class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-700">
                            @else
                                <div class="w-full h-full bg-gradient-to-br from-primary-500 to-accent-500 flex items-center justify-center">
                                    <svg class="w-16 h-16 text-white/40" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                </div>
                            @endif

                            <!-- Overlay Content -->
                            <div class="absolute inset-0 flex items-end p-6 opacity-0 group-hover:opacity-100 transition-opacity duration-500 z-20">
                                <a href="{{ route('portfolio.show', $portfolio->slug) }}"
                                   class="w-full px-6 py-3 bg-white/90 backdrop-blur-sm text-dark-900 font-semibold rounded-xl text-center hover:bg-white transition-colors">
                                    {{ __('messages.view_project') ?? 'View Project' }}
                                </a>
                            </div>

                            <!-- Category Badge -->
                            @if($portfolio->category)
                                <div class="absolute top-4 left-4 z-20">
                                    <span class="px-3 py-1.5 bg-white/90 backdrop-blur-sm text-dark-900 text-xs font-semibold rounded-full">
                                        {{ $portfolio->category }}
                                    </span>
                                </div>
                            @endif
                        </div>

                        <!-- Content -->
                        <div class="p-6">
                            <h3 class="text-xl font-bold text-dark-900 mb-2 group-hover:text-primary-600 transition-colors duration-300">
                                {{ $portfolio->title }}
                            </h3>
                            
                            @if($portfolio->client)
                                <div class="flex items-center gap-2 mb-3">
                                    <svg class="w-4 h-4 text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                    </svg>
                                    <span class="text-sm text-dark-500">{{ $portfolio->client }}</span>
                                </div>
                            @endif

                            <p class="text-dark-500 text-sm line-clamp-2 mb-4">
                                {{ $portfolio->short_description }}
                            </p>

                            <!-- Technologies -->
                            @if($portfolio->technologies)
                                <div class="flex flex-wrap gap-2">
                                    @foreach(explode(',', $portfolio->technologies) as $tech)
                                        <span class="px-3 py-1 bg-primary-50 text-primary-600 text-xs font-medium rounded-full">
                                            {{ trim($tech) }}
                                        </span>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <!-- Default Portfolio Items -->
                @php
                    $defaultPortfolios = [
                        ['title' => 'E-Commerce Platform', 'client' => 'PT. Retail Indonesia', 'desc' => 'Platform e-commerce lengkap dengan fitur manajemen inventori dan pembayaran.', 'tech' => ['Laravel', 'React', 'MySQL']],
                        ['title' => 'Healthcare App', 'client' => 'RS. Sehat Sentosa', 'desc' => 'Aplikasi manajemen rumah sakit dengan fitur telemedicine.', 'tech' => ['Vue.js', 'Node.js', 'MongoDB']],
                        ['title' => 'Finance Dashboard', 'client' => 'PT. Finansial Tech', 'desc' => 'Dashboard analitik keuangan dengan real-time data visualization.', 'tech' => ['React', 'D3.js', 'PostgreSQL']],
                        ['title' => 'Travel Booking', 'client' => 'Travel Indo', 'desc' => 'Platform booking tiket pesawat dan hotel dengan integrasi payment gateway.', 'tech' => ['Next.js', 'Stripe', 'Redis']],
                        ['title' => 'Learning Management', 'client' => 'EduTech Indonesia', 'desc' => 'Sistem manajemen pembelajaran online dengan video streaming.', 'tech' => ['Laravel', 'Vue.js', 'AWS']],
                        ['title' => 'Food Delivery', 'client' => 'Kuliner Nusantara', 'desc' => 'Aplikasi delivery makanan dengan tracking real-time.', 'tech' => ['Flutter', 'Firebase', 'Go']],
                    ];
                @endphp

                @foreach($defaultPortfolios as $index => $item)
                    <div class="group" data-aos="fade-up" data-aos-delay="{{ $index * 100 }}">
                        <div class="relative bg-white rounded-3xl overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-500">
                            <div class="relative aspect-video overflow-hidden">
                                <div class="absolute inset-0 bg-gradient-to-t from-dark-900/80 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500 z-10"></div>

                                <div class="w-full h-full bg-gradient-to-br from-primary-500 to-accent-500 flex items-center justify-center">
                                    <svg class="w-16 h-16 text-white/40" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                </div>

                                <div class="absolute inset-0 flex items-end p-6 opacity-0 group-hover:opacity-100 transition-opacity duration-500 z-20">
                                    <a href="{{ route('portfolio') }}"
                                       class="w-full px-6 py-3 bg-white/90 backdrop-blur-sm text-dark-900 font-semibold rounded-xl text-center hover:bg-white transition-colors">
                                        {{ __('messages.view_project') ?? 'View Project' }}
                                    </a>
                                </div>

                                <div class="absolute top-4 left-4 z-20">
                                    <span class="px-3 py-1.5 bg-white/90 backdrop-blur-sm text-dark-900 text-xs font-semibold rounded-full">
                                        Featured
                                    </span>
                                </div>
                            </div>

                            <div class="p-6">
                                <h3 class="text-xl font-bold text-dark-900 mb-2 group-hover:text-primary-600 transition-colors duration-300">
                                    {{ $item['title'] }}
                                </h3>
                                
                                <div class="flex items-center gap-2 mb-3">
                                    <svg class="w-4 h-4 text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                    </svg>
                                    <span class="text-sm text-dark-500">{{ $item['client'] }}</span>
                                </div>

                                <p class="text-dark-500 text-sm line-clamp-2 mb-4">
                                    {{ $item['desc'] }}
                                </p>

                                <div class="flex flex-wrap gap-2">
                                    @foreach($item['tech'] as $tech)
                                        <span class="px-3 py-1 bg-primary-50 text-primary-600 text-xs font-medium rounded-full">
                                            {{ $tech }}
                                        </span>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            @endforelse
        </div>

        <!-- View All Button -->
        <div class="text-center mt-16" data-aos="fade-up" data-aos-delay="800">
            <a href="{{ route('portfolio') }}" 
               class="group inline-flex items-center gap-2 px-8 py-4 bg-gradient-to-r from-primary-500 to-accent-500 text-white font-semibold rounded-2xl hover:shadow-xl hover:shadow-primary-500/30 transform hover:scale-105 transition-all duration-300">
                <span>{{ __('messages.view_all_work') ?? 'View All Work' }}</span>
                <svg class="w-5 h-5 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                </svg>
            </a>
        </div>
    </div>
</section>
