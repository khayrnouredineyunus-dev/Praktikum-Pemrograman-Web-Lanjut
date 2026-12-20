@extends('layouts.app')

@section('title', $judul.' - Khayr Nouredine Yunus')
@section('kelas-main', '')

@section('content')
    <section class="wadah py-16 sm:py-24">
        <p class="text-[clamp(6rem,22vw,13rem)] font-extrabold leading-none tracking-tighter text-aksen-600" aria-hidden="true">{{ $kode }}</p>
        <h1 class="mt-6 text-h1">{{ $judul }}</h1>
        <p class="mt-4 max-w-teks text-netral-600">{{ $pesan }}</p>
        <x-ui.button :href="route('home')" class="mt-8">Kembali ke beranda</x-ui.button>
    </section>
@endsection
