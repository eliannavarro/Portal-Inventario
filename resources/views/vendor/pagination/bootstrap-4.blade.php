
@if ($paginator->hasPages())
    <nav>
        <ul class="pagination">
            {{-- Botón "Anterior" --}}
            @if ($paginator->onFirstPage())
                <li class="page-item disabled" aria-disabled="true" aria-label="@lang('pagination.previous')">
                    <span class="page-link" aria-hidden="true">&lsaquo;</span>
                </li>
            @else
                <li class="page-item">
                    <a class="page-link" href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="@lang('pagination.previous')">&lsaquo;</a>
                </li>
            @endif

            {{-- Números de página --}}
            @php
                // Configuración del límite de botones visibles
                $maxVisiblePages = 7; // Máximo de botones visibles
                $currentPage = $paginator->currentPage();
                $lastPage = $paginator->lastPage();

                // Calcular el rango de páginas visibles
                $start = max(1, $currentPage - floor($maxVisiblePages / 2));
                $end = min($lastPage, $start + $maxVisiblePages - 1);

                // Ajustar el inicio si el final excede el número total de páginas
                if ($end - $start < $maxVisiblePages - 1) {
                    $start = max(1, $end - $maxVisiblePages + 1);
                }
            @endphp

            {{-- Botón "Primera página" si no estamos cerca del inicio --}}
            @if ($start > 1)
                <li class="page-item">
                    <a class="page-link" href="{{ $paginator->url(1) }}">1</a>
                </li>
                @if ($start > 2)
                    <li class="page-item disabled">
                        <span class="page-link"><<<</span>
                    </li>
                @endif
            @endif

            {{-- Botones de página visibles --}}
            @for ($page = $start; $page <= $end; $page++)
                @if ($page == $currentPage)
                    <li class="page-item active" aria-current="page">
                        <span class="page-link">{{ $page }}</span>
                    </li>
                @else
                    <li class="page-item">
                        <a class="page-link" href="{{ $paginator->url($page) }}">{{ $page }}</a>
                    </li>
                @endif
            @endfor

            {{-- Botón "Última página" si no estamos cerca del final --}}
            @if ($end < $lastPage)
                @if ($end < $lastPage - 1)
                    <li class="page-item disabled">
                        <span class="page-link">>>></span>
                    </li>
                @endif
                <li class="page-item">
                    <a class="page-link" href="{{ $paginator->url($lastPage) }}">{{ $lastPage }}</a>
                </li>
            @endif

            {{-- Botón "Siguiente" --}}
            @if ($paginator->hasMorePages())
                <li class="page-item">
                    <a class="page-link" href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="@lang('pagination.next')">&rsaquo;</a>
                </li>
            @else
                <li class="page-item disabled" aria-disabled="true" aria-label="@lang('pagination.next')">
                    <span class="page-link" aria-hidden="true">&rsaquo;</span>
                </li>
            @endif
        </ul>
    </nav>
@endif