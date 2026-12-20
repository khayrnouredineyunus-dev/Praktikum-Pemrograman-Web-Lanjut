@props(['action', 'judul', 'pesan', 'tombol' => 'Hapus', 'method' => null])

<form action="{{ $action }}" method="POST" x-data x-on:submit.prevent="$dispatch('konfirmasi', $el)" data-judul="{{ $judul }}" data-pesan="{{ $pesan }}" data-tombol="{{ $tombol }}" {{ $attributes }}>
    @csrf
    @if ($method)
        @method($method)
    @endif
    {{ $slot }}
</form>
