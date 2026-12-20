<div x-data="{ buka: false }" x-on:click.outside="buka = false" x-on:keydown.escape.stop="buka = false; $refs.pemicu.focus()" {{ $attributes->class('relative') }}>
    <button type="button" x-ref="pemicu" x-on:click="buka = ! buka" :aria-expanded="buka" aria-expanded="false" aria-controls="menu-pengguna" aria-label="Menu pengguna {{ auth()->user()->name }}" class="flex min-h-11 items-center gap-1.5 rounded-full px-1">
        <x-ui.avatar :nama="auth()->user()->name" />
        <x-ui.icon name="chevron-down" size="16" class="text-netral-600" />
    </button>

    <div id="menu-pengguna" x-show="buka" x-cloak x-transition.opacity.duration.150ms class="absolute right-0 top-full z-30 mt-2 w-56 rounded-kartu border border-netral-200 bg-permukaan p-1.5 shadow-angkat [&_a]:flex [&_a]:min-h-11 [&_a]:items-center [&_a]:rounded-kontrol [&_a]:px-3 [&_button]:flex [&_button]:min-h-11 [&_button]:w-full [&_button]:items-center [&_button]:rounded-kontrol [&_button]:px-3">
        <p class="truncate border-b border-netral-200 px-3 pb-2 pt-1 text-sm text-netral-600">{{ auth()->user()->name }}</p>
        <a href="{{ route('dashboard') }}" class="mt-1 hover:bg-netral-100">Dashboard</a>
        @if (auth()->user()->role === 'admin')
            <a href="{{ route('posts.index') }}" class="hover:bg-netral-100">Post</a>
            <a href="{{ route('admin.contacts.index') }}" class="hover:bg-netral-100">Pesan</a>
        @endif
        <a href="{{ route('profile-saya') }}" class="hover:bg-netral-100">Profil</a>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="hover:bg-netral-100">Keluar</button>
        </form>
    </div>
</div>
