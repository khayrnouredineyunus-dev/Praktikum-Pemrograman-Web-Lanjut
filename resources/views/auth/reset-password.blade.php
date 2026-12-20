<x-guest-layout judul="Buat kata sandi baru">
    <form method="POST" action="{{ route('password.store') }}" class="grid gap-5">
        @csrf
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <x-ui.field name="email" label="Email">
            <x-ui.input type="email" :value="old('email', $request->email)" required autofocus autocomplete="username" />
        </x-ui.field>

        <x-ui.field name="password" label="Kata sandi baru">
            <x-ui.input type="password" required autocomplete="new-password" />
        </x-ui.field>

        <x-ui.field name="password_confirmation" label="Ulangi kata sandi baru">
            <x-ui.input type="password" required autocomplete="new-password" />
        </x-ui.field>

        <x-ui.button>Simpan kata sandi</x-ui.button>
    </form>
</x-guest-layout>
