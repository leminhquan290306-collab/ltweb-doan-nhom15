
@if ($paginator->hasPages())
    <nav class="phan-trang-admin" aria-label="Phân trang">
        {{-- Trang trước --}}
        @if ($paginator->onFirstPage())
            <span class="phan-trang-admin__nut disabled">‹</span>
        @else
            <a class="phan-trang-admin__nut"
               href="{{ $paginator->previousPageUrl() }}">‹</a>
        @endif

        {{-- Các số trang --}}
        @foreach ($elements as $element)
            @if (is_string($element))
                <span class="phan-trang-admin__nut disabled">{{ $element }}</span>
            @endif

            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span class="phan-trang-admin__nut active">{{ $page }}</span>
                    @else
                        <a class="phan-trang-admin__nut"
                           href="{{ $url }}">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        {{-- Trang tiếp --}}
        @if ($paginator->hasMorePages())
            <a class="phan-trang-admin__nut"
               href="{{ $paginator->nextPageUrl() }}">›</a>
        @else
            <span class="phan-trang-admin__nut disabled">›</span>
        @endif
    </nav>
@endif
