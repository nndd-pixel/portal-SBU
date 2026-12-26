@props([
    'title' => null,
    'description' => 'Portal resmi Institut Seni dan Budaya Nusantara (INSBUD): profil, program studi, fasilitas, galeri karya, agenda pameran, berita, dan pengumuman kampus.',
])

<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#1C1917">
    <title>{{ $title ? $title.' — Institut Seni dan Budaya Nusantara (INSBUD)' : 'Portal Resmi — Institut Seni dan Budaya Nusantara (INSBUD)' }}</title>
    <meta name="description" content="{{ $description }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col bg-bg font-body text-text antialiased">
    <a
        href="#konten"
        class="sr-only focus:not-sr-only focus:fixed focus:left-3 focus:top-3 focus:z-[60] focus:inline-flex focus:min-h-[44px] focus:items-center focus:rounded-card focus:bg-ink focus:px-4 focus:font-label focus:text-label-lg focus:text-on-ink focus:outline-none focus:ring-2 focus:ring-accent focus:ring-offset-2"
    >
        Lewati ke konten utama
    </a>

    <x-navbar />

    <main id="konten" class="flex-1">
        {{ $slot }}
    </main>

    <x-footer />
</body>
</html>
