<x-admin-layout title="Tambah Tautan">
    <div class="flex flex-col gap-6">
        <header class="flex flex-col gap-2">
            <p class="font-label text-label-sm uppercase tracking-wider text-accent">Tautan Sistem Informasi</p>
            <h1 class="font-headline text-headline-md-mobile text-ink sm:text-headline-md">Tambah Tautan Baru</h1>
            <p class="max-w-2xl font-body text-body-md text-text-muted">
                Tambahkan tautan sistem informasi baru untuk footer portal publik.
            </p>
        </header>

        <div class="rounded-card border border-border bg-surface p-5 shadow-card sm:p-6">
            <form method="POST" action="{{ route('admin.site-links.store') }}">
                @csrf
                @include('admin.site-links._form', ['link' => $link])
            </form>
        </div>
    </div>
</x-admin-layout>
