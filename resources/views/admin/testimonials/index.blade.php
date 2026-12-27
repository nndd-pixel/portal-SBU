<x-admin-layout title="Testimoni">
    <div class="flex flex-col gap-6">
        <header class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div class="flex flex-col gap-2">
                <p class="font-label text-label-sm uppercase tracking-wider text-accent">Konten Portal</p>
                <h1 class="font-headline text-headline-md-mobile text-ink sm:text-headline-md">Testimoni</h1>
                <p class="max-w-2xl font-body text-body-md text-text-muted">
                    Kelola kutipan testimoni sivitas dan alumni yang tampil di beranda.
                </p>
            </div>

            <a
                href="{{ route('admin.testimonials.create') }}"
                class="inline-flex min-h-[44px] shrink-0 items-center justify-center rounded-card bg-accent px-5 py-2.5 font-label text-label-lg text-on-accent transition-colors duration-200 hover:bg-accent-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent focus-visible:ring-offset-2 focus-visible:ring-offset-bg"
            >
                Tambah Testimoni
            </a>
        </header>

        <form method="GET" action="{{ route('admin.testimonials.index') }}" role="search" class="w-full max-w-sm">
            <label for="testimonial-search" class="sr-only">Cari testimoni berdasarkan nama atau status</label>
            <div class="relative">
                <input
                    id="testimonial-search"
                    type="search"
                    name="q"
                    value="{{ $search }}"
                    placeholder="Cari nama atau status..."
                    class="h-11 w-full rounded-sm border border-border bg-surface pl-10 pr-4 text-body-sm text-ink placeholder:text-text-muted focus:border-accent focus:outline-none focus:ring-1 focus:ring-accent"
                />
                <x-icon name="search" class="pointer-events-none absolute left-3 top-1/2 h-5 w-5 -translate-y-1/2 text-text-muted" />
            </div>
        </form>

        @if ($testimonials->isNotEmpty())
            <div class="flex flex-col divide-y divide-border rounded-card border border-border bg-surface shadow-card">
                @foreach ($testimonials as $testimonial)
                    <article class="flex flex-col gap-4 p-4 sm:flex-row sm:items-start sm:justify-between sm:p-5">
                        <div class="flex min-w-0 flex-col gap-3 sm:flex-row sm:items-start">
                            <x-media-image
                                :path="$testimonial->photo"
                                :alt="$testimonial->name"
                                class="h-16 w-16 shrink-0 rounded-full object-cover"
                            />
                            <div class="flex min-w-0 flex-col gap-1">
                                <h2 class="break-words font-headline text-headline-sm text-ink">{{ $testimonial->name }}</h2>
                                <p class="font-body text-body-sm text-text-muted">{{ $testimonial->status }}</p>
                                <p class="line-clamp-3 max-w-2xl font-body text-body-sm italic text-text">{{ $testimonial->content }}</p>
                            </div>
                        </div>

                        <div class="flex flex-wrap items-center gap-2">
                            <a
                                href="{{ route('admin.testimonials.edit', $testimonial) }}"
                                class="inline-flex min-h-[40px] items-center rounded-card border border-border bg-surface px-4 py-1.5 font-label text-label-sm text-ink transition-colors duration-200 hover:bg-sand focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent focus-visible:ring-offset-2"
                            >
                                Sunting
                            </a>

                            <form
                                method="POST"
                                action="{{ route('admin.testimonials.destroy', $testimonial) }}"
                                onsubmit="return confirm('Hapus testimoni ini? Tindakan ini tidak dapat dibatalkan.');"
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

            <x-pagination :paginator="$testimonials" />
        @else
            <div class="rounded-card border border-dashed border-border bg-surface px-4 py-10 text-center">
                <p class="font-body text-body-md text-text-muted">Testimoni tidak ditemukan.</p>
            </div>
        @endif
    </div>
</x-admin-layout>
