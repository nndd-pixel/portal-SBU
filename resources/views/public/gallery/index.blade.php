@php
    $hasActiveFilters = $q !== '' || $category !== 'Semua';

    $baseQuery = [];
    if ($q !== '') {
        $baseQuery['q'] = $q;
    }
    if ($sort !== 'terbaru') {
        $baseQuery['urut'] = $sort;
    }

    $resetUrl = route('gallery.index', $sort !== 'terbaru' ? ['urut' => $sort] : []);
@endphp

<x-layout
    title="Galeri Karya"
    description="Galeri karya Institut Seni dan Budaya Nusantara (INSBUD): lukisan, patung, fotografi, desain, seni pertunjukan, dan film karya mahasiswa serta dosen."
>
    <section class="border-b border-border bg-sand py-10 sm:py-12">
        <div class="mx-auto flex max-w-[1200px] flex-col gap-4 px-4 sm:px-6">
            <div>
                <h1 class="font-headline text-headline-lg-mobile sm:text-headline-lg text-ink">
                    Galeri Karya
                </h1>
                <span class="mt-3 block h-1 w-12 rounded-full bg-accent" aria-hidden="true"></span>
            </div>
            <p class="max-w-prose font-body text-body-md text-text text-pretty">
                Etalase kuratorial karya mahasiswa dan dosen Institut Seni dan Budaya Nusantara lintas medium, dari seni rupa murni hingga sinema.
            </p>
        </div>
    </section>

    <div
        x-data="galleryLightbox({{ Js::from($lightboxItems) }})"
        @keydown.escape.window="if (open) close()"
        @keydown.arrow-left.window="if (open) prev()"
        @keydown.arrow-right.window="if (open) next()"
    >
        <section class="bg-bg pb-6 pt-6 sm:pt-8">
            <div class="mx-auto flex max-w-[1200px] flex-col gap-5 px-4 sm:px-6">
                <form
                    method="GET"
                    action="{{ route('gallery.index') }}"
                    class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between"
                >
                    <input type="hidden" name="kategori" value="{{ $category }}" />

                    <div class="relative w-full sm:w-80">
                        <label for="gallery-search" class="sr-only">Cari judul karya atau nama seniman</label>
                        <input
                            id="gallery-search"
                            type="search"
                            name="q"
                            value="{{ $q }}"
                            placeholder="Cari judul karya atau seniman..."
                            enterkeyhint="search"
                            class="h-11 w-full rounded-sm border border-border bg-surface pl-10 pr-4 text-body-sm text-ink placeholder:text-text-muted focus:border-accent focus:outline-none focus:ring-1 focus:ring-accent"
                        />
                        <x-icon name="search" class="pointer-events-none absolute left-3 top-1/2 h-5 w-5 -translate-y-1/2 text-text-muted" />
                    </div>

                    <div class="flex items-center gap-3">
                        <label for="gallery-sort" class="font-label text-label-lg text-ink">Urutkan:</label>
                        <select
                            id="gallery-sort"
                            name="urut"
                            @change="$el.form.submit()"
                            class="h-11 min-w-0 rounded-sm border border-border bg-surface px-3 text-body-sm text-ink focus:border-accent focus:outline-none focus:ring-1 focus:ring-accent"
                        >
                            <option value="terbaru" @selected($sort === 'terbaru')>Terbaru (2026)</option>
                            <option value="terlama" @selected($sort === 'terlama')>Tahun Terlama</option>
                            <option value="judul" @selected($sort === 'judul')>Judul (A–Z)</option>
                        </select>
                    </div>
                </form>

                <div
                    class="scrollbar-none -mx-4 flex items-center gap-2.5 overflow-x-auto px-4 pb-1 sm:mx-0 sm:flex-wrap sm:overflow-visible sm:px-0 sm:pb-0"
                    role="group"
                    aria-label="Filter kategori karya"
                >
                    @foreach ($categories as $categoryOption)
                        @php
                            $isActive = $category === $categoryOption;
                            $chipQuery = $baseQuery;
                            if ($categoryOption !== 'Semua') {
                                $chipQuery['kategori'] = $categoryOption;
                            }
                        @endphp

                        <a
                            href="{{ route('gallery.index', $chipQuery) }}"
                            @if ($isActive) aria-current="page" @endif
                            class="inline-flex h-9 shrink-0 items-center rounded-full px-4 font-label text-label-sm transition-colors duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent focus-visible:ring-offset-2 focus-visible:ring-offset-bg {{ $isActive ? 'bg-ink text-on-ink' : 'border border-border bg-surface text-ink hover:bg-sand' }}"
                        >
                            {{ $categoryOption }}
                        </a>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="bg-bg pb-section-lg">
            <div class="mx-auto max-w-[1200px] px-4 sm:px-6">
                <div class="mb-6 flex flex-col items-start justify-between gap-2 sm:flex-row sm:items-center sm:gap-4">
                    <p class="font-body text-body-sm text-text-muted">
                        Menampilkan <span class="font-medium text-ink">{{ $total }}</span> karya
                        @if ($category !== 'Semua')
                            dalam kategori <span class="font-medium text-ink">{{ $category }}</span>
                        @endif
                        @if ($q !== '')
                            untuk pencarian <span class="font-medium text-ink">“{{ $q }}”</span>
                        @endif
                    </p>

                    @if ($hasActiveFilters)
                        <a
                            href="{{ $resetUrl }}"
                            class="inline-flex min-h-[44px] shrink-0 items-center gap-1.5 font-label text-label-sm text-accent transition-colors duration-200 hover:text-accent-700 focus-visible:rounded-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent focus-visible:ring-offset-2 focus-visible:ring-offset-bg"
                        >
                            <x-icon name="close" class="h-4 w-4" />
                            Atur ulang filter
                        </a>
                    @endif
                </div>

                @if ($artworks->isNotEmpty())
                    <div class="columns-2 gap-4 lg:columns-3">
                        @foreach ($artworks as $artwork)
                            <x-artwork-card :artwork="$artwork" variant="gallery" :index="$loop->index" />
                        @endforeach
                    </div>

                    <x-pagination :paginator="$artworks" />
                @else
                    <div class="flex flex-col items-center gap-3 py-16 text-center">
                        <x-icon name="photo" class="h-12 w-12 text-text-muted" />
                        <p class="font-headline text-headline-sm text-ink">Karya tidak ditemukan</p>
                        <p class="max-w-md font-body text-body-sm text-text-muted text-pretty">
                            Coba ubah kata kunci pencarian atau pilih kategori lain untuk menemukan karya yang Anda cari.
                        </p>
                        @if ($hasActiveFilters)
                            <a
                                href="{{ $resetUrl }}"
                                class="mt-2 inline-flex min-h-[44px] items-center justify-center rounded-card bg-ink px-5 py-2.5 font-label text-label-lg text-on-ink transition-colors duration-200 hover:bg-ink-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent focus-visible:ring-offset-2 focus-visible:ring-offset-bg"
                            >
                                Lihat Semua Karya
                            </a>
                        @endif
                    </div>
                @endif
            </div>
        </section>

        {{-- Lightbox Karya --}}
        <div
            x-show="open"
            x-cloak
            x-transition.opacity.duration.200ms
            role="dialog"
            aria-modal="true"
            aria-labelledby="lightbox-title"
            class="fixed inset-0 z-50 flex items-center justify-center bg-ink/95 p-4 pb-6 pt-16 sm:p-8"
            @click.self="close()"
        >
            <div
                x-ref="dialog"
                @keydown.tab="trapFocus($event)"
                class="flex max-h-full w-full max-w-5xl flex-col items-center gap-4 sm:gap-5"
            >
                <button
                    type="button"
                    x-ref="closeButton"
                    @click="close()"
                    aria-label="Tutup lightbox"
                    class="fixed right-4 top-4 flex h-11 w-11 items-center justify-center rounded-full bg-surface/10 text-on-ink transition-colors duration-200 hover:bg-surface/20 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-on-accent sm:right-6 sm:top-6"
                >
                    <x-icon name="close" class="h-6 w-6" />
                </button>

                <div class="flex w-full items-center justify-center gap-2 sm:gap-4">
                    <button
                        type="button"
                        @click="prev()"
                        aria-label="Karya sebelumnya"
                        class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-surface/10 text-on-ink transition-colors duration-200 hover:bg-surface/20 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-on-accent sm:h-11 sm:w-11"
                    >
                        <x-icon name="chevron-left" class="h-6 w-6" />
                    </button>

                    <img
                        :src="currentItem().image_url"
                        :alt="'Karya ' + (currentItem().title ?? '') + ' oleh ' + (currentItem().artist ?? '')"
                        class="min-w-0 max-h-[58vh] w-auto max-w-full rounded-sm object-contain sm:max-h-[68vh]"
                    />

                    <button
                        type="button"
                        @click="next()"
                        aria-label="Karya berikutnya"
                        class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-surface/10 text-on-ink transition-colors duration-200 hover:bg-surface/20 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-on-accent sm:h-11 sm:w-11"
                    >
                        <x-icon name="chevron-right" class="h-6 w-6" />
                    </button>
                </div>

                <div class="flex w-full flex-col gap-4 border-t border-on-ink/15 bg-ink pt-4 sm:flex-row sm:items-center sm:justify-between sm:gap-6">
                    <div class="min-w-0">
                        <h2
                            id="lightbox-title"
                            x-text="currentItem().title ?? ''"
                            class="font-headline text-2xl font-semibold text-on-ink sm:text-headline-md"
                        ></h2>
                        <p
                            x-text="`${currentItem().artist ?? ''} · ${currentItem().year ?? ''} · ${currentItem().medium ?? ''}`"
                            class="mt-1 font-body text-body-sm text-on-ink/75"
                        ></p>
                    </div>

                    <a
                        :href="currentItem().url ?? '#'"
                        class="inline-flex min-h-[44px] shrink-0 items-center justify-center self-start rounded-card bg-accent px-6 py-2.5 font-label text-label-lg text-on-accent transition-colors duration-200 hover:bg-accent-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-on-accent focus-visible:ring-offset-2 focus-visible:ring-offset-ink sm:self-auto"
                    >
                        Lihat Detail
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-layout>
