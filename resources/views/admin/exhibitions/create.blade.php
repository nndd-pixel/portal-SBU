<x-admin-layout title="Tambah Pameran">
    <div class="flex flex-col gap-6">
        <header class="flex flex-col gap-2">
            <p class="font-label text-label-sm uppercase tracking-wider text-accent">Agenda Pameran</p>
            <h1 class="font-headline text-headline-md-mobile text-ink sm:text-headline-md">Tambah Pameran Baru</h1>
            <p class="max-w-2xl font-body text-body-md text-text-muted">
                Jadwalkan pameran baru beserta poster dan karya yang akan dipamerkan.
            </p>
        </header>

        <div class="rounded-card border border-border bg-surface p-5 shadow-card sm:p-6">
            <form method="POST" action="{{ route('admin.exhibitions.store') }}" enctype="multipart/form-data">
                @csrf
                @include('admin.exhibitions._form', ['exhibition' => $exhibition, 'artworks' => $artworks, 'artworkIds' => []])
            </form>
        </div>
    </div>
</x-admin-layout>
