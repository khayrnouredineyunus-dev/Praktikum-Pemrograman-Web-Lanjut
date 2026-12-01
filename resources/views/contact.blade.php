@extends('layouts.app')

@section('title', 'Contact - Portfolio')

@section('content')
<div class="container">
    <h1>Contact</h1>
    <p class="hero-sapa">Punya pertanyaan atau ingin bekerja sama? Kirim pesan lewat formulir di bawah ini. Formulir dibatasi 3 kali kirim per menit untuk mencegah spam.</p>

    @if (session('success'))
        <div class="pesan-sukses">{{ session('success') }}</div>
    @endif

    <form action="{{ route('contact.store') }}" method="POST" class="form-kontak" novalidate>
        @csrf

        <div class="form-group">
            <label for="name">Nama</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" class="@error('name') input-error @enderror">
            @error('name')
                <p class="pesan-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" class="@error('email') input-error @enderror">
            @error('email')
                <p class="pesan-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label for="subject">Subjek (opsional)</label>
            <input type="text" id="subject" name="subject" value="{{ old('subject') }}" class="@error('subject') input-error @enderror">
            @error('subject')
                <p class="pesan-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label for="message">Pesan</label>
            <textarea id="message" name="message" rows="6" class="@error('message') input-error @enderror">{{ old('message') }}</textarea>
            @error('message')
                <p class="pesan-error">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit">Kirim Pesan</button>
    </form>
</div>
@endsection
