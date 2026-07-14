@extends('layouts.admin')

@section('title', 'Create Slider')

@section('content')
    <div class="mb-6 animate-fade-in">
        <div class="flex items-center gap-3 mb-4">
            <a href="{{ route('admin.sliders.index') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-white dark:bg-dark-900 text-dark-700 dark:text-dark-300 rounded-xl hover:shadow-md transition-all duration-300 text-sm font-medium">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Back
            </a>
        </div>
        <h1 class="text-2xl font-bold text-dark-900 dark:text-white flex items-center gap-3">
            <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl flex items-center justify-center shadow-lg">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
            </div>
            Create New Slider
        </h1>
        <p class="text-dark-500 dark:text-dark-400 mt-1">Add a new banner to your homepage slider</p>
    </div>

    <div class="grid lg:grid-cols-3 gap-6" x-data="{
        imagePreview: null,
        title: '{{ old('title', '') }}',
        subtitle: '{{ old('subtitle', '') }}',
        linkText: '{{ old('link_text', '') }}',
        isDragging: false,
        handleImageUpload(event) {
            const file = event.target.files[0];
            if (file) {
                this.validateAndSetImage(file);
            }
        },
        handleDrop(event) {
            this.isDragging = false;
            const file = event.dataTransfer.files[0];
            if (file) {
                this.validateAndSetImage(file);
                const dt = new DataTransfer();
                dt.items.add(file);
                $refs.imageInput.files = dt.files;
            }
        },
        validateAndSetImage(file) {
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
        }
    }">
        <!-- Form -->
        <div class="lg:col-span-2">
            <form action="{{ route('admin.sliders.store') }}" method="POST" enctype="multipart/form-data" class="bg-white dark:bg-dark-900 rounded-2xl shadow-soft border border-dark-100 dark:border-dark-800 overflow-hidden">
                @csrf

                <div class="px-6 py-5 border-b border-dark-100 dark:border-dark-800">
                    <h2 class="text-lg font-bold text-dark-900 dark:text-white">Slider Information</h2>
                    <p class="text-sm text-dark-500 dark:text-dark-400 mt-0.5">Fill in the details below</p>
                </div>

                <div class="p-6 space-y-6">
                    <!-- Title -->
                    <div>
                        <label class="block text-sm font-semibold text-dark-700 dark:text-dark-300 mb-2">
                            <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14"/>
                            </svg>
                            Title
                        </label>
                        <input type="text" name="title" x-model="title"
                               class="w-full px-4 py-3 border border-dark-200 dark:border-dark-700 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent bg-white dark:bg-dark-800 text-dark-900 dark:text-white transition-all"
                               placeholder="Enter slider title (optional)">
                        @error('title')
                            <p class="text-red-500 text-sm mt-2 flex items-center gap-1">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                </svg>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <!-- Subtitle -->
                    <div>
                        <label class="block text-sm font-semibold text-dark-700 dark:text-dark-300 mb-2">
                            <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"/>
                            </svg>
                            Subtitle
                        </label>
                        <input type="text" name="subtitle" x-model="subtitle"
                               class="w-full px-4 py-3 border border-dark-200 dark:border-dark-700 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent bg-white dark:bg-dark-800 text-dark-900 dark:text-white transition-all"
                               placeholder="Enter slider subtitle (optional)">
                    </div>

                    <!-- Image Upload -->
                    <div>
                        <label class="block text-sm font-semibold text-dark-700 dark:text-dark-300 mb-2">
                            <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            Banner Image <span class="text-red-500">*</span>
                        </label>
                        <div class="mt-2">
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
                                        <p class="text-sm text-dark-500 dark:text-dark-400">Click or drop to change image</p>
                                    </div>
                                </template>
                                <input type="file" name="image" x-ref="imageInput" accept="image/png,image/jpg,image/jpeg,image/webp" required @change="handleImageUpload" class="hidden">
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

                    <!-- Link Fields -->
                    <div class="grid sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-semibold text-dark-700 dark:text-dark-300 mb-2">Link Text</label>
                            <input type="text" name="link_text" x-model="linkText"
                                   class="w-full px-4 py-3 border border-dark-200 dark:border-dark-700 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent bg-white dark:bg-dark-800 text-dark-900 dark:text-white transition-all"
                                   placeholder="Learn More">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-dark-700 dark:text-dark-300 mb-2">Link URL</label>
                            <input type="url" name="link_url" value="{{ old('link_url') }}"
                                   class="w-full px-4 py-3 border border-dark-200 dark:border-dark-700 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent bg-white dark:bg-dark-800 text-dark-900 dark:text-white transition-all"
                                   placeholder="https://example.com">
                        </div>
                    </div>

                    <!-- Order -->
                    <div>
                        <label class="block text-sm font-semibold text-dark-700 dark:text-dark-300 mb-2">Display Order</label>
                        <input type="number" name="order" value="{{ old('order', 0) }}"
                               class="w-full px-4 py-3 border border-dark-200 dark:border-dark-700 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent bg-white dark:bg-dark-800 text-dark-900 dark:text-white transition-all"
                               placeholder="0">
                        <p class="text-xs text-dark-500 dark:text-dark-400 mt-1">Lower numbers appear first</p>
                    </div>

                    <!-- Active Toggle -->
                    <div class="flex items-center justify-between p-4 bg-dark-50 dark:bg-dark-800/50 rounded-xl">
                        <div>
                            <p class="font-semibold text-dark-900 dark:text-white">Active Status</p>
                            <p class="text-sm text-dark-500 dark:text-dark-400 mt-0.5">Show this slider on the homepage</p>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }} class="sr-only peer">
                            <div class="w-14 h-7 bg-dark-200 dark:bg-dark-700 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-primary-200 dark:peer-focus:ring-primary-800 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-0.5 after:left-[4px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-6 after:w-6 after:transition-all peer-checked:bg-primary-600"></div>
                            <span class="ml-3 text-sm font-medium text-dark-700 dark:text-dark-300">Enabled</span>
                        </label>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="px-6 py-4 bg-dark-50 dark:bg-dark-800/50 border-t border-dark-100 dark:border-dark-800 flex items-center justify-end gap-3">
                    <a href="{{ route('admin.sliders.index') }}" class="px-6 py-3 bg-white dark:bg-dark-800 text-dark-700 dark:text-dark-300 font-semibold rounded-xl hover:bg-dark-100 dark:hover:bg-dark-700 transition-colors border border-dark-200 dark:border-dark-700">
                        Cancel
                    </a>
                    <button type="submit" class="px-6 py-3 bg-gradient-to-r from-blue-600 to-blue-700 text-white font-semibold rounded-xl hover:shadow-lg hover:shadow-blue-500/30 transition-all duration-300 hover:-translate-y-0.5">
                        Create Slider
                    </button>
                </div>
            </form>
        </div>

        <!-- Preview Panel -->
        <div class="lg:col-span-1">
            <div class="bg-white dark:bg-dark-900 rounded-2xl shadow-soft border border-dark-100 dark:border-dark-800 overflow-hidden sticky top-6">
                <div class="px-6 py-5 border-b border-dark-100 dark:border-dark-800">
                    <h2 class="text-lg font-bold text-dark-900 dark:text-white">Live Preview</h2>
                    <p class="text-sm text-dark-500 dark:text-dark-400 mt-0.5">How your slider will look</p>
                </div>
                <div class="p-6">
                    <div class="aspect-video bg-gradient-to-br from-dark-100 to-dark-200 dark:from-dark-800 dark:to-dark-900 rounded-xl overflow-hidden relative group">
                        <!-- Image Preview -->
                        <template x-if="imagePreview">
                            <img :src="imagePreview" class="w-full h-full object-cover" alt="Preview">
                        </template>
                        <template x-if="!imagePreview">
                            <div class="w-full h-full flex flex-col items-center justify-center text-dark-400">
                                <svg class="w-12 h-12 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                <span class="text-sm">No image uploaded</span>
                            </div>
                        </template>
                        <!-- Overlay with title -->
                        <div class="absolute bottom-0 left-0 right-0 p-4 bg-gradient-to-t from-black/70 to-transparent">
                            <p x-text="title || 'Slider Title'" class="text-white font-bold text-lg truncate"></p>
                            <p x-text="subtitle" class="text-white/80 text-sm truncate"></p>
                            <template x-if="linkText">
                                <span class="inline-block mt-2 px-3 py-1 bg-primary-500 text-white text-xs font-semibold rounded-lg" x-text="linkText"></span>
                            </template>
                        </div>
                    </div>

                    <!-- Info Cards -->
                    <div class="mt-6 space-y-3">
                        <div class="flex items-center gap-3 p-3 bg-blue-50 dark:bg-blue-900/20 rounded-xl">
                            <div class="w-8 h-8 bg-blue-100 dark:bg-blue-900/40 rounded-lg flex items-center justify-center">
                                <svg class="w-4 h-4 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <div>
                                <p class="text-xs font-semibold text-dark-700 dark:text-dark-300">Recommended Size</p>
                                <p class="text-xs text-dark-500 dark:text-dark-400">1920x1080px (16:9)</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-3 p-3 bg-green-50 dark:bg-green-900/20 rounded-xl">
                            <div class="w-8 h-8 bg-green-100 dark:bg-green-900/40 rounded-lg flex items-center justify-center">
                                <svg class="w-4 h-4 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <div>
                                <p class="text-xs font-semibold text-dark-700 dark:text-dark-300">Max File Size</p>
                                <p class="text-xs text-dark-500 dark:text-dark-400">5MB per image</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    // Alpine.js is already loaded in the layout
</script>
@endpush
