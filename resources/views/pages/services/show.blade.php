@extends('layouts.app')

@section('title', $service->title)

@section('content')
    <x-navigation :sliders="[]" />

    <!-- Hero Section -->
    <section class="relative pt-32 pb-12 lg:pt-40 lg:pb-20 overflow-hidden bg-dark-900">
        <div class="absolute inset-0 bg-gradient-to-br from-dark-900 via-primary-900 to-dark-900"></div>
        <div class="absolute top-0 right-1/4 w-96 h-96 bg-primary-500 rounded-full blur-3xl opacity-20"></div>
        <div class="absolute bottom-0 left-1/4 w-80 h-80 bg-accent-500 rounded-full blur-3xl opacity-20"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
            <div class="text-center max-w-4xl mx-auto" data-aos="fade-up">
                <span class="inline-block px-4 py-2 rounded-full bg-white/20 backdrop-blur-sm text-white text-sm font-semibold mb-4">
                    {{ __('messages.services') ?? 'Our Services' }}
                </span>
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold text-white mb-6 leading-tight">
                    {{ $service->title }}
                </h1>
                <p class="text-xl text-white/80 leading-relaxed">
                    {{ $service->short_description }}
                </p>
            </div>
        </div>
    </section>

    <!-- Service Icon/Feature -->
    @if($service->icon && file_exists(public_path('uploads/' . $service->icon)))
        <section class="py-8">
            <div class="max-w-7xl mx-auto px-4">
                <div class="w-24 h-24 mx-auto rounded-3xl bg-gradient-to-br from-primary-500 to-accent-500 flex items-center justify-center shadow-xl" data-aos="fade-up">
                    <img src="{{ asset('uploads/' . $service->icon) }}" alt="{{ $service->title }}" class="w-12 h-12 object-contain">
                </div>
            </div>
        </section>
    @endif

    <!-- Content -->
    <section class="py-12 lg:py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-3 gap-8 lg:gap-12">
                <!-- Main Content -->
                <div class="lg:col-span-2" data-aos="fade-right">
                    <div class="quill-content">
                        {!! $service->description !!}
                    </div>

                    <!-- Features List (if exists) -->
                    @if($service->features)
                        <div class="mt-12">
                            <h3 class="text-2xl font-bold text-dark-900 mb-6">What's Included</h3>
                            <div class="grid md:grid-cols-2 gap-4">
                                @foreach(explode("\n", $service->features) as $feature)
                                    @if(trim($feature))
                                        <div class="flex items-start gap-3 p-4 bg-white rounded-2xl shadow-lg">
                                            <div class="w-6 h-6 rounded-full bg-gradient-to-br from-primary-500 to-accent-500 flex items-center justify-center flex-shrink-0 mt-0.5">
                                                <svg class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                                                </svg>
                                            </div>
                                            <span class="text-dark-700">{{ trim($feature) }}</span>
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Sidebar -->
                <div class="lg:col-span-1" data-aos="fade-left">
                    <div class="bg-white rounded-3xl p-6 shadow-xl sticky top-24">
                        <h3 class="text-xl font-bold text-dark-900 mb-6">Get Started</h3>
                        <p class="text-dark-500 mb-6">
                            Interested in this service? Contact us today for a free consultation.
                        </p>
                        <a href="{{ route('contact') }}" class="block w-full px-8 py-4 bg-gradient-to-r from-primary-500 to-accent-500 text-white font-semibold rounded-2xl hover:shadow-xl hover:shadow-primary-500/30 transform hover:scale-105 transition-all duration-300 text-center mb-4">
                            {{ __('messages.contact_us') ?? 'Contact Us' }}
                        </a>
                        <a href="https://wa.me/{{ preg_replace(['/^0/', '/[^0-9]/'], ['62', ''], $settings->phone ?? '622112345678') }}" class="block w-full px-8 py-4 bg-white border-2 border-dark-200 text-dark-900 font-semibold rounded-2xl hover:border-primary-500 hover:bg-primary-50 transition-all duration-300 text-center flex items-center justify-center gap-2">                            <svg class="w-5 h-5 text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                            </svg>
                            <span class="text-dark-900">{{ $settings->phone ?? '+62 21 1234 5678' }}</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Related Services -->
    @if($relatedServices->count() > 0)
        <section class="py-20 lg:py-24 bg-dark-50 relative overflow-hidden">
            <div class="absolute top-0 left-1/4 w-96 h-96 bg-primary-200 rounded-full blur-3xl opacity-20"></div>
            <div class="absolute bottom-0 right-1/4 w-80 h-80 bg-accent-200 rounded-full blur-3xl opacity-20"></div>

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
                <div class="text-center mb-16" data-aos="fade-up">
                    <span class="inline-block px-4 py-2 rounded-full bg-primary-100 text-primary-700 text-sm font-semibold mb-4">
                        More Services
                    </span>
                    <h2 class="text-3xl md:text-4xl lg:text-5xl font-bold text-dark-900 mb-4">
                        Related Services
                    </h2>
                </div>

                <div class="grid md:grid-cols-3 gap-6 lg:gap-8">
                    @foreach($relatedServices as $related)
                        <div class="group relative" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                            <div class="relative h-full bg-white rounded-3xl p-8 shadow-lg hover:shadow-2xl transition-all duration-500 overflow-hidden border border-dark-100">
                                
                                <div class="relative mb-6">
                                    <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-primary-500 to-accent-500 flex items-center justify-center shadow-lg">
                                        @if($related->icon && file_exists(public_path('uploads/' . $related->icon)))
                                            <img src="{{ asset('uploads/' . $related->icon) }}" alt="{{ $related->title }}" class="w-8 h-8 object-contain">
                                        @else
                                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                            </svg>
                                        @endif
                                    </div>
                                </div>

                                <h3 class="text-2xl font-bold text-dark-900 mb-3">
                                    {{ $related->title }}
                                </h3>
                                <p class="text-dark-500 mb-6 leading-relaxed">
                                    {{ $related->short_description }}
                                </p>

                                <a href="{{ route('services.show', $related->slug) }}" class="inline-flex items-center gap-2 font-semibold text-primary-600 hover:text-primary-700 transition-all duration-300">
                                    <span>{{ __('messages.learn_more') }}</span>
                                    <svg class="w-5 h-5 transform hover:translate-x-2 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                                    </svg>
                                </a>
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
                <span class="text-sm font-medium text-white/90">Ready to Get Started?</span>
            </div>
            <h2 class="text-4xl md:text-5xl lg:text-6xl font-bold text-white mb-6 leading-tight" data-aos="fade-up" data-aos-delay="100">
                Let's Discuss Your <span class="gradient-text">Project</span>
            </h2>
            <p class="text-xl text-white/80 mb-10 leading-relaxed" data-aos="fade-up" data-aos-delay="200">
                {{ __('messages.services_show_cta_description', ['service' => Str::lower($service->title)]) ?? 'Konsultasikan kebutuhan ' . Str::lower($service->title) . ' Anda dengan tim ahli kami.' }}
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
