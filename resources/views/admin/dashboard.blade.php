<x-admin-layout title="Dashboard">
    <div class="flex flex-col gap-8">
        <header class="flex flex-col gap-2">
            <p class="font-label text-label-sm uppercase tracking-wider text-accent">Dashboard</p>
            <h1 class="font-headline text-headline-md-mobile text-ink sm:text-headline-md">
                Selamat datang, {{ auth()->user()->name }}
            </h1>
            <p class="max-w-2xl font-body text-body-md text-text-muted">
                @if (auth()->user()->isAdmin())
                    Pantau seluruh konten portal dan kelola pengguna, karya, berita, serta pengumuman dari satu tempat.
                @else
                    Kelola berita dan pengumuman portal. Modul lain hanya dapat diakses oleh admin.
                @endif
            </p>
        </header>

        @if (auth()->user()->isAdmin() && $stats !== null)
            <section aria-labelledby="ringkasan-konten" class="flex flex-col gap-4">
                <h2 id="ringkasan-konten" class="font-headline text-headline-sm text-ink">Ringkasan Konten</h2>

                <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-6">
                    @foreach ($stats as $stat)
                        <div class="flex flex-col gap-1 rounded-card border border-border bg-surface p-4 shadow-card">
                            <span class="font-label text-label-sm text-text-muted">{{ $stat['label'] }}</span>
                            <span class="font-headline text-headline-md text-ink">{{ $stat['value'] }}</span>
                        </div>
                    @endforeach
                </div>
            </section>
        @else
            <section aria-labelledby="ringkasan-konten" class="flex flex-col gap-4">
                <h2 id="ringkasan-konten" class="font-headline text-headline-sm text-ink">Ringkasan Berita &amp; Pengumuman</h2>

                <div class="grid grid-cols-2 gap-4 sm:max-w-md">
                    <div class="flex flex-col gap-1 rounded-card border border-border bg-surface p-4 shadow-card">
                        <span class="font-label text-label-sm text-text-muted">Berita</span>
                        <span class="font-headline text-headline-md text-ink">{{ $postSummary['berita'] }}</span>
                    </div>
                    <div class="flex flex-col gap-1 rounded-card border border-border bg-surface p-4 shadow-card">
                        <span class="font-label text-label-sm text-text-muted">Pengumuman</span>
                        <span class="font-headline text-headline-md text-ink">{{ $postSummary['pengumuman'] }}</span>
                    </div>
                </div>
            </section>
        @endif

        <section aria-labelledby="aktivitas-terbaru" class="flex flex-col gap-4">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <h2 id="aktivitas-terbaru" class="font-headline text-headline-sm text-ink">5 Aktivitas Terbaru</h2>
                <a
                    href="{{ route('admin.posts.index') }}"
                    class="inline-flex min-h-[40px] items-center rounded-card border border-border bg-surface px-4 py-1.5 font-label text-label-sm text-ink transition-colors duration-200 hover:bg-sand focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent focus-visible:ring-offset-2"
                >
                    Kelola Berita &amp; Pengumuman
                </a>
            </div>

            @if ($latestPosts->isNotEmpty())
                <div class="flex flex-col divide-y divide-border rounded-card border border-border bg-surface shadow-card">
                    @foreach ($latestPosts as $post)
                        <article class="flex flex-col gap-2 p-4 sm:flex-row sm:items-center sm:justify-between sm:gap-4">
                            <div class="flex min-w-0 flex-col gap-1">
                                <a
                                    href="{{ route('admin.posts.edit', $post) }}"
                                    class="break-words font-label text-label-lg text-ink transition-colors duration-200 hover:text-accent focus-visible:rounded-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent focus-visible:ring-offset-2"
                                >
                                    {{ $post->title }}
                                </a>
                                <span class="font-body text-body-sm text-text-muted">
                                    {{ $post->type === \App\Models\Post::TYPE_ANNOUNCEMENT ? 'Pengumuman' : 'Berita' }}
                                    · Diperbarui {{ $post->updated_at?->format('d/m/Y H:i') }}
                                    @if ($post->user !== null)
                                        · oleh {{ $post->user->name }}
                                    @endif
                                </span>
                            </div>

                            <span class="inline-flex shrink-0 items-center self-start rounded-full bg-sand px-3 py-1 font-label text-label-sm text-text sm:self-auto">
                                {{ $post->status === \App\Models\Post::STATUS_PUBLISHED ? 'Terbit' : 'Draf' }}
                            </span>
                        </article>
                    @endforeach
                </div>
            @else
                <div class="rounded-card border border-dashed border-border bg-surface px-4 py-8 text-center font-body text-body-sm text-text-muted">
                    Belum ada aktivitas konten. Mulai dengan membuat berita atau pengumuman baru.
                </div>
            @endif
        </section>
    </div>
</x-admin-layout>
