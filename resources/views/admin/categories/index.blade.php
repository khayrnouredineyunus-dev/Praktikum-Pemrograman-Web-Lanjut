@extends('layouts.app')

@section('title', 'Kelola Kategori - Portfolio')

@section('content')
<div class="container">
    <h1>Kelola Kategori</h1>
    <p class="kartu-meta">Ubah nama kategori. Slug tetap sama supaya link filter lama tidak rusak.</p>

    <div class="tabel-gulir">
        <table class="tabel-pesan">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Slug</th>
                    <th>Jumlah project</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($categories as $category)
                    @php($bag = 'kategori'.$category->id)
                    <tr>
                        <td>
                            <form action="{{ route('admin.categories.update', $category) }}" method="POST" class="flex gap-2">
                                @csrf
                                @method('PUT')
                                <x-ui.input name="name" :id="'nama-'.$category->id" :bag="$bag" maxlength="100"
                                    :value="$errors->getBag($bag)->any() ? old('name') : $category->name"
                                    aria-label="Nama kategori {{ $category->name }}" />
                                <x-ui.button varian="secondary">Simpan</x-ui.button>
                            </form>
                            @if ($errors->getBag($bag)->any())
                                <p class="pesan-error" id="nama-{{ $category->id }}-galat">{{ $errors->getBag($bag)->first('name') }}</p>
                            @endif
                        </td>
                        <td>{{ $category->slug }}</td>
                        <td>{{ $category->projects_count }}</td>
                    </tr>
                @empty
                    <tr><td colspan="3">Belum ada kategori.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <p class="aksi"><a href="{{ route('dashboard') }}">Kembali ke dashboard</a></p>
</div>
@endsection
