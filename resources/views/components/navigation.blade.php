@props(['sliders' => []])

@php
    // Ensure settings are loaded if not already available
    if (!isset($settings)) {
        $settings = new \App\Support\SettingsObject(array_merge(
            \App\Models\Setting::allSettings(),
            \App\Models\LandingPageSetting::allSettings()
        ));
    }
@endphp

<nav class="fixed w-full z-50 transition-all duration-300"
     x-data="{ mobileMenuOpen: false, scrolled: false }"
     @scroll.window="scrolled = (window.pageYOffset > 20)"
     x-bind:class="scrolled ? 'glass shadow-lg' : 'bg-transparent'">

    <!-- Top Bar -->
    <div class="absolute inset-0 bg-gradient-to-r from-primary-600/10 via-accent-500/10 to-primary-600/10 blur-xl" x-bind:class="scrolled ? 'opacity-100' : 'opacity-0'"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-20">
            <!-- Logo -->
            <div class="flex-shrink-0">
                @php
                    $navSiteName = \App\Models\Setting::get('site_name', 'ComProf');
                    $navLogo = \App\Models\Setting::get('logo', '');
                @endphp
                <a href="{{ route('home') }}"
                   class="flex items-center space-x-3 group"
                   data-aos="fade-down"
                   data-aos-delay="100">
                    @if($navLogo && file_exists(public_path('uploads/' . $navLogo)))
                        <div class="h-10 flex items-center">
                            <img src="{{ asset('uploads/' . $navLogo) }}" alt="{{ $navSiteName }}" class="h-10 w-auto object-contain">
                        </div>
                    @else
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-primary-500 to-accent-500 flex items-center justify-center transform group-hover:scale-110 transition duration-300 shadow-lg glow">
                            <span class="text-white font-bold text-lg">{{ substr($navSiteName, 0, 1) }}</span>
                        </div>
                        <span class="text-2xl font-bold transition-colors duration-300" x-bind:class="scrolled ? 'gradient-text' : 'text-white'">{{ $navSiteName }}</span>
                    @endif
                </a>
            </div>

            <!-- Desktop Menu -->
            <div class="hidden md:flex items-center space-x-1">
                @php
                    $menuItems = [
                        ['route' => 'home', 'label' => __('messages.home')],
                        ['route' => 'about', 'label' => __('messages.about')],
                        ['route' => 'services', 'label' => __('messages.services')],
                        ['route' => 'technologies', 'label' => 'Produk Kami'],
                        ['route' => 'portfolio', 'label' => __('messages.portfolio')],
                        ['route' => 'contact', 'label' => __('messages.contact')],
                    ];
                    $currentRoute = Route::currentRouteName();
                @endphp

                @foreach($menuItems as $item)
                    @php
                        $isActive = $currentRoute === $item['route'] || 
                                   (in_array($item['route'], ['services', 'portfolio']) && 
                                    str_starts_with($currentRoute, $item['route'] . '.'));
                    @endphp
                    <a href="{{ route($item['route']) }}"
                       class="relative px-4 py-2 text-sm font-medium transition-colors duration-300 group"
                       x-bind:class="scrolled ? '{{ $isActive ? 'text-primary-600' : 'text-dark-600 hover:text-primary-600' }}' : '{{ $isActive ? 'text-primary-300' : 'text-white hover:text-primary-300' }}'"
                       data-aos="fade-down"
                       data-aos-delay="{{ 150 + $loop->index * 50 }}">
                        {{ $item['label'] }}
                        <span class="absolute inset-x-2 -bottom-1 h-0.5 bg-gradient-to-r from-primary-500 to-accent-500 scale-x-0 group-hover:scale-x-100 transition-transform duration-300 rounded-full"
                              x-bind:class="{{ $isActive ? "'scale-x-100'" : "''" }}"></span>
                    </a>
                @endforeach

                <!-- Hubungi Kami Button -->
                <a href="{{ route('contact') }}"
                   class="ml-6 px-6 py-2.5 bg-gradient-to-r from-primary-500 to-accent-500 text-white text-sm font-semibold rounded-xl hover:shadow-xl hover:shadow-primary-500/25 transform hover:scale-105 transition-all duration-300 flex items-center gap-2"
                   data-aos="fade-down"
                   data-aos-delay="550">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                    </svg>
                    <span>Hubungi Kami</span>
                </a>
            </div>

            <!-- Mobile Menu Button -->
            <div class="md:hidden">
                <button @click="mobileMenuOpen = !mobileMenuOpen"
                        class="relative w-10 h-10 flex items-center justify-center transition-colors duration-300"
                        x-bind:class="scrolled ? 'text-dark-600 hover:text-primary-600' : 'text-white hover:text-primary-300'">
                    <svg class="w-6 h-6 transition-all duration-300"
                         x-bind:class="mobileMenuOpen ? 'rotate-90 opacity-0' : 'rotate-0 opacity-100'"
                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                    <svg class="absolute w-6 h-6 transition-all duration-300"
                         x-bind:class="mobileMenuOpen ? 'rotate-0 opacity-100' : '-rotate-90 opacity-0'"
                         x-bind:class="scrolled ? 'text-primary-600' : 'text-white'"
                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div x-show="mobileMenuOpen"
         x-cloak
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 -translate-y-4"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 -translate-y-4"
         class="md:hidden glass border-t border-dark-200">
        <div class="px-4 py-6 space-y-2">
            @foreach($menuItems as $item)
                @php
                    $isActiveMobile = $currentRoute === $item['route'] || 
                                     (in_array($item['route'], ['services', 'portfolio']) && 
                                      str_starts_with($currentRoute, $item['route'] . '.'));
                @endphp
                <a href="{{ route($item['route']) }}"
                   @click="mobileMenuOpen = false"
                   class="block px-4 py-3 text-base font-medium rounded-xl transition-all duration-300 {{ $isActiveMobile ? 'bg-primary-50 text-primary-600' : 'text-dark-600 hover:text-primary-600 hover:bg-primary-50' }}">
                    {{ $item['label'] }}
                </a>
            @endforeach

            <!-- Admin Mobile -->
            <a href="{{ route('admin.login') }}"
               @click="mobileMenuOpen = false"
               class="flex items-center gap-3 px-4 py-3 text-base font-medium rounded-xl text-dark-600 hover:text-primary-600 hover:bg-primary-50 transition-all duration-300">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                </svg>
                <span>Admin</span>
            </a>

            <a href="{{ route('contact') }}"
               class="block w-full text-center px-6 py-3 bg-gradient-to-r from-primary-500 to-accent-500 text-white font-semibold rounded-xl hover:shadow-xl transition-all duration-300">
                {{ __('messages.get_started') ?? 'Get Started' }}
            </a>
        </div>
    </div>
</nav>
