@extends('layouts.admin')

@section('title', 'Contact Settings')

@section('content')
<div class="min-h-screen bg-gray-50 dark:bg-gray-900">
    <!-- Header -->
    <div class="bg-white dark:bg-gray-800 shadow">
        <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between">
                <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Contact Settings</h1>
                <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg shadow-sm text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600 transition-colors">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    Back to Dashboard
                </a>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
        @if(session('success'))
            <div class="mb-6 bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 text-green-700 dark:text-green-300 px-4 py-3 rounded-lg">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-6 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 text-red-700 dark:text-red-300 px-4 py-3 rounded-lg">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Tabs -->
        <div x-data="{ activeTab: 'email' }" class="space-y-6">
            <!-- Tab Navigation -->
            <div class="bg-white dark:bg-gray-800 shadow rounded-lg">
                <div class="border-b border-gray-200 dark:border-gray-700">
                    <nav class="-mb-px flex space-x-8 px-6" aria-label="Tabs">
                        <button @click="activeTab = 'email'" :class="activeTab === 'email' ? 'border-primary-500 text-primary-600 dark:text-primary-400' : 'border-transparent text-gray-500 dark:text-gray-400 hover:border-gray-300 hover:text-gray-700 dark:hover:text-gray-300'" class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                            Email Addresses
                        </button>
                        <button @click="activeTab = 'phone'" :class="activeTab === 'phone' ? 'border-primary-500 text-primary-600 dark:text-primary-400' : 'border-transparent text-gray-500 dark:text-gray-400 hover:border-gray-300 hover:text-gray-700 dark:hover:text-gray-300'" class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                            Phone Numbers
                        </button>
                        <button @click="activeTab = 'address'" :class="activeTab === 'address' ? 'border-primary-500 text-primary-600 dark:text-primary-400' : 'border-transparent text-gray-500 dark:text-gray-400 hover:border-gray-300 hover:text-gray-700 dark:hover:text-gray-300'" class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                            Addresses
                        </button>
                        <button @click="activeTab = 'social'" :class="activeTab === 'social' ? 'border-primary-500 text-primary-600 dark:text-primary-400' : 'border-transparent text-gray-500 dark:text-gray-400 hover:border-gray-300 hover:text-gray-700 dark:hover:text-gray-300'" class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                            Social Media
                        </button>
                    </nav>
                </div>

                <!-- Tab Content -->
                <div class="p-6">
                    <!-- Email Tab -->
                    <div x-show="activeTab === 'email'" class="space-y-4">
                        <h3 class="text-lg font-medium text-gray-900 dark:text-white">Email Addresses</h3>
                        
                        <!-- Add New Email -->
                        <form action="{{ route('admin.contact-settings.store') }}" method="POST" class="space-y-4 bg-gray-50 dark:bg-gray-700/50 p-4 rounded-lg">
                            @csrf
                            <input type="hidden" name="type" value="email">
                            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                                <div class="md:col-span-2">
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Email Address</label>
                                    <input type="email" name="value" required class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-primary-500">
                                </div>
                                <div class="md:col-span-1">
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Label</label>
                                    <input type="text" name="label" placeholder="e.g., Support" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-primary-500">
                                </div>
                                <div class="md:col-span-1">
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Order</label>
                                    <input type="number" name="display_order" value="0" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-primary-500">
                                </div>
                            </div>
                            <div class="flex items-center justify-end space-x-3">
                                <label class="flex items-center">
                                    <input type="checkbox" name="is_active" checked class="rounded border-gray-300 text-primary-600 focus:ring-primary-500">
                                    <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">Active</span>
                                </label>
                                <button type="submit" class="px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition-colors">
                                    Add Email
                                </button>
                            </div>
                        </form>

                        <!-- Email List -->
                        <div class="space-y-3">
                            @forelse($groupedSettings['email'] ?? [] as $email)
                                <div class="flex items-center justify-between p-4 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg">
                                    <div class="flex-1">
                                        <p class="text-sm font-medium text-gray-900 dark:text-white">{{ $email->value }}</p>
                                        @if($email->label)
                                            <p class="text-xs text-gray-500 dark:text-gray-400">{{ $email->label }}</p>
                                        @endif
                                    </div>
                                    <div class="flex items-center space-x-3">
                                        <span class="px-2 py-1 text-xs rounded-full {{ $email->is_active ? 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200' : 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-200' }}">
                                            {{ $email->is_active ? 'Active' : 'Inactive' }}
                                        </span>
                                        <form action="{{ route('admin.contact-settings.toggle-active', $email->id) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" class="text-blue-600 hover:text-blue-800 text-sm">
                                                {{ $email->is_active ? 'Deactivate' : 'Activate' }}
                                            </button>
                                        </form>
                                        <form action="{{ route('admin.contact-settings.destroy', $email->id) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this email?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-800 text-sm">Delete</button>
                                        </form>
                                    </div>
                                </div>
                            @empty
                                <p class="text-sm text-gray-500 dark:text-gray-400 text-center py-4">No email addresses added yet.</p>
                            @endforelse
                        </div>
                    </div>

                    <!-- Phone Tab -->
                    <div x-show="activeTab === 'phone'" class="space-y-4">
                        <h3 class="text-lg font-medium text-gray-900 dark:text-white">Phone Numbers</h3>
                        
                        <!-- Add New Phone -->
                        <form action="{{ route('admin.contact-settings.store') }}" method="POST" class="space-y-4 bg-gray-50 dark:bg-gray-700/50 p-4 rounded-lg">
                            @csrf
                            <input type="hidden" name="type" value="phone">
                            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                                <div class="md:col-span-2">
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Phone Number</label>
                                    <input type="text" name="value" placeholder="+62 21 1234 5678" required class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-primary-500">
                                </div>
                                <div class="md:col-span-1">
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Label</label>
                                    <input type="text" name="label" placeholder="e.g., Main Office" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-primary-500">
                                </div>
                                <div class="md:col-span-1">
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Order</label>
                                    <input type="number" name="display_order" value="0" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-primary-500">
                                </div>
                            </div>
                            <div class="flex items-center justify-end space-x-3">
                                <label class="flex items-center">
                                    <input type="checkbox" name="is_active" checked class="rounded border-gray-300 text-primary-600 focus:ring-primary-500">
                                    <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">Active</span>
                                </label>
                                <button type="submit" class="px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition-colors">
                                    Add Phone
                                </button>
                            </div>
                        </form>

                        <!-- Phone List -->
                        <div class="space-y-3">
                            @forelse($groupedSettings['phone'] ?? [] as $phone)
                                <div class="flex items-center justify-between p-4 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg">
                                    <div class="flex-1">
                                        <p class="text-sm font-medium text-gray-900 dark:text-white">{{ $phone->value }}</p>
                                        @if($phone->label)
                                            <p class="text-xs text-gray-500 dark:text-gray-400">{{ $phone->label }}</p>
                                        @endif
                                    </div>
                                    <div class="flex items-center space-x-3">
                                        <span class="px-2 py-1 text-xs rounded-full {{ $phone->is_active ? 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200' : 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-200' }}">
                                            {{ $phone->is_active ? 'Active' : 'Inactive' }}
                                        </span>
                                        <form action="{{ route('admin.contact-settings.toggle-active', $phone->id) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" class="text-blue-600 hover:text-blue-800 text-sm">
                                                {{ $phone->is_active ? 'Deactivate' : 'Activate' }}
                                            </button>
                                        </form>
                                        <form action="{{ route('admin.contact-settings.destroy', $phone->id) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this phone number?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-800 text-sm">Delete</button>
                                        </form>
                                    </div>
                                </div>
                            @empty
                                <p class="text-sm text-gray-500 dark:text-gray-400 text-center py-4">No phone numbers added yet.</p>
                            @endforelse
                        </div>
                    </div>

                    <!-- Address Tab -->
                    <div x-show="activeTab === 'address'" class="space-y-4">
                        <h3 class="text-lg font-medium text-gray-900 dark:text-white">Addresses</h3>
                        
                        <!-- Add New Address -->
                        <form action="{{ route('admin.contact-settings.store') }}" method="POST" class="space-y-4 bg-gray-50 dark:bg-gray-700/50 p-4 rounded-lg">
                            @csrf
                            <input type="hidden" name="type" value="address">
                            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                                <div class="md:col-span-2">
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Address</label>
                                    <textarea name="value" rows="2" required class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-primary-500"></textarea>
                                </div>
                                <div class="md:col-span-1">
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Label</label>
                                    <input type="text" name="label" placeholder="e.g., Head Office" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-primary-500">
                                </div>
                                <div class="md:col-span-1">
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Order</label>
                                    <input type="number" name="display_order" value="0" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-primary-500">
                                </div>
                            </div>
                            <div class="flex items-center justify-end space-x-3">
                                <label class="flex items-center">
                                    <input type="checkbox" name="is_active" checked class="rounded border-gray-300 text-primary-600 focus:ring-primary-500">
                                    <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">Active</span>
                                </label>
                                <button type="submit" class="px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition-colors">
                                    Add Address
                                </button>
                            </div>
                        </form>

                        <!-- Address List -->
                        <div class="space-y-3">
                            @forelse($groupedSettings['address'] ?? [] as $address)
                                <div class="flex items-start justify-between p-4 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg">
                                    <div class="flex-1">
                                        <p class="text-sm font-medium text-gray-900 dark:text-white">{{ $address->value }}</p>
                                        @if($address->label)
                                            <p class="text-xs text-gray-500 dark:text-gray-400">{{ $address->label }}</p>
                                        @endif
                                    </div>
                                    <div class="flex items-center space-x-3 ml-4">
                                        <span class="px-2 py-1 text-xs rounded-full {{ $address->is_active ? 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200' : 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-200' }}">
                                            {{ $address->is_active ? 'Active' : 'Inactive' }}
                                        </span>
                                        <form action="{{ route('admin.contact-settings.toggle-active', $address->id) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" class="text-blue-600 hover:text-blue-800 text-sm">
                                                {{ $address->is_active ? 'Deactivate' : 'Activate' }}
                                            </button>
                                        </form>
                                        <form action="{{ route('admin.contact-settings.destroy', $address->id) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this address?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-800 text-sm">Delete</button>
                                        </form>
                                    </div>
                                </div>
                            @empty
                                <p class="text-sm text-gray-500 dark:text-gray-400 text-center py-4">No addresses added yet.</p>
                            @endforelse
                        </div>
                    </div>

                    <!-- Social Tab -->
                    <div x-show="activeTab === 'social'" class="space-y-4">
                        <h3 class="text-lg font-medium text-gray-900 dark:text-white">Social Media Links</h3>
                        
                        <!-- Add New Social -->
                        <form action="{{ route('admin.contact-settings.store') }}" method="POST" class="space-y-4 bg-gray-50 dark:bg-gray-700/50 p-4 rounded-lg">
                            @csrf
                            <input type="hidden" name="type" value="social">
                            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                                <div class="md:col-span-2">
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">URL</label>
                                    <input type="url" name="value" placeholder="https://facebook.com/yourpage" required class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-primary-500">
                                </div>
                                <div class="md:col-span-1">
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Label</label>
                                    <input type="text" name="label" placeholder="e.g., Facebook" required class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-primary-500">
                                </div>
                                <div class="md:col-span-1">
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Order</label>
                                    <input type="number" name="display_order" value="0" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-primary-500">
                                </div>
                            </div>
                            <div class="flex items-center justify-end space-x-3">
                                <label class="flex items-center">
                                    <input type="checkbox" name="is_active" checked class="rounded border-gray-300 text-primary-600 focus:ring-primary-500">
                                    <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">Active</span>
                                </label>
                                <button type="submit" class="px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition-colors">
                                    Add Social Link
                                </button>
                            </div>
                        </form>

                        <!-- Social List -->
                        <div class="space-y-3">
                            @forelse($groupedSettings['social'] ?? [] as $social)
                                <div class="flex items-center justify-between p-4 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg">
                                    <div class="flex-1">
                                        <p class="text-sm font-medium text-gray-900 dark:text-white">{{ $social->label }}</p>
                                        <p class="text-xs text-gray-500 dark:text-gray-400 truncate">{{ $social->value }}</p>
                                    </div>
                                    <div class="flex items-center space-x-3">
                                        <span class="px-2 py-1 text-xs rounded-full {{ $social->is_active ? 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200' : 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-200' }}">
                                            {{ $social->is_active ? 'Active' : 'Inactive' }}
                                        </span>
                                        <form action="{{ route('admin.contact-settings.toggle-active', $social->id) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" class="text-blue-600 hover:text-blue-800 text-sm">
                                                {{ $social->is_active ? 'Deactivate' : 'Activate' }}
                                            </button>
                                        </form>
                                        <form action="{{ route('admin.contact-settings.destroy', $social->id) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this social link?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-800 text-sm">Delete</button>
                                        </form>
                                    </div>
                                </div>
                            @empty
                                <p class="text-sm text-gray-500 dark:text-gray-400 text-center py-4">No social media links added yet.</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
