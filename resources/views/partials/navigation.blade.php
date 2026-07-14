<nav class="fixed w-full bg-white/95 backdrop-blur-sm shadow-sm z-40">
    <div class="max-w-7xl mx-auto px-4">
        <div class="flex justify-between items-center h-16">
            <a href="{{ route('home') }}" class="text-2xl font-bold text-primary-600">{{ config('app.name') }}</a>
            
            <div class="hidden md:flex items-center space-x-8">
                <a href="{{ route('home') }}" class="text-gray-700 hover:text-primary-600">{{ __('messages.home') }}</a>
                <a href="{{ route('about') }}" class="text-gray-700 hover:text-primary-600">{{ __('messages.about') }}</a>
                <a href="{{ route('services') }}" class="text-gray-700 hover:text-primary-600">{{ __('messages.services') }}</a>
                <a href="{{ route('portfolio') }}" class="text-gray-700 hover:text-primary-600">{{ __('messages.portfolio') }}</a>
                <a href="{{ route('blog') }}" class="text-gray-700 hover:text-primary-600">{{ __('messages.blog') }}</a>
                <a href="{{ route('contact') }}" class="text-gray-700 hover:text-primary-600">{{ __('messages.contact') }}</a>
                
                <div class="flex gap-2 ml-4 border-l pl-4">
                    <a href="{{ route('lang.switch', 'id') }}" class="px-3 py-1 text-sm rounded border {{ app()->getLocale() === 'id' ? 'bg-primary-600 text-white' : '' }}">ID</a>
                    <a href="{{ route('lang.switch', 'en') }}" class="px-3 py-1 text-sm rounded border {{ app()->getLocale() === 'en' ? 'bg-primary-600 text-white' : '' }}">EN</a>
                </div>
            </div>
        </div>
    </div>
</nav>
