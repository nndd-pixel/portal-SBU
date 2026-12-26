@php
    $typeLabels = [
        '' => 'Semua',
        'berita' => 'Berita',
        'pengumuman' => 'Pengumuman',
    ];

    $typeOptions = [
        ['value' => '', 'label' => 'Semua', 'count' => $typeCounts['semua']],
        ['value' => 'berita', 'label' => 'Berita', 'count' => $typeCounts['berita']],
        ['value' => 'pengumuman', 'label' => 'Pengumuman', 'count' => $typeCounts['pengumuman']],
    ];

    $queryBase = $q !== '' ? ['q' => $q] : [];
    $hasActiveFilters = $q !== '' || $type !== '';
    $resetUrl = route('posts.index');
@endphp

<x-layout
    title="Berita & Pengumuman"
    description="Berita dan pengumuman resmi Institut Seni dan Budaya Nusantara (INSBUD): liputan akademik, prestasi mahasiswa, kerja sama, pameran, dan informasi kampus terbaru."
>
    <section class="border-b border-border bg-sand py-10 sm:py-12">
        <div class="mx-auto flex max-w-[1200px] flex-col gap-6 px-4 sm:px-6 lg:flex-row lg:items-end lg:justify-between lg:gap-10">
            <div class="flex max-w-2xl flex-col gap-4">
                <div>
                    <h1 class="font-headline text-headline-lg-mobile sm:text-headline-lg text-ink">
                        Berita &amp; Pengumuman
                    </h1>
                    <span class="mt-3 block h-1 w-12 rounded-full bg-accent" aria-hidden="true"></span>
                </div>
                <p class="max-w-prose font-body text-body-md text-text text-pretty">
                    Kabar terbaru kegiatan akademik, prestasi mahasiswa, simposium budaya, kerja sama seni, serta pengumuman resmi di lingkungan INSBUD.
                </p>
            </div>

            <form
                method="GET"
                action="{{ route('posts.index') }}"
                role="search"
                class="w-full lg:w-80 lg:shrink-0"
            >
                @if ($type !== '')
                    <input type="hidden" name="type" value="{{ $type }}" />
                @endif

                <label for="news-search" class="sr-only">Cari berita atau pengumuman</label>
                <div class="relative">
                    <input
                        id="news-search"
                        type="search"
                        name="q"
                        value="{{ $q }}"
                        placeholder="Cari judul atau topik berita..."
                        enterkeyhint="search"
                        class="h-11 w-full rounded-sm border border-border bg-surface pl-10 pr-4 text-body-sm text-ink placeholder:text-text-muted focus:border-accent focus:outline-none focus:ring-1 focus:ring-accent"
                    />
                    <x-icon name="search" class="pointer-events-none absolute left-3 top-1/2 h-5 w-5 -translate-y-1/2 text-text-muted" />
                </div>
            </form>
        </div>
    </section>

    <section class="bg-bg py-section-md lg:py-section-lg">
        <div class="mx-auto max-w-[1200px] px-4 sm:px-6">
            <div
                class="mb-8 flex flex-col gap-4 border-b border-border pb-4 sm:flex-row sm:items-center sm:justify-between"
            >
                <div
                    class="scrollbar-none -mx-4 flex items-center gap-2 overflow-x-auto px-4 sm:mx-0 sm:flex-wrap sm:overflow-visible sm:px-0"
                    role="group"
                    aria-label="Filter jenis konten"
                >
                    @foreach ($typeOptions as $option)
                        @php
                            $isActive = $type === $option['value'];
                            $chipQuery = $queryBase;
                            if ($option['value'] !== '') {
                                $chipQuery['type'] = $option['value'];
                            }
                        @endphp

                        <a
                            href="{{ route('posts.index', $chipQuery) }}"
                            @if ($isActive) aria-current="page" @endif
                            class="inline-flex h-10 shrink-0 items-center gap-2 rounded-full px-4 font-label text-label-lg transition-colors duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent focus-visible:ring-offset-2 focus-visible:ring-offset-bg {{ $isActive ? 'bg-ink text-on-ink' : 'border border-border bg-surface text-ink hover:bg-sand' }}"
                        >
                            {{ $option['label'] }}
                            <span class="font-label text-label-sm {{ $isActive ? 'text-on-ink/70' : 'text-text-muted' }}">
                                {{ $option['count'] }}
                            </span>
                        </a>
                    @endforeach
                </div>

                @if ($hasActiveFilters)
                    <a
                        href="{{ $resetUrl }}"
                        class="inline-flex min-h-[44px] shrink-0 items-center gap-1.5 self-start font-label text-label-sm text-accent transition-colors duration-200 hover:text-accent-700 focus-visible:rounded-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent focus-visible:ring-offset-2 focus-visible:ring-offset-bg sm:self-auto"
                    >
                        <x-icon name="close" class="h-4 w-4" />
                        Atur ulang filter
                    </a>
                @endif
            </div>

            <p class="mb-6 font-body text-body-sm text-text-muted">
                Menampilkan <span class="font-medium text-ink">{{ $total }}</span>
                {{ $type !== '' ? strtolower($typeLabels[$type]) : 'berita dan pengumuman' }}
                @if ($q !== '')
                    untuk pencarian <span class="font-medium text-ink">“{{ $q }}”</span>
                @endif
            </p>

            @if ($posts->isNotEmpty())
                <div class="grid grid-cols-1 items-stretch gap-gutter-lg sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($posts as $post)
                        <x-post-card :post="$post" />
                    @endforeach
                </div>

                <x-pagination :paginator="$posts" />
            @else
                <div class="flex flex-col items-center gap-3 py-16 text-center">
                    <x-icon name="megaphone" class="h-12 w-12 text-text-muted" />
                    <p class="font-headline text-headline-sm text-ink">
                        {{ $hasActiveFilters ? 'Konten tidak ditemukan' : 'Belum ada berita atau pengumuman' }}
                    </p>
                    <p class="max-w-md font-body text-body-sm text-text-muted text-pretty">
                        @if ($hasActiveFilters)
                            Coba ubah kata kunci pencarian atau pilih jenis konten lain untuk menemukan informasi yang Anda cari.
                        @else
                            Berita dan pengumuman kampus akan segera diterbitkan di halaman ini.
                        @endif
                    </p>
                    @if ($hasActiveFilters)
                        <a
                            href="{{ $resetUrl }}"
                            class="mt-2 inline-flex min-h-[44px] items-center justify-center rounded-card bg-ink px-5 py-2.5 font-label text-label-lg text-on-ink transition-colors duration-200 hover:bg-ink-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent focus-visible:ring-offset-2 focus-visible:ring-offset-bg"
                        >
                            Lihat Semua Konten
                        </a>
                    @endif
                </div>
            @endif
        </div>
    </section>
</x-layout>
