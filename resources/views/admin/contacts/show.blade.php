@extends('layouts.app')

@section('title', 'Detail Pesan - Portfolio')

@section('content')
<div class="container">
    <h1>Detail Pesan</h1>

    <dl class="detail-pesan">
        <dt>Nama</dt>
        <dd>{{ $contact->name }}</dd>

        <dt>Email</dt>
        <dd><a href="mailto:{{ $contact->email }}">{{ $contact->email }}</a></dd>

        <dt>Subjek</dt>
        <dd>{{ $contact->subject ?: '-' }}</dd>

        <dt>Dikirim</dt>
        <dd>{{ $contact->created_at->timezone('Asia/Jakarta')->format('d M Y, H:i') }} WIB</dd>

        <dt>Status</dt>
        <dd><span class="lencana lencana-sudah">Sudah dibaca</span></dd>
    </dl>

    <div class="isi-pesan">{!! nl2br(e($contact->message)) !!}</div>

    <p class="aksi"><a href="{{ route('admin.contacts.index') }}">&larr; Kembali ke daftar pesan</a></p>
</div>
@endsection
