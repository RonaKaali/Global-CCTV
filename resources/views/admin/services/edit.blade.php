@extends('layouts.admin')

@section('title', 'Edit Service')

@section('content')
    <div class="mb-6 animate-fade-in">
        <div class="flex items-center gap-3 mb-4">
            <a href="{{ route('admin.services.index') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-white dark:bg-dark-900 text-dark-700 dark:text-dark-300 rounded-xl hover:shadow-md transition-all duration-300 text-sm font-medium">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Back
            </a>
        </div>
        <h1 class="text-2xl font-bold text-dark-900 dark:text-white flex items-center gap-3">
            <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl flex items-center justify-center shadow-lg">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
            </div>
            Edit Service
        </h1>
        <p class="text-dark-500 dark:text-dark-400 mt-1">Update service information</p>
    </div>

    <div class="grid lg:grid-cols-3 gap-6" x-data="{
        iconPreview: null,
        isDragging: false,
        handleDrop(event) {
            this.isDragging = false;
            const file = event.dataTransfer.files[0];
            if (file) {
                this.validateAndSetImage(file);
                const dt = new DataTransfer();
                dt.items.add(file);
                $refs.iconInput.files = dt.files;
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
            this.iconPreview = URL.createObjectURL(file);
        },
        handleImageUpload(event) {
            const file = event.target.files[0];
            if (file) {
                this.validateAndSetImage(file);
            }
        }
    }">
        <!-- Form -->
        <div class="lg:col-span-2">
            <form action="{{ route('admin.services.update', $service) }}" method="POST" enctype="multipart/form-data" class="bg-white dark:bg-dark-900 rounded-2xl shadow-soft border border-dark-100 dark:border-dark-800 overflow-hidden">
                @csrf
                @method('PUT')

                <div class="px-6 py-5 border-b border-dark-100 dark:border-dark-800">
                    <h2 class="text-lg font-bold text-dark-900 dark:text-white">Service Information</h2>
                    <p class="text-sm text-dark-500 dark:text-dark-400 mt-0.5">Update the service details</p>
                </div>

                <div class="p-6 space-y-6">
                    <!-- Title -->
                    <div>
                        <label class="block text-sm font-semibold text-dark-700 dark:text-dark-300 mb-2">
                            <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14"/>
                            </svg>
                            Service Title <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="title" value="{{ old('title', $service->title) }}" required
                               class="w-full px-4 py-3 border border-dark-200 dark:border-dark-700 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent bg-white dark:bg-dark-800 text-dark-900 dark:text-white transition-all text-lg"
                               placeholder="e.g., Web Development">
                        @error('title')
                            <p class="text-red-500 text-sm mt-2 flex items-center gap-1">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                </svg>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <!-- Short Description -->
                    <div>
                        <label class="block text-sm font-semibold text-dark-700 dark:text-dark-300 mb-2">
                            <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"/>
                            </svg>
                            Short Description <span class="text-red-500">*</span>
                        </label>
                        <textarea name="short_description" rows="3" required
                                  class="w-full px-4 py-3 border border-dark-200 dark:border-dark-700 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent bg-white dark:bg-dark-800 text-dark-900 dark:text-white transition-all resize-none"
                                  placeholder="Brief description for cards and listings">{{ old('short_description', $service->short_description) }}</textarea>
                        @error('short_description')
                            <p class="text-red-500 text-sm mt-2 flex items-center gap-1">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                </svg>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <!-- Full Description -->
                    <div>
                        <label class="block text-sm font-semibold text-dark-700 dark:text-dark-300 mb-2">
                            <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                            Full Description <span class="text-red-500">*</span>
                        </label>
                        <x-quill-editor 
                            id="description" 
                            name="description" 
                            :value="old('description', $service->description)" 
                            placeholder="Detailed service description..."
                            :height="400"
                        />
                        @error('description')
                            <p class="text-red-500 text-sm mt-2 flex items-center gap-1">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                </svg>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <!-- Icon Upload -->
                    <div>
                        <label class="block text-sm font-semibold text-dark-700 dark:text-dark-300 mb-2">
                            <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            Service Icon
                        </label>
                        
                        <!-- Current Icon -->
                        @if($service->icon)
                            <div class="mb-4">
                                <p class="text-sm text-dark-500 dark:text-dark-400 mb-2">Current Icon</p>
                                <div class="w-20 h-20 bg-gradient-to-br from-blue-50 to-blue-100 dark:from-blue-900/20 dark:to-blue-900/10 rounded-xl flex items-center justify-center p-2 border border-blue-200 dark:border-blue-800">
                                    <img src="{{ asset('uploads/' . $service->icon) }}" alt="{{ $service->title }}" class="w-full h-full object-contain">
                                </div>
                            </div>
                        @endif
                        
                        <div class="mt-2">
                            <div 
                                @click="$refs.iconInput.click()"
                                @dragover.prevent="isDragging = true"
                                @dragleave.prevent="isDragging = false"
                                @drop.prevent="handleDrop"
                                :class="{ 'border-primary-500 bg-primary-50 dark:bg-primary-900/20': isDragging, 'border-dark-300 dark:border-dark-600 bg-dark-50 dark:bg-dark-800/50': !isDragging }"
                                class="flex flex-col items-center justify-center w-full h-48 border-2 border-dashed rounded-xl cursor-pointer hover:bg-dark-100 dark:hover:bg-dark-800 transition-colors"
                            >
                                <template x-if="!iconPreview">
                                    <div class="flex flex-col items-center justify-center pt-5 pb-6">
                                        <svg class="w-10 h-10 text-dark-400 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                                        </svg>
                                        <p class="text-sm text-dark-500 dark:text-dark-400"><span class="font-semibold">Click to upload new icon</span> or drag and drop</p>
                                        <p class="text-xs text-dark-400 dark:text-dark-500 mt-1">Leave empty to keep current</p>
                                    </div>
                                </template>
                                <template x-if="iconPreview">
                                    <div class="flex flex-col items-center justify-center p-4">
                                        <img :src="iconPreview" class="max-h-32 rounded-lg shadow-md mb-3" alt="New Icon">
                                        <p class="text-sm text-dark-500 dark:text-dark-400">Click or drop to change</p>
                                    </div>
                                </template>
                                <input type="file" name="icon" x-ref="iconInput" accept="image/png,image/jpg,image/jpeg,image/webp" @change="handleImageUpload" class="hidden">
                            </div>
                            @error('icon')
                                <p class="text-red-500 text-sm mt-2 flex items-center gap-1">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                    </svg>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>
                    </div>

                    <!-- Order -->
                    <div>
                        <label class="block text-sm font-semibold text-dark-700 dark:text-dark-300 mb-2">Display Order</label>
                        <input type="number" name="order" value="{{ old('order', $service->order) }}"
                               class="w-full px-4 py-3 border border-dark-200 dark:border-dark-700 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent bg-white dark:bg-dark-800 text-dark-900 dark:text-white transition-all"
                               placeholder="0">
                        <p class="text-xs text-dark-500 dark:text-dark-400 mt-1">Lower numbers appear first</p>
                    </div>

                    <!-- Active Toggle -->
                    <div class="flex items-center justify-between p-4 bg-dark-50 dark:bg-dark-800/50 rounded-xl">
                        <div>
                            <p class="font-semibold text-dark-900 dark:text-white">Active Status</p>
                            <p class="text-sm text-dark-500 dark:text-dark-400 mt-0.5">Show this service on the website</p>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $service->is_active) ? 'checked' : '' }} class="sr-only peer">
                            <div class="w-14 h-7 bg-dark-200 dark:bg-dark-700 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-primary-200 dark:peer-focus:ring-primary-800 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-0.5 after:left-[4px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-6 after:w-6 after:transition-all peer-checked:bg-blue-600"></div>
                            <span class="ml-3 text-sm font-medium text-dark-700 dark:text-dark-300">Enabled</span>
                        </label>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="px-6 py-4 bg-dark-50 dark:bg-dark-800/50 border-t border-dark-100 dark:border-dark-800 flex items-center justify-end gap-3">
                    <a href="{{ route('admin.services.index') }}" class="px-6 py-3 bg-white dark:bg-dark-800 text-dark-700 dark:text-dark-300 font-semibold rounded-xl hover:bg-dark-100 dark:hover:bg-dark-700 transition-colors border border-dark-200 dark:border-dark-700">
                        Cancel
                    </a>
                    <button type="submit" class="px-6 py-3 bg-gradient-to-r from-blue-600 to-blue-700 text-white font-semibold rounded-xl hover:shadow-lg hover:shadow-blue-500/30 transition-all duration-300 hover:-translate-y-0.5">
                        Update Service
                    </button>
                </div>
            </form>
        </div>

        <!-- Preview Panel -->
        <div class="lg:col-span-1">
            <div class="bg-white dark:bg-dark-900 rounded-2xl shadow-soft border border-dark-100 dark:border-dark-800 overflow-hidden sticky top-6">
                <div class="px-6 py-5 border-b border-dark-100 dark:border-dark-800">
                    <h2 class="text-lg font-bold text-dark-900 dark:text-white">Preview</h2>
                    <p class="text-sm text-dark-500 dark:text-dark-400 mt-0.5">Updated service appearance</p>
                </div>
                <div class="p-6">
                    <!-- Service Card Preview -->
                    <div class="bg-gradient-to-br from-blue-50 to-blue-100 dark:from-blue-900/20 dark:to-blue-900/10 rounded-2xl p-6 border border-blue-200 dark:border-blue-800">
                        <div class="w-16 h-16 bg-white dark:bg-dark-800 rounded-xl flex items-center justify-center shadow-md mb-4 mx-auto">
                            <template x-if="iconPreview">
                                <img :src="iconPreview" class="w-10 h-10 object-contain" alt="New Icon">
                            </template>
                            <template x-if="!iconPreview">
                                @if($service->icon)
                                    <img src="{{ asset('uploads/' . $service->icon) }}" class="w-10 h-10 object-contain" alt="Current Icon">
                                @else
                                    <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                    </svg>
                                @endif
                            </template>
                        </div>
                        <h3 x-text="$el.parentElement.parentElement.querySelector('input[name=title]').value || 'Service Title'" class="text-lg font-bold text-dark-900 dark:text-white text-center mb-2"></h3>
                        <p x-text="$el.parentElement.parentElement.querySelector('textarea[name=short_description]').value || 'Short description will appear here'" class="text-sm text-dark-600 dark:text-dark-400 text-center line-clamp-3"></p>
                    </div>

                    <!-- Current Info -->
                    <div class="mt-6 space-y-3">
                        <div class="flex items-center justify-between p-3 bg-dark-50 dark:bg-dark-800/50 rounded-xl">
                            <span class="text-sm text-dark-500 dark:text-dark-400">Current Order</span>
                            <span class="text-sm font-bold text-dark-900 dark:text-white">{{ $service->order }}</span>
                        </div>
                        <div class="flex items-center justify-between p-3 bg-dark-50 dark:bg-dark-800/50 rounded-xl">
                            <span class="text-sm text-dark-500 dark:text-dark-400">Status</span>
                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold {{ $service->is_active ? 'bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-400' : 'bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-400' }}">
                                <span class="w-1.5 h-1.5 rounded-full {{ $service->is_active ? 'bg-green-500 animate-pulse' : 'bg-red-500' }}"></span>
                                {{ $service->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
