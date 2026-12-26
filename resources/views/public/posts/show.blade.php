@php
    $isAnnouncement = $post['type'] === 'pengumuman';
    $sectionLabel = $isAnnouncement ? 'Pengumuman' : 'Berita';
    $sectionUrl = route('posts.index', $isAnnouncement ? ['type' => 'pengumuman'] : []);
    $allUrl = route('posts.index', $isAnnouncement ? ['type' => 'pengumuman'] : []);
    $metaDescription = \Illuminate\Support\Str::limit($post['excerpt'], 150);
    $typeLabel = $isAnnouncement ? 'Pengumuman' : 'Berita';
@endphp

<x-layout :title="$post['title']" :description="$metaDescription">
    <nav aria-label="Breadcrumb" class="border-b border-border bg-bg">
        <div class="mx-auto flex max-w-[1200px] items-center gap-2 px-4 py-4 font-body text-body-sm text-text-muted sm:px-6">
            <a
                href="{{ $sectionUrl }}"
                class="shrink-0 transition-colors duration-200 hover:text-accent focus-visible:rounded-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent"
            >
                {{ $sectionLabel }}
            </a>
            <span aria-hidden="true" class="shrink-0">/</span>
            <span class="truncate font-medium text-ink" aria-current="page">{{ $post['title'] }}</span>
        </div>
    </nav>

    <article class="bg-bg py-section-md">
        <div class="mx-auto flex max-w-3xl flex-col gap-6 px-4 sm:px-6">
            <div class="flex flex-col gap-3">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="inline-flex items-center rounded-full bg-sand px-3 py-1 font-label text-label-sm text-accent-700">
                        {{ $typeLabel }}
                    </span>
                    <span class="inline-flex items-center rounded-full border border-border bg-surface px-3 py-1 font-label text-label-sm text-text-muted">
                        {{ $post['category'] }}
                    </span>
                </div>

                <h1 class="font-headline text-headline-lg-mobile sm:text-headline-lg text-ink text-balance">
                    {{ $post['title'] }}
                </h1>

                <p class="font-body text-body-sm text-text-muted">
                    Oleh {{ $post['author'] }} ·
                    <time datetime="{{ $post['published_at'] }}">{{ $post['published_label'] }}</time>
                </p>

                @if ($isAnnouncement && $post['expired_label'])
                    <p class="inline-flex self-start items-center gap-2 rounded-card border border-border bg-sand px-3 py-2 font-label text-label-sm text-text">
                        <x-icon name="calendar" class="h-4 w-4 shrink-0 text-accent" />
                        Berlaku s.d. {{ $post['expired_label'] }}
                    </p>
                @endif
            </div>

            <figure class="flex flex-col gap-2">
                <img
                    src="{{ $post['image_url'] }}"
                    alt="{{ $post['title'] }}"
                    class="aspect-video w-full rounded-sm object-cover shadow-card"
                />
                <figcaption class="font-label text-label-sm text-text-muted">
                    {{ $post['excerpt'] }}
                </figcaption>
            </figure>

            <div class="flex flex-col gap-5 font-body text-body-md text-text text-pretty">
                @foreach ($post['content'] as $block)
                    @if (($block['type'] ?? 'paragraph') === 'quote')
                        <blockquote class="border-l-4 border-accent py-1 pl-5 font-headline text-headline-sm text-ink italic">
                            “{{ $block['text'] }}”
                        </blockquote>
                    @else
                        <p>{{ $block['text'] }}</p>
                    @endif
                @endforeach
            </div>

            <div class="flex flex-col gap-3 border-t border-border pt-6 sm:flex-row sm:items-center sm:justify-between">
                <a
                    href="{{ $sectionUrl }}"
                    class="inline-flex min-h-[44px] items-center gap-1.5 self-start font-label text-label-lg text-accent transition-colors duration-200 hover:text-accent-700 focus-visible:rounded-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent"
                >
                    <x-icon name="arrow-left" class="h-4 w-4" />
                    Kembali ke {{ $sectionLabel }}
                </a>

                <a
                    href="{{ route('posts.index') }}"
                    class="inline-flex min-h-[44px] items-center gap-1.5 self-start font-label text-label-lg text-text-muted transition-colors duration-200 hover:text-ink focus-visible:rounded-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent sm:self-auto"
                >
                    Semua Berita &amp; Pengumuman
                </a>
            </div>
        </div>
    </article>

    @if ($relatedPosts->isNotEmpty())
        <section class="bg-sand py-section-md">
            <div class="mx-auto max-w-[1200px] px-4 sm:px-6">
                <div class="mb-8 flex flex-col items-start justify-between gap-4 sm:flex-row sm:items-end sm:gap-6">
                    <x-section-title :title="$isAnnouncement ? 'Pengumuman Lainnya' : 'Berita Terkait'" />

                    <a
                        href="{{ $allUrl }}"
                        class="inline-flex min-h-[44px] shrink-0 items-center gap-1.5 font-label text-label-lg text-accent transition-colors duration-200 hover:text-accent-700 focus-visible:rounded-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent focus-visible:ring-offset-2 focus-visible:ring-offset-sand"
                    >
                        Lihat Semua
                        <x-icon name="arrow-right" class="h-4 w-4" />
                    </a>
                </div>

                <div class="grid grid-cols-1 items-stretch gap-gutter-lg sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($relatedPosts as $relatedPost)
                        <x-post-card :post="$relatedPost" :short-date="true" :show-excerpt="false" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif
</x-layout>
