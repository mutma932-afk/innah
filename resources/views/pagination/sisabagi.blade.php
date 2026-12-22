@if ($paginator->hasPages())
    <nav class="pagination-wrap" aria-label="Navigasi halaman">
        @if ($paginator->onFirstPage())
            <span class="page-link disabled">&laquo; Sebelumnya</span>
        @else
            <a class="page-link" href="{{ $paginator->previousPageUrl() }}" rel="prev">&laquo; Sebelumnya</a>
        @endif

        @foreach ($elements as $element)
            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span class="page-link active">{{ $page }}</span>
                    @else
                        <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        @if ($paginator->hasMorePages())
            <a class="page-link" href="{{ $paginator->nextPageUrl() }}" rel="next">Berikutnya &raquo;</a>
        @else
            <span class="page-link disabled">Berikutnya &raquo;</span>
        @endif
    </nav>
@endif
