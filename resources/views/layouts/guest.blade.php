<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex">
    <title>{{ $judul }} - Khayr Nouredine Yunus</title>
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="grid min-h-dvh grid-rows-[auto_1fr] lg:grid-cols-2 lg:grid-rows-1">
    <header class="relative flex items-center justify-between gap-4 overflow-hidden bg-utama px-5 py-4 text-white sm:px-8 lg:flex-col lg:items-start lg:p-12">
        <p class="font-bold">Khayr Nouredine Yunus</p>
        <a href="{{ route('home') }}" class="relative z-10 inline-flex min-h-11 items-center gap-2 whitespace-nowrap rounded-kontrol border border-white/60 px-4 text-sm font-semibold transition-colors hover:bg-white hover:text-utama-tua focus-visible:outline-white lg:order-last">
            <x-ui.icon name="arrow-left" size="16" />
            <span class="sm:hidden">Beranda</span><span class="hidden sm:inline">Kembali ke beranda</span>
        </a>
        <span aria-hidden="true" class="absolute bottom-24 left-8 hidden text-[clamp(14rem,24vw,24rem)] font-extrabold leading-none tracking-tighter text-aksen-400 lg:block">KNY</span>
    </header>

    <main class="flex items-start justify-center px-5 py-10 sm:px-8 sm:py-16 lg:items-center">
        <div class="w-full max-w-md">
            <h1 class="text-h1">{{ $judul }}</h1>
            @if ($deskripsi)
                <p class="mt-3 text-netral-600">{{ $deskripsi }}</p>
            @endif

            <div class="mt-8">{{ $slot }}</div>
        </div>
    </main>
</body>
</html>
