@if ($paginator->hasPages())
    <nav class="flex items-center justify-between gap-3 text-sm" aria-label="Pagination">
        @if ($paginator->onFirstPage())
            <span class="btn-ghost btn-sm opacity-50"><x-icon name="chevron-left" class="size-3.5" /> Previous</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" class="btn-ghost btn-sm" rel="prev"><x-icon name="chevron-left" class="size-3.5" /> Previous</a>
        @endif
        <span>Page {{ $paginator->currentPage() }} of {{ $paginator->lastPage() }}</span>
        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" class="btn-ghost btn-sm" rel="next">Next <x-icon name="chevron-right" class="size-3.5" /></a>
        @else
            <span class="btn-ghost btn-sm opacity-50">Next <x-icon name="chevron-right" class="size-3.5" /></span>
        @endif
    </nav>
@endif
