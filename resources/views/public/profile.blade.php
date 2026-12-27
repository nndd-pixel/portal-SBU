<x-layout
    title="Profil Institusi"
    description="Profil Institut Seni dan Budaya Nusantara (INSBUD): identitas institut, visi dan misi, sambutan rektor, program studi, fasilitas, dan ekosistem seni kampus."
>
    <section class="border-b border-border bg-sand py-10 sm:py-12">
        <div class="mx-auto flex max-w-[1200px] flex-col gap-6 px-4 sm:px-6">
            <div class="flex max-w-3xl flex-col gap-4">
                <span class="font-label text-label-sm uppercase tracking-widest text-accent">
                    {{ $profile['eyebrow'] }}
                </span>

                <div>
                    <h1 class="font-headline text-headline-lg-mobile sm:text-headline-lg text-ink text-balance">
                        Institut Seni dan Budaya Nusantara
                    </h1>
                    <span class="mt-3 block h-1 w-12 rounded-full bg-accent" aria-hidden="true"></span>
                </div>

                <p class="max-w-prose font-body text-body-md text-text text-pretty">
                    {{ $profile['intro'] }}
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <a
                    href="{{ route('programs') }}"
                    class="inline-flex min-h-[44px] items-center justify-center gap-2 rounded-card bg-ink px-6 py-2.5 font-label text-label-lg text-on-ink transition-colors duration-200 hover:bg-ink-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent focus-visible:ring-offset-2 focus-visible:ring-offset-sand"
                >
                    Lihat Program Studi
                    <x-icon name="arrow-right" class="h-5 w-5" />
                </a>
                <a
                    href="{{ route('gallery.index') }}"
                    class="inline-flex min-h-[44px] items-center justify-center rounded-card border border-ink bg-surface px-6 py-2.5 font-label text-label-lg text-ink transition-colors duration-200 hover:bg-bg focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent focus-visible:ring-offset-2 focus-visible:ring-offset-sand"
                >
                    Jelajahi Galeri
                </a>
            </div>
        </div>
    </section>

    <section class="bg-bg py-section-md lg:py-section-lg">
        <div class="mx-auto grid max-w-[1200px] grid-cols-1 items-start gap-gutter-lg px-4 sm:px-6 lg:grid-cols-12 lg:gap-gutter-xl">
            <div class="flex flex-col gap-5 lg:col-span-7">
                <x-section-title title="Identitas Institut" />

                @foreach ($profile['about'] as $paragraph)
                    <p class="max-w-prose font-body text-body-md text-text text-pretty">
                        {{ $paragraph }}
                    </p>
                @endforeach
            </div>

            <div class="lg:col-span-5">
                <dl class="grid grid-cols-2 gap-px overflow-hidden rounded-card border border-border bg-border shadow-card">
                    @foreach ($profile['facts'] as $fact)
                        <div class="bg-surface p-5 sm:p-6">
                            <dt class="font-label text-label-sm uppercase tracking-wide text-text-muted">
                                {{ $fact['label'] }}
                            </dt>
                            <dd class="mt-2 font-headline text-xl font-semibold text-ink sm:text-2xl">
                                {{ $fact['value'] }}
                            </dd>
                        </div>
                    @endforeach
                </dl>
            </div>
        </div>
    </section>

    <section class="bg-sand py-section-md lg:py-section-lg">
        <div class="mx-auto grid max-w-[1200px] grid-cols-1 items-start gap-gutter-lg px-4 sm:px-6 lg:grid-cols-12 lg:gap-gutter-xl">
            <div class="flex flex-col gap-5 lg:col-span-5">
                <x-section-title title="Visi" />

                <div class="relative overflow-hidden rounded-card border border-border bg-surface p-6 shadow-card sm:p-8">
                    <span class="pointer-events-none absolute right-5 top-2 select-none font-headline text-[96px] leading-none text-accent/15" aria-hidden="true">“</span>
                    <p class="relative font-headline text-headline-sm text-ink text-pretty sm:text-[24px] sm:leading-relaxed">
                        {{ $profile['vision'] }}
                    </p>
                </div>
            </div>

            <div class="flex flex-col gap-5 lg:col-span-7">
                <x-section-title title="Misi" />

                <ol class="flex flex-col gap-3">
                    @foreach ($profile['missions'] as $mission)
                        <li class="flex items-start gap-4 rounded-card border border-border bg-surface p-4 shadow-card sm:p-5">
                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-ink font-label text-label-sm text-on-ink">
                                {{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}
                            </span>
                            <p class="pt-0.5 font-body text-body-sm text-text text-pretty sm:text-body-md">
                                {{ $mission }}
                            </p>
                        </li>
                    @endforeach
                </ol>
            </div>
        </div>
    </section>

    <section class="bg-bg py-section-md lg:py-section-lg">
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
</x-layout>
