@php
    $activeNav = view()->shared('navActive');
    $searchValue = request()->routeIs('gallery.index') ? (string) request()->query('q', '') : '';
@endphp

<header
    x-data="{ menuOpen: false }"
    @keydown.escape.window="menuOpen = false"
    @resize.window="if (window.innerWidth >= 1024) menuOpen = false"
    class="sticky top-0 z-40 h-[72px] border-b border-border bg-bg"
>
    <div class="mx-auto flex h-full max-w-[1200px] items-center justify-between gap-3 px-4 sm:px-6 lg:gap-4 xl:gap-5">
        <a
            href="{{ route('home') }}"
            class="flex shrink-0 items-center gap-2.5 rounded-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent focus-visible:ring-offset-2 sm:gap-3"
            aria-label="{{ $site['name'] }} — Beranda"
        >
            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-sm bg-ink text-on-ink">
                <x-icon name="logo" class="h-6 w-6" />
            </span>
            <span class="flex flex-col leading-tight">
                <span class="font-headline text-headline-sm text-ink tracking-tight">{{ $site['name'] }}</span>
                <span class="font-label text-label-sm text-text-muted">{{ $site['tagline'] }}</span>
            </span>
        </a>

        <nav aria-label="Navigasi utama" class="hidden min-w-0 items-center gap-3 lg:flex xl:gap-5">
            @foreach ($site['navigation'] as $item)
                @php
                    $isActive = $activeNav === $item['key'];
                @endphp

                <a
                    href="{{ route($item['route'], $item['query'] ?? []) }}"
                    @if ($isActive) aria-current="page" @endif
                    class="whitespace-nowrap py-1 transition-colors duration-200 focus-visible:rounded-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent focus-visible:ring-offset-2 {{ $isActive ? 'border-b-2 border-accent font-label text-label-lg text-accent' : 'font-body text-body-sm text-ink hover:text-accent' }}"
                >
                    {{ $item['label'] }}
                </a>
            @endforeach
        </nav>

        <form
            role="search"
            method="GET"
            action="{{ route('gallery.index') }}"
            class="relative hidden w-40 shrink-0 lg:block xl:w-52"
        >
            <label for="portal-search" class="sr-only">Cari karya di galeri INSBUD</label>
            <input
                id="portal-search"
                type="search"
                name="q"
                value="{{ $searchValue }}"
                placeholder="Cari karya, agenda..."
                enterkeyhint="search"
                class="h-10 w-full rounded-sm border border-border bg-surface pl-9 pr-3 text-body-sm text-ink placeholder:text-text-muted focus:border-accent focus:outline-none focus:ring-1 focus:ring-accent"
            />
            <x-icon name="search" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-text-muted" />
        </form>

        <div class="flex items-center gap-1.5 lg:hidden">
            <button
                type="button"
                @click="menuOpen = true; $nextTick(() => $refs.mobileSearch?.focus())"
                class="inline-flex h-11 w-11 items-center justify-center rounded-card text-ink transition-colors duration-200 hover:bg-sand focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent"
                aria-label="Cari di portal"
                aria-controls="mobile-navigation"
                :aria-expanded="menuOpen.toString()"
            >
                <x-icon name="search" class="h-5 w-5" />
            </button>
            <button
                type="button"
                @click="menuOpen = ! menuOpen"
                class="inline-flex h-11 w-11 items-center justify-center rounded-card text-ink transition-colors duration-200 hover:bg-sand focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent"
                aria-label="Buka menu navigasi"
                aria-controls="mobile-navigation"
                :aria-expanded="menuOpen.toString()"
            >
                <x-icon name="menu" x-show="! menuOpen" class="h-6 w-6" />
                <x-icon name="close" x-show="menuOpen" x-cloak class="h-6 w-6" />
            </button>
        </div>
    </div>

    <div
        id="mobile-navigation"
        x-show="menuOpen"
        x-cloak
        x-transition.origin.top.opacity.duration.200ms
        class="absolute inset-x-0 top-full border-b border-border bg-bg shadow-card-hover lg:hidden"
    >
        <div class="mx-auto flex max-h-[calc(100vh-72px)] max-w-[1200px] flex-col gap-1 overflow-y-auto px-4 py-4 sm:px-6">
            <form role="search" method="GET" action="{{ route('gallery.index') }}" class="relative mb-3">
                <label for="mobile-search" class="sr-only">Cari karya di galeri INSBUD</label>
                <input
                    id="mobile-search"
                    x-ref="mobileSearch"
                    type="search"
                    name="q"
                    value="{{ $searchValue }}"
                    placeholder="Cari karya, agenda..."
                    enterkeyhint="search"
                    class="h-11 w-full rounded-sm border border-border bg-surface pl-10 pr-4 text-body-sm text-ink placeholder:text-text-muted focus:border-accent focus:outline-none focus:ring-1 focus:ring-accent"
                />
                <x-icon name="search" class="pointer-events-none absolute left-3 top-1/2 h-5 w-5 -translate-y-1/2 text-text-muted" />
            </form>

            <nav aria-label="Navigasi seluler" class="flex flex-col">
                @foreach ($site['navigation'] as $item)
                    @php
                        $isActive = $activeNav === $item['key'];
                    @endphp

                    <a
                        href="{{ route($item['route'], $item['query'] ?? []) }}"
                        @click="menuOpen = false"
                        @if ($isActive) aria-current="page" @endif
                        class="flex min-h-[44px] items-center rounded-sm px-3 font-label text-label-lg transition-colors duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent {{ $isActive ? 'bg-sand text-accent' : 'text-ink hover:bg-sand' }}"
                    >
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </nav>
        </div>
    </div>
</header>
