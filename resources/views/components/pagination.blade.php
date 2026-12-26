@props(['paginator'])

@php
    $currentPage = $paginator->currentPage();
    $lastPage = $paginator->lastPage();

    if ($lastPage <= 7) {
        $startPage = 1;
        $endPage = $lastPage;
    } else {
        $startPage = max(1, min($currentPage - 2, $lastPage - 4));
        $endPage = min($lastPage, $startPage + 4);
    }

    $linkBase = 'inline-flex h-10 items-center justify-center rounded-card border px-4 font-label text-label-sm transition-colors duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent focus-visible:ring-offset-2';
@endphp

@if ($paginator->hasPages())
    <nav aria-label="Paginasi" class="mt-12 flex items-center justify-center gap-2">
        @if ($paginator->onFirstPage())
            <span aria-disabled="true" class="{{ $linkBase }} cursor-not-allowed border-border bg-surface text-text-muted opacity-50">
                Sebelumnya
            </span>
        @else
            <a
                href="{{ $paginator->previousPageUrl() }}"
                rel="prev"
                class="{{ $linkBase }} border-border bg-surface text-ink hover:bg-sand"
            >
                Sebelumnya
            </a>
        @endif

        <span class="px-2 font-body text-body-sm text-text-muted sm:hidden">
            Halaman {{ $currentPage }} dari {{ $lastPage }}
        </span>

        <div class="hidden items-center gap-2 sm:flex">
            @if ($startPage > 1)
                <a
                    href="{{ $paginator->url(1) }}"
                    aria-label="Halaman 1"
                    class="inline-flex h-10 w-10 items-center justify-center rounded-card border border-border bg-surface font-label text-label-lg text-ink transition-colors duration-200 hover:bg-sand focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent focus-visible:ring-offset-2"
                >
                    1
                </a>

                @if ($startPage > 2)
                    <span class="px-1 font-body text-body-sm text-text-muted" aria-hidden="true">…</span>
                @endif
            @endif

            @foreach ($paginator->getUrlRange($startPage, $endPage) as $page => $url)
                @if ($page === $currentPage)
                    <span
                        aria-current="page"
                        class="inline-flex h-10 w-10 items-center justify-center rounded-card bg-ink font-label text-label-lg text-on-ink"
                    >
                        {{ $page }}
                    </span>
                @else
                    <a
                        href="{{ $url }}"
                        aria-label="Halaman {{ $page }}"
                        class="inline-flex h-10 w-10 items-center justify-center rounded-card border border-border bg-surface font-label text-label-lg text-ink transition-colors duration-200 hover:bg-sand focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent focus-visible:ring-offset-2"
                    >
                        {{ $page }}
                    </a>
                @endif
            @endforeach

            @if ($endPage < $lastPage)
                @if ($endPage < $lastPage - 1)
                    <span class="px-1 font-body text-body-sm text-text-muted" aria-hidden="true">…</span>
                @endif

                <a
                    href="{{ $paginator->url($lastPage) }}"
                    aria-label="Halaman {{ $lastPage }}"
                    class="inline-flex h-10 w-10 items-center justify-center rounded-card border border-border bg-surface font-label text-label-lg text-ink transition-colors duration-200 hover:bg-sand focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent focus-visible:ring-offset-2"
                >
                    {{ $lastPage }}
                </a>
            @endif
        </div>

        @if ($paginator->hasMorePages())
            <a
                href="{{ $paginator->nextPageUrl() }}"
                rel="next"
                class="{{ $linkBase }} border-border bg-surface text-ink hover:bg-sand"
            >
                Berikutnya
            </a>
        @else
            <span aria-disabled="true" class="{{ $linkBase }} cursor-not-allowed border-border bg-surface text-text-muted opacity-50">
                Berikutnya
            </span>
        @endif
    </nav>
@endif
