@extends('layouts.admin')

@section('title', 'Create Blog Post')

@section('content')
    <div class="mb-6 animate-fade-in">
        <div class="flex items-center gap-3 mb-4">
            <a href="{{ route('admin.blog.index') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-white dark:bg-dark-900 text-dark-700 dark:text-dark-300 rounded-xl hover:shadow-md transition-all duration-300 text-sm font-medium">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                {{ __('messages.back') }}
            </a>
        </div>
        <h1 class="text-2xl font-bold text-dark-900 dark:text-white flex items-center gap-3">
            <div class="w-10 h-10 bg-gradient-to-br from-green-500 to-green-600 rounded-xl flex items-center justify-center shadow-lg">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
            </div>
            {{ __('messages.create') }} {{ __('messages.blog') }}
        </h1>
        <p class="text-dark-500 dark:text-dark-400 mt-1">Write and publish a new article</p>
    </div>

    <form action="{{ route('admin.blog.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6" x-data="{
        imagePreview: null,
        isDragging: false,
        handleDrop(event) {
            this.isDragging = false;
            const file = event.dataTransfer.files[0];
            if (file) {
                this.validateAndSetImage(file, 'imageInput');
                const dt = new DataTransfer();
                dt.items.add(file);
                $refs.imageInput.files = dt.files;
            }
        },
        validateAndSetImage(file, refName) {
            const allowedTypes = ['image/png', 'image/jpg', 'image/jpeg', 'image/webp'];
            if (!allowedTypes.includes(file.type)) {
                alert('File must be PNG, JPG, JPEG, or WEBP');
                return;
            }
            if (file.size > 5 * 1024 * 1024) {
                alert('File size must be less than 5MB');
                return;
            }
            this.imagePreview = URL.createObjectURL(file);
        },
        handleImageUpload(event) {
            const file = event.target.files[0];
            if (file) {
                this.validateAndSetImage(file, 'imageInput');
            }
        }
    }">
        @csrf

        <div class="grid lg:grid-cols-3 gap-6">
            <!-- Main Content -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Title & Short Description -->
                <div class="bg-white dark:bg-dark-900 rounded-2xl shadow-soft border border-dark-100 dark:border-dark-800 overflow-hidden">
                    <div class="px-6 py-5 border-b border-dark-100 dark:border-dark-800">
                        <h2 class="text-lg font-bold text-dark-900 dark:text-white">{{ __('messages.admin_dashboard') }}</h2>
                        <p class="text-sm text-dark-500 dark:text-dark-400 mt-0.5">Enter the post details</p>
                    </div>
                    <div class="p-6 space-y-6">
                        <div>
                            <label class="block text-sm font-semibold text-dark-700 dark:text-dark-300 mb-2">
                                <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14"/>
                                </svg>
                                Title <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="title" value="{{ old('title') }}" required
                                   class="w-full px-4 py-3 border border-dark-200 dark:border-dark-700 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent bg-white dark:bg-dark-800 text-dark-900 dark:text-white transition-all text-lg"
                                   placeholder="Enter an engaging title">
                            @error('title')
                                <p class="text-red-500 text-sm mt-2 flex items-center gap-1">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                    </svg>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-dark-700 dark:text-dark-300 mb-2">
                                <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"/>
                                </svg>
                                Short Description <span class="text-red-500">*</span>
                            </label>
                            <textarea name="short_description" rows="3" required
                                      class="w-full px-4 py-3 border border-dark-200 dark:border-dark-700 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent bg-white dark:bg-dark-800 text-dark-900 dark:text-white transition-all resize-none"
                                      placeholder="Brief summary for search results and social media">{{ old('short_description') }}</textarea>
                            @error('short_description')
                                <p class="text-red-500 text-sm mt-2 flex items-center gap-1">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                    </svg>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Content -->
                <div class="bg-white dark:bg-dark-900 rounded-2xl shadow-soft border border-dark-100 dark:border-dark-800 overflow-hidden">
                    <div class="px-6 py-5 border-b border-dark-100 dark:border-dark-800">
                        <h2 class="text-lg font-bold text-dark-900 dark:text-white">Content</h2>
                        <p class="text-sm text-dark-500 dark:text-dark-400 mt-0.5">Write your article content</p>
                    </div>
                    <div class="p-6">
                        <label class="block text-sm font-semibold text-dark-700 dark:text-dark-300 mb-2">
                            <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                            Content <span class="text-red-500">*</span>
                        </label>
                        <x-quill-editor 
                            id="content" 
                            name="content" 
                            :value="old('content')" 
                            placeholder="Write your article content here..."
                            :height="400"
                        />
                        @error('content')
                            <p class="text-red-500 text-sm mt-2 flex items-center gap-1">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                </svg>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="space-y-6">
                <!-- Publish Settings -->
                <div class="bg-white dark:bg-dark-900 rounded-2xl shadow-soft border border-dark-100 dark:border-dark-800 overflow-hidden">
                    <div class="px-6 py-5 border-b border-dark-100 dark:border-dark-800">
                        <h2 class="text-lg font-bold text-dark-900 dark:text-white">Publish Settings</h2>
                        <p class="text-sm text-dark-500 dark:text-dark-400 mt-0.5">Control visibility</p>
                    </div>
                    <div class="p-6 space-y-4">
                        <div class="flex items-center justify-between p-4 bg-dark-50 dark:bg-dark-800/50 rounded-xl">
                            <div>
                                <p class="font-semibold text-dark-900 dark:text-white">Published</p>
                                <p class="text-sm text-dark-500 dark:text-dark-400 mt-0.5">Make this post public</p>
                            </div>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" name="is_published" value="1" {{ old('is_published') ? 'checked' : '' }} class="sr-only peer">
                                <div class="w-14 h-7 bg-dark-200 dark:bg-dark-700 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-primary-200 dark:peer-focus:ring-primary-800 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-0.5 after:left-[4px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-6 after:w-6 after:transition-all peer-checked:bg-green-600"></div>
                            </label>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-dark-700 dark:text-dark-300 mb-2">Published At</label>
                            <input type="datetime-local" name="published_at" value="{{ old('published_at') }}"
                                   class="w-full px-4 py-3 border border-dark-200 dark:border-dark-700 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent bg-white dark:bg-dark-800 text-dark-900 dark:text-white transition-all">
                        </div>
                    </div>
                </div>

                <!-- Category & Author -->
                <div class="bg-white dark:bg-dark-900 rounded-2xl shadow-soft border border-dark-100 dark:border-dark-800 overflow-hidden">
                    <div class="px-6 py-5 border-b border-dark-100 dark:border-dark-800">
                        <h2 class="text-lg font-bold text-dark-900 dark:text-white">Details</h2>
                        <p class="text-sm text-dark-500 dark:text-dark-400 mt-0.5">Categorize your post</p>
                    </div>
                    <div class="p-6 space-y-4">
                        <div>
                            <label class="block text-sm font-semibold text-dark-700 dark:text-dark-300 mb-2">Category</label>
                            <select name="category_id"
                                    class="w-full px-4 py-3 border border-dark-200 dark:border-dark-700 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent bg-white dark:bg-dark-800 text-dark-900 dark:text-white transition-all">
                                <option value="">Select Category</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-dark-700 dark:text-dark-300 mb-2">Author</label>
                            <input type="text" name="author" value="{{ old('author', 'Administrator') }}"
                                   class="w-full px-4 py-3 border border-dark-200 dark:border-dark-700 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent bg-white dark:bg-dark-800 text-dark-900 dark:text-white transition-all"
                                   placeholder="Author name">
                        </div>
                    </div>
                </div>

                <!-- Featured Image -->
                <div class="bg-white dark:bg-dark-900 rounded-2xl shadow-soft border border-dark-100 dark:border-dark-800 overflow-hidden">
                    <div class="px-6 py-5 border-b border-dark-100 dark:border-dark-800">
                        <h2 class="text-lg font-bold text-dark-900 dark:text-white">Featured Image</h2>
                        <p class="text-sm text-dark-500 dark:text-dark-400 mt-0.5">Thumbnail for your post</p>
                    </div>
                    <div class="p-6">
                        <div 
                            @click="$refs.imageInput.click()"
                            @dragover.prevent="isDragging = true"
                            @dragleave.prevent="isDragging = false"
                            @drop.prevent="handleDrop"
                            :class="{ 'border-primary-500 bg-primary-50 dark:bg-primary-900/20': isDragging, 'border-dark-300 dark:border-dark-600 bg-dark-50 dark:bg-dark-800/50': !isDragging }"
                            class="flex flex-col items-center justify-center w-full h-48 border-2 border-dashed rounded-xl cursor-pointer hover:bg-dark-100 dark:hover:bg-dark-800 transition-colors"
                        >
                            <template x-if="!imagePreview">
                                <div class="flex flex-col items-center justify-center pt-5 pb-6">
                                    <svg class="w-10 h-10 text-dark-400 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                                    </svg>
                                    <p class="text-sm text-dark-500 dark:text-dark-400"><span class="font-semibold">Click to upload</span> or drag and drop</p>
                                    <p class="text-xs text-dark-400 dark:text-dark-500 mt-1">PNG, JPG, WEBP up to 5MB</p>
                                </div>
                            </template>
                            <template x-if="imagePreview">
                                <div class="flex flex-col items-center justify-center p-4">
                                    <img :src="imagePreview" class="max-h-32 rounded-lg shadow-md mb-3" alt="Preview">
                                    <p class="text-sm text-dark-500 dark:text-dark-400">Click or drop to change</p>
                                </div>
                            </template>
                            <input type="file" name="image" x-ref="imageInput" accept="image/png,image/jpg,image/jpeg,image/webp" @change="handleImageUpload" class="hidden">
                        </div>
                        @error('image')
                            <p class="text-red-500 text-sm mt-2 flex items-center gap-1">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                </svg>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="flex flex-col gap-3">
                    <button type="submit" class="w-full px-6 py-3 bg-gradient-to-r from-green-600 to-green-700 text-white font-semibold rounded-xl hover:shadow-lg hover:shadow-green-500/30 transition-all duration-300 hover:-translate-y-0.5">
                        {{ __('messages.create') }} {{ __('messages.blog') }}
                    </button>
                    <a href="{{ route('admin.blog.index') }}" class="w-full px-6 py-3 bg-white dark:bg-dark-800 text-dark-700 dark:text-dark-300 font-semibold rounded-xl hover:bg-dark-100 dark:hover:bg-dark-700 transition-colors border border-dark-200 dark:border-dark-700 text-center">
                        {{ __('messages.cancel') }}
                    </a>
                </div>
            </div>
        </div>
    </form>
@endsection
