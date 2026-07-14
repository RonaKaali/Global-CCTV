@extends('layouts.admin')

@section('title', 'Profile')

@section('content')
    <div class="mb-8 animate-fade-in">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-dark-900 dark:text-white">{{ __('messages.profile') }}</h1>
                <p class="text-dark-500 dark:text-dark-400 mt-1">Manage your personal information and preferences</p>
            </div>
        </div>
    </div>
    <!-- Validation Errors -->
    @if($errors->any())
        <div class="mb-6 p-4 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-xl">
            <ul class="list-disc list-inside text-red-800 dark:text-red-200 text-sm space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.profile.update') }}" method="POST" enctype="multipart/form-data" x-data="{
        avatarPreview: '{{ $profile && $profile->avatar ? asset('uploads/' . $profile->avatar) : '' }}',
        avatarError: '',
        isDragging: false,
        handleDrop(event) {
            this.isDragging = false;
            const file = event.dataTransfer.files[0];
            if (file) {
                this.validateAndSetImage(file);
                const dt = new DataTransfer();
                dt.items.add(file);
                $refs.avatarInput.files = dt.files;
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
            this.avatarPreview = URL.createObjectURL(file);
        },
        validateAndPreviewAvatar(event) {
            const file = event.target.files[0];
            if (!file) return;

            this.avatarError = '';

            // Check file type
            const validTypes = ['image/png', 'image/jpeg', 'image/jpg', 'image/webp'];
            if (!validTypes.includes(file.type)) {
                this.avatarError = 'Invalid file type. Please upload PNG, JPG, or WebP images only.';
                event.target.value = '';
                return;
            }

            // Check file size (2MB max)
            const maxSize = 2 * 1024 * 1024;
            if (file.size > maxSize) {
                this.avatarError = 'File size must not exceed 2MB.';
                event.target.value = '';
                return;
            }

            // Check image dimensions
            const img = new Image();
            img.onload = () => {
                if (img.width < 100 || img.height < 100) {
                    this.avatarError = 'Image dimensions must be at least 100x100 pixels.';
                    event.target.value = '';
                    return;
                }
                if (img.width > 2000 || img.height > 2000) {
                    this.avatarError = 'Image dimensions must not exceed 2000x2000 pixels.';
                    event.target.value = '';
                    return;
                }
                this.avatarPreview = URL.createObjectURL(file);
            };
            img.onerror = () => {
                this.avatarError = 'Invalid image file. Please upload a valid image.';
                event.target.value = '';
            };
            img.src = URL.createObjectURL(file);
        }
    }" class="space-y-6">
        @csrf

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Left Sidebar -->
            <div class="lg:col-span-1">
                <!-- Profile Picture Card -->
                <div class="bg-white dark:bg-dark-900 rounded-2xl shadow-soft border border-dark-100 dark:border-dark-800 p-6 text-center">
                    <div class="relative inline-block">
                        <div 
                            @click="$refs.avatarInput.click()"
                            @dragover.prevent="isDragging = true"
                            @dragleave.prevent="isDragging = false"
                            @drop.prevent="handleDrop"
                            :class="{ 'ring-4 ring-primary-500 ring-offset-4 ring-offset-white dark:ring-offset-dark-900': isDragging }"
                            class="w-32 h-32 mx-auto rounded-full overflow-hidden border-4 border-primary-500 shadow-lg cursor-pointer transition-all"
                        >
                            <template x-if="avatarPreview">
                                <img :src="avatarPreview" class="w-full h-full object-cover" alt="Avatar">
                            </template>
                            <template x-if="!avatarPreview">
                                <div class="w-full h-full bg-gradient-to-br from-primary-500 to-accent-500 flex items-center justify-center">
                                    <svg class="w-16 h-16 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                    </svg>
                                </div>
                            </template>
                        </div>
                        <label for="avatar" class="absolute bottom-0 right-0 w-10 h-10 bg-primary-500 hover:bg-primary-600 rounded-full flex items-center justify-center cursor-pointer transition-colors shadow-lg">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                            </svg>
                        </label>
                        <input type="file" name="avatar" x-ref="avatarInput" accept="image/png,image/jpeg,image/jpg,image/webp" class="hidden" @change="validateAndPreviewAvatar($event)">
                    </div>
                    <h3 class="mt-4 text-lg font-semibold text-dark-900 dark:text-white">{{ $user->name ?? 'Administrator' }}</h3>
                    <p class="text-sm text-dark-500 dark:text-dark-400">{{ $user->email ?? 'admin@comprof.com' }}</p>
                    @if($profile && $profile->avatar)
                        <button type="button" @click="fetch('{{ route('admin.profile.delete-avatar') }}', { method: 'DELETE', headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' } }).then(() => avatarPreview = '')" class="mt-3 text-xs text-red-500 dark:text-red-400 hover:text-red-600 dark:hover:text-red-300">Remove avatar</button>
                    @endif
                    <p class="mt-2 text-xs text-dark-500 dark:text-dark-400">PNG, JPG, WebP up to 2MB (min 100x100px). Click or drag & drop to upload.</p>

                    <!-- Avatar Upload Error Message -->
                    <div x-show="avatarError" x-cloak class="mt-2 text-xs text-red-500 dark:text-red-400" x-text="avatarError"></div>
                </div>

                <!-- Quick Info Card -->
                <div class="mt-6 bg-white dark:bg-dark-900 rounded-2xl shadow-soft border border-dark-100 dark:border-dark-800 p-6">
                    <h4 class="text-sm font-semibold text-dark-700 dark:text-dark-300 uppercase tracking-wider mb-4">Quick Info</h4>
                    <div class="space-y-3">
                        <div class="flex items-center gap-3 text-sm">
                            <svg class="w-5 h-5 text-dark-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5h12M9 3v2m1.048 9.5A18.022 18.022 0 016.412 9m6.088 9h7M11 21l5-10 5 10M12.751 5C11.785 10.77 8.07 15.61 3 18.129"/>
                            </svg>
                            <span class="text-dark-600 dark:text-dark-400">{{ ($profile?->language ?? 'id') === 'id' ? 'Indonesian' : 'English' }}</span>
                        </div>
                        <div class="flex items-center gap-3 text-sm">
                            <svg class="w-5 h-5 text-dark-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span class="text-dark-600 dark:text-dark-400">{{ $profile?->timezone ?? 'Asia/Jakarta' }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main Form -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Personal Information -->
                <div class="bg-white dark:bg-dark-900 rounded-2xl shadow-soft border border-dark-100 dark:border-dark-800 p-6">
                    <h3 class="text-lg font-semibold text-dark-900 dark:text-white mb-6">Personal Information</h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-dark-700 dark:text-dark-300 mb-2">Name <span class="text-red-500">*</span></label>
                            <input type="text" name="name" value="{{ old('name', $user->name) }}" class="w-full px-4 py-3 bg-dark-50 dark:bg-dark-800 border border-dark-200 dark:border-dark-700 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent dark:text-white transition-all" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-dark-700 dark:text-dark-300 mb-2">Email <span class="text-red-500">*</span></label>
                            <input type="email" name="email" value="{{ old('email', $user->email) }}" class="w-full px-4 py-3 bg-dark-50 dark:bg-dark-800 border border-dark-200 dark:border-dark-700 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent dark:text-white transition-all" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-dark-700 dark:text-dark-300 mb-2">Full Name</label>
                            <input type="text" name="full_name" value="{{ old('full_name', $user->full_name ?? '') }}" class="w-full px-4 py-3 bg-dark-50 dark:bg-dark-800 border border-dark-200 dark:border-dark-700 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent dark:text-white transition-all" placeholder="Your full name">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-dark-700 dark:text-dark-300 mb-2">Phone</label>
                            <input type="text" name="phone" value="{{ old('phone', $user->phone ?? '') }}" class="w-full px-4 py-3 bg-dark-50 dark:bg-dark-800 border border-dark-200 dark:border-dark-700 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent dark:text-white transition-all" placeholder="+62 xxx-xxxx-xxxx">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-dark-700 dark:text-dark-300 mb-2">Birth Date</label>
                            <input type="date" name="birth_date" value="{{ old('birth_date', $user->birth_date?->format('Y-m-d') ?? '') }}" class="w-full px-4 py-3 bg-dark-50 dark:bg-dark-800 border border-dark-200 dark:border-dark-700 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent dark:text-white transition-all">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-dark-700 dark:text-dark-300 mb-2">Gender</label>
                            <select name="gender" class="w-full px-4 py-3 bg-dark-50 dark:bg-dark-800 border border-dark-200 dark:border-dark-700 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent dark:text-white transition-all">
                                <option value="">Select Gender</option>
                                <option value="male" {{ old('gender', $user->gender ?? '') === 'male' ? 'selected' : '' }}>Male</option>
                                <option value="female" {{ old('gender', $user->gender ?? '') === 'female' ? 'selected' : '' }}>Female</option>
                                <option value="other" {{ old('gender', $user->gender ?? '') === 'other' ? 'selected' : '' }}>Other</option>
                            </select>
                        </div>
                    </div>

                    <div class="mt-6">
                        <label class="block text-sm font-medium text-dark-700 dark:text-dark-300 mb-2">Bio</label>
                        <textarea name="bio" rows="4" class="w-full px-4 py-3 bg-dark-50 dark:bg-dark-800 border border-dark-200 dark:border-dark-700 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent dark:text-white transition-all" placeholder="Tell us about yourself...">{{ old('bio', $user->bio ?? '') }}</textarea>
                        <p class="text-xs text-dark-500 dark:text-dark-400 mt-1">Brief description for your profile</p>
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="flex items-center justify-end gap-4">
                    <button type="reset" class="px-6 py-3 text-dark-600 dark:text-dark-400 hover:bg-dark-100 dark:hover:bg-dark-800 rounded-xl transition-colors font-medium">
                        Reset
                    </button>
                    <button type="submit" class="px-8 py-3 bg-gradient-to-r from-primary-500 to-primary-600 hover:from-primary-600 hover:to-primary-700 text-white rounded-xl font-semibold shadow-lg shadow-primary-500/25 hover:shadow-primary-500/40 transition-all duration-300 transform hover:-translate-y-0.5">
                        Save Profile
                    </button>
                </div>
            </div>
        </div>
    </form>

    <!-- Change Password Section -->
    <form action="{{ route('admin.profile.update-password') }}" method="POST" class="mt-8" x-data="{ showPasswordForm: false }">
        @csrf
        <div class="bg-white dark:bg-dark-900 rounded-2xl shadow-soft border border-dark-100 dark:border-dark-800 p-6">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-semibold text-dark-900 dark:text-white">Change Password</h3>
                <button type="button" @click="showPasswordForm = !showPasswordForm" class="text-sm text-primary-600 hover:text-primary-700 font-medium">
                    <span x-text="showPasswordForm ? 'Cancel' : 'Change Password'"></span>
                </button>
            </div>

            <div x-show="showPasswordForm" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 -translate-y-2" class="space-y-6">
                <div class="grid md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-dark-700 dark:text-dark-300 mb-2">Current Password <span class="text-red-500">*</span></label>
                        <input type="password" name="current_password" class="w-full px-4 py-3 bg-dark-50 dark:bg-dark-800 border border-dark-200 dark:border-dark-700 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent dark:text-white transition-all" placeholder="Enter current password">
                        @error('current_password')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div></div>
                </div>

                <div class="grid md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-dark-700 dark:text-dark-300 mb-2">New Password <span class="text-red-500">*</span></label>
                        <input type="password" name="new_password" class="w-full px-4 py-3 bg-dark-50 dark:bg-dark-800 border border-dark-200 dark:border-dark-700 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent dark:text-white transition-all" placeholder="Minimum 8 characters">
                        @error('new_password')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-dark-700 dark:text-dark-300 mb-2">Confirm New Password <span class="text-red-500">*</span></label>
                        <input type="password" name="new_password_confirmation" class="w-full px-4 py-3 bg-dark-50 dark:bg-dark-800 border border-dark-200 dark:border-dark-700 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent dark:text-white transition-all" placeholder="Re-enter new password">
                    </div>
                </div>

                <div class="flex items-center justify-end gap-4 pt-4 border-t border-dark-200 dark:border-dark-700">
                    <button type="button" @click="showPasswordForm = false" class="px-6 py-3 text-dark-600 dark:text-dark-400 hover:bg-dark-100 dark:hover:bg-dark-800 rounded-xl transition-colors font-medium">
                        Cancel
                    </button>
                    <button type="submit" class="px-8 py-3 bg-gradient-to-r from-primary-500 to-primary-600 hover:from-primary-600 hover:to-primary-700 text-white rounded-xl font-semibold shadow-lg shadow-primary-500/25 hover:shadow-primary-500/40 transition-all duration-300 transform hover:-translate-y-0.5">
                        Update Password
                    </button>
                </div>
            </div>

            <div x-show="!showPasswordForm" class="text-center py-8">
                <svg class="w-12 h-12 mx-auto text-dark-300 dark:text-dark-600 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                </svg>
                <p class="text-dark-500 dark:text-dark-400 text-sm">Keep your account secure by using a strong password</p>
                <p class="text-dark-400 dark:text-dark-500 text-xs mt-1">Use at least 8 characters with a mix of letters, numbers, and symbols</p>
            </div>
        </div>
    </form>
@endsection
