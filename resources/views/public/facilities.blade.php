<x-layout
    title="Fasilitas Kampus"
    description="Fasilitas Institut Seni dan Budaya Nusantara (INSBUD): Galeri Utama, Studio Seni Rupa, Teater Arena, dan Laboratorium Musik untuk belajar, berkarya, dan berpertunjukan."
>
    <section class="border-b border-border bg-sand py-10 sm:py-12">
        <div class="mx-auto flex max-w-[1200px] flex-col gap-4 px-4 sm:px-6">
            <div>
                <h1 class="font-headline text-headline-lg-mobile sm:text-headline-lg text-ink">
                    Fasilitas Kampus
                </h1>
                <span class="mt-3 block h-1 w-12 rounded-full bg-accent" aria-hidden="true"></span>
            </div>
            <p class="max-w-prose font-body text-body-md text-text text-pretty">
                Ruang belajar, berkarya, dan berpertunjukan yang dirancang untuk menumbuhkan proses kreatif mahasiswa dan dosen INSBUD. Setiap fasilitas terbuka bagi sivitas akademika serta program kunjungan dan kolaborasi publik.
            </p>
        </div>
    </section>

    <section class="bg-bg py-section-md lg:py-section-lg">
        <div class="mx-auto max-w-[1200px] px-4 sm:px-6">
            @if ($facilities->isNotEmpty())
                <div class="flex flex-col gap-12 lg:gap-20">
                    @foreach ($facilities as $facility)
                        <article
                            id="{{ $facility['slug'] }}"
                            class="grid scroll-mt-24 grid-cols-1 items-center gap-gutter-lg lg:grid-cols-12 lg:gap-gutter-xl"
                        >
                            <div class="lg:col-span-7 {{ $loop->even ? 'lg:order-2' : '' }}">
                                <div class="group overflow-hidden rounded-card border border-border bg-sand shadow-card">
                                    <img
                                        src="{{ $facility['image_url'] ?? asset('images/'.$facility['image']) }}"
                                        alt="{{ $facility['name'] }}"
                                        class="aspect-[4/3] w-full object-cover transition-transform duration-300 group-hover:scale-[1.02]"
                                        loading="lazy"
                                        decoding="async"
                                    />
                                </div>
                            </div>

                            <div class="flex flex-col gap-4 lg:col-span-5 {{ $loop->even ? 'lg:order-1' : '' }}">
                                <span class="font-headline text-4xl font-semibold leading-none text-accent/35" aria-hidden="true">
                                    {{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}
                                </span>

                                <div>
                                    <h2 class="font-headline text-headline-md-mobile sm:text-headline-md text-ink">
                                        {{ $facility['name'] }}
                                    </h2>
                                    <span class="mt-3 block h-1 w-12 rounded-full bg-accent" aria-hidden="true"></span>
                                </div>

                                <p class="max-w-prose font-body text-body-md text-text text-pretty">
                                    {{ $facility['description'] }}
                                </p>
                            </div>
                        </article>
                    @endforeach
                </div>

                <x-pagination :paginator="$facilities" />
            @else
                <div class="flex flex-col items-center gap-3 py-16 text-center">
                    <x-icon name="photo" class="h-12 w-12 text-text-muted" />
                    <p class="font-headline text-headline-sm text-ink">Belum ada fasilitas</p>
                    <p class="font-body text-body-sm text-text-muted">Informasi fasilitas kampus akan segera tersedia.</p>
                </div>
            @endif
        </div>
    </section>

    <section class="bg-sand py-section-md">
        <div class="mx-auto flex max-w-[1200px] flex-col items-start justify-between gap-6 px-4 sm:flex-row sm:items-center sm:px-6">
            <div class="flex flex-col gap-3">
                <x-section-title title="Lihat karya yang lahir dari ruang ini" as="h2" />
                <p class="max-w-prose font-body text-body-md text-text text-pretty">
                    Jelajahi etalase karya mahasiswa dan dosen yang dikembangkan di studio, galeri, teater, dan laboratorium INSBUD.
                </p>
            </div>

            <a
                href="{{ route('gallery.index') }}"
                class="inline-flex min-h-[44px] shrink-0 items-center justify-center gap-2 rounded-card bg-ink px-6 py-2.5 font-label text-label-lg text-on-ink transition-colors duration-200 hover:bg-ink-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent focus-visible:ring-offset-2 focus-visible:ring-offset-sand"
            >
                Jelajahi Galeri
                <x-icon name="arrow-right" class="h-5 w-5" />
            </a>
        </div>
    </section>
</x-layout>
