@extends('layouts.admin')

@section('title', 'Landing Page Settings')

@push('styles')
<style>
    [x-cloak] { display: none !important; }
</style>
@endpush

@section('content')
    <div class="mb-8 animate-fade-in">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-dark-900 dark:text-white">Landing Page Settings</h1>
                <p class="text-dark-500 dark:text-dark-400 mt-1">Manage all landing page content</p>
            </div>
        </div>
    </div>

    <form action="{{ route('admin.landing-page-settings.update') }}" method="POST" enctype="multipart/form-data" x-data="{
        activeTab: 'hero',
        heroBgPreview: '{{ $settings->hero_background ? asset('uploads/' . $settings->hero_background) : '' }}',
        aboutImage1Preview: '{{ $settings->about_image_1 ? asset('uploads/' . $settings->about_image_1) : '' }}',
        aboutImage2Preview: '{{ $settings->about_image_2 ? asset('uploads/' . $settings->about_image_2) : '' }}',
        aboutImage3Preview: '{{ $settings->about_image_3 ? asset('uploads/' . $settings->about_image_3) : '' }}',
        isDraggingHero: false,
        isDraggingAbout1: false,
        isDraggingAbout2: false,
        isDraggingAbout3: false,
        handleDrop(event, type) {
            const dragMap = { hero_background: 'isDraggingHero', about_image_1: 'isDraggingAbout1', about_image_2: 'isDraggingAbout2', about_image_3: 'isDraggingAbout3' };
            this[dragMap[type]] = false;
            const file = event.dataTransfer.files[0];
            if (file) {
                this.validateAndSetImage(file, type);
                const dt = new DataTransfer();
                dt.items.add(file);
                $refs[type + 'Input'].files = dt.files;
            }
        },
        validateAndSetImage(file, type) {
            const allowedTypes = ['image/png', 'image/jpg', 'image/jpeg', 'image/webp'];
            if (!allowedTypes.includes(file.type)) {
                alert('File must be PNG, JPG, JPEG, or WEBP');
                return;
            }
            if (file.size > 5 * 1024 * 1024) {
                alert('File size must be less than 5MB');
                return;
            }
            const previewMap = { hero_background: 'heroBgPreview', about_image_1: 'aboutImage1Preview', about_image_2: 'aboutImage2Preview', about_image_3: 'aboutImage3Preview' };
            this[previewMap[type]] = URL.createObjectURL(file);
        },
        handleImageUpload(event, type) {
            const file = event.target.files[0];
            if (file) {
                this.validateAndSetImage(file, type);
            }
        }
    }" class="space-y-6">
        @csrf

        <!-- Tabs -->
        <div class="bg-white dark:bg-dark-900 rounded-2xl shadow-soft border border-dark-100 dark:border-dark-800 overflow-hidden">
            <div class="border-b border-dark-200 dark:border-dark-800 overflow-x-auto">
                <div class="flex">
                    <button type="button" @click="activeTab = 'hero'" :class="activeTab === 'hero' ? 'border-primary-500 text-primary-600 dark:text-primary-400' : 'border-transparent text-dark-500 dark:text-dark-400 hover:text-dark-700 dark:hover:text-dark-300'" class="px-6 py-4 text-sm font-medium whitespace-nowrap border-b-2 transition-colors">Hero</button>
                    <button type="button" @click="activeTab = 'about'" :class="activeTab === 'about' ? 'border-primary-500 text-primary-600 dark:text-primary-400' : 'border-transparent text-dark-500 dark:text-dark-400 hover:text-dark-700 dark:hover:text-dark-300'" class="px-6 py-4 text-sm font-medium whitespace-nowrap border-b-2 transition-colors">About</button>
                    <button type="button" @click="activeTab = 'services'" :class="activeTab === 'services' ? 'border-primary-500 text-primary-600 dark:text-primary-400' : 'border-transparent text-dark-500 dark:text-dark-400 hover:text-dark-700 dark:hover:text-dark-300'" class="px-6 py-4 text-sm font-medium whitespace-nowrap border-b-2 transition-colors">Services</button>
                    <button type="button" @click="activeTab = 'technologies'" :class="activeTab === 'technologies' ? 'border-primary-500 text-primary-600 dark:text-primary-400' : 'border-transparent text-dark-500 dark:text-dark-400 hover:text-dark-700 dark:hover:text-dark-300'" class="px-6 py-4 text-sm font-medium whitespace-nowrap border-b-2 transition-colors">Technologies</button>
                    <button type="button" @click="activeTab = 'portfolio'" :class="activeTab === 'portfolio' ? 'border-primary-500 text-primary-600 dark:text-primary-400' : 'border-transparent text-dark-500 dark:text-dark-400 hover:text-dark-700 dark:hover:text-dark-300'" class="px-6 py-4 text-sm font-medium whitespace-nowrap border-b-2 transition-colors">Portfolio</button>
                    <button type="button" @click="activeTab = 'blog'" :class="activeTab === 'blog' ? 'border-primary-500 text-primary-600 dark:text-primary-400' : 'border-transparent text-dark-500 dark:text-dark-400 hover:text-dark-700 dark:hover:text-dark-300'" class="px-6 py-4 text-sm font-medium whitespace-nowrap border-b-2 transition-colors">Blog</button>
                    <button type="button" @click="activeTab = 'cta'" :class="activeTab === 'cta' ? 'border-primary-500 text-primary-600 dark:text-primary-400' : 'border-transparent text-dark-500 dark:text-dark-400 hover:text-dark-700 dark:hover:text-dark-300'" class="px-6 py-4 text-sm font-medium whitespace-nowrap border-b-2 transition-colors">Home CTA</button>
                    <button type="button" @click="activeTab = 'about-page'" :class="activeTab === 'about-page' ? 'border-primary-500 text-primary-600 dark:text-primary-400' : 'border-transparent text-dark-500 dark:text-dark-400 hover:text-dark-700 dark:hover:text-dark-300'" class="px-6 py-4 text-sm font-medium whitespace-nowrap border-b-2 transition-colors">About Page</button>
                    <button type="button" @click="activeTab = 'values'" :class="activeTab === 'values' ? 'border-primary-500 text-primary-600 dark:text-primary-400' : 'border-transparent text-dark-500 dark:text-dark-400 hover:text-dark-700 dark:hover:text-dark-300'" class="px-6 py-4 text-sm font-medium whitespace-nowrap border-b-2 transition-colors">Why Choose Us</button>
                    <button type="button" @click="activeTab = 'expertise'" :class="activeTab === 'expertise' ? 'border-primary-500 text-primary-600 dark:text-primary-400' : 'border-transparent text-dark-500 dark:text-dark-400 hover:text-dark-700 dark:hover:text-dark-300'" class="px-6 py-4 text-sm font-medium whitespace-nowrap border-b-2 transition-colors">Our Expertise</button>
                </div>
            </div>

            <div class="p-6">
                <!-- Hero Section -->
                <div x-show="activeTab === 'hero'" x-cloak class="space-y-6">
                    <h3 class="text-lg font-semibold text-dark-900 dark:text-white mb-4">Hero Section</h3>
                    
                    <!-- Hero Slider Toggle -->
                    <div class="flex items-center justify-between p-4 bg-gradient-to-r from-primary-50 to-accent-50 dark:from-primary-900/20 dark:to-accent-900/20 rounded-xl border border-primary-200 dark:border-primary-800">
                        <div class="flex-1">
                            <h4 class="text-base font-semibold text-dark-900 dark:text-white">Enable Hero Slider</h4>
                            <p class="text-sm text-dark-600 dark:text-dark-400 mt-1">Toggle between animated slider or static modern grid layout</p>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="hidden" name="hero_slider_enabled" value="0">
                            <input type="checkbox" name="hero_slider_enabled" value="1" {{ old('hero_slider_enabled', $settings->hero_slider_enabled ?? 1) ? 'checked' : '' }} class="sr-only peer">
                            <div class="w-14 h-7 bg-dark-200 dark:bg-dark-700 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-primary-300 dark:peer-focus:ring-primary-800 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-0.5 after:left-[4px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-6 after:w-6 after:transition-all dark:border-gray-600 peer-checked:bg-primary-500"></div>
                            <span class="ml-3 text-sm font-medium text-dark-700 dark:text-dark-300" x-text="document.querySelector('input[name=\'hero_slider_enabled\']').checked ? 'Slider Mode' : 'Static Grid'"></span>
                        </label>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-dark-700 dark:text-dark-300 mb-2">Hero Title</label>
                            <input type="text" name="hero_title" value="{{ old('hero_title', $settings->hero_title) }}" class="w-full px-4 py-3 bg-dark-50 dark:bg-dark-800 border border-dark-200 dark:border-dark-700 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent dark:text-white transition-all">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-dark-700 dark:text-dark-300 mb-2">Hero Subtitle</label>
                            <input type="text" name="hero_subtitle" value="{{ old('hero_subtitle', $settings->hero_subtitle) }}" class="w-full px-4 py-3 bg-dark-50 dark:bg-dark-800 border border-dark-200 dark:border-dark-700 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent dark:text-white transition-all">
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-dark-700 dark:text-dark-300 mb-2">Hero Description</label>
                        <textarea name="hero_description" rows="3" class="w-full px-4 py-3 bg-dark-50 dark:bg-dark-800 border border-dark-200 dark:border-dark-700 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent dark:text-white transition-all">{{ old('hero_description', $settings->hero_description) }}</textarea>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-dark-700 dark:text-dark-300 mb-2">CTA Button Text</label>
                            <input type="text" name="hero_cta_text" value="{{ old('hero_cta_text', $settings->hero_cta_text) }}" class="w-full px-4 py-3 bg-dark-50 dark:bg-dark-800 border border-dark-200 dark:border-dark-700 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent dark:text-white transition-all">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-dark-700 dark:text-dark-300 mb-2">CTA Button Link</label>
                            <input type="text" name="hero_cta_link" value="{{ old('hero_cta_link', $settings->hero_cta_link) }}" class="w-full px-4 py-3 bg-dark-50 dark:bg-dark-800 border border-dark-200 dark:border-dark-700 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent dark:text-white transition-all">
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-dark-700 dark:text-dark-300 mb-2">Hero Background Image</label>
                        <div 
                            @click="$refs.hero_backgroundInput.click()"
                            @dragover.prevent="isDraggingHero = true"
                            @dragleave.prevent="isDraggingHero = false"
                            @drop.prevent="handleDrop($event, 'hero_background')"
                            :class="{ 'border-primary-500 bg-primary-50 dark:bg-primary-900/20': isDraggingHero, 'border-dark-300 dark:border-dark-600 bg-dark-50 dark:bg-dark-800': !isDraggingHero }"
                            class="flex flex-col items-center justify-center w-full h-48 border-2 border-dashed rounded-xl cursor-pointer hover:border-primary-500 transition-colors"
                        >
                            <template x-if="heroBgPreview"><img :src="heroBgPreview" class="h-full object-cover rounded-lg"></template>
                            <template x-if="!heroBgPreview"><div class="text-center"><svg class="w-12 h-12 mx-auto text-dark-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg><p class="text-sm text-dark-500 mt-2">Click to upload or drag & drop</p></div></template>
                            <input type="file" name="hero_background" x-ref="hero_backgroundInput" accept="image/*" @change="handleImageUpload($event, 'hero_background')" class="hidden">
                        </div>
                    </div>
                </div>

                <!-- About Section -->
                <div x-show="activeTab === 'about'" x-cloak class="space-y-6">
                    <h3 class="text-lg font-semibold text-dark-900 dark:text-white mb-4">About Section</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div><label class="block text-sm font-medium text-dark-700 dark:text-dark-300 mb-2">About Title</label><input type="text" name="about_title" value="{{ old('about_title', $settings->about_title) }}" class="w-full px-4 py-3 bg-dark-50 dark:bg-dark-800 border border-dark-200 dark:border-dark-700 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent dark:text-white"></div>
                        <div><label class="block text-sm font-medium text-dark-700 dark:text-dark-300 mb-2">About Subtitle</label><input type="text" name="about_subtitle" value="{{ old('about_subtitle', $settings->about_subtitle) }}" class="w-full px-4 py-3 bg-dark-50 dark:bg-dark-800 border border-dark-200 dark:border-dark-700 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent dark:text-white"></div>
                    </div>
                    <div><label class="block text-sm font-medium text-dark-700 dark:text-dark-300 mb-2">About Description</label><textarea name="about_description" rows="4" class="w-full px-4 py-3 bg-dark-50 dark:bg-dark-800 border border-dark-200 dark:border-dark-700 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent dark:text-white">{{ old('about_description', $settings->about_description) }}</textarea></div>
                    
                    <h4 class="text-md font-semibold text-dark-900 dark:text-white mt-6 mb-4">About Images</h4>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-dark-700 dark:text-dark-300 mb-2">Image 1 (Top Left)</label>
                            <div 
                                @click="$refs.about_image_1Input.click()"
                                @dragover.prevent="isDraggingAbout1 = true"
                                @dragleave.prevent="isDraggingAbout1 = false"
                                @drop.prevent="handleDrop($event, 'about_image_1')"
                                :class="{ 'border-primary-500 bg-primary-50 dark:bg-primary-900/20': isDraggingAbout1, 'border-dark-300 dark:border-dark-600 bg-dark-50 dark:bg-dark-800': !isDraggingAbout1 }"
                                class="flex flex-col items-center justify-center w-full h-40 border-2 border-dashed rounded-xl cursor-pointer hover:border-primary-500 transition-colors"
                            >
                                <template x-if="aboutImage1Preview"><img :src="aboutImage1Preview" class="h-full object-cover rounded-lg"></template>
                                <template x-if="!aboutImage1Preview"><div class="text-center"><svg class="w-8 h-8 mx-auto text-dark-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg><p class="text-xs text-dark-500 mt-2">Click to upload or drag & drop</p></div></template>
                                <input type="file" name="about_image_1" x-ref="about_image_1Input" accept="image/*" @change="handleImageUpload($event, 'about_image_1')" class="hidden">
                            </div>
                            @if($settings->about_image_1)<button type="button" onclick="deleteAboutImage('about_image_1')" class="mt-2 text-xs text-red-500 hover:text-red-700">Remove image</button>@endif
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-dark-700 dark:text-dark-300 mb-2">Image 2 (Bottom Left)</label>
                            <div 
                                @click="$refs.about_image_2Input.click()"
                                @dragover.prevent="isDraggingAbout2 = true"
                                @dragleave.prevent="isDraggingAbout2 = false"
                                @drop.prevent="handleDrop($event, 'about_image_2')"
                                :class="{ 'border-primary-500 bg-primary-50 dark:bg-primary-900/20': isDraggingAbout2, 'border-dark-300 dark:border-dark-600 bg-dark-50 dark:bg-dark-800': !isDraggingAbout2 }"
                                class="flex flex-col items-center justify-center w-full h-40 border-2 border-dashed rounded-xl cursor-pointer hover:border-primary-500 transition-colors"
                            >
                                <template x-if="aboutImage2Preview"><img :src="aboutImage2Preview" class="h-full object-cover rounded-lg"></template>
                                <template x-if="!aboutImage2Preview"><div class="text-center"><svg class="w-8 h-8 mx-auto text-dark-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg><p class="text-xs text-dark-500 mt-2">Click to upload or drag & drop</p></div></template>
                                <input type="file" name="about_image_2" x-ref="about_image_2Input" accept="image/*" @change="handleImageUpload($event, 'about_image_2')" class="hidden">
                            </div>
                            @if($settings->about_image_2)<button type="button" onclick="deleteAboutImage('about_image_2')" class="mt-2 text-xs text-red-500 hover:text-red-700">Remove image</button>@endif
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-dark-700 dark:text-dark-300 mb-2">Image 3 (Top Right)</label>
                            <div 
                                @click="$refs.about_image_3Input.click()"
                                @dragover.prevent="isDraggingAbout3 = true"
                                @dragleave.prevent="isDraggingAbout3 = false"
                                @drop.prevent="handleDrop($event, 'about_image_3')"
                                :class="{ 'border-primary-500 bg-primary-50 dark:bg-primary-900/20': isDraggingAbout3, 'border-dark-300 dark:border-dark-600 bg-dark-50 dark:bg-dark-800': !isDraggingAbout3 }"
                                class="flex flex-col items-center justify-center w-full h-40 border-2 border-dashed rounded-xl cursor-pointer hover:border-primary-500 transition-colors"
                            >
                                <template x-if="aboutImage3Preview"><img :src="aboutImage3Preview" class="h-full object-cover rounded-lg"></template>
                                <template x-if="!aboutImage3Preview"><div class="text-center"><svg class="w-8 h-8 mx-auto text-dark-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg><p class="text-xs text-dark-500 mt-2">Click to upload or drag & drop</p></div></template>
                                <input type="file" name="about_image_3" x-ref="about_image_3Input" accept="image/*" @change="handleImageUpload($event, 'about_image_3')" class="hidden">
                            </div>
                            @if($settings->about_image_3)<button type="button" onclick="deleteAboutImage('about_image_3')" class="mt-2 text-xs text-red-500 hover:text-red-700">Remove image</button>@endif
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
                        <div><label class="block text-sm font-medium text-dark-700 dark:text-dark-300 mb-2">Stats Value (e.g., 5+)</label><input type="text" name="about_stats_value" value="{{ old('about_stats_value', $settings->about_stats_value) }}" class="w-full px-4 py-3 bg-dark-50 dark:bg-dark-800 border border-dark-200 dark:border-dark-700 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent dark:text-white"></div>
                        <div><label class="block text-sm font-medium text-dark-700 dark:text-dark-300 mb-2">Stats Label (e.g., Years of Excellence)</label><input type="text" name="about_stats_label" value="{{ old('about_stats_label', $settings->about_stats_label) }}" class="w-full px-4 py-3 bg-dark-50 dark:bg-dark-800 border border-dark-200 dark:border-dark-700 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent dark:text-white"></div>
                    </div>
                    <div><label class="block text-sm font-medium text-dark-700 dark:text-dark-300 mb-2">Badge Text (e.g., 100% Client Satisfaction)</label><input type="text" name="about_badge_text" value="{{ old('about_badge_text', $settings->about_badge_text) }}" class="w-full px-4 py-3 bg-dark-50 dark:bg-dark-800 border border-dark-200 dark:border-dark-700 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent dark:text-white"></div>

                    <h4 class="text-md font-semibold text-dark-900 dark:text-white mt-6 mb-4">Stats Section</h4>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div><label class="block text-sm font-medium text-dark-700 dark:text-dark-300 mb-2">Projects Count</label><input type="text" name="about_stats_projects" value="{{ old('about_stats_projects', $settings->about_stats_projects) }}" placeholder="50+" class="w-full px-4 py-3 bg-dark-50 dark:bg-dark-800 border border-dark-200 dark:border-dark-700 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent dark:text-white"></div>
                        <div><label class="block text-sm font-medium text-dark-700 dark:text-dark-300 mb-2">Clients Count</label><input type="text" name="about_stats_clients" value="{{ old('about_stats_clients', $settings->about_stats_clients) }}" placeholder="30+" class="w-full px-4 py-3 bg-dark-50 dark:bg-dark-800 border border-dark-200 dark:border-dark-700 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent dark:text-white"></div>
                        <div><label class="block text-sm font-medium text-dark-700 dark:text-dark-300 mb-2">Years Experience</label><input type="text" name="about_stats_experience" value="{{ old('about_stats_experience', $settings->about_stats_experience) }}" placeholder="5+" class="w-full px-4 py-3 bg-dark-50 dark:bg-dark-800 border border-dark-200 dark:border-dark-700 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent dark:text-white"></div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-4">
                        <div><label class="block text-sm font-medium text-dark-700 dark:text-dark-300 mb-2">Projects Label</label><input type="text" name="about_stats_projects_label" value="{{ old('about_stats_projects_label', $settings->about_stats_projects_label) }}" class="w-full px-4 py-3 bg-dark-50 dark:bg-dark-800 border border-dark-200 dark:border-dark-700 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent dark:text-white"></div>
                        <div><label class="block text-sm font-medium text-dark-700 dark:text-dark-300 mb-2">Clients Label</label><input type="text" name="about_stats_clients_label" value="{{ old('about_stats_clients_label', $settings->about_stats_clients_label) }}" class="w-full px-4 py-3 bg-dark-50 dark:bg-dark-800 border border-dark-200 dark:border-dark-700 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent dark:text-white"></div>
                        <div><label class="block text-sm font-medium text-dark-700 dark:text-dark-300 mb-2">Experience Label</label><input type="text" name="about_stats_experience_label" value="{{ old('about_stats_experience_label', $settings->about_stats_experience_label) }}" class="w-full px-4 py-3 bg-dark-50 dark:bg-dark-800 border border-dark-200 dark:border-dark-700 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent dark:text-white"></div>
                    </div>

                    <h4 class="text-md font-semibold text-dark-900 dark:text-white mt-6 mb-4">Features</h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div><label class="block text-sm font-medium text-dark-700 dark:text-dark-300 mb-2">Feature 1 Title</label><input type="text" name="about_feature_1_title" value="{{ old('about_feature_1_title', $settings->about_feature_1_title) }}" class="w-full px-4 py-3 bg-dark-50 dark:bg-dark-800 border border-dark-200 dark:border-dark-700 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent dark:text-white"></div>
                        <div><label class="block text-sm font-medium text-dark-700 dark:text-dark-300 mb-2">Feature 1 Description</label><input type="text" name="about_feature_1_desc" value="{{ old('about_feature_1_desc', $settings->about_feature_1_desc) }}" class="w-full px-4 py-3 bg-dark-50 dark:bg-dark-800 border border-dark-200 dark:border-dark-700 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent dark:text-white"></div>
                        <div><label class="block text-sm font-medium text-dark-700 dark:text-dark-300 mb-2">Feature 2 Title</label><input type="text" name="about_feature_2_title" value="{{ old('about_feature_2_title', $settings->about_feature_2_title) }}" class="w-full px-4 py-3 bg-dark-50 dark:bg-dark-800 border border-dark-200 dark:border-dark-700 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent dark:text-white"></div>
                        <div><label class="block text-sm font-medium text-dark-700 dark:text-dark-300 mb-2">Feature 2 Description</label><input type="text" name="about_feature_2_desc" value="{{ old('about_feature_2_desc', $settings->about_feature_2_desc) }}" class="w-full px-4 py-3 bg-dark-50 dark:bg-dark-800 border border-dark-200 dark:border-dark-700 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent dark:text-white"></div>
                        <div><label class="block text-sm font-medium text-dark-700 dark:text-dark-300 mb-2">Feature 3 Title</label><input type="text" name="about_feature_3_title" value="{{ old('about_feature_3_title', $settings->about_feature_3_title) }}" class="w-full px-4 py-3 bg-dark-50 dark:bg-dark-800 border border-dark-200 dark:border-dark-700 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent dark:text-white"></div>
                        <div><label class="block text-sm font-medium text-dark-700 dark:text-dark-300 mb-2">Feature 3 Description</label><input type="text" name="about_feature_3_desc" value="{{ old('about_feature_3_desc', $settings->about_feature_3_desc) }}" class="w-full px-4 py-3 bg-dark-50 dark:bg-dark-800 border border-dark-200 dark:border-dark-700 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent dark:text-white"></div>
                        <div><label class="block text-sm font-medium text-dark-700 dark:text-dark-300 mb-2">Feature 4 Title</label><input type="text" name="about_feature_4_title" value="{{ old('about_feature_4_title', $settings->about_feature_4_title) }}" class="w-full px-4 py-3 bg-dark-50 dark:bg-dark-800 border border-dark-200 dark:border-dark-700 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent dark:text-white"></div>
                        <div><label class="block text-sm font-medium text-dark-700 dark:text-dark-300 mb-2">Feature 4 Description</label><input type="text" name="about_feature_4_desc" value="{{ old('about_feature_4_desc', $settings->about_feature_4_desc) }}" class="w-full px-4 py-3 bg-dark-50 dark:bg-dark-800 border border-dark-200 dark:border-dark-700 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent dark:text-white"></div>
                    </div>
                </div>

                <!-- Services Section -->
                <div x-show="activeTab === 'services'" x-cloak class="space-y-6">
                    <h3 class="text-lg font-semibold text-dark-900 dark:text-white mb-4">Services Section</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div><label class="block text-sm font-medium text-dark-700 dark:text-dark-300 mb-2">Services Title</label><input type="text" name="services_title" value="{{ old('services_title', $settings->services_title) }}" class="w-full px-4 py-3 bg-dark-50 dark:bg-dark-800 border border-dark-200 dark:border-dark-700 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent dark:text-white"></div>
                        <div><label class="block text-sm font-medium text-dark-700 dark:text-dark-300 mb-2">Services Subtitle</label><input type="text" name="services_subtitle" value="{{ old('services_subtitle', $settings->services_subtitle) }}" class="w-full px-4 py-3 bg-dark-50 dark:bg-dark-800 border border-dark-200 dark:border-dark-700 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent dark:text-white"></div>
                    </div>
                    <div><label class="block text-sm font-medium text-dark-700 dark:text-dark-300 mb-2">Services CTA Title</label><input type="text" name="services_cta_title" value="{{ old('services_cta_title', $settings->services_cta_title) }}" class="w-full px-4 py-3 bg-dark-50 dark:bg-dark-800 border border-dark-200 dark:border-dark-700 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent dark:text-white"></div>
                    <div><label class="block text-sm font-medium text-dark-700 dark:text-dark-300 mb-2">Services CTA Description</label><textarea name="services_cta_description" rows="3" class="w-full px-4 py-3 bg-dark-50 dark:bg-dark-800 border border-dark-200 dark:border-dark-700 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent dark:text-white">{{ old('services_cta_description', $settings->services_cta_description) }}</textarea></div>
                </div>

                <!-- Technologies Section -->
                <div x-show="activeTab === 'technologies'" x-cloak class="space-y-6">
                    <h3 class="text-lg font-semibold text-dark-900 dark:text-white mb-4">Technologies Section</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div><label class="block text-sm font-medium text-dark-700 dark:text-dark-300 mb-2">Technologies Title</label><input type="text" name="technologies_title" value="{{ old('technologies_title', $settings->technologies_title) }}" class="w-full px-4 py-3 bg-dark-50 dark:bg-dark-800 border border-dark-200 dark:border-dark-700 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent dark:text-white"></div>
                        <div><label class="block text-sm font-medium text-dark-700 dark:text-dark-300 mb-2">Technologies Subtitle</label><input type="text" name="technologies_subtitle" value="{{ old('technologies_subtitle', $settings->technologies_subtitle) }}" class="w-full px-4 py-3 bg-dark-50 dark:bg-dark-800 border border-dark-200 dark:border-dark-700 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent dark:text-white"></div>
                    </div>
                    <div><label class="block text-sm font-medium text-dark-700 dark:text-dark-300 mb-2">Technologies Commitment</label><input type="text" name="technologies_commitment" value="{{ old('technologies_commitment', $settings->technologies_commitment) }}" class="w-full px-4 py-3 bg-dark-50 dark:bg-dark-800 border border-dark-200 dark:border-dark-700 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent dark:text-white"></div>
                    <div><label class="block text-sm font-medium text-dark-700 dark:text-dark-300 mb-2">Technologies CTA Description</label><textarea name="technologies_cta_description" rows="3" class="w-full px-4 py-3 bg-dark-50 dark:bg-dark-800 border border-dark-200 dark:border-dark-700 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent dark:text-white">{{ old('technologies_cta_description', $settings->technologies_cta_description) }}</textarea></div>
                </div>

                <!-- Portfolio Section -->
                <div x-show="activeTab === 'portfolio'" x-cloak class="space-y-6">
                    <h3 class="text-lg font-semibold text-dark-900 dark:text-white mb-4">Portfolio Section</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div><label class="block text-sm font-medium text-dark-700 dark:text-dark-300 mb-2">Portfolio Title</label><input type="text" name="portfolio_title" value="{{ old('portfolio_title', $settings->portfolio_title) }}" class="w-full px-4 py-3 bg-dark-50 dark:bg-dark-800 border border-dark-200 dark:border-dark-700 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent dark:text-white"></div>
                        <div><label class="block text-sm font-medium text-dark-700 dark:text-dark-300 mb-2">Portfolio Subtitle</label><input type="text" name="portfolio_subtitle" value="{{ old('portfolio_subtitle', $settings->portfolio_subtitle) }}" class="w-full px-4 py-3 bg-dark-50 dark:bg-dark-800 border border-dark-200 dark:border-dark-700 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent dark:text-white"></div>
                    </div>
                    <div><label class="block text-sm font-medium text-dark-700 dark:text-dark-300 mb-2">Portfolio CTA Title</label><input type="text" name="portfolio_cta_title" value="{{ old('portfolio_cta_title', $settings->portfolio_cta_title) }}" class="w-full px-4 py-3 bg-dark-50 dark:bg-dark-800 border border-dark-200 dark:border-dark-700 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent dark:text-white"></div>
                    <div><label class="block text-sm font-medium text-dark-700 dark:text-dark-300 mb-2">Portfolio CTA Description</label><textarea name="portfolio_cta_description" rows="3" class="w-full px-4 py-3 bg-dark-50 dark:bg-dark-800 border border-dark-200 dark:border-dark-700 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent dark:text-white">{{ old('portfolio_cta_description', $settings->portfolio_cta_description) }}</textarea></div>
                    <div><label class="block text-sm font-medium text-dark-700 dark:text-dark-300 mb-2">Portfolio Team Description</label><textarea name="portfolio_team_description" rows="3" class="w-full px-4 py-3 bg-dark-50 dark:bg-dark-800 border border-dark-200 dark:border-dark-700 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent dark:text-white">{{ old('portfolio_team_description', $settings->portfolio_team_description) }}</textarea></div>
                </div>

                <!-- Blog Section -->
                <div x-show="activeTab === 'blog'" x-cloak class="space-y-6">
                    <h3 class="text-lg font-semibold text-dark-900 dark:text-white mb-4">Blog Section</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div><label class="block text-sm font-medium text-dark-700 dark:text-dark-300 mb-2">Blog Title</label><input type="text" name="blog_title" value="{{ old('blog_title', $settings->blog_title) }}" class="w-full px-4 py-3 bg-dark-50 dark:bg-dark-800 border border-dark-200 dark:border-dark-700 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent dark:text-white"></div>
                        <div><label class="block text-sm font-medium text-dark-700 dark:text-dark-300 mb-2">Blog Subtitle</label><input type="text" name="blog_subtitle" value="{{ old('blog_subtitle', $settings->blog_subtitle) }}" class="w-full px-4 py-3 bg-dark-50 dark:bg-dark-800 border border-dark-200 dark:border-dark-700 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent dark:text-white"></div>
                    </div>
                    <div><label class="block text-sm font-medium text-dark-700 dark:text-dark-300 mb-2">Blog CTA Title</label><input type="text" name="blog_cta_title" value="{{ old('blog_cta_title', $settings->blog_cta_title) }}" class="w-full px-4 py-3 bg-dark-50 dark:bg-dark-800 border border-dark-200 dark:border-dark-700 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent dark:text-white"></div>
                    <div><label class="block text-sm font-medium text-dark-700 dark:text-dark-300 mb-2">Blog CTA Description</label><textarea name="blog_cta_description" rows="3" class="w-full px-4 py-3 bg-dark-50 dark:bg-dark-800 border border-dark-200 dark:border-dark-700 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent dark:text-white">{{ old('blog_cta_description', $settings->blog_cta_description) }}</textarea></div>
                </div>

                <!-- Home CTA Section -->
                <div x-show="activeTab === 'cta'" x-cloak class="space-y-6">
                    <h3 class="text-lg font-semibold text-dark-900 dark:text-white mb-4">Home CTA Section</h3>
                    <div><label class="block text-sm font-medium text-dark-700 dark:text-dark-300 mb-2">CTA Badge Text</label><input type="text" name="home_cta_badge" value="{{ old('home_cta_badge', $settings->home_cta_badge) }}" class="w-full px-4 py-3 bg-dark-50 dark:bg-dark-800 border border-dark-200 dark:border-dark-700 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent dark:text-white"></div>
                    <div><label class="block text-sm font-medium text-dark-700 dark:text-dark-300 mb-2">CTA Title</label><input type="text" name="home_cta_title" value="{{ old('home_cta_title', $settings->home_cta_title) }}" class="w-full px-4 py-3 bg-dark-50 dark:bg-dark-800 border border-dark-200 dark:border-dark-700 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent dark:text-white"></div>
                    <div><label class="block text-sm font-medium text-dark-700 dark:text-dark-300 mb-2">CTA Description</label><textarea name="home_cta_description" rows="3" class="w-full px-4 py-3 bg-dark-50 dark:bg-dark-800 border border-dark-200 dark:border-dark-700 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent dark:text-white">{{ old('home_cta_description', $settings->home_cta_description) }}</textarea></div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div><label class="block text-sm font-medium text-dark-700 dark:text-dark-300 mb-2">CTA Button Text</label><input type="text" name="home_cta_button_text" value="{{ old('home_cta_button_text', $settings->home_cta_button_text) }}" class="w-full px-4 py-3 bg-dark-50 dark:bg-dark-800 border border-dark-200 dark:border-dark-700 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent dark:text-white"></div>
                        <div><label class="block text-sm font-medium text-dark-700 dark:text-dark-300 mb-2">Phone Number</label><input type="text" name="home_cta_phone" value="{{ old('home_cta_phone', $settings->home_cta_phone) }}" class="w-full px-4 py-3 bg-dark-50 dark:bg-dark-800 border border-dark-200 dark:border-dark-700 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent dark:text-white"></div>
                    </div>
                    <h4 class="text-md font-semibold text-dark-900 dark:text-white mt-6 mb-4">Statistics</h4>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div><label class="block text-sm font-medium text-dark-700 dark:text-dark-300 mb-2">Stat 1 Value</label><input type="text" name="home_cta_stat_1_value" value="{{ old('home_cta_stat_1_value', $settings->home_cta_stat_1_value) }}" class="w-full px-4 py-3 bg-dark-50 dark:bg-dark-800 border border-dark-200 dark:border-dark-700 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent dark:text-white"></div>
                        <div><label class="block text-sm font-medium text-dark-700 dark:text-dark-300 mb-2">Stat 1 Label</label><input type="text" name="home_cta_stat_1_label" value="{{ old('home_cta_stat_1_label', $settings->home_cta_stat_1_label) }}" class="w-full px-4 py-3 bg-dark-50 dark:bg-dark-800 border border-dark-200 dark:border-dark-700 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent dark:text-white"></div>
                        <div><label class="block text-sm font-medium text-dark-700 dark:text-dark-300 mb-2">Stat 2 Value</label><input type="text" name="home_cta_stat_2_value" value="{{ old('home_cta_stat_2_value', $settings->home_cta_stat_2_value) }}" class="w-full px-4 py-3 bg-dark-50 dark:bg-dark-800 border border-dark-200 dark:border-dark-700 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent dark:text-white"></div>
                        <div><label class="block text-sm font-medium text-dark-700 dark:text-dark-300 mb-2">Stat 2 Label</label><input type="text" name="home_cta_stat_2_label" value="{{ old('home_cta_stat_2_label', $settings->home_cta_stat_2_label) }}" class="w-full px-4 py-3 bg-dark-50 dark:bg-dark-800 border border-dark-200 dark:border-dark-700 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent dark:text-white"></div>
                        <div><label class="block text-sm font-medium text-dark-700 dark:text-dark-300 mb-2">Stat 3 Value</label><input type="text" name="home_cta_stat_3_value" value="{{ old('home_cta_stat_3_value', $settings->home_cta_stat_3_value) }}" class="w-full px-4 py-3 bg-dark-50 dark:bg-dark-800 border border-dark-200 dark:border-dark-700 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent dark:text-white"></div>
                        <div><label class="block text-sm font-medium text-dark-700 dark:text-dark-300 mb-2">Stat 3 Label</label><input type="text" name="home_cta_stat_3_label" value="{{ old('home_cta_stat_3_label', $settings->home_cta_stat_3_label) }}" class="w-full px-4 py-3 bg-dark-50 dark:bg-dark-800 border border-dark-200 dark:border-dark-700 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent dark:text-white"></div>
                    </div>
                </div>

                <!-- About Page -->
                <div x-show="activeTab === 'about-page'" x-cloak class="space-y-6">
                    <h3 class="text-lg font-semibold text-dark-900 dark:text-white mb-4">About Page Settings</h3>
                    <div><label class="block text-sm font-medium text-dark-700 dark:text-dark-300 mb-2">About Page Title</label><input type="text" name="about_page_title" value="{{ old('about_page_title', $settings->about_page_title) }}" class="w-full px-4 py-3 bg-dark-50 dark:bg-dark-800 border border-dark-200 dark:border-dark-700 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent dark:text-white"></div>
                    <div><label class="block text-sm font-medium text-dark-700 dark:text-dark-300 mb-2">About Page Description</label><textarea name="about_page_description" rows="3" class="w-full px-4 py-3 bg-dark-50 dark:bg-dark-800 border border-dark-200 dark:border-dark-700 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent dark:text-white">{{ old('about_page_description', $settings->about_page_description) }}</textarea></div>
                    <div><label class="block text-sm font-medium text-dark-700 dark:text-dark-300 mb-2">About Page Content</label><textarea name="about_page_content" rows="6" class="w-full px-4 py-3 bg-dark-50 dark:bg-dark-800 border border-dark-200 dark:border-dark-700 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent dark:text-white">{{ old('about_page_content', $settings->about_page_content) }}</textarea></div>
                </div>

                <!-- Values / Why Choose Us Section -->
                <div x-show="activeTab === 'values'" x-cloak class="space-y-6">
                    <h3 class="text-lg font-semibold text-dark-900 dark:text-white mb-4">Why Choose Us Section</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div><label class="block text-sm font-medium text-dark-700 dark:text-dark-300 mb-2">Section Title</label><input type="text" name="values_title" value="{{ old('values_title', $settings->values_title) }}" class="w-full px-4 py-3 bg-dark-50 dark:bg-dark-800 border border-dark-200 dark:border-dark-700 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent dark:text-white"></div>
                        <div><label class="block text-sm font-medium text-dark-700 dark:text-dark-300 mb-2">Section Subtitle</label><input type="text" name="values_subtitle" value="{{ old('values_subtitle', $settings->values_subtitle) }}" class="w-full px-4 py-3 bg-dark-50 dark:bg-dark-800 border border-dark-200 dark:border-dark-700 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent dark:text-white"></div>
                    </div>
                    <div><label class="block text-sm font-medium text-dark-700 dark:text-dark-300 mb-2">Commitment Text</label><textarea name="values_commitment" rows="3" class="w-full px-4 py-3 bg-dark-50 dark:bg-dark-800 border border-dark-200 dark:border-dark-700 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent dark:text-white">{{ old('values_commitment', $settings->values_commitment) }}</textarea></div>
                    
                    <h4 class="text-md font-semibold text-dark-900 dark:text-white mt-6 mb-4">Value Items</h4>
                    <div class="space-y-4">
                        @for($i = 1; $i <= 6; $i++)
                            @php
                                $titleKey = "values_item_{$i}_title";
                                $descKey = "values_item_{$i}_desc";
                            @endphp
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 p-4 bg-dark-50 dark:bg-dark-800 rounded-xl">
                                <div><label class="block text-sm font-medium text-dark-700 dark:text-dark-300 mb-2">Value {{ $i }} Title</label><input type="text" name="values_item_{{ $i }}_title" value="{{ old($titleKey, $settings->$titleKey ?? '') }}" class="w-full px-4 py-3 bg-white dark:bg-dark-700 border border-dark-200 dark:border-dark-600 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent dark:text-white"></div>
                                <div><label class="block text-sm font-medium text-dark-700 dark:text-dark-300 mb-2">Value {{ $i }} Description</label><textarea name="values_item_{{ $i }}_desc" rows="2" class="w-full px-4 py-3 bg-white dark:bg-dark-700 border border-dark-200 dark:border-dark-600 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent dark:text-white">{{ old($descKey, $settings->$descKey ?? '') }}</textarea></div>
                            </div>
                        @endfor
                    </div>
                </div>

                <!-- Expertise / Technology Section -->
                <div x-show="activeTab === 'expertise'" x-cloak class="space-y-6">
                    <h3 class="text-lg font-semibold text-dark-900 dark:text-white mb-4">Our Expertise Section</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div><label class="block text-sm font-medium text-dark-700 dark:text-dark-300 mb-2">Section Title</label><input type="text" name="expertise_title" value="{{ old('expertise_title', $settings->expertise_title) }}" class="w-full px-4 py-3 bg-dark-50 dark:bg-dark-800 border border-dark-200 dark:border-dark-700 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent dark:text-white"></div>
                        <div><label class="block text-sm font-medium text-dark-700 dark:text-dark-300 mb-2">Section Subtitle</label><input type="text" name="expertise_subtitle" value="{{ old('expertise_subtitle', $settings->expertise_subtitle) }}" class="w-full px-4 py-3 bg-dark-50 dark:bg-dark-800 border border-dark-200 dark:border-dark-700 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent dark:text-white"></div>
                    </div>
                    <div><label class="block text-sm font-medium text-dark-700 dark:text-dark-300 mb-2">Commitment Text</label><textarea name="expertise_commitment" rows="3" class="w-full px-4 py-3 bg-dark-50 dark:bg-dark-800 border border-dark-200 dark:border-dark-700 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent dark:text-white">{{ old('expertise_commitment', $settings->expertise_commitment) }}</textarea></div>
                    
                    <h4 class="text-md font-semibold text-dark-900 dark:text-white mt-6 mb-4">Expertise Areas</h4>
                    <div class="space-y-6">
                        @for($i = 1; $i <= 3; $i++)
                            @php
                                $titleKey = "expertise_item_{$i}_title";
                                $descKey = "expertise_item_{$i}_desc";
                                $techsKey = "expertise_item_{$i}_techs";
                            @endphp
                            <div class="p-6 bg-dark-50 dark:bg-dark-800 rounded-xl space-y-4">
                                <h5 class="text-sm font-semibold text-primary-600 dark:text-primary-400">Expertise Area {{ $i }}</h5>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div><label class="block text-sm font-medium text-dark-700 dark:text-dark-300 mb-2">Title</label><input type="text" name="expertise_item_{{ $i }}_title" value="{{ old($titleKey, $settings->$titleKey ?? '') }}" class="w-full px-4 py-3 bg-white dark:bg-dark-700 border border-dark-200 dark:border-dark-600 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent dark:text-white"></div>
                                    <div><label class="block text-sm font-medium text-dark-700 dark:text-dark-300 mb-2">Technologies (comma separated)</label><input type="text" name="expertise_item_{{ $i }}_techs" value="{{ old($techsKey, $settings->$techsKey ?? '') }}" placeholder="React, Vue.js, TailwindCSS" class="w-full px-4 py-3 bg-white dark:bg-dark-700 border border-dark-200 dark:border-dark-600 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent dark:text-white"></div>
                                </div>
                                <div><label class="block text-sm font-medium text-dark-700 dark:text-dark-300 mb-2">Description</label><textarea name="expertise_item_{{ $i }}_desc" rows="2" class="w-full px-4 py-3 bg-white dark:bg-dark-700 border border-dark-200 dark:border-dark-600 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent dark:text-white">{{ old($descKey, $settings->$descKey ?? '') }}</textarea></div>
                            </div>
                        @endfor
                    </div>
                </div>
            </div>
        </div>

        <!-- Submit Button -->
        <div class="flex items-center justify-end gap-4">
            <button type="reset" class="px-6 py-3 text-dark-600 dark:text-dark-400 hover:bg-dark-100 dark:hover:bg-dark-800 rounded-xl transition-colors font-medium">Reset</button>
            <button type="submit" class="px-8 py-3 bg-gradient-to-r from-primary-500 to-primary-600 hover:from-primary-600 hover:to-primary-700 text-white rounded-xl font-semibold shadow-lg shadow-primary-500/25 hover:shadow-primary-500/40 transition-all duration-300 transform hover:-translate-y-0.5">Save Landing Page Settings</button>
        </div>
    </form>
@endsection

@push('scripts')
<script>
function deleteAboutImage(type) {
    if (!confirm('Are you sure you want to remove this image?')) return;

    fetch(`{{ route('admin.landing-page-settings.index') }}/image/${type}`, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        }
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            location.reload();
        }
    });
}
</script>
@endpush
