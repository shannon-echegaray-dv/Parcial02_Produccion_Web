@if ($paginator->hasPages())
    <nav class="list-pagination" aria-label="Paginación">
        @if ($paginator->firstItem() !== null)
            <p>Mostrando {{ $paginator->firstItem() }}@if ($paginator->count() > 1)–{{ $paginator->lastItem() }}@endif de {{ $paginator->total() }}</p>
        @endif
        <ul>
            <li>
                @if ($paginator->onFirstPage())
                    <span aria-disabled="true">Anterior</span>
                @else
                    <a href="{{ $paginator->url(min($paginator->currentPage() - 1, $paginator->lastPage())) }}" data-pagination-link>Anterior</a>
                @endif
            </li>
            @foreach ($elements as $element)
                @if (is_string($element))
                    <li><span aria-hidden="true">…</span></li>
                @else
                    @foreach ($element as $page => $url)
                        <li>
                            @if ($page === $paginator->currentPage())
                                <span aria-current="page" aria-label="Página {{ $page }}">{{ $page }}</span>
                            @else
                                <a href="{{ $url }}" aria-label="Página {{ $page }}" data-pagination-link>{{ $page }}</a>
                            @endif
                        </li>
                    @endforeach
                @endif
            @endforeach
            <li>
                @if ($paginator->hasMorePages())
                    <a href="{{ $paginator->nextPageUrl() }}" data-pagination-link>Siguiente</a>
                @else
                    <span aria-disabled="true">Siguiente</span>
                @endif
            </li>
        </ul>
    </nav>
@endif
