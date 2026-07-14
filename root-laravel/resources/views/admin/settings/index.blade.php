@extends('layouts.admin')

@section('title', 'Settings')

@section('content')
    <div class="mb-8 animate-fade-in">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-dark-900 dark:text-white">Settings</h1>
                <p class="text-dark-500 dark:text-dark-400 mt-1">Manage your website configuration</p>
            </div>
        </div>
    </div>

    @php
        $s = $setting;
        $getVal = function($key, $default = '') use ($s) {
            return old($key, $s[$key] ?? $default);
        };
    @endphp

    <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data" x-data="{
        activeTab: 'general',
        logoPreview: '{{ isset($setting['logo']) && $setting['logo'] ? asset('uploads/' . $setting['logo']) : '' }}',
        faviconPreview: '{{ isset($setting['favicon']) && $setting['favicon'] ? asset('uploads/' . $setting['favicon']) : '' }}',
        logoFooterPreview: '{{ isset($setting['logo_footer']) && $setting['logo_footer'] ? asset('uploads/' . $setting['logo_footer']) : '' }}',
        ogImagePreview: '{{ isset($setting['og_image']) && $setting['og_image'] ? asset('uploads/' . $setting['og_image']) : '' }}',
        isDraggingLogo: false,
        isDraggingFavicon: false,
        isDraggingLogoFooter: false,
        isDraggingOgImage: false,
        handleDrop(event, type) {
            this['isDragging' + this.capitalizeType(type)] = false;
            const file = event.dataTransfer.files[0];
            if (file) {
                this.validateAndSetImage(file, type);
                const dt = new DataTransfer();
                dt.items.add(file);
                $refs[type + 'Input'].files = dt.files;
            }
        },
        capitalizeType(type) {
            const map = { logo: 'Logo', favicon: 'Favicon', logo_footer: 'LogoFooter', og_image: 'OgImage' };
            return map[type] || '';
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
            const previewMap = { logo: 'logoPreview', favicon: 'faviconPreview', logo_footer: 'logoFooterPreview', og_image: 'ogImagePreview' };
            this[previewMap[type]] = URL.createObjectURL(file);
        },
        handleImageUpload(event, type) {
            const file = event.target.files[0];
            if (file) {
                this.validateAndSetImage(file, type);
            }
        }
    }" class="space-y-6">
        @if($errors->has('logo') || $errors->has('favicon') || $errors->has('logo_footer') || $errors->has('og_image'))
        <div class="bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-xl p-4 mb-6">
            <div class="flex items-start">
                <svg class="w-5 h-5 text-red-500 mt-0.5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                </svg>
                <div>
                    <h3 class="text-sm font-semibold text-red-800 dark:text-red-200">Image upload errors</h3>
                    <ul class="mt-2 text-sm text-red-700 dark:text-red-300 list-disc list-inside space-y-1">
                        @foreach($errors->get('logo') as $error)<li>{{ $error }}</li>@endforeach
                        @foreach($errors->get('favicon') as $error)<li>{{ $error }}</li>@endforeach
                        @foreach($errors->get('logo_footer') as $error)<li>{{ $error }}</li>@endforeach
                        @foreach($errors->get('og_image') as $error)<li>{{ $error }}</li>@endforeach
                    </ul>
                </div>
            </div>
        </div>
        @endif
        @csrf

        <!-- Tabs -->
        <div class="bg-white dark:bg-dark-900 rounded-2xl shadow-soft border border-dark-100 dark:border-dark-800 overflow-hidden">
            <div class="border-b border-dark-200 dark:border-dark-800 overflow-x-auto">
                <div class="flex">
                    <button type="button" @click="activeTab = 'general'" :class="activeTab === 'general' ? 'border-primary-500 text-primary-600 dark:text-primary-400' : 'border-transparent text-dark-500 dark:text-dark-400 hover:text-dark-700 dark:hover:text-dark-300'" class="px-6 py-4 text-sm font-medium whitespace-nowrap border-b-2 transition-colors">General</button>
                    <button type="button" @click="activeTab = 'theme'" :class="activeTab === 'theme' ? 'border-primary-500 text-primary-600 dark:text-primary-400' : 'border-transparent text-dark-500 dark:text-dark-400 hover:text-dark-700 dark:hover:text-dark-300'" class="px-6 py-4 text-sm font-medium whitespace-nowrap border-b-2 transition-colors">Theme</button>
                    <button type="button" @click="activeTab = 'contact'" :class="activeTab === 'contact' ? 'border-primary-500 text-primary-600 dark:text-primary-400' : 'border-transparent text-dark-500 dark:text-dark-400 hover:text-dark-700 dark:hover:text-dark-300'" class="px-6 py-4 text-sm font-medium whitespace-nowrap border-b-2 transition-colors">Contact</button>
                    <button type="button" @click="activeTab = 'social'" :class="activeTab === 'social' ? 'border-primary-500 text-primary-600 dark:text-primary-400' : 'border-transparent text-dark-500 dark:text-dark-400 hover:text-dark-700 dark:hover:text-dark-300'" class="px-6 py-4 text-sm font-medium whitespace-nowrap border-b-2 transition-colors">Social</button>
                    <button type="button" @click="activeTab = 'seo'" :class="activeTab === 'seo' ? 'border-primary-500 text-primary-600 dark:text-primary-400' : 'border-transparent text-dark-500 dark:text-dark-400 hover:text-dark-700 dark:hover:text-dark-300'" class="px-6 py-4 text-sm font-medium whitespace-nowrap border-b-2 transition-colors">SEO</button>
                    <button type="button" @click="activeTab = 'analytics'" :class="activeTab === 'analytics' ? 'border-primary-500 text-primary-600 dark:text-primary-400' : 'border-transparent text-dark-500 dark:text-dark-400 hover:text-dark-700 dark:hover:text-dark-300'" class="px-6 py-4 text-sm font-medium whitespace-nowrap border-b-2 transition-colors">Analytics</button>
                    <button type="button" @click="activeTab = 'other'" :class="activeTab === 'other' ? 'border-primary-500 text-primary-600 dark:text-primary-400' : 'border-transparent text-dark-500 dark:text-dark-400 hover:text-dark-700 dark:hover:text-dark-300'" class="px-6 py-4 text-sm font-medium whitespace-nowrap border-b-2 transition-colors">Other</button>
                    <button type="button" @click="activeTab = 'custom'" :class="activeTab === 'custom' ? 'border-primary-500 text-primary-600 dark:text-primary-400' : 'border-transparent text-dark-500 dark:text-dark-400 hover:text-dark-700 dark:hover:text-dark-300'" class="px-6 py-4 text-sm font-medium whitespace-nowrap border-b-2 transition-colors">Custom Code</button>
                </div>
            </div>

            <div class="p-6">
                <!-- General Tab -->
                <div x-show="activeTab === 'general'" class="space-y-6">
                    <h3 class="text-lg font-semibold text-dark-900 dark:text-white mb-4">General Settings</h3>
                    <div>
                        <label class="block text-sm font-medium text-dark-700 dark:text-dark-300 mb-2">Site Name</label>
                        <input type="text" name="site_name" value="{{ $getVal('site_name') }}" class="w-full px-4 py-3 bg-dark-50 dark:bg-dark-800 border border-dark-200 dark:border-dark-700 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent dark:text-white transition-all" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-dark-700 dark:text-dark-300 mb-2">Site Tagline</label>
                        <input type="text" name="site_tagline" value="{{ $getVal('site_tagline') }}" class="w-full px-4 py-3 bg-dark-50 dark:bg-dark-800 border border-dark-200 dark:border-dark-700 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent dark:text-white transition-all" placeholder="Your company tagline">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-dark-700 dark:text-dark-300 mb-2">Site Description</label>
                        <textarea name="site_description" rows="3" class="w-full px-4 py-3 bg-dark-50 dark:bg-dark-800 border border-dark-200 dark:border-dark-700 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent dark:text-white transition-all" placeholder="Brief description of your company">{{ $getVal('site_description') }}</textarea>
                    </div>
                    <div class="grid md:grid-cols-3 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-dark-700 dark:text-dark-300 mb-2">Logo</label>
                            <div 
                                @click="$refs.logoInput.click()"
                                @dragover.prevent="isDraggingLogo = true"
                                @dragleave.prevent="isDraggingLogo = false"
                                @drop.prevent="handleDrop($event, 'logo')"
                                :class="{ 'border-primary-500 bg-primary-50 dark:bg-primary-900/20': isDraggingLogo, 'border-dark-300 dark:border-dark-600 bg-dark-50 dark:bg-dark-800': !isDraggingLogo }"
                                class="flex flex-col items-center justify-center w-full h-40 border-2 border-dashed rounded-xl cursor-pointer hover:border-primary-500 transition-colors"
                            >
                                <template x-if="logoPreview">
                                    <img :src="logoPreview" class="h-full object-contain p-2 rounded-lg">
                                </template>
                                <template x-if="!logoPreview">
                                    <div class="text-center">
                                        <svg class="w-10 h-10 mx-auto text-dark-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                        <p class="text-xs text-dark-500 mt-2">Click to upload or drag & drop</p>
                                    </div>
                                </template>
                                <input type="file" name="logo" x-ref="logoInput" accept="image/*" @change="handleImageUpload($event, 'logo')" class="hidden">
                            </div>
                            @if($getVal('logo'))
                                <button type="button" onclick="deleteImage('logo')" class="mt-2 text-xs text-red-500 hover:text-red-700">Remove logo</button>
                            @endif
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-dark-700 dark:text-dark-300 mb-2">Favicon</label>
                            <div 
                                @click="$refs.faviconInput.click()"
                                @dragover.prevent="isDraggingFavicon = true"
                                @dragleave.prevent="isDraggingFavicon = false"
                                @drop.prevent="handleDrop($event, 'favicon')"
                                :class="{ 'border-primary-500 bg-primary-50 dark:bg-primary-900/20': isDraggingFavicon, 'border-dark-300 dark:border-dark-600 bg-dark-50 dark:bg-dark-800': !isDraggingFavicon }"
                                class="flex flex-col items-center justify-center w-full h-40 border-2 border-dashed rounded-xl cursor-pointer hover:border-primary-500 transition-colors"
                            >
                                <template x-if="faviconPreview">
                                    <img :src="faviconPreview" class="h-full object-contain p-2 rounded-lg">
                                </template>
                                <template x-if="!faviconPreview">
                                    <div class="text-center">
                                        <svg class="w-10 h-10 mx-auto text-dark-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                        <p class="text-xs text-dark-500 mt-2">Click to upload or drag & drop</p>
                                    </div>
                                </template>
                                <input type="file" name="favicon" x-ref="faviconInput" accept="image/*" @change="handleImageUpload($event, 'favicon')" class="hidden">
                            </div>
                            @if($getVal('favicon'))
                                <button type="button" onclick="deleteImage('favicon')" class="mt-2 text-xs text-red-500 hover:text-red-700">Remove favicon</button>
                            @endif
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-dark-700 dark:text-dark-300 mb-2">Logo Footer</label>
                            <div 
                                @click="$refs.logoFooterInput.click()"
                                @dragover.prevent="isDraggingLogoFooter = true"
                                @dragleave.prevent="isDraggingLogoFooter = false"
                                @drop.prevent="handleDrop($event, 'logo_footer')"
                                :class="{ 'border-primary-500 bg-primary-50 dark:bg-primary-900/20': isDraggingLogoFooter, 'border-dark-300 dark:border-dark-600 bg-dark-50 dark:bg-dark-800': !isDraggingLogoFooter }"
                                class="flex flex-col items-center justify-center w-full h-40 border-2 border-dashed rounded-xl cursor-pointer hover:border-primary-500 transition-colors"
                            >
                                <template x-if="logoFooterPreview">
                                    <img :src="logoFooterPreview" class="h-full object-contain p-2 rounded-lg">
                                </template>
                                <template x-if="!logoFooterPreview">
                                    <div class="text-center">
                                        <svg class="w-10 h-10 mx-auto text-dark-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                        <p class="text-xs text-dark-500 mt-2">Click to upload or drag & drop</p>
                                    </div>
                                </template>
                                <input type="file" name="logo_footer" x-ref="logoFooterInput" accept="image/*" @change="handleImageUpload($event, 'logo_footer')" class="hidden">
                            </div>
                            @if($getVal('logo_footer'))
                                <button type="button" onclick="deleteImage('logo_footer')" class="mt-2 text-xs text-red-500 hover:text-red-700">Remove logo footer</button>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Theme Tab -->
                <div x-show="activeTab === 'theme'" x-data="{
                    primary_color: '{{ $getVal('primary_color', '#3B82F6') }}',
                    primary_color_hover: '{{ $getVal('primary_color_hover', '#2563EB') }}',
                    accent_color: '{{ $getVal('accent_color', '#8B5CF6') }}',
                    accent_color_hover: '{{ $getVal('accent_color_hover', '#7C3AED') }}',
                    dark_color: '{{ $getVal('dark_color', '#111827') }}',
                    syncFromPicker(color, target) { this[target] = color; },
                    syncFromText(color, target) { this[target] = color; }
                }" class="space-y-6">
                    <h3 class="text-lg font-semibold text-dark-900 dark:text-white mb-4">Theme Colors</h3>
                    <p class="text-sm text-dark-500 dark:text-dark-400 mb-6">Customize your website's color scheme. Use hex color codes (e.g., #3B82F6).</p>
                    
                    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-dark-700 dark:text-dark-300 mb-2">Primary Color</label>
                            <div class="flex items-center gap-3">
                                <input type="color" x-model="primary_color" @input="syncFromPicker($event.target.value, 'primary_color')" class="w-16 h-12 rounded-lg border border-dark-200 dark:border-dark-700 cursor-pointer">
                                <input type="text" name="primary_color" x-model="primary_color" @input="syncFromText($event.target.value, 'primary_color')" class="flex-1 px-4 py-3 bg-dark-50 dark:bg-dark-800 border border-dark-200 dark:border-dark-700 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent dark:text-white transition-all font-mono" placeholder="#3B82F6">
                            </div>
                            <p class="text-xs text-dark-500 mt-1">Main brand color for buttons and links</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-dark-700 dark:text-dark-300 mb-2">Primary Color (Hover)</label>
                            <div class="flex items-center gap-3">
                                <input type="color" x-model="primary_color_hover" @input="syncFromPicker($event.target.value, 'primary_color_hover')" class="w-16 h-12 rounded-lg border border-dark-200 dark:border-dark-700 cursor-pointer">
                                <input type="text" name="primary_color_hover" x-model="primary_color_hover" @input="syncFromText($event.target.value, 'primary_color_hover')" class="flex-1 px-4 py-3 bg-dark-50 dark:bg-dark-800 border border-dark-200 dark:border-dark-700 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent dark:text-white transition-all font-mono" placeholder="#2563EB">
                            </div>
                            <p class="text-xs text-dark-500 mt-1">Color when hovering over primary elements</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-dark-700 dark:text-dark-300 mb-2">Accent Color</label>
                            <div class="flex items-center gap-3">
                                <input type="color" x-model="accent_color" @input="syncFromPicker($event.target.value, 'accent_color')" class="w-16 h-12 rounded-lg border border-dark-200 dark:border-dark-700 cursor-pointer">
                                <input type="text" name="accent_color" x-model="accent_color" @input="syncFromText($event.target.value, 'accent_color')" class="flex-1 px-4 py-3 bg-dark-50 dark:bg-dark-800 border border-dark-200 dark:border-dark-700 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent dark:text-white transition-all font-mono" placeholder="#8B5CF6">
                            </div>
                            <p class="text-xs text-dark-500 mt-1">Secondary color for highlights and accents</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-dark-700 dark:text-dark-300 mb-2">Accent Color (Hover)</label>
                            <div class="flex items-center gap-3">
                                <input type="color" x-model="accent_color_hover" @input="syncFromPicker($event.target.value, 'accent_color_hover')" class="w-16 h-12 rounded-lg border border-dark-200 dark:border-dark-700 cursor-pointer">
                                <input type="text" name="accent_color_hover" x-model="accent_color_hover" @input="syncFromText($event.target.value, 'accent_color_hover')" class="flex-1 px-4 py-3 bg-dark-50 dark:bg-dark-800 border border-dark-200 dark:border-dark-700 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent dark:text-white transition-all font-mono" placeholder="#7C3AED">
                            </div>
                            <p class="text-xs text-dark-500 mt-1">Color when hovering over accent elements</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-dark-700 dark:text-dark-300 mb-2">Dark Color</label>
                            <div class="flex items-center gap-3">
                                <input type="color" x-model="dark_color" @input="syncFromPicker($event.target.value, 'dark_color')" class="w-16 h-12 rounded-lg border border-dark-200 dark:border-dark-700 cursor-pointer">
                                <input type="text" name="dark_color" x-model="dark_color" @input="syncFromText($event.target.value, 'dark_color')" class="flex-1 px-4 py-3 bg-dark-50 dark:bg-dark-800 border border-dark-200 dark:border-dark-700 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent dark:text-white transition-all font-mono" placeholder="#111827">
                            </div>
                            <p class="text-xs text-dark-500 mt-1">Dark color for backgrounds and text</p>
                        </div>
                    </div>

                    <!-- Color Preview -->
                    <div class="mt-8 p-6 bg-dark-50 dark:bg-dark-800 rounded-xl border border-dark-200 dark:border-dark-700">
                        <h4 class="text-sm font-semibold text-dark-900 dark:text-white mb-4">Color Preview</h4>
                        <div class="flex flex-wrap gap-4">
                            <div class="flex flex-col items-center gap-2">
                                <div class="w-24 h-24 rounded-xl shadow-lg" :style="'background-color: ' + primary_color"></div>
                                <span class="text-xs font-medium text-dark-700 dark:text-dark-300" x-text="primary_color"></span>
                            </div>
                            <div class="flex flex-col items-center gap-2">
                                <div class="w-24 h-24 rounded-xl shadow-lg" :style="'background-color: ' + primary_color_hover"></div>
                                <span class="text-xs font-medium text-dark-700 dark:text-dark-300" x-text="primary_color_hover"></span>
                            </div>
                            <div class="flex flex-col items-center gap-2">
                                <div class="w-24 h-24 rounded-xl shadow-lg" :style="'background-color: ' + accent_color"></div>
                                <span class="text-xs font-medium text-dark-700 dark:text-dark-300" x-text="accent_color"></span>
                            </div>
                            <div class="flex flex-col items-center gap-2">
                                <div class="w-24 h-24 rounded-xl shadow-lg" :style="'background-color: ' + accent_color_hover"></div>
                                <span class="text-xs font-medium text-dark-700 dark:text-dark-300" x-text="accent_color_hover"></span>
                            </div>
                            <div class="flex flex-col items-center gap-2">
                                <div class="w-24 h-24 rounded-xl shadow-lg" :style="'background-color: ' + dark_color"></div>
                                <span class="text-xs font-medium text-dark-700 dark:text-dark-300" x-text="dark_color"></span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Contact Tab -->
                <div x-show="activeTab === 'contact'" class="space-y-6">
                    <h3 class="text-lg font-semibold text-dark-900 dark:text-white mb-4">Contact Information</h3>
                    <div class="grid md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-dark-700 dark:text-dark-300 mb-2">Email</label>
                            <input type="email" name="email" value="{{ $getVal('email') }}" class="w-full px-4 py-3 bg-dark-50 dark:bg-dark-800 border border-dark-200 dark:border-dark-700 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent dark:text-white transition-all" placeholder="info@company.com">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-dark-700 dark:text-dark-300 mb-2">Phone</label>
                            <input type="text" name="phone" value="{{ $getVal('phone') }}" class="w-full px-4 py-3 bg-dark-50 dark:bg-dark-800 border border-dark-200 dark:border-dark-700 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent dark:text-white transition-all" placeholder="+62 xxx-xxxx-xxxx">
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-dark-700 dark:text-dark-300 mb-2">WhatsApp</label>
                        <input type="text" name="whatsapp" value="{{ $getVal('whatsapp') }}" class="w-full px-4 py-3 bg-dark-50 dark:bg-dark-800 border border-dark-200 dark:border-dark-700 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent dark:text-white transition-all" placeholder="+62 xxx-xxxx-xxxx">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-dark-700 dark:text-dark-300 mb-2">Address</label>
                        <textarea name="address" rows="3" class="w-full px-4 py-3 bg-dark-50 dark:bg-dark-800 border border-dark-200 dark:border-dark-700 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent dark:text-white transition-all" placeholder="Street address">{{ $getVal('address') }}</textarea>
                    </div>
                    <div class="grid md:grid-cols-3 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-dark-700 dark:text-dark-300 mb-2">City</label>
                            <input type="text" name="city" value="{{ $getVal('city') }}" class="w-full px-4 py-3 bg-dark-50 dark:bg-dark-800 border border-dark-200 dark:border-dark-700 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent dark:text-white transition-all" placeholder="Jakarta">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-dark-700 dark:text-dark-300 mb-2">Country</label>
                            <input type="text" name="country" value="{{ $getVal('country', 'Indonesia') }}" class="w-full px-4 py-3 bg-dark-50 dark:bg-dark-800 border border-dark-200 dark:border-dark-700 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent dark:text-white transition-all" placeholder="Indonesia">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-dark-700 dark:text-dark-300 mb-2">Postal Code</label>
                            <input type="text" name="postal_code" value="{{ $getVal('postal_code') }}" class="w-full px-4 py-3 bg-dark-50 dark:bg-dark-800 border border-dark-200 dark:border-dark-700 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent dark:text-white transition-all" placeholder="12345">
                        </div>
                    </div>

                    <!-- Google Maps Settings -->
                    <div class="border-t border-dark-200 dark:border-dark-700 pt-6 mt-6">
                        <h4 class="text-md font-semibold text-dark-900 dark:text-white mb-4">Google Maps</h4>
                        <div>
                            <label class="block text-sm font-medium text-dark-700 dark:text-dark-300 mb-2">
                                Map Embed URL (iframe src)
                                <span class="text-xs text-dark-500 block mt-1">Get from Google Maps: Share → Embed a map → Copy HTML iframe src</span>
                            </label>
                            <input type="text" name="map_embed_url" value="{{ $getVal('map_embed_url') }}" class="w-full px-4 py-3 bg-dark-50 dark:bg-dark-800 border border-dark-200 dark:border-dark-700 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent dark:text-white transition-all font-mono text-sm" placeholder="https://www.google.com/maps/embed?pb=!1m18...">
                        </div>
                        <div class="grid md:grid-cols-2 gap-6 mt-4">
                            <div>
                                <label class="block text-sm font-medium text-dark-700 dark:text-dark-300 mb-2">Map Height</label>
                                <input type="text" name="map_height" value="{{ $getVal('map_height', '450px') }}" class="w-full px-4 py-3 bg-dark-50 dark:bg-dark-800 border border-dark-200 dark:border-dark-700 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent dark:text-white transition-all" placeholder="450px">
                                <p class="text-xs text-dark-500 mt-1">Example: 400px, 450px, 500px</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-dark-700 dark:text-dark-300 mb-2">Enable Map</label>
                                <div class="flex items-center gap-3 pt-2">
                                    <input type="checkbox" name="map_enabled" id="map_enabled" value="1" {{ $getVal('map_enabled', '1') ? 'checked' : '' }} class="w-5 h-5 rounded border-dark-300 text-primary-500 focus:ring-primary-500">
                                    <label for="map_enabled" class="text-sm font-medium text-dark-700 dark:text-dark-300">Show map on contact page</label>
                                </div>
                            </div>
                        </div>
                        @if($getVal('map_embed_url'))
                        <div class="mt-4 p-4 bg-dark-50 dark:bg-dark-800 rounded-xl">
                            <p class="text-sm font-medium text-dark-700 dark:text-dark-300 mb-2">Preview:</p>
                            <iframe src="{{ $getVal('map_embed_url') }}" width="100%" height="250" style="border:0;" allowfullscreen="" loading="lazy" class="rounded-lg"></iframe>
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Social Tab -->
                <div x-show="activeTab === 'social'" class="space-y-6">
                    <h3 class="text-lg font-semibold text-dark-900 dark:text-white mb-4">Social Media Links</h3>
                    <div class="grid md:grid-cols-2 gap-6">
                        <div><label class="block text-sm font-medium text-dark-700 dark:text-dark-300 mb-2">Facebook</label><input type="url" name="facebook" value="{{ $getVal('facebook') }}" class="w-full px-4 py-3 bg-dark-50 dark:bg-dark-800 border border-dark-200 dark:border-dark-700 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent dark:text-white transition-all" placeholder="https://facebook.com/yourpage"></div>
                        <div><label class="block text-sm font-medium text-dark-700 dark:text-dark-300 mb-2">Twitter</label><input type="url" name="twitter" value="{{ $getVal('twitter') }}" class="w-full px-4 py-3 bg-dark-50 dark:bg-dark-800 border border-dark-200 dark:border-dark-700 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent dark:text-white transition-all" placeholder="https://twitter.com/yourprofile"></div>
                        <div><label class="block text-sm font-medium text-dark-700 dark:text-dark-300 mb-2">Instagram</label><input type="url" name="instagram" value="{{ $getVal('instagram') }}" class="w-full px-4 py-3 bg-dark-50 dark:bg-dark-800 border border-dark-200 dark:border-dark-700 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent dark:text-white transition-all" placeholder="https://instagram.com/yourprofile"></div>
                        <div><label class="block text-sm font-medium text-dark-700 dark:text-dark-300 mb-2">LinkedIn</label><input type="url" name="linkedin" value="{{ $getVal('linkedin') }}" class="w-full px-4 py-3 bg-dark-50 dark:bg-dark-800 border border-dark-200 dark:border-dark-700 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent dark:text-white transition-all" placeholder="https://linkedin.com/company/yourcompany"></div>
                        <div><label class="block text-sm font-medium text-dark-700 dark:text-dark-300 mb-2">YouTube</label><input type="url" name="youtube" value="{{ $getVal('youtube') }}" class="w-full px-4 py-3 bg-dark-50 dark:bg-dark-800 border border-dark-200 dark:border-dark-700 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent dark:text-white transition-all" placeholder="https://youtube.com/@yourchannel"></div>
                        <div><label class="block text-sm font-medium text-dark-700 dark:text-dark-300 mb-2">TikTok</label><input type="url" name="tiktok" value="{{ $getVal('tiktok') }}" class="w-full px-4 py-3 bg-dark-50 dark:bg-dark-800 border border-dark-200 dark:border-dark-700 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent dark:text-white transition-all" placeholder="https://tiktok.com/@yourprofile"></div>
                        <div><label class="block text-sm font-medium text-dark-700 dark:text-dark-300 mb-2">GitHub</label><input type="url" name="github" value="{{ $getVal('github') }}" class="w-full px-4 py-3 bg-dark-50 dark:bg-dark-800 border border-dark-200 dark:border-dark-700 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent dark:text-white transition-all" placeholder="https://github.com/yourprofile"></div>
                    </div>
                </div>

                <!-- SEO Tab -->
                <div x-show="activeTab === 'seo'" class="space-y-6">
                    <h3 class="text-lg font-semibold text-dark-900 dark:text-white mb-4">SEO Settings</h3>
                    <div class="grid md:grid-cols-2 gap-6">
                        <div><label class="block text-sm font-medium text-dark-700 dark:text-dark-300 mb-2">Meta Title</label><input type="text" name="meta_title" value="{{ $getVal('meta_title') }}" class="w-full px-4 py-3 bg-dark-50 dark:bg-dark-800 border border-dark-200 dark:border-dark-700 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent dark:text-white transition-all" placeholder="Your site title for search engines"></div>
                        <div><label class="block text-sm font-medium text-dark-700 dark:text-dark-300 mb-2">Meta Author</label><input type="text" name="meta_author" value="{{ $getVal('meta_author') }}" class="w-full px-4 py-3 bg-dark-50 dark:bg-dark-800 border border-dark-200 dark:border-dark-700 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent dark:text-white transition-all" placeholder="Author name"></div>
                    </div>
                    <div><label class="block text-sm font-medium text-dark-700 dark:text-dark-300 mb-2">Meta Description</label><textarea name="meta_description" rows="3" class="w-full px-4 py-3 bg-dark-50 dark:bg-dark-800 border border-dark-200 dark:border-dark-700 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent dark:text-white transition-all" placeholder="Brief description for search engines">{{ $getVal('meta_description') }}</textarea></div>
                    <div><label class="block text-sm font-medium text-dark-700 dark:text-dark-300 mb-2">Meta Keywords</label><input type="text" name="meta_keywords" value="{{ $getVal('meta_keywords') }}" class="w-full px-4 py-3 bg-dark-50 dark:bg-dark-800 border border-dark-200 dark:border-dark-700 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent dark:text-white transition-all" placeholder="keyword1, keyword2, keyword3"></div>
                    <div class="grid md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-dark-700 dark:text-dark-300 mb-2">OG Image</label>
                            <div 
                                @click="$refs.ogImageInput.click()"
                                @dragover.prevent="isDraggingOgImage = true"
                                @dragleave.prevent="isDraggingOgImage = false"
                                @drop.prevent="handleDrop($event, 'og_image')"
                                :class="{ 'border-primary-500 bg-primary-50 dark:bg-primary-900/20': isDraggingOgImage, 'border-dark-300 dark:border-dark-600 bg-dark-50 dark:bg-dark-800': !isDraggingOgImage }"
                                class="flex flex-col items-center justify-center w-full h-40 border-2 border-dashed rounded-xl cursor-pointer hover:border-primary-500 transition-colors"
                            >
                                <template x-if="ogImagePreview">
                                    <img :src="ogImagePreview" class="h-full object-cover rounded-lg">
                                </template>
                                <template x-if="!ogImagePreview">
                                    <div class="text-center">
                                        <svg class="w-10 h-10 mx-auto text-dark-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                        <p class="text-xs text-dark-500 mt-2">Click to upload or drag & drop</p>
                                    </div>
                                </template>
                                <input type="file" name="og_image" x-ref="ogImageInput" accept="image/*" @change="handleImageUpload($event, 'og_image')" class="hidden">
                            </div>
                            @if($getVal('og_image'))<button type="button" onclick="deleteImage('og_image')" class="mt-2 text-xs text-red-500 hover:text-red-700">Remove OG image</button>@endif
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-dark-700 dark:text-dark-300 mb-2">Twitter Card Type</label>
                            <select name="twitter_card" class="w-full px-4 py-3 bg-dark-50 dark:bg-dark-800 border border-dark-200 dark:border-dark-700 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent dark:text-white transition-all">
                                <option value="summary" {{ $getVal('twitter_card', 'summary_large_image') === 'summary' ? 'selected' : '' }}>Summary</option>
                                <option value="summary_large_image" {{ $getVal('twitter_card', 'summary_large_image') === 'summary_large_image' ? 'selected' : '' }}>Summary Large Image</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Analytics Tab -->
                <div x-show="activeTab === 'analytics'" class="space-y-6">
                    <h3 class="text-lg font-semibold text-dark-900 dark:text-white mb-4">Analytics & Tracking</h3>
                    <div><label class="block text-sm font-medium text-dark-700 dark:text-dark-300 mb-2">Google Analytics ID</label><input type="text" name="google_analytics_id" value="{{ $getVal('google_analytics_id') }}" class="w-full px-4 py-3 bg-dark-50 dark:bg-dark-800 border border-dark-200 dark:border-dark-700 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent dark:text-white transition-all" placeholder="G-XXXXXXXXXX"></div>
                    <div><label class="block text-sm font-medium text-dark-700 dark:text-dark-300 mb-2">Google Tag Manager</label><textarea name="google_tag_manager" rows="4" class="w-full px-4 py-3 bg-dark-50 dark:bg-dark-800 border border-dark-200 dark:border-dark-700 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent dark:text-white transition-all font-mono text-xs" placeholder="<!-- Google Tag Manager -->...">{{ $getVal('google_tag_manager') }}</textarea></div>
                    <div><label class="block text-sm font-medium text-dark-700 dark:text-dark-300 mb-2">Facebook Pixel</label><textarea name="facebook_pixel" rows="4" class="w-full px-4 py-3 bg-dark-50 dark:bg-dark-800 border border-dark-200 dark:border-dark-700 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent dark:text-white transition-all font-mono text-xs" placeholder="<!-- Facebook Pixel Code -->...">{{ $getVal('facebook_pixel') }}</textarea></div>
                </div>

                <!-- Other Tab -->
                <div x-show="activeTab === 'other'" class="space-y-6">
                    <h3 class="text-lg font-semibold text-dark-900 dark:text-white mb-4">Other Settings</h3>
                    <div class="grid md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-dark-700 dark:text-dark-300 mb-2">Timezone</label>
                            <select name="timezone" class="w-full px-4 py-3 bg-dark-50 dark:bg-dark-800 border border-dark-200 dark:border-dark-700 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent dark:text-white transition-all">
                                <option value="Asia/Jakarta" {{ $getVal('timezone', 'Asia/Jakarta') === 'Asia/Jakarta' ? 'selected' : '' }}>Asia/Jakarta (WIB)</option>
                                <option value="Asia/Makassar" {{ $getVal('timezone') === 'Asia/Makassar' ? 'selected' : '' }}>Asia/Makassar (WITA)</option>
                                <option value="Asia/Jayapura" {{ $getVal('timezone') === 'Asia/Jayapura' ? 'selected' : '' }}>Asia/Jayapura (WIT)</option>
                                <option value="UTC" {{ $getVal('timezone') === 'UTC' ? 'selected' : '' }}>UTC</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-dark-700 dark:text-dark-300 mb-2">Date Format</label>
                            <select name="date_format" class="w-full px-4 py-3 bg-dark-50 dark:bg-dark-800 border border-dark-200 dark:border-dark-700 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent dark:text-white transition-all">
                                <option value="d/m/Y" {{ $getVal('date_format', 'd/m/Y') === 'd/m/Y' ? 'selected' : '' }}>DD/MM/YYYY</option>
                                <option value="m/d/Y" {{ $getVal('date_format') === 'm/d/Y' ? 'selected' : '' }}>MM/DD/YYYY</option>
                                <option value="Y-m-d" {{ $getVal('date_format') === 'Y-m-d' ? 'selected' : '' }}>YYYY-MM-DD</option>
                                <option value="F j, Y" {{ $getVal('date_format') === 'F j, Y' ? 'selected' : '' }}>Month DD, YYYY</option>
                            </select>
                        </div>
                    </div>
                    <div class="grid md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-dark-700 dark:text-dark-300 mb-2">Currency</label>
                            <input type="text" name="currency" value="{{ $getVal('currency', 'IDR') }}" class="w-full px-4 py-3 bg-dark-50 dark:bg-dark-800 border border-dark-200 dark:border-dark-700 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent dark:text-white transition-all" placeholder="IDR">
                        </div>
                    </div>
                </div>

                <!-- Custom Code Tab -->
                <div x-show="activeTab === 'custom'" class="space-y-6">
                    <h3 class="text-lg font-semibold text-dark-900 dark:text-white mb-4">Custom Code</h3>
                    <div><label class="block text-sm font-medium text-dark-700 dark:text-dark-300 mb-2">Custom CSS</label><textarea name="custom_css" rows="5" class="w-full px-4 py-3 bg-dark-50 dark:bg-dark-800 border border-dark-200 dark:border-dark-700 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent dark:text-white transition-all font-mono text-xs" placeholder="/* Your custom CSS */">{{ $getVal('custom_css') }}</textarea></div>
                    <div><label class="block text-sm font-medium text-dark-700 dark:text-dark-300 mb-2">Custom JavaScript</label><textarea name="custom_js" rows="5" class="w-full px-4 py-3 bg-dark-50 dark:bg-dark-800 border border-dark-200 dark:border-dark-700 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent dark:text-white transition-all font-mono text-xs" placeholder="// Your custom JavaScript">{{ $getVal('custom_js') }}</textarea></div>
                    <div><label class="block text-sm font-medium text-dark-700 dark:text-dark-300 mb-2">Header Code</label><textarea name="header_code" rows="4" class="w-full px-4 py-3 bg-dark-50 dark:bg-dark-800 border border-dark-200 dark:border-dark-700 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent dark:text-white transition-all font-mono text-xs" placeholder="<!-- Code to be inserted in the <head> section -->">{{ $getVal('header_code') }}</textarea></div>
                    <div><label class="block text-sm font-medium text-dark-700 dark:text-dark-300 mb-2">Footer Code</label><textarea name="footer_code" rows="4" class="w-full px-4 py-3 bg-dark-50 dark:bg-dark-800 border border-dark-200 dark:border-dark-700 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent dark:text-white transition-all font-mono text-xs" placeholder="<!-- Code to be inserted before </body> -->">{{ $getVal('footer_code') }}</textarea></div>
                </div>
            </div>
        </div>

        <!-- Submit Button -->
        <div class="flex justify-end gap-4">
            <button type="submit" class="px-8 py-3 bg-primary-600 hover:bg-primary-700 text-white font-semibold rounded-xl shadow-lg hover:shadow-xl transition-all duration-300">
                Save Settings
            </button>
        </div>
    </form>
@endsection

@push('scripts')
<script>
function deleteImage(type) {
    if (!confirm('Are you sure you want to remove this image?')) return;

    fetch(`{{ route('admin.settings.delete-image', ['type' => '__TYPE__']) }}`.replace('__TYPE__', type), {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        }
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) location.reload();
    })
    .catch(err => {
        console.error('Error deleting image:', err);
        alert('Failed to delete image');
    });
}
</script>
@endpush
