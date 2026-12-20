<x-guest-layout judul="Masuk" deskripsi="Masuk untuk mengelola isi portfolio.">
    @if (session('status'))
        <x-ui.alert jenis="sukses" class="mb-6">{{ session('status') }}</x-ui.alert>
    @endif

    <form method="POST" action="{{ route('login') }}" class="grid gap-5">
        @csrf

        <x-ui.field name="email" label="Email">
            <x-ui.input type="email" :value="old('email')" required autofocus autocomplete="username" />
        </x-ui.field>

        <x-ui.field name="password" label="Kata sandi">
            <x-ui.input type="password" required autocomplete="current-password" />
        </x-ui.field>

        <div class="flex flex-wrap items-center justify-between gap-x-4">
            <x-ui.checkbox name="remember" id="remember_me" value="on">Ingat saya</x-ui.checkbox>
            <a href="{{ route('password.request') }}" class="tautan inline-flex min-h-11 items-center text-[0.9375rem]">Lupa kata sandi?</a>
        </div>

        <x-ui.button>Masuk</x-ui.button>
    </form>
</x-guest-layout>
