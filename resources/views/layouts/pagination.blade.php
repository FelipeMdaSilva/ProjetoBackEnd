@if ($paginator->hasPages())
    <nav class="pagination" aria-label="Paginação">
        @if (!$paginator->onFirstPage())
            <a class="button button-secondary" href="{{ $paginator->previousPageUrl() }}" rel="prev">← Anterior</a>
        @endif
        <span>Página {{ $paginator->currentPage() }} de {{ $paginator->lastPage() }}</span>
        @if ($paginator->hasMorePages())
            <a class="button button-secondary" href="{{ $paginator->nextPageUrl() }}" rel="next">Próxima →</a>
        @endif
    </nav>
@endif
