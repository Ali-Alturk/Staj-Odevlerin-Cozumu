@if ($paginator->hasPages())
    <div class="pagination">
        {{-- Link to first page --}}
        @if (!$paginator->onFirstPage())
            <a href="{{ $paginator->url(1) }}"><<</a>
            <a href="{{ $paginator->previousPageUrl() }}"><</a>
        @endif

        {{-- Links for pages --}}
        @foreach ($elements as $element)
            @if (is_string($element))
                <span>{{ $element }}</span>
            @endif

            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span class="current">{{ $page }}</span>
                    @elseif ($page >= $paginator->currentPage() - 3 && $page <= $paginator->currentPage() + 3)
                        <a href="{{ $url }}">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        {{-- Link to next and last page --}}
        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}">></a>
            <a href="{{ $paginator->url($paginator->lastPage()) }}">>></a>
        @endif
    </div>
@endif