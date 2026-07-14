@extends('layouts.admin')

@section('title', 'Portfolio Management')

@section('content')
    <div class="mb-6 animate-fade-in">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-dark-900 dark:text-white flex items-center gap-3">
                    <div class="w-10 h-10 bg-gradient-to-br from-pink-500 to-pink-600 rounded-xl flex items-center justify-center shadow-lg">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    {{ __('messages.admin_portfolio') }}
                </h1>
                <p class="text-dark-500 dark:text-dark-400 mt-1">Showcase your projects</p>
            </div>
            <a href="{{ route('admin.portfolio.create') }}" class="inline-flex items-center justify-center gap-2 px-5 py-3 bg-gradient-to-r from-pink-600 to-pink-700 text-white font-semibold rounded-xl hover:shadow-lg hover:shadow-pink-500/30 transition-all duration-300 hover:-translate-y-0.5">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Add Project
            </a>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
        <div class="bg-white dark:bg-dark-900 rounded-xl p-4 shadow-soft border border-dark-100 dark:border-dark-800">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-pink-100 dark:bg-pink-900/30 rounded-lg flex items-center justify-center">
                    <svg class="w-5 h-5 text-pink-600 dark:text-pink-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                    </svg>
                </div>
                <div>
                    <p class="text-xs text-dark-500 dark:text-dark-400 font-medium uppercase">Total Projects</p>
                    <p class="text-2xl font-bold text-dark-900 dark:text-white">{{ $portfolios->count() }}</p>
                </div>
            </div>
        </div>
        <div class="bg-white dark:bg-dark-900 rounded-xl p-4 shadow-soft border border-dark-100 dark:border-dark-800">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-green-100 dark:bg-green-900/30 rounded-lg flex items-center justify-center">
                    <svg class="w-5 h-5 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div>
                    <p class="text-xs text-dark-500 dark:text-dark-400 font-medium uppercase">Active</p>
                    <p class="text-2xl font-bold text-dark-900 dark:text-white">{{ $portfolios->where('is_active', true)->count() }}</p>
                </div>
            </div>
        </div>
        <div class="bg-white dark:bg-dark-900 rounded-xl p-4 shadow-soft border border-dark-100 dark:border-dark-800">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-red-100 dark:bg-red-900/30 rounded-lg flex items-center justify-center">
                    <svg class="w-5 h-5 text-red-600 dark:text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div>
                    <p class="text-xs text-dark-500 dark:text-dark-400 font-medium uppercase">Inactive</p>
                    <p class="text-2xl font-bold text-dark-900 dark:text-white">{{ $portfolios->where('is_active', false)->count() }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Projects Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 animate-slide-up">
        @forelse($portfolios as $portfolio)
            <div class="group bg-white dark:bg-dark-900 rounded-2xl shadow-soft border border-dark-100 dark:border-dark-800 overflow-hidden hover:shadow-xl transition-all duration-300 hover:-translate-y-1">
                <!-- Image -->
                <div class="relative aspect-video overflow-hidden">
                    @if($portfolio->image && file_exists(public_path('uploads/' . $portfolio->image)))
                        <img src="{{ asset('uploads/' . $portfolio->image) }}" alt="{{ $portfolio->title }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                    @else
                        <div class="w-full h-full bg-gradient-to-br from-pink-500 to-pink-600 flex flex-col items-center justify-center text-white">
                            <svg class="w-12 h-12 text-white/40 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            <p class="text-white/60 text-xs font-medium truncate px-2">{{ $portfolio->title }}</p>
                        </div>
                    @endif
                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                        <div class="absolute bottom-4 left-4 right-4 flex items-center justify-between">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold {{ $portfolio->is_active ? 'bg-green-500 text-white' : 'bg-red-500 text-white' }}">
                                <span class="w-1.5 h-1.5 rounded-full bg-white animate-pulse"></span>
                                {{ $portfolio->is_active ? 'Active' : 'Inactive' }}
                            </span>
                            <div class="flex items-center gap-2">
                                <a href="{{ route('admin.portfolio.edit', $portfolio) }}" class="p-2 bg-white/20 backdrop-blur-sm hover:bg-white/30 rounded-lg transition-colors text-white" title="Edit">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                    </svg>
                                </a>
                                <form action="{{ route('admin.portfolio.destroy', $portfolio) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" 
                                            @click="$dispatch('open-delete-modal', { action: '{{ route('admin.portfolio.destroy', $portfolio) }}' })"
                                            class="p-2 bg-white/20 backdrop-blur-sm hover:bg-red-500 rounded-lg transition-colors text-white" 
                                            title="{{ __('messages.delete') }}">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Content -->
                <div class="p-5">
                    <div class="flex items-start justify-between gap-3 mb-3">
                        <div class="flex-1 min-w-0">
                            <h3 class="font-bold text-dark-900 dark:text-white text-lg truncate">{{ $portfolio->title }}</h3>
                            @if($portfolio->client)
                                <p class="text-sm text-dark-500 dark:text-dark-400 mt-1 flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                    </svg>
                                    {{ $portfolio->client }}
                                </p>
                            @endif
                        </div>
                        <div class="flex-shrink-0">
                            <div class="flex items-center justify-center w-10 h-10 bg-dark-100 dark:bg-dark-800 rounded-lg">
                                <span class="text-sm font-bold text-dark-700 dark:text-dark-300">{{ $portfolio->order }}</span>
                            </div>
                        </div>
                    </div>

                    <p class="text-sm text-dark-600 dark:text-dark-400 line-clamp-2 mb-4">{{ Str::limit($portfolio->short_description, 80) }}</p>

                    @if($portfolio->technologies_used)
                        <div class="flex flex-wrap gap-2">
                            @foreach(explode(',', $portfolio->technologies_used) as $tech)
                                <span class="px-2.5 py-1 bg-pink-50 dark:bg-pink-900/20 text-pink-600 dark:text-pink-400 rounded-md text-xs font-medium">
                                    {{ trim($tech) }}
                                </span>
                            @endforeach
                        </div>
                    @endif

                    @if($portfolio->project_url)
                        <a href="{{ $portfolio->project_url }}" target="_blank" class="mt-4 inline-flex items-center gap-2 text-sm font-medium text-pink-600 dark:text-pink-400 hover:text-pink-700 dark:hover:text-pink-300 transition-colors">
                            <span>View Project</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                            </svg>
                        </a>
                    @endif
                </div>
            </div>
        @empty
            <div class="col-span-full">
                <div class="bg-white dark:bg-dark-900 rounded-2xl shadow-soft border border-dark-100 dark:border-dark-800 overflow-hidden p-16 text-center">
                    <div class="flex flex-col items-center">
                        <div class="w-20 h-20 bg-dark-100 dark:bg-dark-800 rounded-full flex items-center justify-center mb-4">
                            <svg class="w-10 h-10 text-dark-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <p class="text-dark-500 dark:text-dark-400 font-medium">No portfolio projects found</p>
                        <p class="text-dark-400 dark:text-dark-500 text-sm mt-1">Get started by adding your first project</p>
                        <a href="{{ route('admin.portfolio.create') }}" class="mt-4 inline-flex items-center gap-2 px-4 py-2 bg-pink-600 text-white rounded-lg hover:bg-pink-700 transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                            </svg>
                            Add Project
                        </a>
                    </div>
                </div>
            </div>
        @endforelse
    </div>

    <!-- Delete Modal -->
    <x-delete-modal />
@endsection
