@php
    $metaDescription = \Illuminate\Support\Str::limit($exhibition['description'][0] ?? $exhibition['title'], 150);
    $isEnded = $exhibition['status'] === 'selesai';
@endphp

<x-layout :title="$exhibition['title']" :description="$metaDescription">
    <nav aria-label="Breadcrumb" class="border-b border-border bg-bg">
        <div class="mx-auto flex max-w-[1200px] items-center gap-2 px-4 py-4 font-body text-body-sm text-text-muted sm:px-6">
            <a
                href="{{ route('exhibitions.index') }}"
                class="shrink-0 transition-colors duration-200 hover:text-accent focus-visible:rounded-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent"
            >
                Agenda Pameran
            </a>
            <span aria-hidden="true" class="shrink-0">/</span>
            <span class="truncate font-medium text-ink" aria-current="page">{{ $exhibition['title'] }}</span>
        </div>
    </nav>

    <section class="bg-bg py-section-md">
        <div class="mx-auto grid max-w-[1200px] grid-cols-1 items-start gap-gutter-lg px-4 sm:px-6 lg:grid-cols-12 lg:gap-gutter-xl">
            <div class="lg:col-span-5">
                <div class="relative overflow-hidden rounded-card border border-border bg-sand shadow-card">
                    <img
                        src="{{ $exhibition['poster_url'] }}"
                        alt="Poster {{ $exhibition['title'] }}"
                        class="aspect-[3/4] w-full object-cover {{ $isEnded ? 'opacity-70' : '' }}"
                    />
                    <x-status-badge
                        :status="$exhibition['status']"
                        :label="$exhibition['status_label']"
                        class="absolute left-4 top-4 shadow-sm"
                    />
                </div>
            </div>

            <div class="flex flex-col gap-5 lg:col-span-7">
                <div>
                    <span class="font-label text-label-sm uppercase tracking-widest text-accent">
                        Agenda Pameran
                    </span>
                    <h1 class="mt-2 font-headline text-headline-lg-mobile sm:text-headline-lg text-ink text-balance">
                        {{ $exhibition['title'] }}
                    </h1>
                    <span class="mt-3 block h-1 w-12 rounded-full bg-accent" aria-hidden="true"></span>
                </div>

                <dl class="divide-y divide-border border-y border-border">
                    <div class="grid grid-cols-[auto_1fr] gap-4 py-3">
                        <dt class="flex items-center gap-2 font-label text-label-lg text-text-muted">
                            <x-icon name="calendar" class="h-4 w-4 text-accent" />
                            Tanggal
                        </dt>
                        <dd class="font-body text-body-sm tabular-nums text-ink">{{ $exhibition['date_range'] }}</dd>
                    </div>
                    <div class="grid grid-cols-[auto_1fr] gap-4 py-3">
                        <dt class="flex items-center gap-2 font-label text-label-lg text-text-muted">
                            <x-icon name="pin" class="h-4 w-4 text-accent" />
                            Lokasi
                        </dt>
                        <dd class="font-body text-body-sm text-ink">{{ $exhibition['location'] }}</dd>
                    </div>
                    <div class="grid grid-cols-[auto_1fr] gap-4 py-3">
                        <dt class="flex items-center gap-2 font-label text-label-lg text-text-muted">
                            <x-icon name="sparkles" class="h-4 w-4 text-accent" />
                            Status
                        </dt>
                        <dd>
                            <x-status-badge :status="$exhibition['status']" :label="$exhibition['status_label']" />
                        </dd>
                    </div>
                </dl>

                <div class="flex flex-col gap-3">
                    @foreach ($exhibition['description'] as $paragraph)
                        <p class="max-w-prose font-body text-body-md text-text text-pretty">
                            {{ $paragraph }}
                        </p>
                    @endforeach
                </div>

                <div class="flex flex-wrap items-center gap-3 pt-1">
                    @if (! $isEnded)
                        <a
                            href="{{ route('gallery.index') }}"
                            class="inline-flex min-h-[44px] items-center justify-center gap-2 rounded-card bg-accent px-6 py-2.5 font-label text-label-lg text-on-accent transition-colors duration-200 hover:bg-accent-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent focus-visible:ring-offset-2 focus-visible:ring-offset-bg"
                        >
                            Jelajahi Galeri Karya
                            <x-icon name="arrow-right" class="h-5 w-5" />
                        </a>
                    @endif

                    <a
                        href="{{ route('exhibitions.index') }}"
                        class="inline-flex min-h-[44px] items-center justify-center rounded-card border border-ink bg-surface px-6 py-2.5 font-label text-label-lg text-ink transition-colors duration-200 hover:bg-sand focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent focus-visible:ring-offset-2 focus-visible:ring-offset-bg"
                    >
                        Kembali ke Agenda
                    </a>
                </div>
            </div>
        </div>
    </section>

    @if ($artworks->isNotEmpty())
        <section class="bg-sand py-section-md lg:py-section-lg">
            <div class="mx-auto max-w-[1200px] px-4 sm:px-6">
                <div class="mb-8">
                    <x-section-title title="Karya dalam Pameran" />
                    <p class="mt-3 max-w-prose font-body text-body-sm text-text-muted">
                        {{ $artworks->count() }} karya yang dipamerkan dalam {{ $exhibition['title'] }}.
                    </p>
                </div>

                <div class="grid grid-cols-1 gap-gutter-lg sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($artworks as $artwork)
                        <x-artwork-card :artwork="$artwork" :show-badge="false" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @if ($otherExhibitions->isNotEmpty())
        <section class="bg-bg py-section-md lg:py-section-lg">
            <div class="mx-auto max-w-[1200px] px-4 sm:px-6">
                <div class="mb-8 flex flex-col items-start justify-between gap-4 sm:flex-row sm:items-end sm:gap-6">
                    <x-section-title title="Pameran Lainnya" />

                    <a
                        href="{{ route('exhibitions.index') }}"
                        class="inline-flex min-h-[44px] shrink-0 items-center gap-1.5 font-label text-label-lg text-accent transition-colors duration-200 hover:text-accent-700 focus-visible:rounded-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent focus-visible:ring-offset-2 focus-visible:ring-offset-bg"
                    >
                        Lihat Semua Pameran
                        <x-icon name="arrow-right" class="h-4 w-4" />
                    </a>
                </div>

                <div class="grid grid-cols-1 items-stretch gap-gutter-lg sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($otherExhibitions as $otherExhibition)
                        <x-exhibition-card :exhibition="$otherExhibition" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif
</x-layout>
