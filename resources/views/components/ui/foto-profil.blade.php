@props(['nama'])

@php($foto = config('portfolio.foto'))

@if ($foto && is_file(public_path($foto)))
    <img src="{{ asset($foto) }}" alt="Foto {{ $nama }}" width="720" height="900" fetchpriority="high" {{ $attributes->class('aspect-[4/5] w-full rounded-kartu bg-netral-200 object-cover') }}>
@else
    <div aria-hidden="true" {{ $attributes->class('relative aspect-[4/5] w-full overflow-hidden rounded-kartu bg-utama') }}>
        <span class="absolute -bottom-10 -left-4 text-[18rem] font-extrabold leading-none tracking-tighter text-white">KNY</span>
    </div>
@endif
