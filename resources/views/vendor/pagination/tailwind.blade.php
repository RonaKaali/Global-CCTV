@if ($paginator->hasPages())
    <nav class="flex items-center justify-between">
        {{-- Previous Page Link --}}
        @if ($paginator->onFirstPage())
            <span class="px-4 py-2 text-gray-400 border rounded-lg">Previous</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" class="px-4 py-2 text-primary-600 border rounded-lg hover:bg-primary-50">Previous</a>
        @endif

        {{-- Pagination Elements --}}
        <div class="flex gap-2">
            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="px-4 py-2 text-gray-400">...</span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span class="px-4 py-2 bg-primary-600 text-white rounded-lg">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" class="px-4 py-2 border rounded-lg hover:bg-primary-50">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach
        </div>

        {{-- Next Page Link --}}
        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" class="px-4 py-2 text-primary-600 border rounded-lg hover:bg-primary-50">Next</a>
        @else
            <span class="px-4 py-2 text-gray-400 border rounded-lg">Next</span>
        @endif
    </nav>
@endif
