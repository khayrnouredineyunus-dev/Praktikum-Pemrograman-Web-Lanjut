@extends('layouts.app')

@section('title', 'Proyek - Khayr Nouredine Yunus')
@section('deskripsi', 'Daftar proyek web, mobile, dan desktop karya Khayr Nouredine Yunus. Bisa dicari menurut judul, kategori, dan teknologi.')
@section('kelas-main', '')

@php
    // Parameter yang sedang aktif, dipakai untuk chip filter dan tautan kategori.
    $param = array_filter([
        'search'     => $cari,
        'category'   => $kategori,
        'technology' => $teknologi,
        'sort'       => $urut === 'terbaru' ? '' : $urut,
        'status'     => $status === 'published' ? '' : $status,
    ], fn ($nilai) => $nilai !== '');

    $labelStatus = ['published' => 'Published', 'draft' => 'Draft', 'semua' => 'Semua status'];

    $labelParam = [
        'search'     => 'Kata kunci: '.$cari,
        'category'   => 'Kategori: '.($categories->firstWhere('slug', $kategori)?->name ?? $kategori),
        'technology' => 'Teknologi: '.($technologies->firstWhere('slug', $teknologi)?->name ?? $teknologi),
        'sort'       => 'Urutan: '.$opsiUrut[$urut],
        'status'     => 'Status: '.$labelStatus[$status],
    ];
@endphp

@section('content')
    <section class="wadah py-10 md:py-16">
        <x-ui.section-heading tingkat="h1" judul="Proyek" deskripsi="Kumpulan proyek yang saya kerjakan. Cari menurut judul, atau saring menurut kategori dan teknologi.">
            @if ($admin)
                <x-slot:aksi>
                    <x-ui.button :href="route('projects.create')"><x-ui.icon name="plus" />Tambah proyek</x-ui.button>
                </x-slot:aksi>
            @endif
        </x-ui.section-heading>

        <nav aria-label="Kategori" class="-mx-5 mt-8 overflow-x-auto px-5 py-1 sm:-mx-1 sm:px-1">
            <ul class="flex gap-2">
                @foreach ($categories->pluck('name', 'slug')->prepend('Semua', '') as $slug => $nama)
                    @php($pilih = $kategori === (string) $slug)
                    <li>
                        <a href="{{ route('projects', array_filter(['category' => $slug] + $param)) }}" @if ($pilih) aria-current="true" @endif
                            @class([
                                'inline-flex min-h-11 items-center whitespace-nowrap rounded-full border px-4 text-[0.9375rem] font-medium transition-colors',
                                'border-netral-900 bg-netral-900 text-latar' => $pilih,
                                'border-netral-300 bg-permukaan text-netral-700 hover:border-netral-900' => ! $pilih,
                            ])>{{ $nama }}</a>
                    </li>
                @endforeach
            </ul>
        </nav>

        <form action="{{ route('projects') }}" method="GET" role="search" class="mt-4 grid gap-3 sm:grid-cols-2 lg:flex"
            x-data x-on:formdata="let data = $event.formData; [...data].forEach(([k, v]) => v || data.delete(k))">
            @if ($kategori !== '')
                <input type="hidden" name="category" value="{{ $kategori }}">
            @endif

            <div class="relative sm:col-span-2 lg:flex-1">
                <x-ui.icon name="magnifying-glass" class="pointer-events-none absolute left-3.5 top-3 text-netral-600" />
                <x-ui.input name="search" :value="$cari" placeholder="Cari judul, stack, atau deskripsi" aria-label="Cari proyek" class="!px-11" />
                @if ($cari !== '')
                    <a href="{{ route('projects', \Illuminate\Support\Arr::except($param, 'search')) }}" class="absolute right-0 top-0 grid h-11 w-11 place-items-center text-netral-600 hover:text-netral-900" aria-label="Hapus kata kunci"><x-ui.icon name="x-mark" /></a>
                @endif
            </div>

            <x-ui.select name="technology" aria-label="Teknologi" class="lg:!w-48">
                <option value="">Semua teknologi</option>
                @foreach ($technologies as $tek)
                    <option value="{{ $tek->slug }}" @selected($teknologi === $tek->slug)>{{ $tek->name }}</option>
                @endforeach
            </x-ui.select>

            <x-ui.select name="sort" aria-label="Urutkan" class="lg:!w-44">
                @foreach ($opsiUrut as $nilai => $label)
                    <option value="{{ $nilai }}" @selected($urut === $nilai)>{{ $label }}</option>
                @endforeach
            </x-ui.select>

            @if ($admin)
                <x-ui.select name="status" aria-label="Status" class="lg:!w-40">
                    @foreach ($labelStatus as $nilai => $label)
                        <option value="{{ $nilai }}" @selected($status === $nilai)>{{ $label }}</option>
                    @endforeach
                </x-ui.select>
            @endif

            <x-ui.button varian="secondary">Terapkan</x-ui.button>
        </form>

        <div class="mt-6 flex flex-wrap items-center gap-x-4 gap-y-2">
            <p aria-live="polite" class="text-netral-600">{{ $projects->total() }} proyek ditemukan</p>

            @if ($param)
                <ul aria-label="Filter aktif" class="flex flex-wrap gap-2">
                    @foreach (array_keys($param) as $kunci)
                        <li>
                            <a href="{{ route('projects', \Illuminate\Support\Arr::except($param, $kunci)) }}" class="inline-flex min-h-11 items-center gap-1.5 rounded-full border border-aksen-200 bg-aksen-50 pl-3.5 pr-2.5 text-sm font-medium text-aksen-700 transition-colors hover:border-aksen-600 sm:min-h-9">
                                <span class="sr-only">Hapus filter </span>{{ $labelParam[$kunci] }}
                                <x-ui.icon name="x-mark" size="16" />
                            </a>
                        </li>
                    @endforeach
                </ul>
                <a href="{{ route('projects') }}" class="tautan inline-flex min-h-11 items-center">Atur ulang</a>
            @endif
        </div>

        @if ($projects->isEmpty())
            <x-ui.empty-state judul="Tidak ada proyek yang cocok" ikon="magnifying-glass" class="mt-6">
                Coba kata kunci lain atau kurangi filternya.
                <x-slot:aksi><x-ui.button :href="route('projects')" varian="secondary">Atur ulang filter</x-ui.button></x-slot:aksi>
            </x-ui.empty-state>
        @else
            <div class="mt-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($projects as $project)
                    @include('partials.kartu-project', ['project' => $project, 'tingkat' => 'h2'])
                @endforeach
            </div>
        @endif

        {{ $projects->links() }}
    </section>
@endsection
