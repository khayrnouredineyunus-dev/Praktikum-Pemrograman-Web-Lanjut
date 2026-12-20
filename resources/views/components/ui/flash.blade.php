{{-- Pesan sukses hilang sendiri setelah lima detik, pesan hapus dan galat tetap sampai ditutup. --}}
@foreach (['success' => 'sukses', 'deleted' => 'bahaya', 'error' => 'bahaya'] as $kunci => $jenis)
    @if (session($kunci))
        <div
            x-data="{ tampil: true }"
            x-show="tampil"
            x-transition.opacity
            @if ($jenis === 'sukses') x-init="setTimeout(() => tampil = false, 5000)" @endif
            class="fixed inset-x-4 top-20 z-30 sm:left-auto sm:right-6 sm:w-96"
        >
            <x-ui.alert :jenis="$jenis" tutup class="shadow-angkat">{{ session($kunci) }}</x-ui.alert>
        </div>
    @endif
@endforeach
