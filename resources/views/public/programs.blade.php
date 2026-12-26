<x-layout
    title="Program Studi"
    description="Enam program studi Institut Seni dan Budaya Nusantara (INSBUD) lintas seni rupa, pertunjukan, musik, karawitan, desain komunikasi visual, dan film."
>
    <section class="border-b border-border bg-sand py-10 sm:py-12">
        <div class="mx-auto flex max-w-[1200px] flex-col gap-4 px-4 sm:px-6">
            <div>
                <h1 class="font-headline text-headline-lg-mobile sm:text-headline-lg text-ink">
                    Program Studi
                </h1>
                <span class="mt-3 block h-1 w-12 rounded-full bg-accent" aria-hidden="true"></span>
            </div>
            <p class="max-w-prose font-body text-body-md text-text text-pretty">
                Enam program studi yang bergerak lintas medium—dari seni rupa dan kriya hingga pertunjukan, musik, desain, dan film. Setiap program menautkan tradisi Nusantara dengan praktik kontemporer serta ekosistem industri kreatif.
            </p>
        </div>
    </section>

    <section class="bg-bg py-section-md lg:py-section-lg">
        <div class="mx-auto max-w-[1200px] px-4 sm:px-6">
            @if ($programs->isNotEmpty())
                <div class="grid grid-cols-1 items-stretch gap-gutter-lg sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($programs as $program)
                        <x-program-card :program="$program" />
                    @endforeach
                </div>

                <x-pagination :paginator="$programs" />
            @else
                <div class="flex flex-col items-center gap-3 py-16 text-center">
                    <x-icon name="palette" class="h-12 w-12 text-text-muted" />
                    <p class="font-headline text-headline-sm text-ink">Belum ada program studi</p>
                    <p class="font-body text-body-sm text-text-muted">Informasi program studi akan segera tersedia.</p>
                </div>
            @endif
        </div>
    </section>
</x-layout>
