@props(['exhibition'])

<article {{ $attributes->merge(['class' => 'group flex h-full flex-col overflow-hidden rounded-card border border-border bg-surface shadow-card transition-shadow duration-200 hover:shadow-card-hover']) }}>
    <a
        href="{{ route('exhibitions.show', $exhibition['slug']) }}"
        class="flex h-full flex-col focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-accent"
    >
        <div class="relative aspect-[3/4] overflow-hidden bg-sand">
            <img
                src="{{ $exhibition['poster_url'] }}"
                alt="Poster {{ $exhibition['title'] }}"
                class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-[1.03] {{ $exhibition['status'] === 'selesai' ? 'opacity-70' : '' }}"
                loading="lazy"
                decoding="async"
            />

            <x-status-badge
                :status="$exhibition['status']"
                :label="$exhibition['status_label']"
                class="absolute left-3 top-3 shadow-sm"
            />
        </div>

        <div class="flex flex-1 flex-col gap-2 p-5">
            <p class="font-label text-label-sm tabular-nums text-text-muted">
                {{ $exhibition['date_range'] }}
            </p>

            <h3 class="font-headline text-headline-sm-mobile sm:text-headline-sm text-ink text-balance transition-colors duration-200 group-hover:text-accent">
                {{ $exhibition['title'] }}
            </h3>

            <p class="mt-auto inline-flex items-start gap-1.5 pt-2 font-body text-body-sm text-text-muted">
                <x-icon name="pin" class="mt-0.5 h-4 w-4 shrink-0 text-accent" />
                <span>{{ $exhibition['location'] }}</span>
            </p>
        </div>
    </a>
</article>
