@extends('layouts.admin')

@section('title', 'Technologies Management')

@section('content')
    <div class="mb-6 animate-fade-in">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-dark-900 dark:text-white flex items-center gap-3">
                    <div class="w-10 h-10 bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl flex items-center justify-center shadow-lg">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    {{ __('messages.admin_technologies') }}
                </h1>
                <p class="text-dark-500 dark:text-dark-400 mt-1">{{ __('messages.admin_description') }}</p>
            </div>
            <button @click="$dispatch('open-modal', { type: 'create' })" class="inline-flex items-center justify-center gap-2 px-5 py-3 bg-gradient-to-r from-purple-600 to-purple-700 text-white font-semibold rounded-xl hover:shadow-lg hover:shadow-purple-500/30 transition-all duration-300 hover:-translate-y-0.5">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                {{ __('messages.admin_add_new') }}
            </button>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
        <div class="bg-white dark:bg-dark-900 rounded-xl p-4 shadow-soft border border-dark-100 dark:border-dark-800">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-purple-100 dark:bg-purple-900/30 rounded-lg flex items-center justify-center">
                    <svg class="w-5 h-5 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                </div>
                <div>
                    <p class="text-xs text-dark-500 dark:text-dark-400 font-medium uppercase">{{ __('messages.admin_order') }}</p>
                    <p class="text-2xl font-bold text-dark-900 dark:text-white">{{ $technologies->count() }}</p>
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
                    <p class="text-xs text-dark-500 dark:text-dark-400 font-medium uppercase">{{ __('messages.admin_active') }}</p>
                    <p class="text-2xl font-bold text-dark-900 dark:text-white">{{ $technologies->where('is_active', true)->count() }}</p>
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
                    <p class="text-xs text-dark-500 dark:text-dark-400 font-medium uppercase">{{ __('messages.admin_inactive') }}</p>
                    <p class="text-2xl font-bold text-dark-900 dark:text-white">{{ $technologies->where('is_active', false)->count() }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Technologies Grid -->
    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 xl:grid-cols-6 gap-4 animate-slide-up">
        @forelse($technologies as $tech)
            <div class="group bg-white dark:bg-dark-900 rounded-2xl shadow-soft border border-dark-100 dark:border-dark-800 overflow-hidden hover:shadow-lg transition-all duration-300 hover:-translate-y-1">
                <div class="p-4">
                    <div class="aspect-square bg-gradient-to-br from-purple-50 to-purple-100 dark:from-purple-900/20 dark:to-purple-900/10 rounded-xl flex items-center justify-center mb-3 group-hover:scale-105 transition-transform duration-300">
                        @if($tech->logo)
                            <img src="{{ asset('uploads/' . $tech->logo) }}" alt="{{ $tech->name }}" class="w-16 h-16 object-contain p-2">
                        @else
                            <svg class="w-12 h-12 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                        @endif
                    </div>
                    <div class="text-center">
                        <h3 class="font-semibold text-dark-900 dark:text-white text-sm truncate">{{ $tech->name }}</h3>
                        <p class="text-xs text-dark-500 dark:text-dark-400 mt-1">{{ __('messages.admin_order') }}: {{ $tech->order }}</p>
                    </div>
                </div>
                <div class="px-4 pb-4">
                    <div class="flex items-center justify-between">
                        <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs font-medium {{ $tech->is_active ? 'bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-400' : 'bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-400' }}">
                            <span class="w-1.5 h-1.5 rounded-full {{ $tech->is_active ? 'bg-green-500 animate-pulse' : 'bg-red-500' }}"></span>
                            {{ $tech->is_active ? __('messages.admin_active') : __('messages.admin_inactive') }}
                        </span>
                        <div class="flex items-center gap-1">
                            <button @click="$dispatch('open-modal', { type: 'edit', id: {{ $tech->id }} })" class="p-1.5 text-blue-600 hover:text-blue-700 hover:bg-blue-50 dark:hover:bg-blue-900/20 rounded-lg transition-colors" title="{{ __('messages.admin_edit') }}">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                </svg>
                            </button>
                            <button @click="$dispatch('open-delete-modal', { action: '{{ route('admin.technologies.destroy', $tech) }}' })" class="p-1.5 text-red-600 hover:text-red-700 hover:bg-red-50 dark:hover:bg-red-900/20 rounded-lg transition-colors" title="{{ __('messages.admin_delete') }}">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full">
                <div class="bg-white dark:bg-dark-900 rounded-2xl shadow-soft border border-dark-100 dark:border-dark-800 overflow-hidden p-16 text-center">
                    <div class="flex flex-col items-center">
                        <div class="w-20 h-20 bg-dark-100 dark:bg-dark-800 rounded-full flex items-center justify-center mb-4">
                            <svg class="w-10 h-10 text-dark-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <p class="text-dark-500 dark:text-dark-400 font-medium">{{ __('messages.admin_no_data') }}</p>
                        <p class="text-dark-400 dark:text-dark-500 text-sm mt-1">{{ __('messages.admin_get_started') }} {{ __('messages.admin_first_item') }}</p>
                        <button @click="$dispatch('open-modal', { type: 'create' })" class="mt-4 inline-flex items-center gap-2 px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                            </svg>
                            {{ __('messages.admin_add_new') }}
                        </button>
                    </div>
                </div>
            </div>
        @endforelse
    </div>

    <!-- Create/Edit Modal -->
    <div x-data="{
            open: false,
            type: 'create',
            editingId: null,
            formData: { name: '', description: '', order: 0, is_active: true },
            logoPreview: null,
            existingLogo: '',
            isDragging: false,
            handleDrop(event) {
                this.isDragging = false;
                const file = event.dataTransfer.files[0];
                if (file) {
                    this.validateAndSetLogo(file);
                    const dt = new DataTransfer();
                    dt.items.add(file);
                    $refs.logoInput.files = dt.files;
                }
            },
            validateAndSetLogo(file) {
                const allowedTypes = ['image/png', 'image/jpg', 'image/jpeg', 'image/webp'];
                if (!allowedTypes.includes(file.type)) {
                    alert('File must be PNG, JPG, JPEG, or WEBP');
                    return;
                }
                if (file.size > 5 * 1024 * 1024) {
                    alert('File size must be less than 5MB');
                    return;
                }
                this.logoPreview = URL.createObjectURL(file);
            },
            handleImageUpload(event) {
                const file = event.target.files[0];
                if (file) {
                    this.validateAndSetLogo(file);
                }
            },
            loadTechnology(id) {
                fetch(`/admin/technologies/${id}/edit-data`)
                    .then(response => response.json())
                    .then(data => {
                        this.formData.name = data.name || '';
                        this.formData.description = data.description || '';
                        this.formData.order = data.order || 0;
                        this.formData.is_active = data.is_active ? true : false;
                        this.existingLogo = data.logo || '';
                        this.logoPreview = null;
                    });
            }
        }"
         x-show="open"
         @open-modal.window="open = true; type = $event.detail.type; editingId = $event.detail.id || null; formData = { name: '', description: '', order: 0, is_active: true }; logoPreview = null; existingLogo = ''; if(editingId) loadTechnology(editingId)"
         class="fixed inset-0 z-50 overflow-y-auto"
         style="display: none;"
         x-cloak>
        <!-- Backdrop -->
        <div x-show="open"
             x-transition:enter="ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 bg-black/60 backdrop-blur-sm"
             @click="open = false"></div>

        <!-- Modal -->
        <div class="flex min-h-full items-center justify-center p-4">
            <div x-show="open"
                 x-transition:enter="ease-out duration-300"
                 x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave="ease-in duration-200"
                 x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 class="relative bg-white dark:bg-dark-900 rounded-2xl shadow-2xl max-w-4xl w-full overflow-hidden border border-dark-200 dark:border-dark-700">

                <form :action="type === 'create' ? '{{ route('admin.technologies.store') }}' : '/admin/technologies/' + editingId"
                      method="POST"
                      enctype="multipart/form-data"
                      x-ref="form">
                    <input type="hidden" name="_method" :value="type === 'edit' ? 'PUT' : 'POST'">
                    @csrf

                    <!-- Header -->
                    <div class="px-6 py-5 border-b border-dark-100 dark:border-dark-800">
                        <h3 class="text-lg font-bold text-dark-900 dark:text-white" x-text="type === 'create' ? '{{ __('messages.admin_create') }} {{ __('messages.technology') }}' : '{{ __('messages.admin_edit') }} {{ __('messages.technology') }}'"></h3>
                    </div>

                    <!-- Body - 50/50 Grid -->
                    <div class="grid grid-cols-2 gap-0">
                        <!-- Left: Form Fields -->
                        <div class="p-6 space-y-4 border-r border-dark-100 dark:border-dark-800">
                            <div>
                                <label class="block text-sm font-semibold text-dark-700 dark:text-dark-300 mb-2">{{ __('messages.admin_name') }} <span class="text-red-500">*</span></label>
                                <input type="text" name="name" x-model="formData.name" required
                                       class="w-full px-4 py-3 border border-dark-200 dark:border-dark-700 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-500 bg-white dark:bg-dark-800 text-dark-900 dark:text-white"
                                       placeholder="e.g., Laravel, React">
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-dark-700 dark:text-dark-300 mb-2">{{ __('messages.admin_description') }}</label>
                                <textarea name="description" x-model="formData.description" rows="4"
                                          class="w-full px-4 py-3 border border-dark-200 dark:border-dark-700 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-500 bg-white dark:bg-dark-800 text-dark-900 dark:text-white resize-none"
                                          placeholder="Description"></textarea>
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-dark-700 dark:text-dark-300 mb-2">{{ __('messages.admin_order') }}</label>
                                <input type="number" name="order" x-model="formData.order"
                                       class="w-full px-4 py-3 border border-dark-200 dark:border-dark-700 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-500 bg-white dark:bg-dark-800 text-dark-900 dark:text-white">
                            </div>
                            <div class="flex items-center justify-between p-4 bg-dark-50 dark:bg-dark-800/50 rounded-xl">
                                <span class="text-sm font-medium text-dark-700 dark:text-dark-300">{{ __('messages.admin_status') }}</span>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" name="is_active" value="1" x-model="formData.is_active" class="sr-only peer">
                                    <div class="w-11 h-6 bg-dark-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-primary-200 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary-600"></div>
                                </label>
                            </div>
                        </div>

                        <!-- Right: Image Upload -->
                        <div class="p-6 bg-dark-50 dark:bg-dark-800/30">
                            <label class="block text-sm font-semibold text-dark-700 dark:text-dark-300 mb-3">{{ __('messages.admin_image') }}</label>
                            <div 
                                @click="$refs.logoInput.click()"
                                @dragover.prevent="isDragging = true"
                                @dragleave.prevent="isDragging = false"
                                @drop.prevent="handleDrop"
                                :class="{ 'border-primary-500 bg-primary-50 dark:bg-primary-900/20': isDragging, 'border-dark-300 dark:border-dark-600 bg-white dark:bg-dark-800': !isDragging }"
                                class="flex flex-col items-center justify-center w-full h-64 border-2 border-dashed rounded-xl cursor-pointer hover:bg-dark-100 dark:hover:bg-dark-800 transition-colors"
                            >
                                <template x-if="logoPreview">
                                    <div class="flex flex-col items-center justify-center p-4">
                                        <img :src="logoPreview" class="max-h-40 rounded-lg shadow-md mb-3" alt="Preview">
                                        <p class="text-sm text-dark-500 dark:text-dark-400">Click or drop to change</p>
                                    </div>
                                </template>
                                <template x-if="!logoPreview && existingLogo">
                                    <div class="flex flex-col items-center justify-center p-4">
                                        <img :src="'{{ asset('uploads/') }}/' + existingLogo" class="max-h-40 rounded-lg shadow-md mb-3" alt="Current Logo">
                                        <p class="text-sm text-dark-500 dark:text-dark-400">Current logo - Click or drop to change</p>
                                    </div>
                                </template>
                                <template x-if="!logoPreview && !existingLogo">
                                    <div class="flex flex-col items-center justify-center p-6">
                                        <svg class="w-12 h-12 text-dark-400 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                                        </svg>
                                        <p class="text-sm text-dark-500 dark:text-dark-400 text-center"><span class="font-semibold">Click to upload</span><br>or drag and drop</p>
                                        <p class="text-xs text-dark-400 dark:text-dark-500 mt-2">PNG, JPG, WEBP up to 5MB</p>
                                    </div>
                                </template>
                                <input type="file" name="logo" x-ref="logoInput" accept="image/png,image/jpg,image/jpeg,image/webp" @change="handleImageUpload" class="hidden">
                            </div>
                        </div>
                    </div>

                    <!-- Footer -->
                    <div class="px-6 py-4 bg-dark-50 dark:bg-dark-800/50 border-t border-dark-100 dark:border-dark-800 flex items-center justify-end gap-3">
                        <button type="button" @click="open = false"
                                class="px-5 py-2.5 bg-white dark:bg-dark-800 text-dark-700 dark:text-dark-300 font-medium rounded-xl hover:bg-dark-100 dark:hover:bg-dark-700 transition-colors border border-dark-200 dark:border-dark-700">
                            {{ __('messages.cancel') }}
                        </button>
                        <button type="submit"
                                class="px-5 py-2.5 bg-gradient-to-r from-purple-600 to-purple-700 text-white font-medium rounded-xl hover:shadow-lg hover:shadow-purple-500/30 transition-all duration-300">
                            <span x-text="type === 'create' ? '{{ __('messages.create') }}' : '{{ __('messages.update') }}'"></span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Delete Modal -->
    <x-delete-modal />
@endsection

@push('scripts')
<script>
    // loadTechnology is now handled by Alpine.js in the modal
</script>
@endpush
