@php
    $menu = [
        'Beranda'    => ['home', 'home'],
        'Proyek'     => ['projects', 'projects*'],
        'Tentang'    => ['about', 'about'],
        'Pendidikan' => ['education', 'education'],
    ];
@endphp

<header
    x-data="{ buka: false }"
    x-on:keydown.escape.window="if (buka) { buka = false; $refs.tombolMenu.focus() }"
    x-on:click.outside="buka = false"
    class="sticky top-0 z-20 border-b border-netral-200 bg-latar"
>
    <div class="wadah flex h-[4.5rem] items-center justify-between gap-6">
        <a href="{{ route('home') }}" class="inline-flex min-h-11 items-center gap-3 font-bold tracking-tight" aria-label="Khayr Nouredine Yunus, ke beranda">
            <span class="text-xl font-extrabold tracking-tighter text-aksen-600" aria-hidden="true">KNY</span>
            <span class="hidden sm:inline md:hidden lg:inline" aria-hidden="true">Khayr Nouredine Yunus</span>
        </a>

        <nav aria-label="Menu utama" class="hidden items-center gap-1 md:flex">
            @foreach ($menu as $label => [$rute, $pola])
                @php($aktif = request()->routeIs($pola))
                <a href="{{ route($rute) }}" @if ($aktif) aria-current="page" @endif
                    class="relative inline-flex min-h-11 items-center px-3 text-[0.9375rem] font-medium text-netral-600 transition-colors hover:text-netral-900 aria-[current=page]:text-netral-900 aria-[current=page]:after:absolute aria-[current=page]:after:inset-x-3 aria-[current=page]:after:bottom-1.5 aria-[current=page]:after:h-0.5 aria-[current=page]:after:bg-aksen-600">{{ $label }}</a>
            @endforeach
        </nav>

        <div class="flex items-center gap-2">
            @auth
                <x-ui.user-menu class="hidden md:block" />
            @else
                <a href="{{ route('login') }}" class="hidden min-h-11 items-center px-3 text-[0.9375rem] text-netral-600 hover:text-netral-900 md:inline-flex">Masuk</a>
            @endauth

            <x-ui.button :href="route('contact')" ukuran="sm" :aria-current="request()->routeIs('contact') ? 'page' : null">Kontak</x-ui.button>

            <button type="button" x-ref="tombolMenu" x-on:click="buka = ! buka" :aria-expanded="buka" aria-expanded="false" aria-controls="menu-mobile" aria-label="Menu" class="-mr-2 grid h-11 w-11 place-items-center rounded-kontrol md:hidden">
                <x-ui.icon name="bars-3" size="24" x-show="! buka" />
                <x-ui.icon name="x-mark" size="24" x-show="buka" x-cloak />
            </button>
        </div>
    </div>

    <nav id="menu-mobile" aria-label="Menu mobile" x-show="buka" x-cloak x-transition.opacity.duration.150ms class="absolute inset-x-0 top-full max-h-[calc(100dvh-4.5rem)] overflow-y-auto border-b border-netral-200 bg-latar shadow-angkat md:hidden">
        <ul class="wadah py-3">
            @foreach ($menu as $label => [$rute, $pola])
                <li><a href="{{ route($rute) }}" @if (request()->routeIs($pola)) aria-current="page" @endif class="flex min-h-12 items-center text-lg font-medium text-netral-800 aria-[current=page]:font-bold aria-[current=page]:text-aksen-600">{{ $label }}</a></li>
            @endforeach

            <li class="mt-2 border-t border-netral-200 pt-2">
                @auth
                    <a href="{{ route('dashboard') }}" class="flex min-h-12 items-center text-netral-700">Dashboard</a>
                    <a href="{{ route('profile-saya') }}" class="flex min-h-12 items-center text-netral-700">Profil</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="flex min-h-12 w-full items-center text-netral-700">Keluar</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="flex min-h-12 items-center text-netral-700">Masuk</a>
                @endauth
            </li>
        </ul>
    </nav>
</header>
