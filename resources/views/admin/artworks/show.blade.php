<x-admin-layout title="Detail Karya">
    <div class="flex flex-col gap-6">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="flex flex-col gap-2">
                <p class="font-label text-label-sm uppercase tracking-wider text-accent">Galeri Karya</p>
                <h1 class="break-words font-headline text-headline-md-mobile text-ink sm:text-headline-md">{{ $artwork->title }}</h1>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <a
                    href="{{ route('admin.artworks.edit', $artwork) }}"
                    class="inline-flex min-h-[44px] items-center rounded-card bg-accent px-5 py-2.5 font-label text-label-lg text-on-accent transition-colors duration-200 hover:bg-accent-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent focus-visible:ring-offset-2 focus-visible:ring-offset-bg"
                >
                    Sunting
                </a>
                <a
                    href="{{ route('admin.artworks.index') }}"
                    class="inline-flex min-h-[44px] items-center rounded-card border border-border bg-surface px-5 py-2.5 font-label text-label-lg text-ink transition-colors duration-200 hover:bg-sand focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent focus-visible:ring-offset-2"
                >
                    Kembali
                </a>
            </div>
        </div>

        <section class="grid grid-cols-1 gap-4 rounded-card border border-border bg-surface p-5 shadow-card sm:grid-cols-2 sm:p-6">
            <div class="flex flex-col gap-1">
                <span class="font-label text-label-sm text-text-muted">Perupa / Seniman</span>
                <span class="break-words font-body text-body-md text-ink">{{ $artwork->artist }}</span>
            </div>
            <div class="flex flex-col gap-1">
                <span class="font-label text-label-sm text-text-muted">Kategori</span>
                <span class="font-body text-body-md text-ink">{{ $artwork->category }}</span>
            </div>
            <div class="flex flex-col gap-1">
                <span class="font-label text-label-sm text-text-muted">Tahun</span>
                <span class="font-body text-body-md text-ink">{{ $artwork->year }}</span>
            </div>
            <div class="flex flex-col gap-1">
                <span class="font-label text-label-sm text-text-muted">Status</span>
                <span class="font-body text-body-md text-ink">{{ $artwork->status === \App\Models\Artwork::STATUS_PUBLISHED ? 'Terbit' : 'Draf' }}</span>
            </div>
            <div class="flex flex-col gap-1">
                <span class="font-label text-label-sm text-text-muted">Medium / Teknik</span>
                <span class="break-words font-body text-body-md text-ink">{{ $artwork->medium }}</span>
            </div>
            <div class="flex flex-col gap-1">
                <span class="font-label text-label-sm text-text-muted">Dimensi</span>
                <span class="break-words font-body text-body-md text-ink">{{ $artwork->dimensions ?? '—' }}</span>
            </div>
            <div class="flex flex-col gap-1 sm:col-span-2">
                <span class="font-label text-label-sm text-text-muted">Slug</span>
                <span class="break-all font-body text-body-sm text-ink">{{ $artwork->slug }}</span>
            </div>
            <div class="flex flex-col gap-1 sm:col-span-2">
                <span class="font-label text-label-sm text-text-muted">Deskripsi</span>
                <p class="whitespace-pre-line break-words font-body text-body-md text-ink">{{ $artwork->description }}</p>
            </div>
        </section>

        <section class="flex flex-col gap-3 rounded-card border border-border bg-surface p-5 shadow-card sm:p-6">
            <h2 class="font-headline text-headline-sm text-ink">Pameran yang Menampilkan Karya Ini</h2>

            @if ($artwork->exhibitions->isNotEmpty())
                <ul class="flex flex-col gap-2">
                    @foreach ($artwork->exhibitions as $exhibition)
                        <li class="font-body text-body-md text-ink">
                            {{ $exhibition->title }}
                            <span class="font-body text-body-sm text-text-muted">
                                ({{ $exhibition->start_date?->format('d/m/Y') }}–{{ $exhibition->end_date?->format('d/m/Y') }})
                            </span>
                        </li>
                    @endforeach
                </ul>
            @else
                <p class="font-body text-body-sm text-text-muted">Belum ditautkan ke pameran mana pun.</p>
            @endif
        </section>
    </div>
</x-admin-layout>
