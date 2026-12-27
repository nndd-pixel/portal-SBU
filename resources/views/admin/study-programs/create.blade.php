<x-admin-layout title="Tambah Program Studi">
    <div class="flex flex-col gap-6">
        <header class="flex flex-col gap-2">
            <p class="font-label text-label-sm uppercase tracking-wider text-accent">Program Studi</p>
            <h1 class="font-headline text-headline-md-mobile text-ink sm:text-headline-md">Tambah Program Studi Baru</h1>
            <p class="max-w-2xl font-body text-body-md text-text-muted">
                Tambahkan program studi baru untuk ditampilkan di portal publik.
            </p>
        </header>

        <div class="rounded-card border border-border bg-surface p-5 shadow-card sm:p-6">
            <form method="POST" action="{{ route('admin.study-programs.store') }}" enctype="multipart/form-data">
                @csrf
                @include('admin.study-programs._form', ['program' => $program])
            </form>
        </div>
    </div>
</x-admin-layout>
