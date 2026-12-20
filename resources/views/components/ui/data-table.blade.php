@props(['keterangan', 'kolom' => []])

<div {{ $attributes->class('overflow-x-auto rounded-kartu border border-netral-200 bg-permukaan shadow-halus') }}>
    <table class="w-full text-left text-[0.9375rem]">
        <caption class="sr-only">{{ $keterangan }}</caption>
        <thead class="border-b border-netral-200 bg-netral-50 text-sm text-netral-600">
            <tr>
                @foreach ($kolom as $judul)
                    <th scope="col" class="px-5 py-3 font-semibold">{{ $judul }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody class="divide-y divide-netral-200 [&_td]:px-5 [&_td]:py-3.5">
            {{ $slot }}
        </tbody>
    </table>
</div>
