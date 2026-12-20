@props(['nama'])

@php
    $kata = preg_split('/\s+/', trim($nama));
    $inisial = mb_strtoupper(mb_substr($kata[0], 0, 1).(count($kata) > 1 ? mb_substr(end($kata), 0, 1) : ''));
@endphp

<span {{ $attributes->class('inline-grid h-9 w-9 shrink-0 place-items-center rounded-full bg-aksen-100 text-sm font-bold text-aksen-800') }} aria-hidden="true">{{ $inisial }}</span>
