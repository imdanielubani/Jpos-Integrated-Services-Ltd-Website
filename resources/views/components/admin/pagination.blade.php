@props(['paginator'])

@if ($paginator->hasPages())
    <nav class="mt-5 flex flex-wrap items-center justify-between gap-3 text-sm" aria-label="Pages">
        <p class="text-ink/65">Showing {{ $paginator->firstItem() }} to {{ $paginator->lastItem() }} of {{ $paginator->total() }}</p>
        <div class="flex gap-2">
            @if ($paginator->onFirstPage())
                <span class="btn-light opacity-50" aria-disabled="true"><x-ui.icon name="chevron-left" :size="16" /> Previous</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="btn-light"><x-ui.icon name="chevron-left" :size="16" /> Previous</a>
            @endif
            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="btn-light">Next <x-ui.icon name="chevron-right" :size="16" /></a>
            @else
                <span class="btn-light opacity-50" aria-disabled="true">Next <x-ui.icon name="chevron-right" :size="16" /></span>
            @endif
        </div>
    </nav>
@endif
