@props([
    'title' => 'Panel Admin',
])

@php
    $user = auth()->user();
    $isAdmin = $user instanceof \App\Models\User && $user->isAdmin();

    $navigation = [
        ['label' => 'Dashboard', 'route' => 'admin.dashboard', 'active' => request()->routeIs('admin.dashboard')],
        ['label' => 'Berita & Pengumuman', 'route' => 'admin.posts.index', 'active' => request()->routeIs('admin.posts.*')],
    ];

    if ($isAdmin) {
        $navigation[] = ['label' => 'Hero Slider', 'route' => 'admin.hero-slides.index', 'active' => request()->routeIs('admin.hero-slides.*')];
        $navigation[] = ['label' => 'Sambutan', 'route' => 'admin.pages.greeting.edit', 'active' => request()->routeIs('admin.pages.greeting.*')];
        $navigation[] = ['label' => 'Visi & Misi', 'route' => 'admin.pages.vision-mission.edit', 'active' => request()->routeIs('admin.pages.vision-mission.*')];
        $navigation[] = ['label' => 'Program Studi', 'route' => 'admin.study-programs.index', 'active' => request()->routeIs('admin.study-programs.*')];
        $navigation[] = ['label' => 'Fasilitas', 'route' => 'admin.facilities.index', 'active' => request()->routeIs('admin.facilities.*')];
        $navigation[] = ['label' => 'Karya', 'route' => 'admin.artworks.index', 'active' => request()->routeIs('admin.artworks.*')];
        $navigation[] = ['label' => 'Pameran', 'route' => 'admin.exhibitions.index', 'active' => request()->routeIs('admin.exhibitions.*')];
        $navigation[] = ['label' => 'Testimoni', 'route' => 'admin.testimonials.index', 'active' => request()->routeIs('admin.testimonials.*')];
        $navigation[] = ['label' => 'Tautan Sistem', 'route' => 'admin.site-links.index', 'active' => request()->routeIs('admin.site-links.*')];
        $navigation[] = ['label' => 'Pengguna', 'route' => 'admin.users.index', 'active' => request()->routeIs('admin.users.*')];
    }
@endphp

<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#1C1917">
    <title>{{ $title }} — Panel Admin INSBUD</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col bg-bg font-body text-text antialiased">
    <a
        href="#konten"
        class="sr-only focus:not-sr-only focus:fixed focus:left-3 focus:top-3 focus:z-[60] focus:inline-flex focus:min-h-[44px] focus:items-center focus:rounded-card focus:bg-ink focus:px-4 focus:font-label focus:text-label-lg focus:text-on-ink focus:outline-none focus:ring-2 focus:ring-accent"
    >
        Lewati ke konten utama
    </a>

    <header class="border-b border-border bg-surface">
        <div class="mx-auto flex max-w-[1200px] flex-wrap items-center justify-between gap-3 px-4 py-3 sm:px-6">
            <a
                href="{{ route('admin.dashboard') }}"
                class="flex items-center gap-2.5 rounded-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent focus-visible:ring-offset-2"
                aria-label="INSBUD — Panel Admin"
            >
                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-sm bg-ink text-on-ink">
                    <x-icon name="logo" class="h-5 w-5" />
                </span>
                <span class="flex flex-col leading-tight">
                    <span class="font-headline text-headline-sm text-ink">INSBUD</span>
                    <span class="font-label text-label-sm text-text-muted">Panel Admin</span>
                </span>
            </a>

            <div class="flex flex-wrap items-center justify-end gap-2">
                <div class="flex flex-col items-end leading-tight">
                    <span class="font-label text-label-lg text-ink">{{ $user?->name }}</span>
                    <span class="font-label text-label-sm text-text-muted">
                        {{ $isAdmin ? 'Admin' : 'Editor' }}
                    </span>
                </div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button
                        type="submit"
                        class="inline-flex min-h-[40px] items-center justify-center rounded-card border border-border bg-surface px-3 py-1.5 font-label text-label-sm text-ink transition-colors duration-200 hover:bg-sand focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent focus-visible:ring-offset-2"
                    >
                        Keluar
                    </button>
                </form>
            </div>
        </div>

        <nav aria-label="Navigasi panel admin" class="mx-auto max-w-[1200px] px-4 pb-3 sm:px-6">
            <div class="flex flex-wrap items-center gap-1.5">
                @foreach ($navigation as $item)
                    <a
                        href="{{ route($item['route']) }}"
                        @if ($item['active']) aria-current="page" @endif
                        class="inline-flex min-h-[40px] items-center rounded-card px-3 py-1.5 font-label text-label-lg transition-colors duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent focus-visible:ring-offset-2 {{ $item['active'] ? 'bg-ink text-on-ink' : 'text-ink hover:bg-sand' }}"
                    >
                        {{ $item['label'] }}
                    </a>
                @endforeach

                <a
                    href="{{ route('home') }}"
                    class="inline-flex min-h-[40px] items-center rounded-card px-3 py-1.5 font-label text-label-sm text-accent transition-colors duration-200 hover:bg-sand focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent focus-visible:ring-offset-2"
                >
                    Lihat Portal
                </a>
            </div>
        </nav>
    </header>

    <main id="konten" class="mx-auto w-full max-w-[1200px] flex-1 px-4 py-8 sm:px-6">
        @if (session('status'))
            <div
                role="status"
                class="mb-6 rounded-card border border-success/30 bg-status-ongoing-bg px-4 py-3 font-body text-body-sm text-status-ongoing-text"
            >
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div
                role="alert"
                class="mb-6 rounded-card border border-danger/30 bg-red-50 px-4 py-3 font-body text-body-sm text-danger"
            >
                <ul class="flex flex-col gap-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{ $slot }}
    </main>
</body>
</html>
