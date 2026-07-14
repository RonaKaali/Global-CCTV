@extends('layouts.admin')

@section('title', 'View Message')

@section('content')
    <div class="mb-8 animate-fade-in">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-4">
                <a href="{{ route('admin.contact-messages.index') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-white dark:bg-dark-900 text-dark-700 dark:text-dark-300 rounded-xl hover:shadow-md transition-all duration-300 text-sm font-medium">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    Back
                </a>
                <h1 class="text-3xl font-bold text-dark-900 dark:text-white">Message Details</h1>
            </div>
            <div class="flex items-center gap-3">
                @if($contactMessage->is_read)
                    <form action="{{ route('admin.contact-messages.mark-as-unread', $contactMessage) }}" method="POST">
                        @csrf
                        <button type="submit" class="px-4 py-2 bg-orange-500 text-white rounded-xl hover:bg-orange-600 transition-colors font-medium">
                            Mark as Unread
                        </button>
                    </form>
                @else
                    <form action="{{ route('admin.contact-messages.mark-as-read', $contactMessage) }}" method="POST">
                        @csrf
                        <button type="submit" class="px-4 py-2 bg-green-500 text-white rounded-xl hover:bg-green-600 transition-colors font-medium">
                            Mark as Read
                        </button>
                    </form>
                @endif
                <form action="{{ route('admin.contact-messages.destroy', $contactMessage) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this message?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-4 py-2 bg-red-500 text-white rounded-xl hover:bg-red-600 transition-colors font-medium">
                        Delete
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="grid lg:grid-cols-3 gap-6">
        <!-- Message Details -->
        <div class="lg:col-span-2">
            <div class="bg-white dark:bg-dark-900 rounded-2xl shadow-soft border border-dark-100 dark:border-dark-800 overflow-hidden">
                <div class="p-6 border-b border-dark-100 dark:border-dark-800">
                    <div class="flex items-center gap-3 mb-4">
                        @if($contactMessage->is_read)
                            <span class="px-3 py-1 bg-green-50 dark:bg-green-900/20 text-green-700 dark:text-green-400 text-sm font-medium rounded-full">
                                Read
                            </span>
                        @else
                            <span class="px-3 py-1 bg-red-50 dark:bg-red-900/20 text-red-700 dark:text-red-400 text-sm font-medium rounded-full">
                                Unread
                            </span>
                        @endif
                        <span class="text-dark-500 dark:text-dark-400 text-sm">{{ $contactMessage->created_at->format('d M Y, H:i') }}</span>
                    </div>
                    <h2 class="text-2xl font-bold text-dark-900 dark:text-white">{{ $contactMessage->subject }}</h2>
                </div>
                <div class="p-6">
                    <div class="prose dark:prose-invert max-w-none">
                        <p class="text-dark-700 dark:text-dark-300 whitespace-pre-line">{{ $contactMessage->message }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sender Info -->
        <div>
            <div class="bg-white dark:bg-dark-900 rounded-2xl shadow-soft border border-dark-100 dark:border-dark-800 p-6 mb-6">
                <h3 class="text-lg font-bold text-dark-900 dark:text-white mb-4">Sender Information</h3>
                <div class="space-y-4">
                    <div>
                        <label class="text-sm text-dark-500 dark:text-dark-400">Name</label>
                        <p class="font-semibold text-dark-900 dark:text-white">{{ $contactMessage->name }}</p>
                    </div>
                    <div>
                        <label class="text-sm text-dark-500 dark:text-dark-400">Email</label>
                        <p class="font-semibold text-dark-900 dark:text-white">
                            <a href="mailto:{{ $contactMessage->email }}" class="text-primary-600 hover:text-primary-700">{{ $contactMessage->email }}</a>
                        </p>
                    </div>
                    @if($contactMessage->phone)
                        <div>
                            <label class="text-sm text-dark-500 dark:text-dark-400">Phone</label>
                            <p class="font-semibold text-dark-900 dark:text-white">
                                <a href="tel:{{ $contactMessage->phone }}" class="text-primary-600 hover:text-primary-700">{{ $contactMessage->phone }}</a>
                            </p>
                        </div>
                    @endif
                    @if($contactMessage->service)
                        <div>
                            <label class="text-sm text-dark-500 dark:text-dark-400">Service Interest</label>
                            <p class="font-semibold text-dark-900 dark:text-white">
                                <span class="px-3 py-1 bg-primary-50 dark:bg-primary-900/20 text-primary-700 dark:text-primary-400 text-sm font-medium rounded-full">
                                    {{ $contactMessage->service }}
                                </span>
                            </p>
                        </div>
                    @endif
                    <div>
                        <label class="text-sm text-dark-500 dark:text-dark-400">Received</label>
                        <p class="font-semibold text-dark-900 dark:text-white">{{ $contactMessage->created_at->format('d M Y, H:i') }}</p>
                        <p class="text-sm text-dark-500 dark:text-dark-400">{{ $contactMessage->created_at->diffForHumans() }}</p>
                    </div>
                </div>
            </div>

            <!-- Quick Reply -->
            <div class="bg-gradient-to-br from-primary-500 to-accent-500 rounded-2xl shadow-soft p-6 text-white">
                <h3 class="text-lg font-bold mb-4">Quick Reply</h3>
                <a href="mailto:{{ $contactMessage->email }}?subject=Re: {{ $contactMessage->subject }}" class="block w-full px-4 py-3 bg-white text-primary-600 font-semibold rounded-xl text-center hover:shadow-lg transition-all duration-300">
                    <svg class="w-5 h-5 inline-block mr-2 -mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                    Reply via Email
                </a>
            </div>
        </div>
    </div>
@endsection
