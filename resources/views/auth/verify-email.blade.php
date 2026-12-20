<x-guest-layout judul="Verifikasi email" deskripsi="Buka tautan yang kami kirim ke emailmu. Kalau belum masuk, kirim ulang lewat tombol di bawah.">
    @if (session('status') == 'verification-link-sent')
        <x-ui.alert jenis="sukses" class="mb-6">Tautan verifikasi baru sudah dikirim ke emailmu.</x-ui.alert>
    @endif

    <div class="flex flex-wrap items-center gap-3">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <x-ui.button>Kirim ulang email</x-ui.button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <x-ui.button varian="ghost">Keluar</x-ui.button>
        </form>
    </div>
</x-guest-layout>
