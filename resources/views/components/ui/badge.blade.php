@props(['warna' => 'netral', 'href' => null])

@php
    $kelas = [
        'inline-flex items-center gap-1 rounded-full border px-2.5 py-0.5 text-[0.8125rem] font-medium leading-5',
        [
            'netral'     => 'border-netral-200 bg-netral-100 text-netral-700',
            'aksen'      => 'border-aksen-200 bg-aksen-50 text-aksen-700',
            'sukses'     => 'border-sukses/25 bg-sukses-lembut text-sukses',
            'peringatan' => 'border-peringatan/30 bg-peringatan-lembut text-peringatan',
            'bahaya'     => 'border-bahaya/25 bg-bahaya-lembut text-bahaya',
            'info'       => 'border-info/25 bg-info-lembut text-info',
        ][$warna],
        'transition-colors hover:border-aksen-600 hover:text-aksen-700' => $href,
    ];
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->class($kelas) }}>{{ $slot }}</a>
@else
    <span {{ $attributes->class($kelas) }}>{{ $slot }}</span>
@endif
