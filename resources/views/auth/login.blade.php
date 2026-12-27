<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#1C1917">
    <title>Masuk Panel Admin — Institut Seni dan Budaya Nusantara (INSBUD)</title>
    <meta name="description" content="Halaman masuk pengelola portal resmi Institut Seni dan Budaya Nusantara (INSBUD).">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col bg-bg font-body text-text antialiased">
    <main id="konten" class="flex flex-1 items-center justify-center px-4 py-12 sm:px-6">
        <div class="w-full max-w-md">
            <div class="mb-6 flex flex-col items-center gap-3 text-center">
                <a
                    href="{{ route('home') }}"
                    class="flex items-center gap-3 rounded-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent focus-visible:ring-offset-2"
                    aria-label="INSBUD — Kembali ke portal publik"
                >
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-sm bg-ink text-on-ink">
                        <x-icon name="logo" class="h-6 w-6" />
                    </span>
                    <span class="flex flex-col text-left leading-tight">
                        <span class="font-headline text-headline-sm text-ink">INSBUD</span>
                        <span class="font-label text-label-sm text-text-muted">Panel Admin</span>
                    </span>
                </a>
            </div>

            <div class="rounded-card border border-border bg-surface p-6 shadow-card sm:p-8">
                <div class="mb-6 flex flex-col gap-2">
                    <h1 class="font-headline text-headline-md-mobile text-ink sm:text-headline-md">Masuk ke Panel Admin</h1>
                    <p class="font-body text-body-sm text-text-muted">
                        Gunakan akun admin atau editor yang terdaftar untuk mengelola konten portal.
                    </p>
                </div>

                @if (session('status'))
                    <div
                        role="status"
                        class="mb-5 rounded-card border border-success/30 bg-status-ongoing-bg px-4 py-3 font-body text-body-sm text-status-ongoing-text"
                    >
                        {{ session('status') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div
                        role="alert"
                        class="mb-5 rounded-card border border-danger/30 bg-red-50 px-4 py-3 font-body text-body-sm text-danger"
                    >
                        <ul class="flex flex-col gap-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('login.store') }}" class="flex flex-col gap-4" novalidate>
                    @csrf

                    <div class="flex flex-col gap-1.5">
                        <label for="email" class="font-label text-label-lg text-ink">Email</label>
                        <input
                            id="email"
                            name="email"
                            type="email"
                            value="{{ old('email') }}"
                            required
                            autofocus
                            autocomplete="username"
                            placeholder="nama@insbud.ac.id"
                            class="h-11 w-full rounded-sm border border-border bg-bg px-3 text-body-sm text-ink placeholder:text-text-muted focus:border-accent focus:outline-none focus:ring-1 focus:ring-accent"
                        />
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label for="password" class="font-label text-label-lg text-ink">Kata sandi</label>
                        <input
                            id="password"
                            name="password"
                            type="password"
                            required
                            autocomplete="current-password"
                            placeholder="Masukkan kata sandi"
                            class="h-11 w-full rounded-sm border border-border bg-bg px-3 text-body-sm text-ink placeholder:text-text-muted focus:border-accent focus:outline-none focus:ring-1 focus:ring-accent"
                        />
                    </div>

                    <label for="remember" class="flex min-h-[44px] cursor-pointer items-center gap-2.5 font-body text-body-sm text-text">
                        <input
                            id="remember"
                            name="remember"
                            type="checkbox"
                            value="1"
                            @checked(old('remember'))
                            class="h-4 w-4 rounded-sm border-border text-accent focus:ring-accent"
                        />
                        Ingat saya di perangkat ini
                    </label>

                    <button
                        type="submit"
                        class="inline-flex min-h-[44px] items-center justify-center rounded-card bg-accent px-6 py-2.5 font-label text-label-lg text-on-accent transition-colors duration-200 hover:bg-accent-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent focus-visible:ring-offset-2 focus-visible:ring-offset-surface"
                    >
                        Masuk
                    </button>
                </form>

                <p class="mt-6 border-t border-border pt-4 font-body text-body-sm text-text-muted">
                    Tidak ada pendaftaran publik. Akun pengelola dibuat oleh administrator.
                </p>
            </div>

            <div class="mt-6 flex justify-center">
                <a
                    href="{{ route('home') }}"
                    class="inline-flex min-h-[44px] items-center gap-1.5 rounded-sm font-label text-label-sm text-accent transition-colors duration-200 hover:text-accent-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent focus-visible:ring-offset-2"
                >
                    <x-icon name="arrow-left" class="h-4 w-4" />
                    Kembali ke portal publik
                </a>
            </div>
        </div>
    </main>
</body>
</html>
