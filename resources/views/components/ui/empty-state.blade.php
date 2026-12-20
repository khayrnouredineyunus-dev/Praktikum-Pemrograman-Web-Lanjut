@props(['judul', 'ikon' => 'inbox'])

<div {{ $attributes->class('rounded-kartu border border-dashed border-netral-300 px-6 py-14 text-center') }}>
    <x-ui.icon :name="$ikon" size="40" class="mx-auto text-netral-500" />
    <p class="mt-4 text-h3 font-bold">{{ $judul }}</p>
    <div class="mx-auto mt-2 max-w-md text-netral-600">{{ $slot }}</div>

    @isset($aksi)
        <div class="mt-6 flex flex-wrap justify-center gap-3">{{ $aksi }}</div>
    @endisset
</div>
