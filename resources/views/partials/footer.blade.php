<footer class="border-t border-netral-200 bg-netral-100">
    <div class="wadah flex flex-col gap-8 py-10 md:flex-row md:items-start md:justify-between">
        <div>
            <p class="font-bold">Khayr Nouredine Yunus</p>
            <x-ui.social-links class="mt-1" />
        </div>

        <nav aria-label="Menu footer">
            <ul class="grid grid-cols-2 gap-x-8 sm:flex sm:flex-wrap sm:gap-x-6">
                @foreach (['Beranda' => 'home', 'Proyek' => 'projects', 'Tentang' => 'about', 'Pendidikan' => 'education', 'Kontak' => 'contact'] as $label => $rute)
                    <li><a href="{{ route($rute) }}" class="inline-flex min-h-11 items-center text-netral-700 underline-offset-4 hover:text-aksen-700 hover:underline">{{ $label }}</a></li>
                @endforeach
            </ul>
        </nav>
    </div>

    <div class="wadah">
        <p class="border-t border-netral-200 py-5 text-sm text-netral-600">&copy; {{ date('Y') }} Khayr Nouredine Yunus</p>
    </div>
</footer>
