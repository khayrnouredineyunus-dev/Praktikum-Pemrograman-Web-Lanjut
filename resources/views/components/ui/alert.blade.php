@props(['jenis' => 'info', 'tutup' => false])

@php
    $gaya = [
        'sukses'     => ['border-sukses/30 bg-sukses-lembut text-sukses', 'check-circle'],
        'peringatan' => ['border-peringatan/30 bg-peringatan-lembut text-peringatan', 'exclamation-triangle'],
        'bahaya'     => ['border-bahaya/30 bg-bahaya-lembut text-bahaya', 'exclamation-triangle'],
        'info'       => ['border-info/30 bg-info-lembut text-info', 'information-circle'],
    ][$jenis];
@endphp

<div role="{{ $jenis === 'bahaya' ? 'alert' : 'status' }}" {{ $attributes->class(['flex items-start gap-3 rounded-kontrol border px-4 py-3 text-[0.9375rem]', $gaya[0]]) }}>
    <x-ui.icon :name="$gaya[1]" class="mt-0.5" />
    <div class="min-w-0 flex-1">{{ $slot }}</div>

    @if ($tutup)
        <button type="button" x-on:click="tampil = false" class="-my-2 -mr-3 grid h-10 w-10 shrink-0 place-items-center rounded-kontrol" aria-label="Tutup pemberitahuan">
            <x-ui.icon name="x-mark" />
        </button>
    @endif
</div>
