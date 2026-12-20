@extends('layouts.app')

@section('title', 'Tentang - Khayr Nouredine Yunus')
@section('deskripsi', 'Profil Khayr Nouredine Yunus, mahasiswa D-IV Teknologi Rekayasa Perangkat Lunak Sekolah Vokasi UGM, dan bidang yang diminati.')
@section('kelas-main', '')

@section('content')
    <section class="wadah grid gap-10 py-10 md:grid-cols-12 md:gap-12 md:py-16">
        <div class="max-w-xs md:col-span-4 md:max-w-none">
            <x-ui.foto-profil :nama="$nama" />
        </div>

        <div class="md:col-span-8">
            <h1 class="text-h1">Tentang saya</h1>
            <p class="mt-5 max-w-[65ch] text-lg text-netral-700">
                Saya {{ $nama }}, mahasiswa program studi D-IV Teknologi Rekayasa Perangkat Lunak,
                Sekolah Vokasi Universitas Gadjah Mada. Saat ini saya berdomisili di {{ $asal }}.
            </p>

            <dl class="mt-8 grid gap-6 border-t-2 border-netral-900 pt-5 sm:grid-cols-2 [&_dd]:font-semibold [&_dt]:text-sm [&_dt]:text-netral-600">
                <div><dt>Domisili</dt><dd>{{ $asal }}</dd></div>
                <div><dt>Program studi</dt><dd>D-IV Teknologi Rekayasa Perangkat Lunak</dd></div>
            </dl>

            @if (! empty($minat))
                <h2 class="mt-12 text-h2">Bidang yang diminati</h2>
                <ul class="mt-5 grid gap-4 sm:grid-cols-3">
                    @foreach ($minat as $item)
                        <li class="rounded-kartu bg-netral-100 px-5 py-6 text-h3 font-bold">{{ $item }}</li>
                    @endforeach
                </ul>
            @endif

            <div class="mt-10 flex flex-wrap gap-3">
                <x-ui.button :href="route('projects')">Lihat proyek</x-ui.button>
                <x-ui.button :href="route('contact')" varian="secondary">Hubungi saya</x-ui.button>
            </div>
        </div>
    </section>
@endsection
