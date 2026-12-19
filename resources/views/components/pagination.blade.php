@props(['paginator'])

@if ($paginator->hasPages())
    <nav class="flex flex-wrap items-center justify-between gap-3 pt-4" aria-label="Navigasi halaman">
        <p class="text-xs sa-tabular" style="color: var(--sa-text-muted);">
            Menampilkan {{ $paginator->firstItem() ?? 0 }} sampai {{ $paginator->lastItem() ?? 0 }} dari {{ $paginator->total() }} data
        </p>

        <div class="flex items-center gap-1.5">
            @if ($paginator->onFirstPage())
                <span class="sa-btn-sand opacity-45 cursor-not-allowed text-xs px-3 py-1.5" aria-disabled="true">
                    <x-icon name="chevron-left" class="w-3.5 h-3.5" />
                    Sebelumnya
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" class="sa-btn-sand text-xs px-3 py-1.5">
                    <x-icon name="chevron-left" class="w-3.5 h-3.5" />
                    Sebelumnya
                </a>
            @endif

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" class="sa-btn-sand text-xs px-3 py-1.5">
                    Berikutnya
                    <x-icon name="chevron-right" class="w-3.5 h-3.5" />
                </a>
            @else
                <span class="sa-btn-sand opacity-45 cursor-not-allowed text-xs px-3 py-1.5" aria-disabled="true">
                    Berikutnya
                    <x-icon name="chevron-right" class="w-3.5 h-3.5" />
                </span>
            @endif
        </div>
    </nav>
@endif
