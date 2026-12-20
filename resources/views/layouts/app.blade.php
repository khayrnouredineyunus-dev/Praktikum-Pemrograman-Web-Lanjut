<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @include('partials.meta')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="flex min-h-dvh flex-col">
    <a href="#konten" class="sr-only z-50 rounded-kontrol bg-netral-900 px-4 py-3 font-semibold text-latar focus:not-sr-only focus:fixed focus:left-4 focus:top-4">Lewati ke konten</a>

    @include('partials.navbar')

    <main id="konten" tabindex="-1" class="flex-1 outline-none @yield('kelas-main', 'konten')">
        @yield('content')
    </main>

    @include('partials.footer')

    @unless (request()->routeIs('contact'))
        <x-ui.flash />
    @endunless
    <x-ui.modal />

    @stack('scripts')
</body>
</html>
