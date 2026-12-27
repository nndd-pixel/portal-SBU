<x-admin-layout title="Sambutan Pimpinan">
    <div class="flex flex-col gap-6">
        <header class="flex flex-col gap-2">
            <p class="font-label text-label-sm uppercase tracking-wider text-accent">Halaman Profil</p>
            <h1 class="font-headline text-headline-md-mobile text-ink sm:text-headline-md">Sambutan Pimpinan</h1>
            <p class="max-w-2xl font-body text-body-md text-text-muted">
                Perbarui nama, jabatan, foto, dan teks sambutan pimpinan yang tampil di beranda dan halaman profil.
            </p>
        </header>

        <div class="rounded-card border border-border bg-surface p-5 shadow-card sm:p-6">
            <form method="POST" action="{{ route('admin.pages.greeting.update') }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 gap-5 lg:grid-cols-2">
                    <div class="flex flex-col gap-1.5">
                        <label for="leader_name" class="font-label text-label-lg text-ink">Nama Pimpinan</label>
                        <input
                            id="leader_name"
                            name="leader_name"
                            type="text"
                            value="{{ old('leader_name', $page->leader_name) }}"
                            required
                            maxlength="255"
                            class="h-11 w-full rounded-sm border border-border bg-bg px-3 text-body-sm text-ink placeholder:text-text-muted focus:border-accent focus:outline-none focus:ring-1 focus:ring-accent"
                        />
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label for="leader_position" class="font-label text-label-lg text-ink">Jabatan</label>
                        <input
                            id="leader_position"
                            name="leader_position"
                            type="text"
                            value="{{ old('leader_position', $page->leader_position) }}"
                            required
                            maxlength="255"
                            class="h-11 w-full rounded-sm border border-border bg-bg px-3 text-body-sm text-ink placeholder:text-text-muted focus:border-accent focus:outline-none focus:ring-1 focus:ring-accent"
                        />
                    </div>

                    <div class="flex flex-col gap-1.5 lg:col-span-2">
                        <label for="image" class="font-label text-label-lg text-ink">Foto <span class="font-body text-body-sm text-text-muted">(jpg, png, webp; maks. 2 MB; kosongkan jika tidak diubah)</span></label>
                        <input
                            id="image"
                            name="image"
                            type="file"
                            accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                            class="block w-full rounded-sm border border-border bg-bg px-3 py-2.5 text-body-sm text-ink file:mr-3 file:rounded-sm file:border-0 file:bg-sand file:px-3 file:py-1.5 file:font-label file:text-label-sm file:text-ink focus:border-accent focus:outline-none focus:ring-1 focus:ring-accent"
                        />
                        @if ($page->image)
                            <span class="break-all font-body text-body-sm text-text-muted">Foto saat ini: {{ $page->image }}</span>
                        @endif
                    </div>

                    <div class="flex flex-col gap-1.5 lg:col-span-2">
                        <label for="content" class="font-label text-label-lg text-ink">Teks Sambutan</label>
                        <textarea
                            id="content"
                            name="content"
                            rows="12"
                            required
                            class="w-full rounded-sm border border-border bg-bg px-3 py-2.5 text-body-sm leading-relaxed text-ink placeholder:text-text-muted focus:border-accent focus:outline-none focus:ring-1 focus:ring-accent"
                        >{{ old('content', $page->content) }}</textarea>
                        <p class="font-body text-body-sm text-text-muted">
                            Pisahkan setiap paragraf dengan baris kosong. Jika terdapat tiga paragraf atau lebih, paragraf terakhir ditampilkan sebagai kutipan pimpinan.
                        </p>
                    </div>
                </div>

                <div class="mt-6 flex flex-wrap items-center gap-3">
                    <button
                        type="submit"
                        class="inline-flex min-h-[44px] items-center justify-center rounded-card bg-accent px-6 py-2.5 font-label text-label-lg text-on-accent transition-colors duration-200 hover:bg-accent-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent focus-visible:ring-offset-2 focus-visible:ring-offset-bg"
                    >
                        Simpan Sambutan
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
