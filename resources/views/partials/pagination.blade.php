@if ($paginator->total() > 0)
    @php
        $currentPage = $paginator->currentPage();
        $lastPage = max($paginator->lastPage(), 1);
        $startPage = max(1, $currentPage - 2);
        $endPage = min($lastPage, $currentPage + 2);
        $buttonBase = 'inline-flex h-9 min-w-9 items-center justify-center rounded-[8px] px-3.5 font-label text-label-md transition-colors duration-150 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary';
    @endphp

    <div @class([
        'flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between',
        'border-t border-outline-variant pt-4' => ! ($flush ?? false),
    ])>
        <p class="font-body text-body-md text-on-surface-variant tabular-nums">
            <span class="sm:hidden">Hal. {{ $currentPage }} dari {{ $lastPage }}</span>
            <span class="hidden sm:inline">
                Menampilkan
                <span class="font-label text-on-surface">{{ $paginator->firstItem() }}–{{ $paginator->lastItem() }}</span>
                dari
                <span class="font-label text-on-surface">{{ $paginator->total() }}</span>
                {{ $noun ?? 'kegiatan' }}
            </span>
        </p>

        <nav aria-label="Paginasi daftar" class="flex items-center gap-2">
            @if ($paginator->onFirstPage())
                <span aria-disabled="true" class="{{ $buttonBase }} cursor-not-allowed border border-outline-variant bg-surface-container-low text-on-surface-variant opacity-60">
                    Sebelumnya
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="{{ $buttonBase }} border border-outline-variant bg-surface-container-lowest text-primary hover:bg-primary-container">
                    Sebelumnya
                </a>
            @endif

            <div class="hidden items-center gap-1.5 sm:flex">
                @if ($startPage > 1)
                    <a href="{{ $paginator->url(1) }}" class="{{ $buttonBase }} w-9 border border-outline-variant bg-surface-container-lowest px-0 text-on-surface hover:bg-primary-container" aria-label="Halaman 1">1</a>
                    @if ($startPage > 2)
                        <span class="px-1 font-label text-label-md text-on-surface-variant">…</span>
                    @endif
                @endif

                @for ($page = $startPage; $page <= $endPage; $page++)
                    @if ($page === $currentPage)
                        <span aria-current="page" class="{{ $buttonBase }} w-9 bg-primary px-0 text-on-primary tabular-nums">{{ $page }}</span>
                    @else
                        <a href="{{ $paginator->url($page) }}" class="{{ $buttonBase }} w-9 border border-outline-variant bg-surface-container-lowest px-0 text-on-surface tabular-nums hover:bg-primary-container" aria-label="Halaman {{ $page }}">{{ $page }}</a>
                    @endif
                @endfor

                @if ($endPage < $lastPage)
                    @if ($endPage < $lastPage - 1)
                        <span class="px-1 font-label text-label-md text-on-surface-variant">…</span>
                    @endif
                    <a href="{{ $paginator->url($lastPage) }}" class="{{ $buttonBase }} w-9 border border-outline-variant bg-surface-container-lowest px-0 text-on-surface hover:bg-primary-container" aria-label="Halaman {{ $lastPage }}">{{ $lastPage }}</a>
                @endif
            </div>

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="{{ $buttonBase }} border border-outline-variant bg-surface-container-lowest text-primary hover:bg-primary-container">
                    Berikutnya
                </a>
            @else
                <span aria-disabled="true" class="{{ $buttonBase }} cursor-not-allowed border border-outline-variant bg-surface-container-low text-on-surface-variant opacity-60">
                    Berikutnya
                </span>
            @endif
        </nav>
    </div>
@endif
