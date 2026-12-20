@extends('layouts.app')

@section('title', $nama.' - '.$peran)
@section('deskripsi', \Illuminate\Support\Str::limit($ringkas, 155))
@section('kelas-main', '')

@if (is_file(public_path(config('portfolio.foto'))))
    @section('gambar', asset(config('portfolio.foto')))
@endif

@section('content')
    <section class="wadah grid items-center gap-10 pb-14 pt-10 md:grid-cols-12 md:gap-12 md:pb-20 md:pt-16">
        <div class="md:col-span-7">
            <p class="text-lg text-netral-600">Halo, saya</p>
            <h1 class="mt-1 text-display font-extrabold">{{ $nama }}</h1>
            <p class="mt-4 text-lg font-semibold text-aksen-600">{{ $peran }}</p>
            <p class="mt-5 max-w-[62ch] text-netral-700">{{ $ringkas }}</p>

            <div class="mt-8 flex flex-wrap gap-3">
                <x-ui.button :href="route('projects')">Lihat proyek</x-ui.button>
                <x-ui.button :href="route('contact')" varian="secondary">Hubungi saya</x-ui.button>
            </div>

            <x-ui.social-links class="mt-5" />
        </div>

        <div class="mx-auto w-full max-w-sm md:col-span-5 md:max-w-none">
            <x-ui.foto-profil :nama="$nama" />
        </div>
    </section>

    @if ($technologies->isNotEmpty())
        <section aria-labelledby="teknologi" class="border-y border-netral-200 bg-netral-100">
            <div class="wadah flex flex-col gap-4 py-8 md:flex-row md:items-center md:gap-10">
                <h2 id="teknologi" class="shrink-0 text-h3">Teknologi yang saya pakai</h2>
                <ul class="flex flex-wrap gap-2">
                    @foreach ($technologies as $tek)
                        <li><x-ui.badge :href="route('projects', ['technology' => $tek->slug])" class="!bg-permukaan !px-3.5 !py-1.5 !text-[0.9375rem]">{{ $tek->name }}</x-ui.badge></li>
                    @endforeach
                </ul>
            </div>
        </section>
    @endif

    <section class="wadah py-14 md:py-20">
        <x-ui.section-heading judul="Proyek unggulan">
            <x-slot:aksi>
                <a href="{{ route('projects') }}" class="tautan inline-flex min-h-11 items-center">Lihat semua proyek</a>
            </x-slot:aksi>
        </x-ui.section-heading>

        @if ($featured->isEmpty())
            <x-ui.empty-state judul="Belum ada proyek unggulan" ikon="folder" class="mt-8">Semua proyek tetap bisa dilihat di halaman Proyek.</x-ui.empty-state>
        @else
            <div @class(['mt-8 grid gap-6 sm:grid-cols-2', 'lg:grid-cols-3' => $featured->count() > 2])>
                @foreach ($featured as $project)
                    @include('partials.kartu-project', ['project' => $project])
                @endforeach
            </div>
        @endif
    </section>

    @if ($categoryCounts->isNotEmpty())
        <section class="wadah pb-14 md:pb-20">
            <x-ui.section-heading judul="Jelajahi menurut kategori" />

            <ul class="mt-6 grid gap-x-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($categoryCounts as $kat)
                    <li>
                        <a href="{{ route('projects', ['category' => $kat->slug]) }}" class="group flex items-center justify-between gap-4 border-t-2 border-netral-900 py-5 transition-colors hover:border-aksen-600 hover:text-aksen-600">
                            <span>
                                <span class="block text-h2 font-bold">{{ $kat->name }}</span>
                                <span class="text-netral-600">{{ $kat->projects_count }} proyek</span>
                            </span>
                            <x-ui.icon name="arrow-right" size="24" class="transition-transform group-hover:translate-x-1" />
                        </a>
                    </li>
                @endforeach
            </ul>
        </section>
    @endif

    <section class="bg-utama text-white">
        <div class="wadah flex flex-col items-start gap-6 py-12 md:flex-row md:items-center md:justify-between md:py-16">
            <h2 class="max-w-xl text-h1">Punya pertanyaan atau ingin bekerja sama?</h2>
            <a href="{{ route('contact') }}" class="inline-flex min-h-12 shrink-0 items-center rounded-kontrol bg-white px-6 font-semibold text-utama-tua transition hover:bg-white/90 focus-visible:outline-white active:translate-y-px">Hubungi saya</a>
        </div>
    </section>
@endsection
