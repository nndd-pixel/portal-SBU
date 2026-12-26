<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#1C1917">
    <title>Halaman Tidak Ditemukan — Institut Seni dan Budaya Nusantara (INSBUD)</title>
    <meta name="description" content="Halaman yang Anda cari tidak ditemukan di portal resmi Institut Seni dan Budaya Nusantara (INSBUD).">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col bg-bg font-body text-text antialiased">
    <main id="konten" class="flex flex-1 items-center justify-center px-4 py-16 sm:px-6">
        <div class="flex w-full max-w-xl flex-col items-center gap-6 text-center">
            <span class="flex h-16 w-16 items-center justify-center rounded-card bg-ink text-on-ink">
                <svg class="h-9 w-9" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 21v-8.25M15.75 21v-8.25M8.25 21v-8.25M3 9l9-6 9 6m-1.5 12V10.332A48.36 48.36 0 0 0 12 9.75c-2.551 0-5.056.2-7.5.582V21M3 21h18M12 6.75h.008v.008H12V6.75Z" />
                </svg>
            </span>

            <p class="font-headline text-[96px] font-bold leading-none text-accent/25 sm:text-[128px]" aria-hidden="true">
                404
            </p>

            <div class="flex flex-col items-center gap-3">
                <h1 class="font-headline text-headline-lg-mobile sm:text-headline-lg text-ink text-balance">
                    Halaman tidak ditemukan
                </h1>
                <span class="block h-1 w-12 rounded-full bg-accent" aria-hidden="true"></span>
                <p class="max-w-md font-body text-body-md text-text-muted text-pretty">
                    Maaf, halaman atau karya yang Anda cari tidak tersedia, telah dipindahkan, atau alamatnya salah ketik.
                </p>
            </div>

            <div class="flex flex-col items-center gap-3 pt-2 sm:flex-row">
                <a
                    href="{{ url('/') }}"
                    class="inline-flex min-h-[44px] items-center justify-center gap-2 rounded-card bg-accent px-6 py-2.5 font-label text-label-lg text-on-accent transition-colors duration-200 hover:bg-accent-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent focus-visible:ring-offset-2 focus-visible:ring-offset-bg"
                >
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
                    </svg>
                    Kembali ke Beranda
                </a>
                <a
                    href="{{ url('/galeri') }}"
                    class="inline-flex min-h-[44px] items-center justify-center rounded-card border border-ink bg-surface px-6 py-2.5 font-label text-label-lg text-ink transition-colors duration-200 hover:bg-sand focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent focus-visible:ring-offset-2 focus-visible:ring-offset-bg"
                >
                    Jelajahi Galeri Karya
                </a>
            </div>
        </div>
    </main>
</body>
</html>
