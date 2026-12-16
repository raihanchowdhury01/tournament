@if ($paginator->hasPages())
    <nav class="es-pagination" aria-label="Pagination Navigation">

        {{-- Previous --}}
        @if ($paginator->onFirstPage())
            <span class="es-page-btn disabled">
                <i class="bi bi-chevron-left"></i>
                <span>Previous</span>
            </span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" class="es-page-btn" aria-label="Previous Page">
                <i class="bi bi-chevron-left"></i>
                <span>Previous</span>
            </a>
        @endif

        {{-- Page Numbers --}}
        @foreach ($paginator->getUrlRange(max(1, $paginator->currentPage() - 2), min($paginator->lastPage(), $paginator->currentPage() + 2)) as $page => $url)
            @if ($page == $paginator->currentPage())
                <span class="es-page-btn active" aria-current="page">
                    {{ $page }}
                </span>
            @else
                <a href="{{ $url }}" class="es-page-btn">
                    {{ $page }}
                </a>
            @endif
        @endforeach

        {{-- Next --}}
        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" class="es-page-btn" aria-label="Next Page">
                <span>Next</span>
                <i class="bi bi-chevron-right"></i>
            </a>
        @else
            <span class="es-page-btn disabled">
                <span>Next</span>
                <i class="bi bi-chevron-right"></i>
            </span>
        @endif

    </nav>
@endif


