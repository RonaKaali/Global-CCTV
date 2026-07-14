@props(['action', 'title' => 'Delete Item', 'message' => 'Are you sure you want to delete this item?'])

<div x-data="{ open: false, formAction: '' }" 
     x-show="open" 
     @open-delete-modal.window="open = true; formAction = $event.detail.action"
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
             class="relative bg-white dark:bg-dark-900 rounded-2xl shadow-2xl max-w-md w-full overflow-hidden border border-dark-200 dark:border-dark-700">
            
            <!-- Header -->
            <div class="px-6 py-5 border-b border-dark-100 dark:border-dark-800">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-red-100 dark:bg-red-900/30 rounded-full flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5 text-red-600 dark:text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-dark-900 dark:text-white">{{ $title }}</h3>
                </div>
            </div>

            <!-- Body -->
            <div class="px-6 py-5">
                <p class="text-dark-600 dark:text-dark-400">{{ $message }}</p>
                <p class="text-sm text-red-500 mt-3 font-medium">This action cannot be undone.</p>
            </div>

            <!-- Footer -->
            <div class="px-6 py-4 bg-dark-50 dark:bg-dark-800/50 border-t border-dark-100 dark:border-dark-800 flex items-center justify-end gap-3">
                <button type="button" 
                        @click="open = false"
                        class="px-5 py-2.5 bg-white dark:bg-dark-800 text-dark-700 dark:text-dark-300 font-medium rounded-xl hover:bg-dark-100 dark:hover:bg-dark-700 transition-colors border border-dark-200 dark:border-dark-700">
                    {{ __('messages.cancel') }}
                </button>
                <form :action="formAction" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" 
                            class="px-5 py-2.5 bg-gradient-to-r from-red-600 to-red-700 text-white font-medium rounded-xl hover:shadow-lg hover:shadow-red-500/30 transition-all duration-300">
                        <span class="flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                            </svg>
                            {{ __('messages.delete') }}
                        </span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
