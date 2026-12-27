<x-admin-layout title="Sunting Pengguna">
    <div class="flex flex-col gap-6">
        <header class="flex flex-col gap-2">
            <p class="font-label text-label-sm uppercase tracking-wider text-accent">Manajemen Pengguna</p>
            <h1 class="font-headline text-headline-md-mobile text-ink sm:text-headline-md">Sunting Pengguna</h1>
            <p class="max-w-2xl break-words font-body text-body-md text-text-muted">
                {{ $user->name }} — {{ $user->email }}
            </p>
        </header>

        <div class="rounded-card border border-border bg-surface p-5 shadow-card sm:p-6">
            <form method="POST" action="{{ route('admin.users.update', $user) }}">
                @csrf
                @method('PUT')
                @include('admin.users._form', ['user' => $user])
            </form>
        </div>
    </div>
</x-admin-layout>
