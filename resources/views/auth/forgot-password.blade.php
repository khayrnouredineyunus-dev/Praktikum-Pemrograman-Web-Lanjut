<x-guest-layout judul="Lupa kata sandi" deskripsi="Tulis email akunmu. Kami kirim tautan untuk membuat kata sandi baru.">
    @if (session('status'))
        <x-ui.alert jenis="sukses" class="mb-6">{{ session('status') }}</x-ui.alert>
    @endif

    <form method="POST" action="{{ route('password.email') }}" class="grid gap-5">
        @csrf

        <x-ui.field name="email" label="Email">
            <x-ui.input type="email" :value="old('email')" required autofocus autocomplete="username" />
        </x-ui.field>

        <x-ui.button>Kirim tautan</x-ui.button>
        <a href="{{ route('login') }}" class="tautan inline-flex min-h-11 items-center justify-self-start">Kembali ke halaman masuk</a>
    </form>
</x-guest-layout>
