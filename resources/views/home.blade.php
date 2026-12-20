@extends('layouts.app')

@section('title', 'Home - Portfolio')

@section('content')
    <section class="hero">
        <p class="hero-sapa">Halo, saya</p>
        <h1>{{ $nama }}</h1>
        <p class="hero-peran">{{ $peran }}</p>
        <p>{{ $ringkas }}</p>

        <a href="{{ route('projects') }}" class="tombol">Lihat Projects</a>
    </section>

    <section>
        <h2 class="judul-bagian">Project Unggulan</h2>
        <div class="grid-project">
            @forelse ($featured as $project)
                @include('partials.kartu-project', ['project' => $project])
            @empty
                <p class="kosong">Belum ada project unggulan.</p>
            @endforelse
        </div>
    </section>

    <section>
        <h2 class="judul-bagian">Kategori</h2>
        <div class="lencana-daftar">
            @foreach ($categoryCounts as $kat)
                <a href="{{ route('projects', ['category' => $kat->slug]) }}" class="lencana">{{ $kat->name }} ({{ $kat->projects_count }})</a>
            @endforeach
        </div>
    </section>

    <section>
        <h2 class="judul-bagian">Teknologi</h2>
        <div class="lencana-daftar">
            @foreach ($technologies as $tek)
                <a href="{{ route('projects', ['technology' => $tek->slug]) }}" class="lencana">{{ $tek->name }}</a>
            @endforeach
        </div>
    </section>
@endsection

@push('scripts')
    <script>console.log('halaman home dimuat');</script>
@endpush
