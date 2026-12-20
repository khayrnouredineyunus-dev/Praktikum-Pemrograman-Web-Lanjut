@extends('layouts.app')

@section('title', 'Pesan Masuk - Portfolio')

@section('content')
<div class="container">
    <h1>Pesan Masuk</h1>
    <p class="kartu-meta">Pesan dari formulir Contact, yang terbaru di atas.</p>

    @if ($contacts->isEmpty())
        <p class="kosong">Belum ada pesan masuk.</p>
    @else
        <div class="tabel-gulir">
            <table class="tabel-pesan">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Subjek</th>
                        <th>Dikirim</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($contacts as $contact)
                        <tr class="{{ $contact->is_read ? '' : 'belum-dibaca' }}">
                            <td><a href="{{ route('admin.contacts.show', $contact) }}">{{ $contact->name }}</a></td>
                            <td>{{ $contact->email }}</td>
                            <td>{{ $contact->subject ?: '-' }}</td>
                            <td>{{ $contact->created_at->timezone('Asia/Jakarta')->format('d M Y, H:i') }}</td>
                            <td>
                                @if ($contact->is_read)
                                    <span class="lencana lencana-sudah">Sudah dibaca</span>
                                @else
                                    <span class="lencana lencana-belum">Belum dibaca</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{ $contacts->links() }}
    @endif
</div>
@endsection
