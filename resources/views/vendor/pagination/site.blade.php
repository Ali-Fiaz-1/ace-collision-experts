@if ($paginator->hasPages())
    <nav class="pgn" role="navigation" aria-label="{{ __('Pagination Navigation') }}">
        <p class="pgn__info">
            Showing
            @if ($paginator->firstItem())
                <b>{{ $paginator->firstItem() }}</b> to <b>{{ $paginator->lastItem() }}</b>
            @else
                {{ $paginator->count() }}
            @endif
            of <b>{{ $paginator->total() }}</b> results
        </p>

        <div class="pgn__nav">
            @if ($paginator->onFirstPage())
                <span class="pgn__btn pgn__btn--disabled" aria-disabled="true">&lsaquo; Previous</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="pgn__btn">&lsaquo; Previous</a>
            @endif

            <div class="pgn__pages">
                @foreach ($elements as $element)
                    @if (is_string($element))
                        <span class="pgn__dots" aria-disabled="true">{{ $element }}</span>
                    @endif

                    @if (is_array($element))
                        @foreach ($element as $page => $url)
                            @if ($page == $paginator->currentPage())
                                <span class="pgn__page is-active" aria-current="page">{{ $page }}</span>
                            @else
                                <a href="{{ $url }}" class="pgn__page" aria-label="{{ __('Go to page :page', ['page' => $page]) }}">{{ $page }}</a>
                            @endif
                        @endforeach
                    @endif
                @endforeach
            </div>

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="pgn__btn">Next &rsaquo;</a>
            @else
                <span class="pgn__btn pgn__btn--disabled" aria-disabled="true">Next &rsaquo;</span>
            @endif
        </div>
    </nav>
@endif
