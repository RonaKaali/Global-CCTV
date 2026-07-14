@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    <div class="mb-8 animate-fade-in">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-3xl font-bold text-dark-900 dark:text-white">{{ __('messages.admin_dashboard') }}</h1>
                <p class="text-dark-500 dark:text-dark-400 mt-1">Welcome back, Administrator! Here's what's happening today.</p>
            </div>
            <div class="flex items-center gap-3">
                <span class="px-4 py-2 bg-white dark:bg-dark-900 rounded-xl text-sm font-medium text-dark-600 dark:text-dark-300 shadow-soft">
                    <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    {{ now()->format('l, F j, Y') }}
                </span>
            </div>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-4 mb-8">
        <!-- Sliders -->
        <div class="group bg-white dark:bg-dark-900 rounded-2xl p-5 shadow-soft hover:shadow-glow transition-all duration-300 hover:-translate-y-1 border border-dark-100 dark:border-dark-800">
            <div class="flex items-center justify-between mb-3">
                <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl flex items-center justify-center shadow-lg group-hover:scale-110 transition-transform duration-300">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
                <span class="flex items-center text-green-500 text-xs font-semibold">
                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                    </svg>
                    +2
                </span>
            </div>
            <p class="text-dark-500 dark:text-dark-400 text-xs font-medium uppercase tracking-wider">Sliders</p>
            <p class="text-3xl font-bold text-dark-900 dark:text-white mt-1">{{ $stats['sliders'] }}</p>
        </div>

        <!-- Services -->
        <div class="group bg-white dark:bg-dark-900 rounded-2xl p-5 shadow-soft hover:shadow-glow transition-all duration-300 hover:-translate-y-1 border border-dark-100 dark:border-dark-800">
            <div class="flex items-center justify-between mb-3">
                <div class="w-12 h-12 bg-gradient-to-br from-green-500 to-green-600 rounded-xl flex items-center justify-center shadow-lg group-hover:scale-110 transition-transform duration-300">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                </div>
                <span class="flex items-center text-green-500 text-xs font-semibold">
                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                    </svg>
                    +1
                </span>
            </div>
            <p class="text-dark-500 dark:text-dark-400 text-xs font-medium uppercase tracking-wider">Services</p>
            <p class="text-3xl font-bold text-dark-900 dark:text-white mt-1">{{ $stats['services'] }}</p>
        </div>

        <!-- Technologies -->
        <div class="group bg-white dark:bg-dark-900 rounded-2xl p-5 shadow-soft hover:shadow-glow transition-all duration-300 hover:-translate-y-1 border border-dark-100 dark:border-dark-800">
            <div class="flex items-center justify-between mb-3">
                <div class="w-12 h-12 bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl flex items-center justify-center shadow-lg group-hover:scale-110 transition-transform duration-300">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                </div>
            </div>
            <p class="text-dark-500 dark:text-dark-400 text-xs font-medium uppercase tracking-wider">Technologies</p>
            <p class="text-3xl font-bold text-dark-900 dark:text-white mt-1">{{ $stats['technologies'] }}</p>
        </div>

        <!-- Portfolios -->
        <div class="group bg-white dark:bg-dark-900 rounded-2xl p-5 shadow-soft hover:shadow-glow transition-all duration-300 hover:-translate-y-1 border border-dark-100 dark:border-dark-800">
            <div class="flex items-center justify-between mb-3">
                <div class="w-12 h-12 bg-gradient-to-br from-pink-500 to-pink-600 rounded-xl flex items-center justify-center shadow-lg group-hover:scale-110 transition-transform duration-300">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                    </svg>
                </div>
            </div>
            <p class="text-dark-500 dark:text-dark-400 text-xs font-medium uppercase tracking-wider">Portfolios</p>
            <p class="text-3xl font-bold text-dark-900 dark:text-white mt-1">{{ $stats['portfolios'] }}</p>
        </div>

        <!-- Blog Posts -->
        <div class="group bg-white dark:bg-dark-900 rounded-2xl p-5 shadow-soft hover:shadow-glow transition-all duration-300 hover:-translate-y-1 border border-dark-100 dark:border-dark-800">
            <div class="flex items-center justify-between mb-3">
                <div class="w-12 h-12 bg-gradient-to-br from-orange-500 to-orange-600 rounded-xl flex items-center justify-center shadow-lg group-hover:scale-110 transition-transform duration-300">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
                    </svg>
                </div>
                <span class="flex items-center text-green-500 text-xs font-semibold">
                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                    </svg>
                    +5
                </span>
            </div>
            <p class="text-dark-500 dark:text-dark-400 text-xs font-medium uppercase tracking-wider">Blog Posts</p>
            <p class="text-3xl font-bold text-dark-900 dark:text-white mt-1">{{ $stats['blogs'] }}</p>
        </div>

        <!-- Messages -->
        <div class="group bg-white dark:bg-dark-900 rounded-2xl p-5 shadow-soft hover:shadow-glow transition-all duration-300 hover:-translate-y-1 border border-dark-100 dark:border-dark-800">
            <div class="flex items-center justify-between mb-3">
                <div class="w-12 h-12 bg-gradient-to-br from-red-500 to-red-600 rounded-xl flex items-center justify-center shadow-lg group-hover:scale-110 transition-transform duration-300 relative">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                    @if($stats['messages'] > 0)
                        <span class="absolute -top-1 -right-1 w-5 h-5 bg-white text-red-500 rounded-full text-xs font-bold flex items-center justify-center animate-pulse">
                            {{ $stats['messages'] }}
                        </span>
                    @endif
                </div>
            </div>
            <p class="text-dark-500 dark:text-dark-400 text-xs font-medium uppercase tracking-wider">Messages</p>
            <p class="text-3xl font-bold text-dark-900 dark:text-white mt-1">{{ $stats['messages'] }}</p>
        </div>
    </div>

    <!-- Quick Actions & Recent Activity -->
    <div class="grid lg:grid-cols-3 gap-6">
        <!-- Quick Actions -->
        <div class="lg:col-span-2 bg-white dark:bg-dark-900 rounded-2xl shadow-soft border border-dark-100 dark:border-dark-800 overflow-hidden">
            <div class="px-6 py-5 border-b border-dark-100 dark:border-dark-800 flex items-center justify-between">
                <div>
                    <h2 class="text-lg font-bold text-dark-900 dark:text-white">Quick Actions</h2>
                    <p class="text-sm text-dark-500 dark:text-dark-400 mt-0.5">Create new content instantly</p>
                </div>
                <div class="w-10 h-10 bg-primary-100 dark:bg-primary-900/30 rounded-xl flex items-center justify-center">
                    <svg class="w-5 h-5 text-primary-600 dark:text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    </svg>
                </div>
            </div>
            <div class="p-6">
                <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <a href="{{ route('admin.sliders.create') }}" class="group flex flex-col items-center p-5 bg-gradient-to-br from-blue-50 to-blue-100 dark:from-blue-900/20 dark:to-blue-900/10 rounded-2xl hover:shadow-lg transition-all duration-300 hover:-translate-y-1">
                        <div class="w-14 h-14 bg-white dark:bg-dark-800 rounded-xl flex items-center justify-center shadow-md group-hover:scale-110 transition-transform duration-300">
                            <svg class="w-7 h-7 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                            </svg>
                        </div>
                        <span class="mt-3 text-sm font-semibold text-dark-700 dark:text-dark-300 text-center">Add Slider</span>
                    </a>

                    <a href="{{ route('admin.blog.create') }}" class="group flex flex-col items-center p-5 bg-gradient-to-br from-green-50 to-green-100 dark:from-green-900/20 dark:to-green-900/10 rounded-2xl hover:shadow-lg transition-all duration-300 hover:-translate-y-1">
                        <div class="w-14 h-14 bg-white dark:bg-dark-800 rounded-xl flex items-center justify-center shadow-md group-hover:scale-110 transition-transform duration-300">
                            <svg class="w-7 h-7 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                            </svg>
                        </div>
                        <span class="mt-3 text-sm font-semibold text-dark-700 dark:text-dark-300 text-center">Add Blog</span>
                    </a>

                    <a href="{{ route('admin.services.create') }}" class="group flex flex-col items-center p-5 bg-gradient-to-br from-purple-50 to-purple-100 dark:from-purple-900/20 dark:to-purple-900/10 rounded-2xl hover:shadow-lg transition-all duration-300 hover:-translate-y-1">
                        <div class="w-14 h-14 bg-white dark:bg-dark-800 rounded-xl flex items-center justify-center shadow-md group-hover:scale-110 transition-transform duration-300">
                            <svg class="w-7 h-7 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                            </svg>
                        </div>
                        <span class="mt-3 text-sm font-semibold text-dark-700 dark:text-dark-300 text-center">Add Service</span>
                    </a>

                    <a href="{{ route('admin.portfolio.create') }}" class="group flex flex-col items-center p-5 bg-gradient-to-br from-pink-50 to-pink-100 dark:from-pink-900/20 dark:to-pink-900/10 rounded-2xl hover:shadow-lg transition-all duration-300 hover:-translate-y-1">
                        <div class="w-14 h-14 bg-white dark:bg-dark-800 rounded-xl flex items-center justify-center shadow-md group-hover:scale-110 transition-transform duration-300">
                            <svg class="w-7 h-7 text-pink-600 dark:text-pink-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                            </svg>
                        </div>
                        <span class="mt-3 text-sm font-semibold text-dark-700 dark:text-dark-300 text-center">Add Portfolio</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- System Info -->
        <div class="bg-white dark:bg-dark-900 rounded-2xl shadow-soft border border-dark-100 dark:border-dark-800 overflow-hidden">
            <div class="px-6 py-5 border-b border-dark-100 dark:border-dark-800">
                <h2 class="text-lg font-bold text-dark-900 dark:text-white">System Info</h2>
                <p class="text-sm text-dark-500 dark:text-dark-400 mt-0.5">Application status</p>
            </div>
            <div class="p-6 space-y-4">
                <div class="flex items-center justify-between p-3 bg-dark-50 dark:bg-dark-800/50 rounded-xl">
                    <div class="flex items-center gap-3">
                        <div class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></div>
                        <span class="text-sm font-medium text-dark-700 dark:text-dark-300">System Status</span>
                    </div>
                    <span class="text-sm font-bold text-green-600 dark:text-green-400">Online</span>
                </div>

                <div class="flex items-center justify-between p-3 bg-dark-50 dark:bg-dark-800/50 rounded-xl">
                    <div class="flex items-center gap-3">
                        <svg class="w-5 h-5 text-dark-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span class="text-sm font-medium text-dark-700 dark:text-dark-300">Laravel Version</span>
                    </div>
                    <span class="text-sm font-bold text-dark-900 dark:text-white">{{ app()->version() }}</span>
                </div>

                <div class="flex items-center justify-between p-3 bg-dark-50 dark:bg-dark-800/50 rounded-xl">
                    <div class="flex items-center gap-3">
                        <svg class="w-5 h-5 text-dark-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span class="text-sm font-medium text-dark-700 dark:text-dark-300">Environment</span>
                    </div>
                    <span class="text-sm font-bold text-dark-900 dark:text-white">{{ ucfirst(app()->environment()) }}</span>
                </div>

                <div class="flex items-center justify-between p-3 bg-dark-50 dark:bg-dark-800/50 rounded-xl">
                    <div class="flex items-center gap-3">
                        <svg class="w-5 h-5 text-dark-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        <span class="text-sm font-medium text-dark-700 dark:text-dark-300">Last Login</span>
                    </div>
                    <span class="text-sm font-bold text-dark-900 dark:text-white">{{ now()->format('M d, H:i') }}</span>
                </div>
            </div>
        </div>
    </div>
@endsection
