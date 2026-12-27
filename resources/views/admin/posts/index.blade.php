@php
    $typeOptions = [
        '' => 'Semua',
        \App\Models\Post::TYPE_NEWS => 'Berita',
        \App\Models\Post::TYPE_ANNOUNCEMENT => 'Pengumuman',
    ];
@endphp

<x-admin-layout title="Berita & Pengumuman">
    <div class="flex flex-col gap-6">
        <header class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div class="flex flex-col gap-2">
                <p class="font-label text-label-sm uppercase tracking-wider text-accent">Konten Portal</p>
                <h1 class="font-headline text-headline-md-mobile text-ink sm:text-headline-md">Berita &amp; Pengumuman</h1>
                <p class="max-w-2xl font-body text-body-md text-text-muted">
                    Kelola seluruh berita dan pengumuman yang tampil di portal publik.
                </p>
            </div>

            <a
                href="{{ route('admin.posts.create') }}"
                class="inline-flex min-h-[44px] shrink-0 items-center justify-center rounded-card bg-accent px-5 py-2.5 font-label text-label-lg text-on-accent transition-colors duration-200 hover:bg-accent-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent focus-visible:ring-offset-2 focus-visible:ring-offset-bg"
            >
                Tulis Konten
            </a>
        </header>

        <div class="flex flex-wrap items-center gap-2">
            @foreach ($typeOptions as $value => $label)
                @php
                    $isActive = $type === $value;
                @endphp
                <a
                    href="{{ route('admin.posts.index', $value !== '' ? ['type' => $value] : []) }}"
                    @if ($isActive) aria-current="page" @endif
                    class="inline-flex min-h-[40px] items-center rounded-full px-4 py-1.5 font-label text-label-sm transition-colors duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent focus-visible:ring-offset-2 focus-visible:ring-offset-bg {{ $isActive ? 'bg-ink text-on-ink' : 'border border-border bg-surface text-ink hover:bg-sand' }}"
                >
                    {{ $label }}
                </a>
            @endforeach
        </div>

        @if ($posts->isNotEmpty())
            <div class="flex flex-col divide-y divide-border rounded-card border border-border bg-surface shadow-card">
                @foreach ($posts as $post)
                    <article class="flex flex-col gap-3 p-4 sm:p-5">
                        <div class="flex flex-col gap-1.5">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="inline-flex items-center rounded-full bg-sand px-2.5 py-0.5 font-label text-label-sm text-text">
                                    {{ $post->type === \App\Models\Post::TYPE_ANNOUNCEMENT ? 'Pengumuman' : 'Berita' }}
                                </span>
                                <span class="inline-flex items-center rounded-full px-2.5 py-0.5 font-label text-label-sm {{ $post->status === \App\Models\Post::STATUS_PUBLISHED ? 'bg-status-ongoing-bg text-status-ongoing-text' : 'bg-status-ended-bg text-status-ended-text' }}">
                                    {{ $post->status === \App\Models\Post::STATUS_PUBLISHED ? 'Terbit' : 'Draf' }}
                                </span>
                            </div>

                            <h2 class="break-words font-headline text-headline-sm text-ink">
                                {{ $post->title }}
                            </h2>

                            <p class="font-body text-body-sm text-text-muted">
                                Oleh {{ $post->user?->name ?? 'Pengguna' }}
                                · Diperbarui {{ $post->updated_at?->format('d/m/Y H:i') }}
                                @if ($post->published_at !== null)
                                    · Terbit {{ $post->published_at->format('d/m/Y H:i') }}
                                @endif
                            </p>
                        </div>

                        <div class="flex flex-wrap items-center gap-2">
                            <a
                                href="{{ route('admin.posts.edit', $post) }}"
                                class="inline-flex min-h-[40px] items-center rounded-card border border-border bg-surface px-4 py-1.5 font-label text-label-sm text-ink transition-colors duration-200 hover:bg-sand focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent focus-visible:ring-offset-2"
                            >
                                Sunting
                            </a>

                            <form
                                method="POST"
                                action="{{ route('admin.posts.destroy', $post) }}"
                                onsubmit="return confirm('Hapus konten ini? Tindakan ini tidak dapat dibatalkan.');"
                            >
                                @csrf
                                @method('DELETE')
                                <button
                                    type="submit"
                                    class="inline-flex min-h-[40px] items-center rounded-card border border-danger/30 bg-surface px-4 py-1.5 font-label text-label-sm text-danger transition-colors duration-200 hover:bg-red-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-danger focus-visible:ring-offset-2"
                                >
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </article>
                @endforeach
            </div>

            <x-pagination :paginator="$posts" />
        @else
            <div class="rounded-card border border-dashed border-border bg-surface px-4 py-10 text-center">
                <p class="font-body text-body-md text-text-muted">Belum ada konten pada filter ini.</p>
            </div>
        @endif
    </div>
</x-admin-layout>
