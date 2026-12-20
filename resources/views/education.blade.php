@extends('layouts.app')

@section('title', 'Pendidikan - Khayr Nouredine Yunus')
@section('deskripsi', 'Riwayat pendidikan Khayr Nouredine Yunus, dari sekolah menengah sampai D-IV Teknologi Rekayasa Perangkat Lunak UGM.')
@section('kelas-main', '')

@section('content')
    <section class="wadah py-10 md:py-16">
        <x-ui.section-heading tingkat="h1" judul="Pendidikan" deskripsi="Riwayat pendidikan saya, dimulai dari yang terbaru." />

        @if (empty($pendidikan))
            <x-ui.empty-state judul="Belum ada data pendidikan" ikon="document-text" class="mt-8">Riwayat pendidikan akan ditampilkan di sini.</x-ui.empty-state>
        @else
            <ol class="ml-2 mt-10 max-w-3xl">
                @foreach ($pendidikan as $item)
                    <li class="relative border-l-2 border-netral-300 pb-12 pl-8 last:border-transparent last:pb-0">
                        <span aria-hidden="true" @class(['absolute -left-[9px] top-1 h-4 w-4 rounded-full border-2 border-aksen-600', 'bg-aksen-600' => $loop->first, 'bg-latar' => ! $loop->first])></span>
                        <x-ui.badge :warna="$loop->first ? 'aksen' : 'netral'">{{ $item['tahun'] }}</x-ui.badge>
                        <h2 class="mt-3 text-h2">{{ $item['jenjang'] }}</h2>
                        <p class="mt-1 font-semibold text-netral-700">{{ $item['instansi'] }}</p>
                        <p class="mt-3 max-w-[65ch] text-netral-600">{{ $item['catatan'] }}</p>
                    </li>
                @endforeach
            </ol>
        @endif
    </section>
@endsection
