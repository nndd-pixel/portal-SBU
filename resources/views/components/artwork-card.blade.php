@props([
    'artwork',
    'variant' => 'simple',
    'index' => 0,
    'showBadge' => true,
    'showCategory' => true,
])

@if ($variant === 'gallery')
    <article {{ $attributes->merge(['class' => 'group relative mb-4 break-inside-avoid']) }}>
        <button
            type="button"
            @click="show({{ $index }})"
            class="block w-full rounded-sm text-left focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent focus-visible:ring-offset-2 focus-visible:ring-offset-bg"
        >
            <span class="relative block overflow-hidden rounded-sm bg-sand">
                <img
                    src="{{ $artwork['image_url'] }}"
                    alt="Karya {{ $artwork['title'] }} oleh {{ $artwork['artist'] }} ({{ $artwork['year'] }})"
                    class="h-auto w-full object-cover transition-transform duration-300 group-hover:scale-[1.03]"
                    loading="lazy"
                    decoding="async"
                />

                @if ($showBadge && $artwork['is_featured'])
                    <span class="absolute left-3 top-3 inline-flex items-center rounded-full bg-gold px-2.5 py-1 font-label text-label-sm text-ink">
                        Pilihan
                    </span>
                @endif

                <span
                    class="pointer-events-none absolute inset-0 hidden flex-col justify-end bg-ink/60 p-5 opacity-0 transition-opacity duration-200 group-hover:opacity-100 group-focus-within:opacity-100 md:flex"
                    aria-hidden="true"
                >
                    <span class="flex items-end justify-between gap-3">
                        <span class="min-w-0">
                            <span class="block font-headline text-headline-sm text-on-ink">{{ $artwork['title'] }}</span>
                            <span class="mt-1 block font-body text-body-sm text-on-ink/85">
                                {{ $artwork['artist'] }} · {{ $artwork['year'] }}
                            </span>
                        </span>
                        <x-icon name="expand" class="h-5 w-5 shrink-0 text-on-ink" />
                    </span>
                </span>
            </span>

            <span class="block px-1 pb-1 pt-3 md:hidden" aria-hidden="true">
                <span class="block font-headline text-base font-semibold leading-snug text-ink">{{ $artwork['title'] }}</span>
                <span class="mt-1 block font-body text-xs text-text-muted">{{ $artwork['artist'] }} · {{ $artwork['year'] }}</span>
            </span>
        </button>
    </article>
@else
    <a
        href="{{ route('gallery.show', $artwork['slug']) }}"
        {{ $attributes->merge(['class' => 'group flex h-full flex-col gap-3 rounded-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent focus-visible:ring-offset-2 focus-visible:ring-offset-bg']) }}
    >
        <div class="relative aspect-[4/3] overflow-hidden rounded-sm bg-surface">
            <img
                src="{{ $artwork['image_url'] }}"
                alt="Karya {{ $artwork['title'] }} oleh {{ $artwork['artist'] }}"
                class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-105"
                loading="lazy"
                decoding="async"
            />

            @if ($showBadge && $artwork['is_featured'])
                <span class="absolute left-3 top-3 inline-flex items-center rounded-full bg-gold px-3 py-1 font-label text-label-sm text-ink">
                    Pilihan
                </span>
            @endif
        </div>

        <div class="min-w-0">
            <h3 class="font-headline text-headline-sm-mobile sm:text-headline-sm text-ink text-balance transition-colors duration-200 group-hover:text-accent">
                {{ $artwork['title'] }}
            </h3>
            <p class="mt-1 font-body text-body-sm text-text-muted">
                {{ $artwork['artist'] }}@if ($showCategory) · {{ $artwork['category'] }}@endif
            </p>
        </div>
    </a>
@endif
