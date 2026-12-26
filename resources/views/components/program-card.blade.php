@props([
    'program',
    'showDescription' => true,
])

<article {{ $attributes->merge(['class' => 'flex h-full flex-col gap-4 rounded-card border border-border bg-surface p-6 shadow-card transition-shadow duration-200 hover:shadow-card-hover']) }}>
    <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-sand text-ink">
        <x-icon :name="$program['icon']" class="h-6 w-6" />
    </span>

    <div>
        <h3 class="font-headline text-headline-sm-mobile sm:text-headline-sm text-ink">
            {{ $program['name'] }}
        </h3>
        <p class="mt-1 font-body text-body-sm text-text-muted">
            {{ $program['degree'] }} · {{ $program['faculty'] }}
        </p>
    </div>

    @if ($showDescription)
        <p class="font-body text-body-sm text-text">
            {{ $program['description'] }}
        </p>
    @endif

    <div class="mt-auto pt-1">
        <span class="inline-flex items-center rounded-full bg-sand px-3 py-1 font-label text-label-sm text-accent-700">
            {{ $program['accreditation'] }}
        </span>
    </div>
</article>
