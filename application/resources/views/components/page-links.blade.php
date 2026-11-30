@props(['pages', 'label', 'live' => false])

@if($pages->hasPages())
    <nav class="page-links" aria-label="{{ $label }}">
        @if($pages->previousPageUrl())
            @if($live)
                <button class="button ghost" type="button" wire:click="previousPage('{{ $pages->getPageName() }}')">Anterior</button>
            @else
                <a class="button ghost" href="{{ $pages->previousPageUrl() }}" rel="prev">Anterior</a>
            @endif
        @endif
        <span class="count">Página {{ $pages->currentPage() }} de {{ $pages->lastPage() }}</span>
        @if($pages->nextPageUrl())
            @if($live)
                <button class="button ghost" type="button" wire:click="nextPage('{{ $pages->getPageName() }}')">Siguiente</button>
            @else
                <a class="button ghost" href="{{ $pages->nextPageUrl() }}" rel="next">Siguiente</a>
            @endif
        @endif
    </nav>
@endif
