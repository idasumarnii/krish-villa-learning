@if ($paginator->hasPages())

    <nav class="krish-pagination"
         aria-label="Pagination Navigation">

        {{-- Results Information --}}

        <div class="krish-pagination-info">

            Showing
            <strong>{{ $paginator->firstItem() }}</strong>
            to
            <strong>{{ $paginator->lastItem() }}</strong>
            of
            <strong>{{ $paginator->total() }}</strong>
            results

        </div>


        {{-- Pagination Controls --}}

        <div class="krish-pagination-controls">

            {{-- Previous Page --}}

            @if ($paginator->onFirstPage())

                <span class="krish-page-btn is-disabled"
                      aria-disabled="true"
                      aria-label="Previous page">

                    <i data-lucide="chevron-left"></i>

                </span>

            @else

                <a href="{{ $paginator->previousPageUrl() }}"
                   class="krish-page-btn"
                   rel="prev"
                   aria-label="Previous page">

                    <i data-lucide="chevron-left"></i>

                </a>

            @endif


            {{-- Page Numbers --}}

            @foreach ($elements as $element)

                @if (is_string($element))

                    <span class="krish-page-ellipsis">
                        {{ $element }}
                    </span>

                @endif

                @if (is_array($element))

                    @foreach ($element as $page => $url)

                        @if ($page == $paginator->currentPage())

                            <span class="krish-page-btn is-active"
                                  aria-current="page">

                                {{ $page }}

                            </span>

                        @else

                            <a href="{{ $url }}"
                               class="krish-page-btn"
                               aria-label="Go to page {{ $page }}">

                                {{ $page }}

                            </a>

                        @endif

                    @endforeach

                @endif

            @endforeach


            {{-- Next Page --}}

            @if ($paginator->hasMorePages())

                <a href="{{ $paginator->nextPageUrl() }}"
                   class="krish-page-btn"
                   rel="next"
                   aria-label="Next page">

                    <i data-lucide="chevron-right"></i>

                </a>

            @else

                <span class="krish-page-btn is-disabled"
                      aria-disabled="true"
                      aria-label="Next page">

                    <i data-lucide="chevron-right"></i>

                </span>

            @endif

        </div>

    </nav>

@endif
