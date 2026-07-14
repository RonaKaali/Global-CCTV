@extends('layouts.admin')

@section('title', 'Edit Team Member')

@section('content')
    <div class="mb-8 animate-fade-in">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-dark-900 dark:text-white">Edit Team Member</h1>
                <p class="text-dark-500 dark:text-dark-400 mt-1">Update team member information</p>
            </div>
            <a href="{{ route('admin.team-members.index') }}" class="px-6 py-3 bg-dark-100 dark:bg-dark-800 text-dark-700 dark:text-dark-300 font-semibold rounded-xl hover:bg-dark-200 dark:hover:bg-dark-700 transition-colors">
                ← Back to List
            </a>
        </div>
    </div>

    <form action="{{ route('admin.team-members.update', $teamMember) }}" method="POST" enctype="multipart/form-data" class="bg-white dark:bg-dark-900 rounded-2xl shadow-soft border border-dark-100 dark:border-dark-800 p-6" x-data="{
        imagePreview: '{{ $teamMember->image ? asset("uploads/" . $teamMember->image) : "" }}',
        imageName: '',
        isDragging: false,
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
            this.imageName = file.name;
        },
        handleImageUpload(event) {
            const file = event.target.files[0];
            if (file) {
                this.validateAndSetImage(file);
            }
        }
    }">
        @csrf
        @method('PUT')

        <div class="grid md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium text-dark-700 dark:text-dark-300 mb-2">Name *</label>
                <input type="text" name="name" value="{{ old('name', $teamMember->name) }}" required class="w-full px-4 py-3 bg-dark-50 dark:bg-dark-800 border border-dark-200 dark:border-dark-700 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent dark:text-white transition-all">
                @error('name')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-dark-700 dark:text-dark-300 mb-2">Role *</label>
                <input type="text" name="role" value="{{ old('role', $teamMember->role) }}" required class="w-full px-4 py-3 bg-dark-50 dark:bg-dark-800 border border-dark-200 dark:border-dark-700 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent dark:text-white transition-all" placeholder="e.g., CEO & Founder">
                @error('role')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
            </div>
        </div>

        <div class="mt-6">
            <label class="block text-sm font-medium text-dark-700 dark:text-dark-300 mb-2">Photo</label>
            <div 
                @click="$refs.imageInput.click()"
                @dragover.prevent="isDragging = true"
                @dragleave.prevent="isDragging = false"
                @drop.prevent="handleDrop"
                :class="{ 'border-primary-500 bg-primary-50 dark:bg-primary-900/10': isDragging, 'border-dark-300 dark:border-dark-600 bg-dark-50 dark:bg-dark-800': !isDragging }"
                class="flex flex-col items-center justify-center w-full h-64 border-2 border-dashed rounded-xl cursor-pointer hover:border-primary-500 transition-all"
            >
                <template x-if="imagePreview">
                    <div class="relative w-full h-full p-4">
                        <img :src="imagePreview" class="w-full h-full object-contain rounded-lg">
                        <div class="absolute bottom-4 left-1/2 transform -translate-x-1/2 bg-dark-900/80 text-white px-4 py-2 rounded-lg text-sm">
                            Click to change
                        </div>
                    </div>
                </template>
                <template x-if="!imagePreview">
                    <div class="text-center p-6">
                        <div class="w-20 h-20 mx-auto rounded-full bg-gradient-to-br from-primary-500 to-accent-500 flex items-center justify-center mb-4">
                            <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <p class="text-lg font-semibold text-dark-900 dark:text-white mb-2">Click to upload photo or drag & drop</p>
                        <p class="text-sm text-dark-500 dark:text-dark-400 mb-4">PNG, JPG, JPEG, or WebP (max 5MB)</p>
                    </div>
                </template>
                <input type="file" name="image" x-ref="imageInput" accept="image/png,image/jpeg,image/jpg,image/webp" @change="handleImageUpload" class="hidden">
            </div>
            @if($teamMember->image)
                <p x-show="!imageName" class="text-xs text-dark-500 mt-2">Current: {{ basename($teamMember->image) }}</p>
            @endif
            <p x-show="imageName" class="text-sm text-dark-500 mt-2">New: <span x-text="imageName"></span></p>
            @error('image')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
        </div>

        <div class="grid md:grid-cols-2 gap-6 mt-6">
            <div>
                <label class="block text-sm font-medium text-dark-700 dark:text-dark-300 mb-2">LinkedIn URL</label>
                <input type="url" name="linkedin" value="{{ old('linkedin', $teamMember->linkedin) }}" class="w-full px-4 py-3 bg-dark-50 dark:bg-dark-800 border border-dark-200 dark:border-dark-700 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent dark:text-white transition-all" placeholder="https://linkedin.com/in/profile">
                @error('linkedin')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-dark-700 dark:text-dark-300 mb-2">Twitter URL</label>
                <input type="url" name="twitter" value="{{ old('twitter', $teamMember->twitter) }}" class="w-full px-4 py-3 bg-dark-50 dark:bg-dark-800 border border-dark-200 dark:border-dark-700 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent dark:text-white transition-all" placeholder="https://twitter.com/profile">
                @error('twitter')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
            </div>
        </div>

        <div class="grid md:grid-cols-2 gap-6 mt-6">
            <div>
                <label class="block text-sm font-medium text-dark-700 dark:text-dark-300 mb-2">Order</label>
                <input type="number" name="order" value="{{ old('order', $teamMember->order) }}" min="0" class="w-full px-4 py-3 bg-dark-50 dark:bg-dark-800 border border-dark-200 dark:border-dark-700 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent dark:text-white transition-all">
                <p class="text-xs text-dark-500 mt-1">Lower numbers appear first</p>
            </div>

            <div class="flex items-center gap-3 pt-8">
                <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $teamMember->is_active) ? 'checked' : '' }} class="w-5 h-5 rounded border-dark-300 text-primary-500 focus:ring-primary-500">
                <label for="is_active" class="text-sm font-medium text-dark-700 dark:text-dark-300">Active</label>
            </div>
        </div>

        <div class="flex justify-end gap-4 mt-8">
            <a href="{{ route('admin.team-members.index') }}" class="px-6 py-3 bg-dark-200 dark:bg-dark-700 text-dark-900 dark:text-white font-semibold rounded-xl hover:bg-dark-300 dark:hover:bg-dark-600 transition-colors">Cancel</a>
            <button type="submit" class="px-8 py-3 bg-primary-600 hover:bg-primary-700 text-white font-semibold rounded-xl shadow-lg hover:shadow-xl transition-all duration-300">
                Update Member
            </button>
        </div>
    </form>
@endsection
