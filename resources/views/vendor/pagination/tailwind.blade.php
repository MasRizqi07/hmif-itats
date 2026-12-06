@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Navigasi halaman" class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div class="flex gap-2 items-center justify-between sm:hidden">
            @if ($paginator->onFirstPage())
                <span class="min-h-11 inline-flex items-center px-4 py-2 text-sm font-medium text-text-muted bg-bg-soft border border-border rounded-full cursor-not-allowed">
                    Sebelumnya
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="min-h-11 inline-flex items-center px-4 py-2 text-sm font-semibold text-text bg-surface border border-border-input rounded-full hover:bg-bg-soft transition-colors">
                    Sebelumnya
                </a>
            @endif

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="min-h-11 inline-flex items-center px-4 py-2 text-sm font-semibold text-text bg-surface border border-border-input rounded-full hover:bg-bg-soft transition-colors">
                    Berikutnya
                </a>
            @else
                <span class="min-h-11 inline-flex items-center px-4 py-2 text-sm font-medium text-text-muted bg-bg-soft border border-border rounded-full cursor-not-allowed">
                    Berikutnya
                </span>
            @endif
        </div>

        <div class="hidden sm:flex sm:flex-1 sm:items-center sm:justify-between gap-4">
            <p class="text-sm text-text-muted leading-5">
                Menampilkan
                @if ($paginator->firstItem())
                    <span class="font-semibold text-text">{{ $paginator->firstItem() }}</span>
                    sampai
                    <span class="font-semibold text-text">{{ $paginator->lastItem() }}</span>
                @else
                    <span class="font-semibold text-text">{{ $paginator->count() }}</span>
                @endif
                dari
                <span class="font-semibold text-text">{{ $paginator->total() }}</span>
                hasil
            </p>

            <div class="inline-flex items-center gap-1.5" aria-label="Halaman">
                @if ($paginator->onFirstPage())
                    <span aria-disabled="true" aria-label="Halaman sebelumnya" class="min-h-11 min-w-11 inline-flex items-center justify-center rounded-full border border-border bg-bg-soft text-text-muted cursor-not-allowed">
                        <x-icon name="chevron-left" size="18" />
                    </span>
                @else
                    <a href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Halaman sebelumnya" class="min-h-11 min-w-11 inline-flex items-center justify-center rounded-full border border-border-input bg-surface text-text hover:bg-bg-soft transition-colors">
                        <x-icon name="chevron-left" size="18" />
                    </a>
                @endif

                @foreach ($elements as $element)
                    @if (is_string($element))
                        <span aria-disabled="true" class="min-h-11 min-w-11 inline-flex items-center justify-center px-3 text-sm font-medium text-text-muted">
                            {{ $element }}
                        </span>
                    @endif

                    @if (is_array($element))
                        @foreach ($element as $page => $url)
                            @if ($page == $paginator->currentPage())
                                <span aria-current="page" class="min-h-11 min-w-11 inline-flex items-center justify-center rounded-full bg-primary text-on-primary px-3.5 text-sm font-semibold border border-primary">
                                    {{ $page }}
                                </span>
                            @else
                                <a href="{{ $url }}" aria-label="Ke halaman {{ $page }}" class="min-h-11 min-w-11 inline-flex items-center justify-center rounded-full border border-border-input bg-surface text-text px-3.5 text-sm font-medium hover:bg-bg-soft transition-colors">
                                    {{ $page }}
                                </a>
                            @endif
                        @endforeach
                    @endif
                @endforeach

                @if ($paginator->hasMorePages())
                    <a href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Halaman berikutnya" class="min-h-11 min-w-11 inline-flex items-center justify-center rounded-full border border-border-input bg-surface text-text hover:bg-bg-soft transition-colors">
                        <x-icon name="chevron-right" size="18" />
                    </a>
                @else
                    <span aria-disabled="true" aria-label="Halaman berikutnya" class="min-h-11 min-w-11 inline-flex items-center justify-center rounded-full border border-border bg-bg-soft text-text-muted cursor-not-allowed">
                        <x-icon name="chevron-right" size="18" />
                    </span>
                @endif
            </div>
        </div>
    </nav>
@endif
