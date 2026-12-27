<x-admin-layout title="Tulis Konten">
    <div class="flex flex-col gap-6">
        <header class="flex flex-col gap-2">
            <p class="font-label text-label-sm uppercase tracking-wider text-accent">Berita &amp; Pengumuman</p>
            <h1 class="font-headline text-headline-md-mobile text-ink sm:text-headline-md">Tulis Konten Baru</h1>
            <p class="max-w-2xl font-body text-body-md text-text-muted">
                Buat berita atau pengumuman baru untuk ditampilkan di portal publik.
            </p>
        </header>

        <div class="rounded-card border border-border bg-surface p-5 shadow-card sm:p-6">
            <form method="POST" action="{{ route('admin.posts.store') }}" enctype="multipart/form-data">
                @csrf
                @include('admin.posts._form', ['post' => $post])
            </form>
        </div>
    </div>
</x-admin-layout>
