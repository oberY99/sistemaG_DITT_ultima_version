@php
    $livewire = $livewire ?? false;
@endphp

<div class="pagination-modern">
    {{-- Previous --}}
    @if ($paginator->onFirstPage())
        <span class="nav" aria-disabled="true">«</span>
    @else
        @if ($livewire)
            <a class="nav" wire:click.prevent="gotoPage({{ $paginator->currentPage() - 1 }})" href="#">«</a>
        @else
            <a class="nav" href="{{ $paginator->previousPageUrl() }}">«</a>
        @endif
    @endif

    {{-- Pages --}}
    @foreach ($paginator->getUrlRange(1, $paginator->lastPage()) as $page => $url)
        @if ($page == $paginator->currentPage())
            <span class="page is-active">{{ $page }}</span>
        @elseif ($page === 1 || $page === $paginator->lastPage() || abs($page - $paginator->currentPage()) <= 1)
            @if ($livewire)
                <a class="page" wire:click.prevent="gotoPage({{ $page }})" href="#">{{ $page }}</a>
            @else
                <a class="page" href="{{ $url }}">{{ $page }}</a>
            @endif
        @endif
    @endforeach

    {{-- Next --}}
    @if ($paginator->hasMorePages())
        @if ($livewire)
            <a class="nav" wire:click.prevent="gotoPage({{ $paginator->currentPage() + 1 }})" href="#">»</a>
        @else
            <a class="nav" href="{{ $paginator->nextPageUrl() }}">»</a>
        @endif
    @else
        <span class="nav" aria-disabled="true">»</span>
    @endif
</div>


