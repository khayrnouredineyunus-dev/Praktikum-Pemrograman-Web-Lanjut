<x-guest-layout judul="Daftar">
    <form method="POST" action="{{ url('/register') }}" class="grid gap-5">
        @csrf

        <x-ui.field name="name" label="Nama">
            <x-ui.input :value="old('name')" required autofocus autocomplete="name" />
        </x-ui.field>

        <x-ui.field name="email" label="Email">
            <x-ui.input type="email" :value="old('email')" required autocomplete="username" />
        </x-ui.field>

        <x-ui.field name="password" label="Kata sandi">
            <x-ui.input type="password" required autocomplete="new-password" />
        </x-ui.field>

        <x-ui.field name="password_confirmation" label="Ulangi kata sandi">
            <x-ui.input type="password" required autocomplete="new-password" />
        </x-ui.field>

        <x-ui.button>Daftar</x-ui.button>
        <a href="{{ route('login') }}" class="tautan inline-flex min-h-11 items-center justify-self-start">Sudah punya akun? Masuk</a>
    </form>
</x-guest-layout>
