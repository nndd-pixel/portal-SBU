@props([
    'post',
    'shortDate' => false,
    'showExcerpt' => true,
])

@php
    $isAnnouncement = $post['type'] === 'pengumuman';
    $dateLabel = $shortDate ? $post['published_short'] : $post['published_label'];
    $ctaLabel = $isAnnouncement ? 'Lihat pengumuman' : 'Baca selengkapnya';
    $url = route('posts.show', $post['slug']);
@endphp

<article {{ $attributes->merge(['class' => 'group flex h-full flex-col overflow-hidden rounded-card border border-border bg-surface shadow-card transition-shadow duration-200 hover:shadow-card-hover']) }}>
    <a
        href="{{ $url }}"
        class="block aspect-video w-full overflow-hidden bg-sand focus-visible:outline-none"
        tabindex="-1"
        aria-hidden="true"
    >
        <img
            src="{{ $post['image_url'] }}"
            alt=""
            class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-[1.03]"
            loading="lazy"
            decoding="async"
        />
    </a>

    <div class="flex flex-1 flex-col gap-2 p-5">
        <div class="flex flex-wrap items-center gap-2">
            <span class="font-label text-label-sm text-text-muted">
                <time datetime="{{ $post['published_at'] }}">{{ $dateLabel }}</time>
            </span>

            @if ($isAnnouncement)
                <span class="inline-flex items-center rounded-full bg-sand px-2.5 py-0.5 font-label text-label-sm text-accent-700">
                    Pengumuman
                </span>
            @endif
        </div>

        <h3 class="font-headline text-headline-sm-mobile sm:text-headline-sm text-ink text-balance">
            <a
                href="{{ $url }}"
                class="transition-colors duration-200 hover:text-accent focus-visible:rounded-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent"
            >
                {{ $post['title'] }}
            </a>
        </h3>

        @if ($showExcerpt)
            <p class="line-clamp-3 flex-1 font-body text-body-sm text-text-muted">
                {{ $post['excerpt'] }}
            </p>
        @endif

        <a
            href="{{ $url }}"
            class="mt-auto inline-flex items-center gap-1 self-start pt-2 font-label text-label-lg text-accent transition-colors duration-200 hover:text-accent-700 focus-visible:rounded-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent"
        >
            {{ $ctaLabel }}
            <x-icon name="arrow-right" class="h-4 w-4" />
        </a>
    </div>
</article>
