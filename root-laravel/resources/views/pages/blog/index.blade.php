@extends('layouts.app')

@section('title', __('messages.blog'))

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
                    {{ __('messages.latest_news') ?? 'Latest News' }}
                </span>
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold text-white mb-6 leading-tight" data-aos="fade-up" data-aos-delay="100">
                    {{ $settings->blog_title ?? __('messages.blog_title') }}
                </h1>
                <p class="text-xl text-white/80 leading-relaxed" data-aos="fade-up" data-aos-delay="200">
                    {{ $settings->blog_subtitle ?? __('messages.blog_subtitle') }}
                </p>
            </div>
        </div>
    </section>

    <!-- Blog Section -->
    <section class="py-20 lg:py-24 relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-4 gap-8">
                <!-- Sidebar -->
                <aside class="lg:col-span-1" data-aos="fade-right">
                    <!-- Search -->
                    <div class="bg-white p-6 rounded-2xl shadow-lg mb-6">
                        <h3 class="text-lg font-bold mb-4">{{ __('messages.blog_search') ?? 'Search Articles' }}</h3>
                        <form action="{{ route('blog.search') }}" method="GET" class="flex gap-3">
                            <input
                                type="text"
                                name="search"
                                placeholder="{{ __('messages.blog_search_placeholder') ?? 'Search articles...' }}"
                                value="{{ request('search') }}"
                                class="flex-1 min-w-0 px-5 py-3.5 bg-gray-50 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-500 focus:bg-white transition-all border-0"
                            >
                            <button
                                type="submit"
                                class="flex-shrink-0 px-5 py-3.5 bg-gradient-to-r from-primary-500 to-accent-500 text-white rounded-xl hover:shadow-lg hover:shadow-primary-500/30 hover:-translate-y-0.5 transition-all duration-300 flex items-center justify-center"
                            >
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                </svg>
                            </button>
                        </form>
                    </div>

                    <!-- Categories -->
                    <div class="bg-white p-6 rounded-2xl shadow-lg">
                        <h3 class="text-lg font-bold mb-4">{{ __('messages.blog_categories') }}</h3>
                        <ul class="space-y-2">
                            <li><a href="{{ route('blog') }}" class="block px-4 py-3 rounded-xl hover:bg-primary-50 hover:text-primary-600 transition-colors {{ !isset($category) ? 'bg-primary-50 text-primary-600' : '' }}">{{ __('messages.blog_all_categories') }}</a></li>
                            @foreach($categories as $cat)
                                <li><a href="{{ route('blog.category', $cat->slug) }}" class="block px-4 py-3 rounded-xl hover:bg-primary-50 hover:text-primary-600 transition-colors {{ isset($category) && $category->id === $cat->id ? 'bg-primary-50 text-primary-600' : '' }}">{{ $cat->name }}</a></li>
                            @endforeach
                        </ul>
                    </div>
                </aside>

                <!-- Blog List -->
                <div class="lg:col-span-3">
                    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6" id="blog-list" data-aos="fade-left">
                        @forelse($blogs as $blog)
                            <article class="group bg-white rounded-3xl overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-500">
                                @if($blog->image && file_exists(public_path('uploads/' . $blog->image)))
                                    <div class="relative aspect-video overflow-hidden">
                                        <img src="{{ asset('uploads/' . $blog->image) }}" alt="{{ $blog->title }}" class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-700">
                                        @if($blog->category)
                                            <div class="absolute top-4 left-4">
                                                <span class="px-4 py-2 bg-white/90 backdrop-blur-sm text-dark-900 text-xs font-semibold rounded-full">{{ $blog->category->name }}</span>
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
                                        @if($blog->category)
                                            <div class="absolute top-4 left-4">
                                                <span class="px-4 py-2 bg-white/90 backdrop-blur-sm text-dark-900 text-xs font-semibold rounded-full">{{ $blog->category->name }}</span>
                                            </div>
                                        @endif
                                    </div>
                                @endif

                                <div class="p-6">
                                    <div class="flex items-center gap-4 mb-4 text-sm text-dark-500">
                                        @if($blog->published_at)
                                            <div class="flex items-center gap-2">
                                                <svg class="w-4 h-4 text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                                <span>{{ $blog->published_at->format('d M Y') }}</span>
                                            </div>
                                        @endif
                                        @if($blog->author)
                                            <div class="flex items-center gap-2">
                                                <svg class="w-4 h-4 text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                                <span>{{ $blog->author }}</span>
                                            </div>
                                        @endif
                                    </div>

                                    <h3 class="text-xl font-bold text-dark-900 mb-3 group-hover:text-primary-600 transition-colors duration-300 line-clamp-2">{{ $blog->title }}</h3>
                                    <p class="text-dark-500 mb-6 line-clamp-3 leading-relaxed">{{ $blog->short_description }}</p>

                                    <a href="{{ route('blog.show', $blog->slug) }}" class="group/link inline-flex items-center gap-2 font-semibold text-primary-600 hover:text-primary-700 transition-colors duration-300">
                                        <span>{{ __('messages.read_article') ?? 'Read Article' }}</span>
                                        <svg class="w-5 h-5 transform group-hover/link:translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                                    </a>
                                </div>
                            </article>
                        @empty
                            @for($i = 0; $i < 6; $i++)
                                <article class="group bg-white rounded-3xl overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-500" data-aos="fade-up" data-aos-delay="{{ $i * 100 }}">
                                    <div class="relative aspect-video overflow-hidden bg-gradient-to-br from-primary-500 to-accent-500">
                                        <div class="absolute inset-0 flex items-center justify-center text-white">
                                            <svg class="w-12 h-12 text-white/40" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
                                            </svg>
                                        </div>
                                        <div class="absolute top-4 left-4">
                                            <span class="px-4 py-2 bg-white/90 backdrop-blur-sm text-dark-900 text-xs font-semibold rounded-full">Technology</span>
                                        </div>
                                    </div>
                                    <div class="p-6">
                                        <div class="flex items-center gap-4 mb-4 text-sm text-dark-500">
                                            <div class="flex items-center gap-2">
                                                <svg class="w-4 h-4 text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                                <span>18 Mar 2026</span>
                                            </div>
                                        </div>
                                        <h3 class="text-xl font-bold text-dark-900 mb-3 group-hover:text-primary-600 transition-colors duration-300 line-clamp-2">Blog Post Title {{ $i + 1 }}</h3>
                                        <p class="text-dark-500 mb-6 line-clamp-3 leading-relaxed">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore.</p>
                                        <a href="{{ route('blog') }}" class="group/link inline-flex items-center gap-2 font-semibold text-primary-600 hover:text-primary-700 transition-colors duration-300">
                                            <span>{{ __('messages.read_article') ?? 'Read Article' }}</span>
                                            <svg class="w-5 h-5 transform group-hover/link:translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                                        </a>
                                    </div>
                                </article>
                            @endfor
                        @endforelse
                    </div>

                    @if($blogs->hasPages())
                        <div class="mt-16" data-aos="fade-up">{{ $blogs->links('pagination::tailwind') }}</div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-24 lg:py-32 relative overflow-hidden">
        <div class="absolute inset-0 gradient-bg"></div>
        <div class="absolute inset-0 bg-dark-900/80"></div>
        <div class="absolute top-0 left-1/4 w-96 h-96 bg-primary-500 rounded-full blur-3xl opacity-30 animate-float"></div>
        <div class="absolute bottom-0 right-1/4 w-80 h-80 bg-accent-500 rounded-full blur-3xl opacity-30 animate-float-delayed"></div>

        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 relative text-center">
            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full glass-dark border border-white/20 mb-6" data-aos="fade-down">
                <span class="w-2 h-2 bg-primary-400 rounded-full animate-pulse"></span>
                <span class="text-sm font-medium text-white/90">Stay Updated</span>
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
