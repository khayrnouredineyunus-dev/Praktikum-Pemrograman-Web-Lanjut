@extends('layouts.app')

@section('title', $project->judul.' - Khayr Nouredine Yunus')
@section('deskripsi', \Illuminate\Support\Str::limit($project->short_description ?: $project->deskripsi, 155))
@section('kelas-main', '')

@if ($project->thumbnail)
    @section('gambar', asset('storage/'.$project->thumbnail))
@endif

@section('content')
    <article class="wadah pb-14 pt-6 md:pb-20 md:pt-10">
        <x-ui.breadcrumb :item="['Proyek' => route('projects')]" :kini="$project->judul" />

        <header class="mt-4 max-w-3xl">
            <h1 class="break-words text-h1">{{ $project->judul }}</h1>

            <p class="mt-3 flex flex-wrap items-center gap-x-3 gap-y-2 text-netral-600">
                @if ($project->category)
                    <span>{{ $project->category->name }}</span>
                @endif
                @if ($project->project_date)
                    <time datetime="{{ $project->project_date->format('Y-m') }}" @class(['border-l border-netral-400 pl-3' => $project->category])>{{ $project->project_date->locale('id')->translatedFormat('F Y') }}</time>
                @endif
                @if ($project->status === 'draft')
                    <x-ui.badge warna="peringatan">Draft</x-ui.badge>
                @endif
            </p>

            @if ($project->short_description)
                <p class="mt-4 text-lg text-netral-700">{{ $project->short_description }}</p>
            @endif

            @if ($project->link || $project->repository_url)
                <div class="mt-6 flex flex-wrap gap-3">
                    @if ($project->link)
                        <x-ui.button :href="$project->link" target="_blank" rel="noopener"><x-ui.icon name="arrow-top-right-on-square" />Lihat demo</x-ui.button>
                    @endif
                    @if ($project->repository_url)
                        <x-ui.button :href="$project->repository_url" varian="secondary" target="_blank" rel="noopener"><x-ui.icon name="code-bracket" />Repository</x-ui.button>
                    @endif
                </div>
            @endif
        </header>

        @if ($project->thumbnail)
            <img src="{{ asset('storage/'.$project->thumbnail) }}" alt="Tampilan {{ $project->judul }}" width="1120" height="630" fetchpriority="high" class="mt-8 aspect-video w-full rounded-kartu border border-netral-200 object-cover">
        @endif

        <div class="mt-10 grid gap-10 lg:grid-cols-12 lg:gap-12">
            <div class="min-w-0 lg:col-span-8">
                <h2 class="text-h2">Tentang proyek</h2>
                <p class="mt-4 max-w-[70ch] whitespace-pre-line break-words text-[1.0625rem] text-netral-800">{{ $project->deskripsi }}</p>
            </div>

            <aside class="lg:col-span-4">
                <x-ui.card>
                    <h2 class="text-h3">Informasi proyek</h2>
                    <dl class="mt-4 space-y-4 [&_dt]:text-sm [&_dt]:text-netral-600">
                        <div><dt>Stack</dt><dd>{{ $project->stack }}</dd></div>
                        @if ($project->category)
                            <div><dt>Kategori</dt><dd><a href="{{ route('projects', ['category' => $project->category->slug]) }}" class="tautan">{{ $project->category->name }}</a></dd></div>
                        @endif
                        @if ($project->project_date)
                            <div><dt>Tanggal</dt><dd>{{ $project->project_date->locale('id')->translatedFormat('j F Y') }}</dd></div>
                        @endif
                        @if ($project->technologies->isNotEmpty())
                            <div>
                                <dt>Teknologi</dt>
                                <dd class="mt-1.5 flex flex-wrap gap-2">
                                    @foreach ($project->technologies as $tek)
                                        <x-ui.badge :href="route('projects', ['technology' => $tek->slug])" class="!px-3 !py-1">{{ $tek->name }}</x-ui.badge>
                                    @endforeach
                                </dd>
                            </div>
                        @endif
                    </dl>
                </x-ui.card>
            </aside>
        </div>

        @if ($project->images->isNotEmpty())
            @include('partials.galeri')
        @endif

        @if ($terkait->isNotEmpty())
            <section class="mt-14 border-t border-netral-200 pt-10 md:mt-20 md:pt-14">
                <h2 class="text-h2">Proyek lainnya</h2>
                <div class="mt-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($terkait as $lain)
                        @include('partials.kartu-project', ['project' => $lain])
                    @endforeach
                </div>
            </section>
        @endif

        <div class="mt-10 flex flex-wrap items-center gap-3">
            <x-ui.button :href="route('projects')" varian="secondary"><x-ui.icon name="arrow-left" />Semua proyek</x-ui.button>
            @if (auth()->user()?->role === 'admin')
                <x-ui.button :href="route('projects.edit', $project)" varian="ghost"><x-ui.icon name="pencil-square" />Edit proyek</x-ui.button>
            @endif
        </div>
    </article>
@endsection
