<x-guest-layout judul="Konfirmasi kata sandi" deskripsi="Tulis kata sandimu sekali lagi sebelum melanjutkan.">
    <form method="POST" action="{{ route('password.confirm') }}" class="grid gap-5">
        @csrf

        <x-ui.field name="password" label="Kata sandi">
            <x-ui.input type="password" required autofocus autocomplete="current-password" />
        </x-ui.field>

        <x-ui.button>Konfirmasi</x-ui.button>
    </form>
</x-guest-layout>
