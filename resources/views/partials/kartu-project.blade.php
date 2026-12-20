@php
    $tingkat ??= 'h3';
    // Warna bidang pengganti thumbnail bergantian menurut id.
    $bidang = ['bg-aksen-100 text-aksen-300', 'bg-netral-200 text-netral-400', 'bg-utama text-aksen-400'][$project->id % 3];
    $inisial = collect(preg_split('/\s+/', trim($project->judul)))->take(3)->map(fn ($kata) => mb_strtoupper(mb_substr($kata, 0, 1)))->implode('');
@endphp

<article class="group relative flex h-full flex-col overflow-hidden rounded-kartu border border-netral-200 bg-permukaan shadow-halus transition duration-200 focus-within:border-netral-400 hover:border-netral-400 hover:shadow-angkat">
    @if ($project->thumbnail)
        <img src="{{ asset('storage/'.$project->thumbnail) }}" alt="" width="640" height="360" loading="lazy" class="aspect-video w-full border-b border-netral-200 object-cover">
    @else
        <div aria-hidden="true" class="relative aspect-video overflow-hidden {{ $bidang }}">
            <span class="absolute -bottom-7 left-4 text-[8.5rem] font-extrabold leading-none tracking-tighter">{{ $inisial }}</span>
        </div>
    @endif

    <div class="flex flex-1 flex-col p-5">
        @if ($project->category || $project->status === 'draft')
            <p class="mb-1.5 flex items-center gap-2 text-sm text-netral-600">
                {{ $project->category?->name }}
                @if ($project->status === 'draft')
                    <x-ui.badge warna="peringatan">Draft</x-ui.badge>
                @endif
            </p>
        @endif

        <{{ $tingkat }} class="text-h3">
            <a href="{{ route('projects.show', $project) }}" class="transition-colors after:absolute after:inset-0 after:rounded-kartu focus-visible:outline-none focus-visible:after:outline focus-visible:after:outline-2 focus-visible:after:-outline-offset-2 focus-visible:after:outline-aksen-600 group-hover:text-aksen-600">{{ $project->judul }}</a>
        </{{ $tingkat }}>

        <p class="mt-2 line-clamp-2 text-[0.9375rem] text-netral-600">{{ $project->short_description ?: \Illuminate\Support\Str::limit($project->deskripsi, 160) }}</p>

        @if ($project->technologies->isNotEmpty())
            <ul aria-label="Teknologi" class="mt-auto flex flex-wrap gap-1.5 pt-4">
                @foreach ($project->technologies->take(3) as $tek)
                    <li><x-ui.badge>{{ $tek->name }}</x-ui.badge></li>
                @endforeach
                @if ($project->technologies->count() > 3)
                    <li><x-ui.badge>+{{ $project->technologies->count() - 3 }}<span class="sr-only"> teknologi lain</span></x-ui.badge></li>
                @endif
            </ul>
        @endif
    </div>

    @if (auth()->user()?->role === 'admin')
        <div class="relative z-10 flex items-center gap-1 border-t border-netral-200 px-3 py-1.5">
            <x-ui.button :href="route('projects.edit', $project)" varian="ghost" ukuran="sm" aria-label="Edit {{ $project->judul }}">Edit</x-ui.button>
            <x-ui.confirm :action="route('projects.destroy', $project)" method="DELETE" judul="Hapus proyek ini?" :pesan="$project->judul.' beserta semua fotonya akan dihapus dan tidak bisa dikembalikan.'">
                <x-ui.button varian="ghost" ukuran="sm" class="!text-bahaya" aria-label="Hapus {{ $project->judul }}">Hapus</x-ui.button>
            </x-ui.confirm>
        </div>
    @endif
</article>
