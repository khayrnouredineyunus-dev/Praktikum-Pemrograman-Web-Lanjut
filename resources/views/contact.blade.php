@extends('layouts.app')

@section('title', 'Kontak - Khayr Nouredine Yunus')
@section('deskripsi', 'Kirim pesan ke Khayr Nouredine Yunus untuk bertanya soal proyek atau mengajak bekerja sama.')
@section('kelas-main', '')

@section('content')
    <section class="wadah py-10 md:py-16">
        @if (session('success'))
            <x-ui.alert jenis="sukses" class="mb-8">{{ session('success') }}</x-ui.alert>
        @endif

        <div class="grid gap-8 md:grid-cols-12 md:gap-12">
            <div class="md:col-span-5">
                <h1 class="text-h1">Kontak</h1>
                <p class="mt-4 text-lg text-netral-700">Punya pertanyaan atau ingin bekerja sama? Tulis pesannya di formulir ini.</p>
                <x-ui.social-links class="mt-4" />
                <p class="mt-4 text-sm text-netral-600">Formulir dibatasi tiga kali kirim per menit.</p>
            </div>

            <x-ui.card class="md:col-span-7">
                <form action="{{ route('contact.store') }}" method="POST" novalidate class="grid gap-5"
                    x-data="{ kirim: false }" x-on:submit="kirim = true" x-on:pageshow.window="kirim = false">
                    @csrf

                    <x-ui.field name="name" label="Nama">
                        <x-ui.input :value="old('name')" autocomplete="name" required />
                    </x-ui.field>

                    <x-ui.field name="email" label="Email">
                        <x-ui.input type="email" :value="old('email')" autocomplete="email" required />
                    </x-ui.field>

                    <x-ui.field name="subject" label="Subjek" opsional>
                        <x-ui.input :value="old('subject')" />
                    </x-ui.field>

                    <x-ui.field name="message" label="Pesan" bantu="Minimal 10 karakter.">
                        <x-ui.textarea rows="6" required>{{ old('message') }}</x-ui.textarea>
                    </x-ui.field>

                    <x-ui.button class="sm:justify-self-start" x-bind:disabled="kirim"><span x-text="kirim ? 'Mengirim...' : 'Kirim pesan'">Kirim pesan</span></x-ui.button>
                </form>
            </x-ui.card>
        </div>
    </section>
@endsection
