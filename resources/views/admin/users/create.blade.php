<x-admin-layout title="Tambah Pengguna">
    <div class="flex flex-col gap-6">
        <header class="flex flex-col gap-2">
            <p class="font-label text-label-sm uppercase tracking-wider text-accent">Manajemen Pengguna</p>
            <h1 class="font-headline text-headline-md-mobile text-ink sm:text-headline-md">Tambah Pengguna Baru</h1>
            <p class="max-w-2xl font-body text-body-md text-text-muted">
                Buat akun admin atau editor baru. Akun tidak dapat didaftarkan melalui halaman publik.
            </p>
        </header>

        <div class="rounded-card border border-border bg-surface p-5 shadow-card sm:p-6">
            <form method="POST" action="{{ route('admin.users.store') }}">
                @csrf
                @include('admin.users._form', ['user' => $user])
            </form>
        </div>
    </div>
</x-admin-layout>
