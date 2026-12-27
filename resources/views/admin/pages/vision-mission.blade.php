<x-admin-layout title="Visi & Misi">
    <div class="flex flex-col gap-6">
        <header class="flex flex-col gap-2">
            <p class="font-label text-label-sm uppercase tracking-wider text-accent">Halaman Profil</p>
            <h1 class="font-headline text-headline-md-mobile text-ink sm:text-headline-md">Visi &amp; Misi</h1>
            <p class="max-w-2xl font-body text-body-md text-text-muted">
                Perbarui isi halaman visi dan misi institusi yang tampil di halaman profil publik.
            </p>
        </header>

        <div class="rounded-card border border-border bg-surface p-5 shadow-card sm:p-6">
            <form method="POST" action="{{ route('admin.pages.vision-mission.update') }}">
                @csrf
                @method('PUT')

                <div class="flex flex-col gap-5">
                    <div class="flex flex-col gap-1.5">
                        <label for="title" class="font-label text-label-lg text-ink">Judul Halaman</label>
                        <input
                            id="title"
                            name="title"
                            type="text"
                            value="{{ old('title', $page->title ?: 'Visi dan Misi') }}"
                            required
                            maxlength="255"
                            class="h-11 w-full rounded-sm border border-border bg-bg px-3 text-body-sm text-ink placeholder:text-text-muted focus:border-accent focus:outline-none focus:ring-1 focus:ring-accent"
                        />
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label for="content" class="font-label text-label-lg text-ink">Isi Visi dan Misi</label>
                        <textarea
                            id="content"
                            name="content"
                            rows="16"
                            required
                            class="w-full rounded-sm border border-border bg-bg px-3 py-2.5 text-body-sm leading-relaxed text-ink placeholder:text-text-muted focus:border-accent focus:outline-none focus:ring-1 focus:ring-accent"
                        >{{ old('content', $page->content) }}</textarea>
                        <div class="rounded-card border border-border bg-bg p-4 font-body text-body-sm text-text-muted">
                            <p class="font-label text-label-sm text-ink">Format yang disarankan:</p>
                            <pre class="mt-2 whitespace-pre-wrap font-body text-body-sm">Visi:

Tuliskan pernyataan visi di sini.

Misi:

1. Tuliskan misi pertama.
2. Tuliskan misi kedua.</pre>
                        </div>
                    </div>
                </div>

                <div class="mt-6 flex flex-wrap items-center gap-3">
                    <button
                        type="submit"
                        class="inline-flex min-h-[44px] items-center justify-center rounded-card bg-accent px-6 py-2.5 font-label text-label-lg text-on-accent transition-colors duration-200 hover:bg-accent-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent focus-visible:ring-offset-2 focus-visible:ring-offset-bg"
                    >
                        Simpan Visi &amp; Misi
                    </button>
                    <a
                        href="{{ route('admin.dashboard') }}"
                        class="inline-flex min-h-[44px] items-center justify-center rounded-card border border-border bg-surface px-6 py-2.5 font-label text-label-lg text-ink transition-colors duration-200 hover:bg-sand focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent focus-visible:ring-offset-2"
                    >
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</x-admin-layout>
