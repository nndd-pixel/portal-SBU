@php
    $metaDescription = \Illuminate\Support\Str::limit($artwork['description'][0], 150);
@endphp

<x-layout :title="$artwork['title']" :description="$metaDescription">
    <nav aria-label="Breadcrumb" class="border-b border-border bg-bg">
        <div class="mx-auto flex max-w-[1200px] items-center gap-2 px-4 py-4 font-body text-body-sm text-text-muted sm:px-6">
            <a
                href="{{ route('gallery.index') }}"
                class="shrink-0 transition-colors duration-200 hover:text-accent focus-visible:rounded-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent"
            >
                Galeri Karya
            </a>
            <span aria-hidden="true" class="shrink-0">/</span>
            <span class="shrink-0">{{ $artwork['category'] }}</span>
            <span aria-hidden="true" class="shrink-0">/</span>
            <span class="truncate font-medium text-ink" aria-current="page">{{ $artwork['title'] }}</span>
        </div>
    </nav>

    <section class="bg-bg py-section-md">
        <div class="mx-auto grid max-w-[1200px] grid-cols-1 items-start gap-gutter-lg px-4 sm:px-6 lg:grid-cols-12 lg:gap-gutter-xl">
            <div class="flex items-center justify-center rounded-sm bg-sand p-4 sm:p-6 lg:col-span-7">
                <img
                    src="{{ $artwork['image_url'] }}"
                    alt="Karya {{ $artwork['title'] }} oleh {{ $artwork['artist'] }}"
                    class="max-h-[480px] w-full rounded-sm object-contain shadow-card-hover sm:max-h-[640px]"
                />
            </div>

            <div class="flex flex-col gap-5 lg:col-span-5">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="inline-flex items-center rounded-full bg-sand px-3 py-1 font-label text-label-sm text-accent-700">
                        {{ $artwork['category'] }}
                    </span>
                    @if ($artwork['is_featured'])
                        <span class="inline-flex items-center rounded-full bg-gold px-3 py-1 font-label text-label-sm text-ink">
                            Karya Pilihan
                        </span>
                    @endif
                </div>

                <div>
                    <h1 class="font-headline text-headline-lg-mobile sm:text-headline-lg text-ink text-balance">
                        {{ $artwork['title'] }}
                    </h1>
                    <p class="mt-2 font-headline text-headline-sm text-text-muted">
                        {{ $artwork['artist'] }}
                    </p>
                </div>

                <dl class="divide-y divide-border border-y border-border">
                    <div class="grid grid-cols-2 gap-4 py-3">
                        <dt class="font-label text-label-lg text-text-muted">Tahun Penciptaan</dt>
                        <dd class="font-body text-body-sm tabular-nums text-ink">{{ $artwork['year'] }}</dd>
                    </div>
                    <div class="grid grid-cols-2 gap-4 py-3">
                        <dt class="font-label text-label-lg text-text-muted">Medium / Teknik</dt>
                        <dd class="font-body text-body-sm text-ink">{{ $artwork['medium'] }}</dd>
                    </div>
                    <div class="grid grid-cols-2 gap-4 py-3">
                        <dt class="font-label text-label-lg text-text-muted">Dimensi</dt>
                        <dd class="font-body text-body-sm tabular-nums text-ink">{{ $artwork['dimensions'] }}</dd>
                    </div>
                    <div class="grid grid-cols-2 gap-4 py-3">
                        <dt class="font-label text-label-lg text-text-muted">Program Studi</dt>
                        <dd class="font-body text-body-sm text-ink">{{ $artwork['program'] }}</dd>
                    </div>
                </dl>

                <div class="flex flex-col gap-3">
                    <h2 class="font-label text-label-lg text-ink">Catatan Kuratorial</h2>

                    @foreach ($artwork['description'] as $paragraph)
                        <p class="font-body text-body-md text-text text-pretty">
                            {{ $paragraph }}
                        </p>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    @if ($artworkExhibitions->isNotEmpty())
        <section class="bg-sand py-section-md">
            <div class="mx-auto max-w-[1200px] px-4 sm:px-6">
                <x-section-title title="Dipamerkan di" class="mb-8" />

                <div class="grid grid-cols-1 gap-4 xl:grid-cols-2">
                    @foreach ($artworkExhibitions as $exhibition)
                        <a
                            href="{{ route('exhibitions.show', $exhibition['slug']) }}"
                            class="group flex max-w-2xl items-center gap-4 rounded-card border border-border bg-surface p-4 shadow-card transition-shadow duration-200 hover:shadow-card-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent focus-visible:ring-offset-2 focus-visible:ring-offset-sand sm:gap-6 sm:p-5"
                        >
                            <img
                                src="{{ $exhibition['poster_url'] }}"
                                alt="Poster {{ $exhibition['title'] }}"
                                class="h-28 w-20 shrink-0 rounded-sm object-cover sm:h-32 sm:w-24 {{ $exhibition['status'] === 'selesai' ? 'opacity-70' : '' }}"
                                loading="lazy"
                                decoding="async"
                            />

                            <div class="flex min-w-0 flex-col gap-2">
                                <x-status-badge
                                    :status="$exhibition['status']"
                                    :label="$exhibition['status_label']"
                                    class="self-start"
                                />
                                <h3 class="font-headline text-headline-sm-mobile sm:text-headline-sm text-ink text-balance transition-colors duration-200 group-hover:text-accent">
                                    {{ $exhibition['title'] }}
                                </h3>
                                <p class="font-body text-body-sm text-text-muted">
                                    {{ $exhibition['date_range'] }} · {{ $exhibition['location'] }}
                                </p>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @if ($relatedArtworks->isNotEmpty())
        <section class="bg-bg py-section-md lg:py-section-lg">
            <div class="mx-auto max-w-[1200px] px-4 sm:px-6">
                <div class="mb-8 flex flex-col items-start justify-between gap-4 sm:flex-row sm:items-end sm:gap-6">
                    <x-section-title title="Karya Lain" />

                    <a
                        href="{{ route('gallery.index') }}"
                        class="inline-flex min-h-[44px] shrink-0 items-center gap-1.5 font-label text-label-lg text-accent transition-colors duration-200 hover:text-accent-700 focus-visible:rounded-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent focus-visible:ring-offset-2 focus-visible:ring-offset-bg"
                    >
                        <x-icon name="arrow-left" class="h-4 w-4" />
                        Kembali ke Galeri
                    </a>
                </div>

                <div class="grid grid-cols-1 gap-gutter-lg sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($relatedArtworks as $relatedArtwork)
                        <x-artwork-card
                            :artwork="$relatedArtwork"
                            :show-badge="false"
                            :show-category="false"
                        />
                    @endforeach
                </div>
            </div>
        </section>
    @endif
</x-layout>
