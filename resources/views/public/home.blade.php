<x-layout
    title="Beranda"
    description="Portal resmi Institut Seni dan Budaya Nusantara (INSBUD): etalase karya mahasiswa dan dosen, agenda pameran, berita, pengumuman, program studi, dan fasilitas kampus."
>
    {{-- Hero Slider --}}
    @if (! empty($slides))
        <section
            id="beranda"
            aria-label="Sorotan utama"
            class="relative h-[440px] overflow-hidden bg-ink sm:h-[600px]"
            x-data="heroSlider({{ count($slides) }})"
            @mouseenter="paused = true"
            @mouseleave="paused = false"
            @focusin="paused = true"
            @focusout="paused = false"
        >
            @foreach ($slides as $slide)
                <div
                    id="hero-slide-{{ $loop->index }}"
                    class="absolute inset-0 transition-opacity duration-700 ease-out"
                    :class="current === {{ $loop->index }} ? 'z-10 opacity-100' : 'pointer-events-none z-0 opacity-0'"
                    :aria-hidden="current === {{ $loop->index }} ? 'false' : 'true'"
                >
                    <img
                        src="{{ $slide['image_url'] }}"
                        alt="{{ $slide['image_alt'] }}"
                        class="h-full w-full object-cover"
                        @if ($loop->first)
                            fetchpriority="high"
                            decoding="async"
                        @else
                            loading="lazy"
                            decoding="async"
                        @endif
                    />
                    <div class="absolute inset-0 bg-gradient-to-r from-ink/90 via-ink/65 to-ink/15 sm:to-transparent"></div>

                    <div class="absolute inset-0 mx-auto flex max-w-[1200px] flex-col justify-center px-4 pb-16 sm:px-6 sm:pb-0">
                        <div class="flex max-w-2xl flex-col gap-3 sm:gap-4">
                            <span class="font-label text-label-sm uppercase tracking-widest text-gold">
                                {{ $slide['label'] }}
                            </span>

                            @if ($loop->first)
                                <h1 class="font-hero text-hero-mobile sm:text-hero text-on-ink text-balance">
                                    {{ $slide['title'] }}
                                </h1>
                            @else
                                <h2 class="font-hero text-hero-mobile sm:text-hero text-on-ink text-balance">
                                    {{ $slide['title'] }}
                                </h2>
                            @endif

                            <p class="max-w-prose font-body text-body-sm sm:text-body-md text-on-ink/90 text-pretty">
                                {{ $slide['subtitle'] }}
                            </p>

                            <div class="flex items-center gap-4 pt-1 sm:pt-2">
                                <a
                                    href="{{ $slide['url'] }}"
                                    class="inline-flex min-h-[44px] items-center justify-center gap-2 rounded-card bg-accent px-5 py-2.5 font-label text-label-lg text-on-accent transition-colors duration-200 hover:bg-accent-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-on-ink focus-visible:ring-offset-2 focus-visible:ring-offset-ink sm:px-6"
                                >
                                    {{ $slide['cta_label'] }}
                                    <x-icon name="arrow-right" class="h-5 w-5" />
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach

            <div class="absolute inset-x-0 bottom-5 z-20 sm:bottom-6">
                <div class="mx-auto flex max-w-[1200px] items-center justify-between px-4 sm:px-6">
                    <div class="flex items-center gap-2.5" role="tablist" aria-label="Pilih slide utama">
                        @foreach ($slides as $slide)
                            <button
                                type="button"
                                role="tab"
                                aria-label="Slide {{ $loop->index + 1 }}: {{ $slide['label'] }}"
                                aria-controls="hero-slide-{{ $loop->index }}"
                                @click="go({{ $loop->index }})"
                                :aria-selected="current === {{ $loop->index }} ? 'true' : 'false'"
                                class="h-2 rounded-full transition-all duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-on-ink focus-visible:ring-offset-2 focus-visible:ring-offset-ink"
                                :class="current === {{ $loop->index }} ? 'w-8 bg-accent' : 'w-2.5 bg-on-ink/50 hover:bg-on-ink'"
                            ></button>
                        @endforeach
                    </div>

                    <div class="flex items-center gap-2">
                        <button
                            type="button"
                            @click="prev()"
                            aria-label="Slide sebelumnya"
                            class="flex h-11 w-11 items-center justify-center rounded-full border border-on-ink/30 bg-ink/60 text-on-ink transition-colors duration-200 hover:bg-ink focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-on-ink focus-visible:ring-offset-2 focus-visible:ring-offset-ink"
                        >
                            <x-icon name="chevron-left" class="h-5 w-5" />
                        </button>
                        <button
                            type="button"
                            @click="next()"
                            aria-label="Slide berikutnya"
                            class="flex h-11 w-11 items-center justify-center rounded-full border border-on-ink/30 bg-ink/60 text-on-ink transition-colors duration-200 hover:bg-ink focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-on-ink focus-visible:ring-offset-2 focus-visible:ring-offset-ink"
                        >
                            <x-icon name="chevron-right" class="h-5 w-5" />
                        </button>
                    </div>
                </div>
            </div>
        </section>
    @endif

    {{-- Sambutan Rektor --}}
    <section id="profil" class="bg-bg py-section-md lg:py-section-lg">
        <div class="mx-auto grid max-w-[1200px] grid-cols-1 items-center gap-gutter-lg px-4 sm:px-6 lg:grid-cols-12 lg:gap-gutter-xl">
            <div class="lg:col-span-5">
                <div class="relative mx-auto max-w-[300px] sm:max-w-[380px] lg:mx-0">
                    <div class="absolute inset-0 translate-x-3 translate-y-3 rounded-sm border-2 border-accent" aria-hidden="true"></div>
                    <img
                        src="{{ $greeting['image_url'] ?? asset('images/'.$greeting['image']) }}"
                        alt="{{ $greeting['image_alt'] }}"
                        class="relative z-10 aspect-[4/5] w-full rounded-sm object-cover shadow-card-hover"
                        loading="lazy"
                        decoding="async"
                    />
                </div>
            </div>

            <div class="flex flex-col gap-5 lg:col-span-7">
                <x-section-title title="Sambutan Rektor" />

                <p class="font-headline text-headline-sm-mobile sm:text-headline-sm text-ink text-pretty">
                    “{{ $greeting['quote'] }}”
                </p>

                @foreach ($greeting['paragraphs'] as $paragraph)
                    <p class="max-w-prose font-body text-body-md text-text text-pretty">
                        {{ $paragraph }}
                    </p>
                @endforeach

                <div class="border-t border-border pt-4">
                    <p class="font-headline text-headline-sm text-ink">{{ $greeting['name'] }}</p>
                    <p class="mt-1 font-body text-body-sm text-text-muted">{{ $greeting['role'] }}</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Karya Pilihan --}}
    @if ($featuredArtworks->isNotEmpty())
        <section id="galeri" class="bg-sand py-section-md lg:py-section-lg">
            <div class="mx-auto max-w-[1200px] px-4 sm:px-6">
                <div class="mb-8 flex flex-col items-start justify-between gap-5 sm:flex-row sm:items-end sm:gap-6 lg:mb-10">
                    <x-section-title title="Karya Pilihan" />

                    <a
                        href="{{ route('gallery.index') }}"
                        class="inline-flex min-h-[44px] shrink-0 items-center justify-center rounded-card border border-ink bg-surface px-6 py-2.5 font-label text-label-lg text-ink transition-colors duration-200 hover:bg-bg focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent focus-visible:ring-offset-2 focus-visible:ring-offset-sand"
                    >
                        Lihat Semua Karya
                    </a>
                </div>

                <div class="grid grid-cols-1 gap-gutter-lg sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($featuredArtworks as $artwork)
                        <x-artwork-card :artwork="$artwork" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Pameran Terdekat --}}
    @if ($nearExhibitions->isNotEmpty())
        <section id="pameran" class="bg-bg py-section-md lg:py-section-lg">
            <div class="mx-auto max-w-[1200px] px-4 sm:px-6">
                <div class="mb-8 flex flex-col items-start justify-between gap-4 sm:flex-row sm:items-end sm:gap-6 lg:mb-10">
                    <x-section-title title="Pameran Terdekat" />

                    <a
                        href="{{ route('exhibitions.index') }}"
                        class="inline-flex min-h-[44px] shrink-0 items-center gap-1.5 font-label text-label-lg text-accent transition-colors duration-200 hover:text-accent-700 focus-visible:rounded-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent focus-visible:ring-offset-2 focus-visible:ring-offset-bg"
                    >
                        Lihat Semua Pameran
                        <x-icon name="arrow-right" class="h-4 w-4" />
                    </a>
                </div>

                <div class="grid grid-cols-1 items-stretch gap-gutter-lg sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($nearExhibitions as $exhibition)
                        <x-exhibition-card :exhibition="$exhibition" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Berita Terbaru & Pengumuman --}}
    @if ($news->isNotEmpty() || $announcements->isNotEmpty())
        <section id="berita" class="bg-sand py-section-md lg:py-section-lg">
            <div class="mx-auto grid max-w-[1200px] grid-cols-1 gap-gutter-lg px-4 sm:px-6 lg:grid-cols-12 lg:items-start lg:gap-gutter-xl">
                @if ($news->isNotEmpty())
                    <div class="{{ $announcements->isNotEmpty() ? 'lg:col-span-8' : 'lg:col-span-12' }}">
                        <div class="mb-8 flex items-end justify-between gap-4">
                            <x-section-title title="Berita Terbaru" />

                            <a
                                href="{{ route('posts.index') }}"
                                class="inline-flex min-h-[44px] shrink-0 items-center font-label text-label-lg text-accent-700 transition-colors duration-200 hover:text-ink focus-visible:rounded-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent focus-visible:ring-offset-2 focus-visible:ring-offset-sand"
                            >
                                Semua Berita
                            </a>
                        </div>

                        <div class="grid grid-cols-1 items-stretch gap-gutter-lg sm:grid-cols-2 {{ $announcements->isNotEmpty() ? 'xl:grid-cols-3' : 'lg:grid-cols-3' }}">
                            @foreach ($news as $post)
                                <x-post-card :post="$post" :short-date="true" />
                            @endforeach
                        </div>
                    </div>
                @endif

                @if ($announcements->isNotEmpty())
                    <aside id="pengumuman" class="{{ $news->isNotEmpty() ? 'lg:col-span-4' : 'lg:col-span-12' }}">
                        <div class="mb-8 flex items-end justify-between gap-4">
                            <x-section-title title="Pengumuman" />

                            <a
                                href="{{ route('posts.index', ['type' => 'pengumuman']) }}"
                                class="inline-flex min-h-[44px] shrink-0 items-center font-label text-label-lg text-accent-700 transition-colors duration-200 hover:text-ink focus-visible:rounded-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent focus-visible:ring-offset-2 focus-visible:ring-offset-sand"
                            >
                                Semua
                            </a>
                        </div>

                        <div class="flex flex-col divide-y divide-border rounded-card border border-border bg-surface p-6 shadow-card">
                            @foreach ($announcements as $announcement)
                                <a
                                    href="{{ route('posts.show', $announcement['slug']) }}"
                                    class="group flex items-start gap-3 py-3.5 first:pt-0 last:pb-0 focus-visible:rounded-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent"
                                >
                                    <x-icon name="megaphone" class="mt-0.5 h-5 w-5 shrink-0 text-accent" />

                                    <span class="min-w-0">
                                        <span class="line-clamp-2 block font-label text-label-lg text-ink transition-colors duration-200 group-hover:text-accent">
                                            {{ $announcement['title'] }}
                                        </span>
                                        <span class="mt-1 block font-label text-label-sm text-text-muted">
                                            @if ($announcement['expired_label'])
                                                Berlaku s.d. {{ $announcement['expired_label'] }}
                                            @else
                                                {{ $announcement['published_label'] }}
                                            @endif
                                        </span>
                                    </span>
                                </a>
                            @endforeach
                        </div>
                    </aside>
                @endif
            </div>
        </section>
    @endif

    {{-- Program Studi --}}
    @if ($programs->isNotEmpty())
        <section id="program-studi" class="bg-bg py-section-md lg:py-section-lg">
            <div class="mx-auto max-w-[1200px] px-4 sm:px-6">
                <x-section-title title="Program Studi" class="mb-8 lg:mb-10" />

                <div class="grid grid-cols-1 items-stretch gap-gutter-lg sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($programs as $program)
                        <x-program-card :program="$program" :show-description="false" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Fasilitas --}}
    @if ($facilities->isNotEmpty())
        <section id="fasilitas" class="bg-sand py-section-md lg:py-section-lg">
            <div class="mx-auto max-w-[1200px] px-4 sm:px-6">
                <x-section-title title="Fasilitas Kampus" class="mb-8 lg:mb-10" />

                <div class="grid grid-cols-1 gap-gutter-lg sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($facilities as $facility)
                        <a
                            href="{{ route('facilities') }}#{{ $facility['slug'] }}"
                            class="group relative block aspect-[4/3] overflow-hidden rounded-card bg-ink focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent focus-visible:ring-offset-2 focus-visible:ring-offset-sand"
                        >
                            <img
                                src="{{ $facility['image_url'] ?? asset('images/'.$facility['image']) }}"
                                alt="{{ $facility['name'] }}"
                                class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-105"
                                loading="lazy"
                                decoding="async"
                            />
                            <div class="absolute inset-0 bg-gradient-to-t from-ink/90 via-ink/30 to-transparent"></div>
                            <div class="absolute inset-x-0 bottom-0 p-4">
                                <h3 class="font-headline text-headline-sm text-on-ink">{{ $facility['name'] }}</h3>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Testimoni --}}
    @if ($testimonials->isNotEmpty())
        <section
            id="testimoni"
            class="bg-bg py-section-md lg:py-section-lg"
            x-data="testimonialSlider({{ $testimonials->count() }})"
            @mouseenter="paused = true"
            @mouseleave="paused = false"
            @focusin="paused = true"
            @focusout="paused = false"
        >
            <div class="mx-auto max-w-[1200px] px-4 sm:px-6">
                <x-section-title title="Testimoni Sivitas & Alumni" align="center" class="mb-8 lg:mb-10" />

                <div class="grid grid-cols-1 items-stretch gap-gutter-lg md:grid-cols-3">
                    @foreach ($testimonials as $testimonial)
                        <article
                            class="flex-col gap-4 rounded-card border bg-surface p-6 shadow-card transition-[border-color,box-shadow] duration-300"
                            :class="current === {{ $loop->index }} ? 'flex border-accent shadow-card-hover' : 'hidden border-border md:flex'"
                        >
                            <span class="font-headline text-headline-lg leading-none text-accent" aria-hidden="true">“</span>

                            <p class="flex-1 font-body text-body-md italic text-text text-pretty">
                                {{ $testimonial['quote'] }}
                            </p>

                            <div class="flex items-center gap-4 border-t border-border pt-4">
                                <img
                                    src="{{ $testimonial['image_url'] ?? asset('images/'.$testimonial['image']) }}"
                                    alt="Foto {{ $testimonial['name'] }}"
                                    class="h-16 w-16 shrink-0 rounded-full object-cover"
                                    loading="lazy"
                                    decoding="async"
                                />
                                <div class="min-w-0">
                                    <h3 class="font-label text-label-lg text-ink">{{ $testimonial['name'] }}</h3>
                                    <p class="mt-0.5 font-body text-body-sm text-text-muted">{{ $testimonial['status'] }}</p>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                @if ($testimonials->count() > 1)
                    <div class="mt-8 flex items-center justify-center gap-2" role="tablist" aria-label="Pilih testimoni">
                        @foreach ($testimonials as $testimonial)
                            <button
                                type="button"
                                role="tab"
                                aria-label="Testimoni {{ $loop->index + 1 }}: {{ $testimonial['name'] }}"
                                @click="go({{ $loop->index }})"
                                :aria-selected="current === {{ $loop->index }} ? 'true' : 'false'"
                                class="h-2 rounded-full transition-all duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent focus-visible:ring-offset-2 focus-visible:ring-offset-bg"
                                :class="current === {{ $loop->index }} ? 'w-6 bg-accent' : 'w-2 bg-border hover:bg-text-muted'"
                            ></button>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>
    @endif
</x-layout>
