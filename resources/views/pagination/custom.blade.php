@if ($paginator->hasPages())
    <nav class="pagination" aria-label="Постраничная навигация">
        {{-- Кнопка «Назад» --}}
        @if ($paginator->onFirstPage())
            <span class="page disabled">« Назад</span>
        @else
            <a class="page" href="{{ $paginator->previousPageUrl() }}">« Назад</a>
        @endif

        {{-- Номера страниц --}}
        @foreach ($elements as $element)
            @if (is_string($element))
                <span class="page disabled">{{ $element }}</span>
            @endif

            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span class="page active">{{ $page }}</span>
                    @else
                        <a class="page" href="{{ $url }}">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        {{-- Кнопка «Вперёд» --}}
        @if ($paginator->hasMorePages())
            <a class="page" href="{{ $paginator->nextPageUrl() }}">Вперёд »</a>
        @else
            <span class="page disabled">Вперёд »</span>
        @endif
    </nav>
@endif
