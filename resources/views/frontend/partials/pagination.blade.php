{{-- Theme-styled paginator: $paginator->links('frontend.partials.pagination') --}}
@if ($paginator->hasPages())
    <nav aria-label="Pagination">
        <ul class="pagination common-pagination">
            @if (! $paginator->onFirstPage())
                <li class="page-item">
                    <a class="page-link flx-align gap-2 flex-nowrap" href="{{ $paginator->previousPageUrl() }}" rel="prev">
                        <span class="icon line-height-1 font-20"><i class="las la-arrow-left"></i></span> Prev
                    </a>
                </li>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <li class="page-item disabled"><span class="page-link">{{ $element }}</span></li>
                @endif
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        <li class="page-item {{ $page == $paginator->currentPage() ? 'active' : '' }}">
                            <a class="page-link" href="{{ $url }}" @if ($page == $paginator->currentPage()) aria-current="page" @endif>{{ $page }}</a>
                        </li>
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <li class="page-item">
                    <a class="page-link flx-align gap-2 flex-nowrap" href="{{ $paginator->nextPageUrl() }}" rel="next">
                        Next <span class="icon line-height-1 font-20"><i class="las la-arrow-right"></i></span>
                    </a>
                </li>
            @endif
        </ul>
    </nav>
@endif
