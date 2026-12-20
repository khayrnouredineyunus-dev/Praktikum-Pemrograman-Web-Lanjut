@php($judulBawaan = 'Khayr Nouredine Yunus')
@php($deskripsiBawaan = 'Portfolio Khayr Nouredine Yunus, mahasiswa D-IV Teknologi Rekayasa Perangkat Lunak Sekolah Vokasi UGM.')
    <title>@yield('title', $judulBawaan)</title>
    <meta name="description" content="@yield('deskripsi', $deskripsiBawaan)">
    <link rel="canonical" href="{{ url()->current() }}">
    <meta property="og:type" content="website">
    <meta property="og:locale" content="id_ID">
    <meta property="og:site_name" content="{{ $judulBawaan }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="@yield('title', $judulBawaan)">
    <meta property="og:description" content="@yield('deskripsi', $deskripsiBawaan)">
    @hasSection('gambar')
        <meta property="og:image" content="@yield('gambar')">
    @endif
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
