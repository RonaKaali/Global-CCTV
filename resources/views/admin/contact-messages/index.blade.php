@extends('layouts.admin')

@section('title', 'Contact Messages')

@section('content')
    <div class="mb-8 animate-fade-in">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-dark-900 dark:text-white">Contact Messages</h1>
                <p class="text-dark-500 dark:text-dark-400 mt-1">Manage all contact form submissions</p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('admin.contact-messages.index') }}" class="px-4 py-2 bg-white dark:bg-dark-800 text-dark-700 dark:text-dark-300 rounded-xl hover:shadow-md transition-all duration-300 text-sm font-medium">
                    <svg class="w-4 h-4 inline-block mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                    </svg>
                    Refresh
                </a>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white dark:bg-dark-900 rounded-2xl shadow-soft p-6 border border-dark-100 dark:border-dark-800">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-dark-500 dark:text-dark-400 text-sm font-medium">Total Messages</p>
                    <p class="text-3xl font-bold text-dark-900 dark:text-white mt-1">{{ $stats['total'] }}</p>
                </div>
                <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-blue-500 to-blue-600 flex items-center justify-center">
                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-dark-900 rounded-2xl shadow-soft p-6 border border-dark-100 dark:border-dark-800">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-dark-500 dark:text-dark-400 text-sm font-medium">Unread</p>
                    <p class="text-3xl font-bold text-red-600 dark:text-red-400 mt-1">{{ $stats['unread'] }}</p>
                </div>
                <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-red-500 to-red-600 flex items-center justify-center">
                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-dark-900 rounded-2xl shadow-soft p-6 border border-dark-100 dark:border-dark-800">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-dark-500 dark:text-dark-400 text-sm font-medium">Read</p>
                    <p class="text-3xl font-bold text-green-600 dark:text-green-400 mt-1">{{ $stats['read'] }}</p>
                </div>
                <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-green-500 to-green-600 flex items-center justify-center">
                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters and Search -->
    <div class="bg-white dark:bg-dark-900 rounded-2xl shadow-soft p-6 mb-6 border border-dark-100 dark:border-dark-800">
        <form action="{{ route('admin.contact-messages.index') }}" method="GET" class="flex flex-col md:flex-row gap-4">
            <div class="flex-1">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by name, email, subject..." class="w-full px-4 py-3 bg-dark-50 dark:bg-dark-800 border border-dark-200 dark:border-dark-700 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent dark:text-white">
            </div>
            <div class="flex gap-3">
                <select name="status" class="px-4 py-3 bg-dark-50 dark:bg-dark-800 border border-dark-200 dark:border-dark-700 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent dark:text-white">
                    <option value="">All Status</option>
                    <option value="unread" {{ request('status') == 'unread' ? 'selected' : '' }}>Unread</option>
                    <option value="read" {{ request('status') == 'read' ? 'selected' : '' }}>Read</option>
                </select>
                <button type="submit" class="px-6 py-3 bg-gradient-to-r from-primary-500 to-primary-600 text-white rounded-xl font-medium hover:shadow-lg transition-all">
                    Filter
                </button>
            </div>
        </form>
    </div>

    <!-- Messages List -->
    <div class="bg-white dark:bg-dark-900 rounded-2xl shadow-soft border border-dark-100 dark:border-dark-800 overflow-hidden">
        @if($messages->count() > 0)
            <form action="{{ route('admin.contact-messages.bulk-delete') }}" method="POST" x-data="{ selected: [] }" x-init="$watch('selected', value => { if ($refs.selectAll) $refs.selectAll.checked = value.length === Array.from($refs.selectAll.closest('table').querySelectorAll('input[name=\'message_ids[]\']')).length })">
                @csrf
                <template x-for="id in selected" :key="id">
                    <input type="hidden" name="message_ids[]" :value="id">
                </template>

                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-dark-50 dark:bg-dark-800">
                            <tr>
                                <th class="px-6 py-4 text-left">
                                    <input type="checkbox" x-ref="selectAll" @change="if($event.target.checked) { selected = Array.from($el.closest('table').querySelectorAll('input[name=\'message_ids[]\']')).map(cb => cb.value); } else { selected = []; }" class="w-4 h-4 rounded border-dark-300 text-primary-600 focus:ring-primary-500">
                                </th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-dark-500 dark:text-dark-400 uppercase tracking-wider">Sender</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-dark-500 dark:text-dark-400 uppercase tracking-wider">Phone</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-dark-500 dark:text-dark-400 uppercase tracking-wider">Service</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-dark-500 dark:text-dark-400 uppercase tracking-wider">Subject</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-dark-500 dark:text-dark-400 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-dark-500 dark:text-dark-400 uppercase tracking-wider">Date</th>
                                <th class="px-6 py-4 text-right text-xs font-semibold text-dark-500 dark:text-dark-400 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-dark-100 dark:divide-dark-800">
                            @foreach($messages as $message)
                                <tr class="hover:bg-dark-50 dark:hover:bg-dark-800 transition-colors {{ !$message->is_read ? 'bg-blue-50/50 dark:bg-blue-900/10' : '' }}">
                                    <td class="px-6 py-4">
                                        <input type="checkbox" name="message_ids[]" value="{{ $message->id }}" :value="'{{ $message->id }}'" x-model="selected" class="w-4 h-4 rounded border-dark-300 text-primary-600 focus:ring-primary-500">
                                    </td>
                                    <td class="px-6 py-4">
                                        <div>
                                            <p class="font-semibold text-dark-900 dark:text-white">{{ $message->name }}</p>
                                            <p class="text-sm text-dark-500 dark:text-dark-400">{{ $message->email }}</p>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        @if($message->phone)
                                            <p class="text-sm text-dark-900 dark:text-white">{{ $message->phone }}</p>
                                        @else
                                            <span class="text-dark-400 dark:text-dark-500 text-sm">-</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4">
                                        @if($message->service)
                                            <span class="px-3 py-1 bg-primary-50 dark:bg-primary-900/20 text-primary-700 dark:text-primary-400 text-sm font-medium rounded-full">
                                                {{ $message->service }}
                                            </span>
                                        @else
                                            <span class="text-dark-400 dark:text-dark-500 text-sm">-</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4">
                                        <p class="text-dark-900 dark:text-white font-medium">{{ Str::limit($message->subject, 40) }}</p>
                                    </td>
                                    <td class="px-6 py-4">
                                        @if($message->is_read)
                                            <span class="px-3 py-1 bg-green-50 dark:bg-green-900/20 text-green-700 dark:text-green-400 text-xs font-medium rounded-full">
                                                Read
                                            </span>
                                        @else
                                            <span class="px-3 py-1 bg-red-50 dark:bg-red-900/20 text-red-700 dark:text-red-400 text-xs font-medium rounded-full">
                                                Unread
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4">
                                        <p class="text-sm text-dark-500 dark:text-dark-400">{{ $message->created_at->format('d M Y, H:i') }}</p>
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <div class="flex items-center justify-center gap-2">
                                            <a href="{{ route('admin.contact-messages.show', $message) }}" class="p-2 text-blue-600 hover:text-blue-700 hover:bg-blue-50 dark:hover:bg-blue-900/20 rounded-lg transition-colors" title="View">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                                </svg>
                                            </a>
                                            @if($message->is_read)
                                                <form action="{{ route('admin.contact-messages.mark-as-unread', $message) }}" method="POST" class="inline">
                                                    @csrf
                                                    <button type="submit" class="p-2 text-orange-600 hover:text-orange-700 hover:bg-orange-50 dark:hover:bg-orange-900/20 rounded-lg transition-colors" title="Mark as Unread">
                                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                                                        </svg>
                                                    </button>
                                                </form>
                                            @else
                                                <form action="{{ route('admin.contact-messages.mark-as-read', $message) }}" method="POST" class="inline">
                                                    @csrf
                                                    <button type="submit" class="p-2 text-green-600 hover:text-green-700 hover:bg-green-50 dark:hover:bg-green-900/20 rounded-lg transition-colors" title="Mark as Read">
                                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                                        </svg>
                                                    </button>
                                                </form>
                                            @endif
                                            <form action="{{ route('admin.contact-messages.destroy', $message) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this message?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="p-2 text-red-600 hover:text-red-700 hover:bg-red-50 dark:hover:bg-red-900/20 rounded-lg transition-colors" title="Delete">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                    </svg>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="px-6 py-4 border-t border-dark-100 dark:border-dark-800 flex items-center justify-between">
                    <button type="submit" :disabled="selected.length === 0" class="px-4 py-2 bg-red-500 text-white rounded-xl font-medium hover:bg-red-600 transition-colors disabled:opacity-50 disabled:cursor-not-allowed">
                        Delete Selected (<span x-text="selected.length">0</span>)
                    </button>
                    
                    @if($messages->hasPages())
                        <div class="flex items-center gap-2">
                            {{ $messages->links('pagination::tailwind') }}
                        </div>
                    @endif
                </div>
            </form>
        @else
            <div class="p-12 text-center">
                <svg class="w-20 h-20 mx-auto text-dark-300 dark:text-dark-600 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                </svg>
                <h3 class="text-xl font-bold text-dark-900 dark:text-white mb-2">No Messages Found</h3>
                <p class="text-dark-500 dark:text-dark-400">There are no contact messages yet.</p>
            </div>
        @endif
    </div>
@endsection
