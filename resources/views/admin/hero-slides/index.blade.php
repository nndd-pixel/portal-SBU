<x-admin-layout title="Hero Slider">
    <div class="flex flex-col gap-6">
        <header class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div class="flex flex-col gap-2">
                <p class="font-label text-label-sm uppercase tracking-wider text-accent">Beranda</p>
                <h1 class="font-headline text-headline-md-mobile text-ink sm:text-headline-md">Hero Slider</h1>
                <p class="max-w-2xl font-body text-body-md text-text-muted">
                    Kelola slide utama yang tampil di bagian atas beranda portal.
                </p>
            </div>

            <a
                href="{{ route('admin.hero-slides.create') }}"
                class="inline-flex min-h-[44px] shrink-0 items-center justify-center rounded-card bg-accent px-5 py-2.5 font-label text-label-lg text-on-accent transition-colors duration-200 hover:bg-accent-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent focus-visible:ring-offset-2 focus-visible:ring-offset-bg"
            >
                Tambah Slide
            </a>
        </header>

        <form method="GET" action="{{ route('admin.hero-slides.index') }}" role="search" class="w-full max-w-sm">
            <label for="hero-search" class="sr-only">Cari slide berdasarkan judul</label>
            <div class="relative">
                <input
                    id="hero-search"
                    type="search"
                    name="q"
                    value="{{ $search }}"
                    placeholder="Cari judul slide..."
                    class="h-11 w-full rounded-sm border border-border bg-surface pl-10 pr-4 text-body-sm text-ink placeholder:text-text-muted focus:border-accent focus:outline-none focus:ring-1 focus:ring-accent"
                />
                <x-icon name="search" class="pointer-events-none absolute left-3 top-1/2 h-5 w-5 -translate-y-1/2 text-text-muted" />
            </div>
        </form>

        @if ($slides->isNotEmpty())
            <div class="flex flex-col divide-y divide-border rounded-card border border-border bg-surface shadow-card">
                @foreach ($slides as $slide)
                    <article class="flex flex-col gap-4 p-4 sm:flex-row sm:items-start sm:justify-between sm:p-5">
                        <div class="flex min-w-0 flex-col gap-3 sm:flex-row sm:items-start">
                            <x-media-image
                                :path="$slide->image"
                                :alt="$slide->title"
                                class="h-24 w-full rounded-sm object-cover sm:w-40"
                            />
                            <div class="flex min-w-0 flex-col gap-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="inline-flex items-center rounded-full bg-sand px-2.5 py-0.5 font-label text-label-sm text-text">
                                        Urutan {{ $slide->sort_order }}
                                    </span>
                                    <span class="inline-flex items-center rounded-full px-2.5 py-0.5 font-label text-label-sm {{ $slide->is_active ? 'bg-status-ongoing-bg text-status-ongoing-text' : 'bg-status-ended-bg text-status-ended-text' }}">
                                        {{ $slide->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </div>
                                <h2 class="break-words font-headline text-headline-sm text-ink">{{ $slide->title }}</h2>
                                @if ($slide->subtitle)
                                    <p class="line-clamp-2 break-words font-body text-body-sm text-text-muted">{{ $slide->subtitle }}</p>
                                @endif
                                @if ($slide->link)
                                    <p class="break-all font-body text-body-sm text-text-muted">Tautan: {{ $slide->link }}</p>
                                @endif
                            </div>
                        </div>

                        <div class="flex flex-wrap items-center gap-2">
                            <a
                                href="{{ route('admin.hero-slides.edit', $slide) }}"
                                class="inline-flex min-h-[40px] items-center rounded-card border border-border bg-surface px-4 py-1.5 font-label text-label-sm text-ink transition-colors duration-200 hover:bg-sand focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent focus-visible:ring-offset-2"
                            >
                                Sunting
                            </a>
                            <form
                                method="POST"
                                action="{{ route('admin.hero-slides.destroy', $slide) }}"
                                onsubmit="return confirm('Hapus slide ini? Tindakan ini tidak dapat dibatalkan.');"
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

            <x-pagination :paginator="$slides" />
        @else
            <div class="rounded-card border border-dashed border-border bg-surface px-4 py-10 text-center">
                <p class="font-body text-body-md text-text-muted">Slide tidak ditemukan.</p>
            </div>
        @endif
    </div>
</x-admin-layout>
