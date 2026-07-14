<div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
    @forelse($blogs as $blog)
        <article class="bg-white rounded-xl overflow-hidden shadow-lg hover:shadow-xl transition">
            @if($blog->image)
                <div class="aspect-video overflow-hidden">
                    <img src="{{ asset('uploads/' . $blog->image) }}" alt="{{ $blog->title }}" class="w-full h-full object-cover hover:scale-110 transition">
                </div>
            @endif
            <div class="p-5">
                @if($blog->category)
                    <span class="text-xs font-medium text-primary-600 bg-primary-50 px-3 py-1 rounded-full">{{ $blog->category->name }}</span>
                @endif
                <h3 class="text-lg font-bold mt-2 mb-2 line-clamp-2">{{ $blog->title }}</h3>
                <p class="text-gray-600 text-sm mb-3 line-clamp-2">{{ $blog->short_description }}</p>
                <a href="{{ route('blog.show', $blog->slug) }}" class="text-primary-600 hover:text-primary-700 font-medium text-sm inline-flex items-center">
                    {{ __('messages.blog_read_more') }}
                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>
            </div>
        </article>
    @empty
        <div class="col-span-full text-center py-12">
            <p class="text-gray-500 text-lg">No blog posts found.</p>
        </div>
    @endforelse
</div>

<!-- Pagination -->
@if($blogs->hasPages())
    <div class="mt-12">
        {{ $blogs->links('pagination::tailwind') }}
    </div>
@endif
