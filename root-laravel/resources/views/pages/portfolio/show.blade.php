@extends('layouts.app')

@section('title', $portfolio->title)

@section('content')
    <x-navigation :sliders="[]" />

    <!-- Hero Section -->
    <section class="relative pt-32 pb-12 lg:pt-40 lg:pb-20 overflow-hidden bg-dark-900">
        <div class="absolute inset-0 bg-gradient-to-br from-dark-900 via-primary-900 to-dark-900"></div>
        <div class="absolute top-0 right-1/4 w-96 h-96 bg-primary-500 rounded-full blur-3xl opacity-20"></div>
        <div class="absolute bottom-0 left-1/4 w-80 h-80 bg-accent-500 rounded-full blur-3xl opacity-20"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
            <div class="text-center" data-aos="fade-up">
                @if($portfolio->category)
                    <span class="inline-block px-4 py-2 rounded-full bg-white/20 backdrop-blur-sm text-white text-sm font-semibold mb-4">
                        {{ $portfolio->category }}
                    </span>
                @endif
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold text-white mb-6 leading-tight">
                    {{ $portfolio->title }}
                </h1>
                @if($portfolio->client)
                    <div class="flex items-center justify-center gap-2 text-white/80" data-aos="fade-up" data-aos-delay="100">
                        <svg class="w-5 h-5 text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                        <span class="font-medium">{{ $portfolio->client }}</span>
                    </div>
                @endif
            </div>
        </div>
    </section>

    <!-- Featured Image -->
    <section class="py-8">
        <div class="max-w-6xl mx-auto px-4">
            @if($portfolio->image && file_exists(public_path('uploads/' . $portfolio->image)))
                <div class="aspect-video rounded-3xl overflow-hidden shadow-2xl" data-aos="fade-up">
                    <img src="{{ asset('uploads/' . $portfolio->image) }}" alt="{{ $portfolio->title }}" class="w-full h-full object-cover">
                </div>
            @else
                <div class="aspect-video rounded-3xl overflow-hidden shadow-2xl bg-gradient-to-br from-primary-500 to-accent-500 relative" data-aos="fade-up">
                    <div class="absolute inset-0 flex items-center justify-center text-white">
                        <svg class="w-20 h-20 text-white/40" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </div>
                </div>
            @endif
        </div>
    </section>

    <!-- Project Details -->
    <section class="py-12 lg:py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-3 gap-8 lg:gap-12">
                <!-- Sidebar -->
                <div class="lg:col-span-1 space-y-6" data-aos="fade-right">
                    <!-- Project Info -->
                    <div class="bg-white rounded-3xl p-6 shadow-lg">
                        <h3 class="text-lg font-bold text-dark-900 mb-4">Project Info</h3>
                        <ul class="space-y-4">
                            @if($portfolio->client)
                                <li class="flex items-start gap-3">
                                    <svg class="w-5 h-5 text-primary-500 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                    </svg>
                                    <div>
                                        <span class="text-sm text-dark-500 block">Client</span>
                                        <span class="font-semibold text-dark-900">{{ $portfolio->client }}</span>
                                    </div>
                                </li>
                            @endif
                            @if($portfolio->completion_date)
                                <li class="flex items-start gap-3">
                                    <svg class="w-5 h-5 text-primary-500 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                    <div>
                                        <span class="text-sm text-dark-500 block">Completed</span>
                                        <span class="font-semibold text-dark-900">{{ $portfolio->completion_date->format('d M Y') }}</span>
                                    </div>
                                </li>
                            @endif
                            @if($portfolio->technologies_used)
                                <li class="flex items-start gap-3">
                                    <svg class="w-5 h-5 text-primary-500 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/>
                                    </svg>
                                    <div>
                                        <span class="text-sm text-dark-500 block">Technologies</span>
                                        <span class="font-semibold text-dark-900">{{ $portfolio->technologies_used }}</span>
                                    </div>
                                </li>
                            @endif
                        </ul>
                    </div>

                    <!-- Technologies Tags -->
                    @if($portfolio->technologies)
                        <div class="bg-white rounded-3xl p-6 shadow-lg">
                            <h3 class="text-lg font-bold text-dark-900 mb-4">Technologies Used</h3>
                            <div class="flex flex-wrap gap-2">
                                @foreach(explode(',', $portfolio->technologies) as $tech)
                                    <span class="px-4 py-2 bg-primary-50 text-primary-600 text-sm font-medium rounded-full">
                                        {{ trim($tech) }}
                                    </span>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <!-- Visit Project -->
                    @if($portfolio->project_url)
                        <a href="{{ $portfolio->project_url }}" target="_blank" class="block w-full px-8 py-4 bg-gradient-to-r from-primary-500 to-accent-500 text-white font-semibold rounded-2xl hover:shadow-xl hover:shadow-primary-500/30 transform hover:scale-105 transition-all duration-300 text-center flex items-center justify-center gap-2">
                            <span>Visit Project</span>
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                            </svg>
                        </a>
                    @endif
                </div>

                <!-- Content -->
                <div class="lg:col-span-2" data-aos="fade-left">
                    <div class="quill-content">
                        {!! $portfolio->description !!}
                    </div>

                    <!-- Gallery (if exists) -->
                    @if($portfolio->gallery && count($portfolio->gallery) > 0)
                        <div class="mt-12">
                            <h3 class="text-2xl font-bold text-dark-900 mb-6">Project Gallery</h3>
                            <div class="grid md:grid-cols-2 gap-4">
                                @foreach($portfolio->gallery as $image)
                                    <div class="aspect-video rounded-2xl overflow-hidden shadow-lg">
                                        <img src="{{ asset('uploads/' . $image) }}" alt="Gallery image" class="w-full h-full object-cover">
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <!-- Related Projects -->
    @if($relatedPortfolios->count() > 0)
        <section class="py-20 lg:py-24 bg-dark-50 relative overflow-hidden">
            <div class="absolute top-0 left-1/4 w-96 h-96 bg-primary-200 rounded-full blur-3xl opacity-20"></div>
            <div class="absolute bottom-0 right-1/4 w-80 h-80 bg-accent-200 rounded-full blur-3xl opacity-20"></div>

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
                <div class="text-center mb-16" data-aos="fade-up">
                    <span class="inline-block px-4 py-2 rounded-full bg-primary-100 text-primary-700 text-sm font-semibold mb-4">
                        More Projects
                    </span>
                    <h2 class="text-3xl md:text-4xl lg:text-5xl font-bold text-dark-900 mb-4">
                        Related Projects
                    </h2>
                </div>

                <div class="grid md:grid-cols-3 gap-6 lg:gap-8">
                    @foreach($relatedPortfolios as $related)
                        <div class="group" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                            <div class="relative bg-white rounded-3xl overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-500">
                                <div class="relative aspect-video overflow-hidden">
                                    @if($related->image && file_exists(public_path('uploads/' . $related->image)))
                                        <img src="{{ asset('uploads/' . $related->image) }}" alt="{{ $related->title }}" class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-700">
                                    @else
                                        <div class="w-full h-full bg-gradient-to-br from-primary-500 to-accent-500 flex items-center justify-center text-white">
                                            <svg class="w-12 h-12 text-white/40" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                            </svg>
                                        </div>
                                    @endif
                                    <div class="absolute inset-0 bg-gradient-to-t from-dark-900/80 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                                </div>
                                <div class="p-6">
                                    <h3 class="text-xl font-bold text-dark-900 mb-2 group-hover:text-primary-600 transition-colors duration-300">{{ $related->title }}</h3>
                                    @if($related->client)
                                        <p class="text-sm text-dark-500 mb-3">{{ $related->client }}</p>
                                    @endif
                                    <a href="{{ route('portfolio.show', $related->slug) }}" class="inline-flex items-center gap-2 font-semibold text-primary-600 hover:text-primary-700 transition-colors duration-300">
                                        <span>View Project</span>
                                        <svg class="w-5 h-5 transform group-hover:translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                                        </svg>
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <!-- CTA Section -->
    <section class="py-24 lg:py-32 relative overflow-hidden">
        <div class="absolute inset-0 gradient-bg"></div>
        <div class="absolute inset-0 bg-dark-900/80"></div>
        <div class="absolute top-0 left-1/4 w-96 h-96 bg-primary-500 rounded-full blur-3xl opacity-30 animate-float"></div>
        <div class="absolute bottom-0 right-1/4 w-80 h-80 bg-accent-500 rounded-full blur-3xl opacity-30 animate-float-delayed"></div>

        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 relative text-center">
            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full glass-dark border border-white/20 mb-6" data-aos="fade-down">
                <span class="w-2 h-2 bg-primary-400 rounded-full animate-pulse"></span>
                <span class="text-sm font-medium text-white/90">Have a Project?</span>
            </div>
            <h2 class="text-4xl md:text-5xl lg:text-6xl font-bold text-white mb-6 leading-tight" data-aos="fade-up" data-aos-delay="100">
                Let's Create Something <span class="gradient-text">Amazing</span>
            </h2>
            <p class="text-xl text-white/80 mb-10 leading-relaxed" data-aos="fade-up" data-aos-delay="200">
                {{ __('messages.portfolio_cta_description') ?? 'Wujudkan ide proyek digital Anda bersama tim ahli kami.' }}
            </p>
            <div class="flex flex-wrap justify-center gap-4" data-aos="fade-up" data-aos-delay="300">
                <a href="{{ route('contact') }}" class="group px-8 py-4 bg-gradient-to-r from-primary-500 to-accent-500 text-white font-semibold rounded-2xl hover:shadow-2xl hover:shadow-primary-500/30 transform hover:scale-105 transition-all duration-300 flex items-center gap-2">
                    <span>{{ __('messages.get_started') ?? 'Get Started' }}</span>
                    <svg class="w-5 h-5 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                    </svg>
                </a>
            </div>
        </div>
    </section>

    <x-footer />
@endsection
