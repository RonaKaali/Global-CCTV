@props(['blogs' => [], 'settings' => null])

<section id="blog" class="py-24 lg:py-32 relative overflow-hidden">
    <!-- Background Decorations -->
    <div class="absolute inset-0 mesh-gradient opacity-50"></div>
    <div class="absolute top-0 right-1/4 w-96 h-96 bg-primary-200 rounded-full blur-3xl opacity-30"></div>
    <div class="absolute bottom-0 left-1/4 w-80 h-80 bg-accent-200 rounded-full blur-3xl opacity-30"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
        <!-- Section Header -->
        <div class="text-center mb-16 lg:mb-24" data-aos="fade-up">
            <span class="inline-block px-4 py-2 rounded-full bg-primary-100 text-primary-700 text-sm font-semibold mb-4">
                {{ $settings->blog_title ?? __('messages.latest_news') ?? 'Latest News' }}
            </span>
            <h2 class="text-4xl md:text-5xl lg:text-6xl font-bold text-dark-900 mb-6">
                {{ $settings->blog_subtitle ?? __('messages.blog_title') ?? 'Blog & Articles' }}
            </h2>
            <p class="text-xl text-dark-500 max-w-3xl mx-auto">
                {{ $settings->blog_cta_description ?? __('messages.blog_subtitle') ?? 'Wawasan dan tips terbaru dari industri teknologi' }}
            </p>
        </div>

        <!-- Blog Grid -->
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-8">
            @forelse($blogs as $blog)
                <article class="group" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                    <div class="relative h-full bg-white rounded-3xl overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-500 border border-dark-100">
                        <!-- Image -->
                        @if($blog->image && file_exists(public_path('uploads/' . $blog->image)))
                            <div class="relative aspect-video overflow-hidden">
                                <div class="absolute inset-0 bg-gradient-to-t from-dark-900/60 to-transparent opacity-60"></div>
                                <img src="{{ asset('uploads/' . $blog->image) }}"
                                     alt="{{ $blog->title }}"
                                     class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-700">
                                
                                <!-- Category Badge -->
                                @if($blog->category)
                                    <div class="absolute top-4 left-4">
                                        <span class="px-4 py-2 bg-white/90 backdrop-blur-sm text-dark-900 text-xs font-semibold rounded-full">
                                            {{ $blog->category->name }}
                                        </span>
                                    </div>
                                @endif
                            </div>
                        @else
                            <div class="relative aspect-video overflow-hidden bg-gradient-to-br from-primary-500 to-accent-500">
                                <div class="absolute inset-0 flex flex-col items-center justify-center text-white">
                                    <svg class="w-16 h-16 text-white/40" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
                                    </svg>
                                </div>
                                @if($blog->category)
                                    <div class="absolute top-4 left-4">
                                        <span class="px-4 py-2 bg-white/90 backdrop-blur-sm text-dark-900 text-xs font-semibold rounded-full">
                                            {{ $blog->category->name }}
                                        </span>
                                    </div>
                                @endif
                            </div>
                        @endif

                        <!-- Content -->
                        <div class="p-6">
                            <!-- Meta Info -->
                            <div class="flex items-center gap-4 mb-4 text-sm text-dark-500">
                                @if($blog->published_at)
                                    <div class="flex items-center gap-2">
                                        <svg class="w-4 h-4 text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                        </svg>
                                        <span>{{ $blog->published_at->format('d M Y') }}</span>
                                    </div>
                                @endif
                                @if($blog->author)
                                    <div class="flex items-center gap-2">
                                        <svg class="w-4 h-4 text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                        </svg>
                                        <span>{{ $blog->author }}</span>
                                    </div>
                                @endif
                            </div>

                            <!-- Title -->
                            <h3 class="text-xl font-bold text-dark-900 mb-3 group-hover:text-primary-600 transition-colors duration-300 line-clamp-2">
                                {{ $blog->title }}
                            </h3>

                            <!-- Excerpt -->
                            <p class="text-dark-500 mb-6 line-clamp-3 leading-relaxed">
                                {{ $blog->short_description }}
                            </p>

                            <!-- Read More Link -->
                            <a href="{{ route('blog.show', $blog->slug) }}"
                               class="group/link inline-flex items-center gap-2 font-semibold text-primary-600 hover:text-primary-700 transition-colors duration-300">
                                <span>{{ __('messages.read_article') ?? 'Read Article' }}</span>
                                <svg class="w-5 h-5 transform group-hover/link:translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                                </svg>
                            </a>
                        </div>
                    </div>
                </article>
            @empty
                <!-- Default Blog Posts -->
                @php
                    $defaultBlogs = [
                        ['title' => 'Getting Started with Laravel 11', 'category' => 'Technology', 'date' => '18 Mar 2026', 'author' => 'Admin', 'desc' => 'Learn how to get started with Laravel 11 and its new features for modern web development.'],
                        ['title' => 'Best Practices for React Performance', 'category' => 'Development', 'date' => '15 Mar 2026', 'author' => 'Tech Team', 'desc' => 'Optimize your React applications with these proven performance optimization techniques.'],
                        ['title' => 'UI/UX Design Trends 2026', 'category' => 'Design', 'date' => '10 Mar 2026', 'author' => 'Design Team', 'desc' => 'Explore the latest UI/UX design trends that are shaping the digital landscape in 2026.'],
                    ];
                @endphp

                @foreach($defaultBlogs as $index => $item)
                    <article class="group" data-aos="fade-up" data-aos-delay="{{ $index * 100 }}">
                        <div class="relative h-full bg-white rounded-3xl overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-500 border border-dark-100">
                            <div class="relative aspect-video overflow-hidden bg-gradient-to-br from-primary-500 to-accent-500">
                                <div class="absolute inset-0 flex flex-col items-center justify-center text-white">
                                    <svg class="w-12 h-12 text-white/40" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
                                    </svg>
                                </div>

                                <div class="absolute top-4 left-4">
                                    <span class="px-4 py-2 bg-white/90 backdrop-blur-sm text-dark-900 text-xs font-semibold rounded-full">
                                        {{ $item['category'] }}
                                    </span>
                                </div>
                            </div>

                            <div class="p-6">
                                <div class="flex items-center gap-4 mb-4 text-sm text-dark-500">
                                    <div class="flex items-center gap-2">
                                        <svg class="w-4 h-4 text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                        </svg>
                                        <span>{{ $item['date'] }}</span>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <svg class="w-4 h-4 text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                        </svg>
                                        <span>{{ $item['author'] }}</span>
                                    </div>
                                </div>

                                <h3 class="text-xl font-bold text-dark-900 mb-3 group-hover:text-primary-600 transition-colors duration-300 line-clamp-2">
                                    {{ $item['title'] }}
                                </h3>

                                <p class="text-dark-500 mb-6 line-clamp-3 leading-relaxed">
                                    {{ $item['desc'] }}
                                </p>

                                <a href="{{ route('blog') }}"
                                   class="group/link inline-flex items-center gap-2 font-semibold text-primary-600 hover:text-primary-700 transition-colors duration-300">
                                    <span>{{ __('messages.read_article') ?? 'Read Article' }}</span>
                                    <svg class="w-5 h-5 transform group-hover/link:translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </article>
                @endforeach
            @endforelse
        </div>

        <!-- View All Button -->
        <div class="text-center mt-16" data-aos="fade-up" data-aos-delay="800">
            <a href="{{ route('blog') }}" 
               class="group inline-flex items-center gap-2 px-8 py-4 bg-gradient-to-r from-primary-500 to-accent-500 text-white font-semibold rounded-2xl hover:shadow-xl hover:shadow-primary-500/30 transform hover:scale-105 transition-all duration-300">
                <span>{{ __('messages.view_all_posts') ?? 'View All Posts' }}</span>
                <svg class="w-5 h-5 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                </svg>
            </a>
        </div>
    </div>
</section>
