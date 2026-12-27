@php
    $statusLabels = [
        \App\Models\Artwork::STATUS_DRAFT => 'Draf',
        \App\Models\Artwork::STATUS_PUBLISHED => 'Terbit',
    ];
@endphp

<x-admin-layout title="Galeri Karya">
    <div class="flex flex-col gap-6">
        <header class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div class="flex flex-col gap-2">
                <p class="font-label text-label-sm uppercase tracking-wider text-accent">Konten Portal</p>
                <h1 class="font-headline text-headline-md-mobile text-ink sm:text-headline-md">Galeri Karya</h1>
                <p class="max-w-2xl font-body text-body-md text-text-muted">
                    Kelola karya seni yang ditampilkan di galeri publik.
                </p>
            </div>

            <a
                href="{{ route('admin.artworks.create') }}"
                class="inline-flex min-h-[44px] shrink-0 items-center justify-center rounded-card bg-accent px-5 py-2.5 font-label text-label-lg text-on-accent transition-colors duration-200 hover:bg-accent-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent focus-visible:ring-offset-2 focus-visible:ring-offset-bg"
            >
                Tambah Karya
            </a>
        </header>

        <form method="GET" action="{{ route('admin.artworks.index') }}" class="flex w-full max-w-xl flex-col gap-3 sm:flex-row sm:items-center">
            <div class="relative w-full">
                <label for="artwork-search" class="sr-only">Cari karya berdasarkan judul</label>
                <input
                    id="artwork-search"
                    type="search"
                    name="q"
                    value="{{ $search }}"
                    placeholder="Cari judul karya..."
                    class="h-11 w-full rounded-sm border border-border bg-surface pl-10 pr-4 text-body-sm text-ink placeholder:text-text-muted focus:border-accent focus:outline-none focus:ring-1 focus:ring-accent"
                />
                <x-icon name="search" class="pointer-events-none absolute left-3 top-1/2 h-5 w-5 -translate-y-1/2 text-text-muted" />
            </div>

            <label for="artwork-category" class="sr-only">Filter kategori</label>
            <select
                id="artwork-category"
                name="kategori"
                class="h-11 w-full rounded-sm border border-border bg-surface px-3 text-body-sm text-ink focus:border-accent focus:outline-none focus:ring-1 focus:ring-accent sm:w-48"
            >
                <option value="">Semua Kategori</option>
                @foreach (\App\Models\Artwork::CATEGORIES as $categoryOption)
                    <option value="{{ $categoryOption }}" @selected($category === $categoryOption)>{{ $categoryOption }}</option>
                @endforeach
            </select>

            <button
                type="submit"
                class="inline-flex min-h-[44px] shrink-0 items-center justify-center rounded-card border border-border bg-surface px-4 py-2 font-label text-label-sm text-ink transition-colors duration-200 hover:bg-sand focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent focus-visible:ring-offset-2"
            >
                Terapkan
            </button>
        </form>

        @if ($artworks->isNotEmpty())
            <div class="flex flex-col divide-y divide-border rounded-card border border-border bg-surface shadow-card">
                @foreach ($artworks as $artwork)
                    <article class="flex flex-col gap-3 p-4 sm:flex-row sm:items-start sm:justify-between sm:gap-4 sm:p-5">
                        <div class="flex min-w-0 flex-col gap-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="inline-flex items-center rounded-full bg-sand px-2.5 py-0.5 font-label text-label-sm text-text">
                                    {{ $artwork->category }}
                                </span>
                                <span class="inline-flex items-center rounded-full px-2.5 py-0.5 font-label text-label-sm {{ $artwork->status === \App\Models\Artwork::STATUS_PUBLISHED ? 'bg-status-ongoing-bg text-status-ongoing-text' : 'bg-status-ended-bg text-status-ended-text' }}">
                                    {{ $statusLabels[$artwork->status] ?? $artwork->status }}
                                </span>
                                @if ($artwork->is_featured)
                                    <span class="inline-flex items-center rounded-full bg-status-upcoming-bg px-2.5 py-0.5 font-label text-label-sm text-status-upcoming-text">
                                        Pilihan
                                    </span>
                                @endif
                            </div>

                            <h2 class="break-words font-headline text-headline-sm text-ink">{{ $artwork->title }}</h2>
                            <p class="break-words font-body text-body-sm text-text-muted">
                                {{ $artwork->artist }} · {{ $artwork->year }} · {{ $artwork->medium }}
                            </p>
                        </div>

                        <div class="flex flex-wrap items-center gap-2">
                            <a
                                href="{{ route('admin.artworks.show', $artwork) }}"
                                class="inline-flex min-h-[40px] items-center rounded-card border border-border bg-surface px-4 py-1.5 font-label text-label-sm text-ink transition-colors duration-200 hover:bg-sand focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent focus-visible:ring-offset-2"
                            >
                                Detail
                            </a>
                            <a
                                href="{{ route('admin.artworks.edit', $artwork) }}"
                                class="inline-flex min-h-[40px] items-center rounded-card border border-border bg-surface px-4 py-1.5 font-label text-label-sm text-ink transition-colors duration-200 hover:bg-sand focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent focus-visible:ring-offset-2"
                            >
                                Sunting
                            </a>

                            <form
                                method="POST"
                                action="{{ route('admin.artworks.destroy', $artwork) }}"
                                onsubmit="return confirm('Hapus karya ini? Tindakan ini tidak dapat dibatalkan.');"
                            >
                                @csrf
                                @method('DELETE')
                                <button
                                    type="submit"
                                    class="inline-flex min-h-[40px] items-center rounded-card border border-danger/30 bg-surface px-4 py-1.5 font-label text-label-sm text-danger transition-colors duration-200 hover:bg-red-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-danger focus-visible:ring-offset-2"
                                >
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </article>
                @endforeach
            </div>

            <x-pagination :paginator="$artworks" />
        @else
            <div class="rounded-card border border-dashed border-border bg-surface px-4 py-10 text-center">
                <p class="font-body text-body-md text-text-muted">Karya tidak ditemukan.</p>
            </div>
        @endif
    </div>
</x-admin-layout>
