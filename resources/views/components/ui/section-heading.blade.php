@props(['judul', 'deskripsi' => null, 'eyebrow' => null, 'tingkat' => 'h2'])

<div {{ $attributes->class('flex flex-wrap items-end justify-between gap-x-8 gap-y-4') }}>
    <div class="max-w-teks">
        @if ($eyebrow)
            <p class="mb-2 text-sm font-semibold text-aksen-600">{{ $eyebrow }}</p>
        @endif

        <{{ $tingkat }} class="{{ $tingkat === 'h1' ? 'text-h1' : 'text-h2' }}">{{ $judul }}</{{ $tingkat }}>

        @if ($deskripsi)
            <p class="mt-3 text-netral-600">{{ $deskripsi }}</p>
        @endif
    </div>

    @isset($aksi)
        <div class="flex flex-wrap items-center gap-3">{{ $aksi }}</div>
    @endisset
</div>
