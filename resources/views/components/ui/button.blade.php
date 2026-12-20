@props(['varian' => 'primary', 'ukuran' => 'md', 'href' => null, 'type' => 'submit'])

@php
    $kelas = [
        'inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-kontrol font-semibold transition duration-150 active:translate-y-px disabled:cursor-not-allowed disabled:opacity-60',
        ['sm' => 'min-h-11 px-3.5 text-sm sm:min-h-9', 'md' => 'min-h-11 px-5 text-[0.9375rem]'][$ukuran],
        [
            'primary'   => 'bg-utama text-white hover:bg-utama-tua',
            'secondary' => 'border border-netral-400 bg-permukaan text-netral-900 hover:border-netral-900',
            'ghost'     => 'text-netral-700 hover:bg-netral-100 hover:text-netral-900',
            'danger'    => 'border border-bahaya/40 bg-permukaan text-bahaya hover:border-bahaya hover:bg-bahaya-lembut',
        ][$varian],
    ];
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->class($kelas) }}>{{ $slot }}</a>
@else
    <button type="{{ $type }}" {{ $attributes->class($kelas) }}>{{ $slot }}</button>
@endif
