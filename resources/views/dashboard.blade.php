@extends('layouts.app')

@section('title', 'Dashboard - Portfolio')

@section('content')
<div class="container">
    <h1>Dashboard</h1>
    <p class="kartu-meta">Ringkasan data portfolio. Semua angka dihitung langsung di database.</p>

    <div class="statistik">
        <x-stat-card label="Total Post" :value="$stats['posts']" color="biru" />
        <x-stat-card label="Published" :value="$stats['published']" color="hijau" />
        <x-stat-card label="Draft" :value="$stats['draft']" color="kuning" />
        <x-stat-card label="Total Project" :value="$stats['projects']" color="aksen" />
        <x-stat-card label="Foto Galeri" :value="$stats['images']" color="aksen" />
        <x-stat-card label="Pengguna" :value="$stats['users']" />
        <x-stat-card label="Pesan Masuk" :value="$stats['messages']" color="biru" />
        <x-stat-card label="Belum Dibaca" :value="$stats['unread']" color="kuning" />
        <x-stat-card label="Total Kategori" :value="$stats['categories']" color="hijau" />
        <x-stat-card label="Total Teknologi" :value="$stats['technologies']" color="biru" />
    </div>

    @if (Auth::user()->role === 'admin')
        <p class="aksi"><a href="{{ route('admin.categories.index') }}">Kelola kategori</a></p>

        <h2 class="judul-bagian">Status cache</h2>
        <p class="kartu-meta">Data portfolio yang disimpan sementara. Tombol di bawah hanya menghapus key portfolio, bukan seluruh cache.</p>

        <div class="tabel-gulir">
            <table class="tabel-pesan">
                <thead>
                    <tr>
                        <th>Key</th>
                        <th>Isi</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($statusCache as $item)
                        <tr>
                            <td>{{ $item['key'] }}</td>
                            <td>{{ $item['keterangan'] }}</td>
                            <td>
                                @if ($item['ada'])
                                    <span class="lencana lencana-sudah">Tersimpan</span>
                                @else
                                    <span class="lencana lencana-belum">Kosong</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <form action="{{ route('admin.cache.clear') }}" method="POST">
            @csrf
            <button type="submit" class="tombol">Bersihkan cache</button>
        </form>

        <h2 class="judul-bagian">Antrean</h2>
        <div class="statistik statistik-antrean">
            <x-stat-card label="Job Menunggu" :value="$antrean['pending']" color="kuning" />
            <x-stat-card label="Job Gagal" :value="$antrean['gagal']" color="aksen" />
        </div>
    @endif

    <h2 class="judul-bagian">Project terbaru</h2>
    @forelse ($latestProjects as $project)
        <article class="kartu">
            <h2><a href="{{ route('projects.show', $project) }}">{{ $project->judul }}</a></h2>
            <p class="kartu-meta">{{ $project->category?->name ?? 'Tanpa kategori' }} | Status: {{ $project->status }} | Dibuat: {{ $project->created_at?->format('d M Y') }}</p>
        </article>
    @empty
        <p>Belum ada project.</p>
    @endforelse

    <h2 class="judul-bagian">Project dengan foto terbanyak</h2>
    @forelse ($topProjects as $project)
        <article class="kartu">
            <h2><a href="{{ route('projects.show', $project) }}">{{ $project->judul }}</a></h2>
            <p class="kartu-meta">{{ $project->images_count }} foto di galeri</p>
        </article>
    @empty
        <p>Belum ada project.</p>
    @endforelse

    <h2 class="judul-bagian">Post terbaru</h2>
    @forelse ($latestPosts as $post)
        <article class="kartu">
            <h2>{{ $post->title }}</h2>
            <p class="kartu-meta">Status: {{ $post->status }} | Dibuat: {{ $post->created_at?->format('d M Y') }}</p>
        </article>
    @empty
        <p>Belum ada post.</p>
    @endforelse
</div>
@endsection
