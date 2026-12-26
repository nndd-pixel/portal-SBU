<footer class="bg-ink text-on-ink">
    <div class="mx-auto grid max-w-[1200px] grid-cols-1 gap-gutter-lg px-4 py-12 sm:grid-cols-2 sm:px-6 sm:py-16 lg:grid-cols-12 lg:gap-gutter-xl">
        <div class="flex flex-col gap-4 sm:col-span-2 lg:col-span-4">
            <a
                href="{{ route('home') }}"
                class="flex items-center gap-3 self-start rounded-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent focus-visible:ring-offset-2 focus-visible:ring-offset-ink"
                aria-label="{{ $site['name'] }} — Beranda"
            >
                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-sm bg-accent text-on-accent">
                    <x-icon name="logo" class="h-5 w-5" />
                </span>
                <span class="font-headline text-headline-sm text-on-ink">{{ $site['name'] }}</span>
            </a>

            <p class="max-w-xs font-body text-body-sm text-on-ink/70">
                {{ $site['full_name'] }}. {{ $site['address'] }}.
            </p>

            <p class="font-body text-body-sm text-on-ink/70">
                Telp: {{ $site['phone'] }} ·
                <a href="mailto:{{ $site['email'] }}" class="transition-colors duration-200 hover:text-accent-light focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-light">
                    {{ $site['email'] }}
                </a>
            </p>
        </div>

        <div class="flex flex-col gap-3 lg:col-span-3">
            <h2 class="font-label text-label-lg text-on-ink">Tautan Cepat</h2>
            <ul class="flex flex-col gap-2">
                @foreach ($quickLinks as $link)
                    <li>
                        <a
                            href="{{ $link['url'] }}"
                            class="font-body text-body-sm text-on-ink/70 transition-colors duration-200 hover:text-accent-light focus-visible:rounded-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-light"
                        >
                            {{ $link['label'] }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>

        <div class="flex flex-col gap-3 lg:col-span-3">
            <h2 class="font-label text-label-lg text-on-ink">Sistem Informasi</h2>
            <ul class="flex flex-col gap-2">
                @foreach ($systemLinks as $link)
                    <li>
                        <a
                            href="{{ $link['url'] }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="font-body text-body-sm text-on-ink/70 transition-colors duration-200 hover:text-accent-light focus-visible:rounded-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-light"
                        >
                            {{ $link['label'] }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>

        <div class="flex flex-col gap-3 lg:col-span-2">
            <h2 class="font-label text-label-lg text-on-ink">Ikuti Kami</h2>
            <ul class="flex flex-col gap-2">
                @foreach ($socialLinks as $link)
                    <li>
                        <a
                            href="{{ $link['url'] }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="font-body text-body-sm text-on-ink/70 transition-colors duration-200 hover:text-accent-light focus-visible:rounded-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-light"
                        >
                            {{ $link['label'] }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>

    <div class="border-t border-on-ink/15">
        <div class="mx-auto flex max-w-[1200px] flex-col gap-2 px-4 py-5 sm:px-6 md:flex-row md:items-center md:justify-between">
            <p class="font-label text-label-sm text-on-ink/70">
                © {{ date('Y') }} {{ $site['full_name'] }} ({{ $site['name'] }}). Hak cipta dilindungi.
            </p>
            <p class="font-label text-label-sm text-on-ink/70">Portal Resmi Kampus Seni &amp; Budaya</p>
        </div>
    </div>
</footer>
