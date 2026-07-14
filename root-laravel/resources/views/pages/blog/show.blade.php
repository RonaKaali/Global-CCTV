@extends('layouts.app')

@section('title', $blog->title)

@section('content')
    <x-navigation :sliders="[]" />

    <!-- Hero Section -->
    <section class="relative pt-32 pb-12 lg:pt-40 lg:pb-20 overflow-hidden bg-dark-900">
        <div class="absolute inset-0 bg-gradient-to-br from-dark-900 via-primary-900 to-dark-900"></div>
        <div class="absolute top-0 right-1/4 w-96 h-96 bg-primary-500 rounded-full blur-3xl opacity-20"></div>
        <div class="absolute bottom-0 left-1/4 w-80 h-80 bg-accent-500 rounded-full blur-3xl opacity-20"></div>

        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 relative">
            <!-- Category Badge -->
            @if($blog->category)
                <div class="inline-block mb-6" data-aos="fade-down">
                    <span class="px-4 py-2 bg-white/20 backdrop-blur-sm text-white text-sm font-semibold rounded-full">
                        {{ $blog->category->name }}
                    </span>
                </div>
            @endif

            <!-- Title -->
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold text-white mb-6 leading-tight" data-aos="fade-up">
                {{ $blog->title }}
            </h1>

            <!-- Meta Info -->
            <div class="flex flex-wrap items-center gap-6 text-white/80" data-aos="fade-up" data-aos-delay="100">
                @if($blog->author)
                    <div class="flex items-center gap-2">
                        <div class="w-10 h-10 rounded-full bg-gradient-to-br from-primary-500 to-accent-500 flex items-center justify-center text-white font-semibold">
                            {{ substr($blog->author, 0, 1) }}
                        </div>
                        <span class="font-medium">{{ $blog->author }}</span>
                    </div>
                @endif
                @if($blog->published_at)
                    <div class="flex items-center gap-2">
                        <svg class="w-5 h-5 text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        <span>{{ $blog->published_at->format('d M Y') }}</span>
                    </div>
                @endif
                @if($blog->views)
                    <div class="flex items-center gap-2">
                        <svg class="w-5 h-5 text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                        <span>{{ number_format($blog->views) }} views</span>
                    </div>
                @endif
            </div>
        </div>
    </section>

    <!-- Featured Image -->
    @if($blog->image && file_exists(public_path('uploads/' . $blog->image)))
        <section class="py-8">
            <div class="max-w-5xl mx-auto px-4">
                <div class="aspect-video rounded-3xl overflow-hidden shadow-2xl" data-aos="fade-up">
                    <img src="{{ asset('uploads/' . $blog->image) }}" alt="{{ $blog->title }}" class="w-full h-full object-cover">
                </div>
            </div>
        </section>
    @else
        <section class="py-8">
            <div class="max-w-5xl mx-auto px-4">
                <div class="aspect-video rounded-3xl overflow-hidden shadow-2xl bg-gradient-to-br from-primary-500 to-accent-500 relative" data-aos="fade-up">
                    <div class="absolute inset-0 flex items-center justify-center text-white">
                        <svg class="w-20 h-20 text-white/40" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
                        </svg>
                    </div>
                </div>
            </div>
        </section>
    @endif

    <!-- Content -->
    <section class="py-12 lg:py-20">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="quill-content" data-aos="fade-up">
                {!! $blog->content !!}
            </div>

            <!-- Tags -->
            @if($blog->tags)
                <div class="mt-12 pt-8 border-t border-dark-200">
                    <div class="flex flex-wrap gap-2">
                        @foreach(explode(',', $blog->tags) as $tag)
                            <span class="px-4 py-2 bg-primary-50 text-primary-600 text-sm font-medium rounded-full">
                                #{{ trim($tag) }}
                            </span>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Share -->
            <div class="mt-12 pt-8 border-t border-dark-200">
                <h3 class="text-lg font-bold text-dark-900 mb-4">Share this article</h3>
                <div class="flex gap-3">
                    <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(route('blog.show', $blog->slug)) }}" target="_blank" class="w-10 h-10 rounded-xl bg-gradient-to-br from-blue-500 to-blue-600 flex items-center justify-center text-white hover:shadow-lg transform hover:scale-110 transition-all duration-300">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                    </a>
                    <a href="https://twitter.com/intent/tweet?url={{ urlencode(route('blog.show', $blog->slug)) }}&text={{ urlencode($blog->title) }}" target="_blank" class="w-10 h-10 rounded-xl bg-gradient-to-br from-sky-400 to-sky-500 flex items-center justify-center text-white hover:shadow-lg transform hover:scale-110 transition-all duration-300">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/></svg>
                    </a>
                    <a href="https://www.linkedin.com/shareArticle?mini=true&url={{ urlencode(route('blog.show', $blog->slug)) }}" target="_blank" class="w-10 h-10 rounded-xl bg-gradient-to-br from-blue-600 to-blue-700 flex items-center justify-center text-white hover:shadow-lg transform hover:scale-110 transition-all duration-300">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Related Articles -->
    @if($relatedBlogs->count() > 0)
        <section class="py-20 lg:py-24 bg-dark-50 relative overflow-hidden">
            <div class="absolute top-0 left-1/4 w-96 h-96 bg-primary-200 rounded-full blur-3xl opacity-20"></div>
            <div class="absolute bottom-0 right-1/4 w-80 h-80 bg-accent-200 rounded-full blur-3xl opacity-20"></div>

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
                <div class="text-center mb-16" data-aos="fade-up">
                    <span class="inline-block px-4 py-2 rounded-full bg-primary-100 text-primary-700 text-sm font-semibold mb-4">
                        More Articles
                    </span>
                    <h2 class="text-3xl md:text-4xl lg:text-5xl font-bold text-dark-900 mb-4">
                        Related Articles
                    </h2>
                </div>

                <div class="grid md:grid-cols-3 gap-6 lg:gap-8">
                    @foreach($relatedBlogs as $related)
                        <article class="group bg-white rounded-3xl overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-500" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                            @if($related->image && file_exists(public_path('uploads/' . $related->image)))
                                <div class="relative aspect-video overflow-hidden">
                                    <img src="{{ asset('uploads/' . $related->image) }}" alt="{{ $related->title }}" class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-700">
                                    @if($related->category)
                                        <div class="absolute top-4 left-4">
                                            <span class="px-4 py-2 bg-white/90 backdrop-blur-sm text-dark-900 text-xs font-semibold rounded-full">{{ $related->category->name }}</span>
                                        </div>
                                    @endif
                                </div>
                            @else
                                <div class="relative aspect-video overflow-hidden bg-gradient-to-br from-primary-500 to-accent-500">
                                    <div class="absolute inset-0 flex items-center justify-center text-white">
                                        <svg class="w-12 h-12 text-white/40" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
                                        </svg>
                                    </div>
                                    @if($related->category)
                                        <div class="absolute top-4 left-4">
                                            <span class="px-4 py-2 bg-white/90 backdrop-blur-sm text-dark-900 text-xs font-semibold rounded-full">{{ $related->category->name }}</span>
                                        </div>
                                    @endif
                                </div>
                            @endif

                            <div class="p-6">
                                <h3 class="text-xl font-bold text-dark-900 mb-3 group-hover:text-primary-600 transition-colors duration-300 line-clamp-2">{{ $related->title }}</h3>
                                <p class="text-dark-500 mb-4 line-clamp-3">{{ Str::limit(strip_tags($related->content), 100) }}</p>
                                <a href="{{ route('blog.show', $related->slug) }}" class="group/link inline-flex items-center gap-2 font-semibold text-primary-600 hover:text-primary-700 transition-colors duration-300">
                                    <span>{{ __('messages.read_article') ?? 'Read Article' }}</span>
                                    <svg class="w-5 h-5 transform group-hover/link:translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                                    </svg>
                                </a>
                            </div>
                        </article>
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
                <span class="text-sm font-medium text-white/90">Enjoyed this article?</span>
            </div>
            <h2 class="text-4xl md:text-5xl lg:text-6xl font-bold text-white mb-6 leading-tight" data-aos="fade-up" data-aos-delay="100">
                Subscribe to Our <span class="gradient-text">Newsletter</span>
            </h2>
            <p class="text-xl text-white/80 mb-10 leading-relaxed" data-aos="fade-up" data-aos-delay="200">
                {{ __('messages.newsletter_description') ?? 'Dapatkan update terbaru tentang teknologi dan tips bisnis langsung di inbox Anda.' }}
            </p>
            <form class="flex flex-col sm:flex-row gap-4 max-w-xl mx-auto" data-aos="fade-up" data-aos-delay="300">
                <input type="email" placeholder="Your email address" class="flex-1 px-6 py-4 rounded-2xl bg-white/10 backdrop-blur-sm border border-white/20 text-white placeholder-white/60 focus:outline-none focus:ring-2 focus:ring-primary-500">
                <button type="submit" class="px-8 py-4 bg-gradient-to-r from-primary-500 to-accent-500 text-white font-semibold rounded-2xl hover:shadow-xl hover:shadow-primary-500/30 transition-all duration-300">
                    Subscribe
                </button>
            </form>
        </div>
    </section>

    <x-footer />
@endsection
