@php
    $foto = $project->images->map(fn ($gambar) => [
        'url'     => asset('storage/'.$gambar->path),
        'alt'     => $gambar->caption ?: 'Foto '.$project->judul,
        'caption' => $gambar->caption,
    ])->values();
@endphp

<section class="mt-14" x-data="{ foto: {{ \Illuminate\Support\Js::from($foto) }}, i: 0, geser(n) { this.i = (this.i + n + this.foto.length) % this.foto.length } }">
    <h2 class="text-h2">Galeri</h2>

    <ul class="mt-6 grid grid-cols-2 gap-4 md:grid-cols-3">
        @foreach ($foto as $f)
            <li>
                <figure>
                    <a href="{{ $f['url'] }}" x-on:click.prevent="i = {{ $loop->index }}; $refs.lightbox.showModal()" class="block overflow-hidden rounded-kartu border border-netral-200" aria-label="Perbesar foto {{ $loop->iteration }}: {{ $f['alt'] }}">
                        <img src="{{ $f['url'] }}" alt="" width="600" height="450" loading="lazy" class="aspect-[4/3] w-full object-cover transition-transform duration-200 hover:scale-[1.03]">
                    </a>
                    @if ($f['caption'])
                        <figcaption class="mt-2 text-sm text-netral-600">{{ $f['caption'] }}</figcaption>
                    @endif
                </figure>
            </li>
        @endforeach
    </ul>

    <dialog x-ref="lightbox" x-on:click.self="$el.close()" x-on:keydown.right.prevent="geser(1)" x-on:keydown.left.prevent="geser(-1)" aria-label="Galeri {{ $project->judul }}"
        class="m-auto max-h-none w-full max-w-5xl bg-transparent p-4 text-white backdrop:bg-black/85 [&_button]:grid [&_button]:h-11 [&_button]:w-11 [&_button]:place-items-center [&_button]:rounded-full [&_button]:bg-black/60 [&_button]:outline-white">
        <div class="mb-3 flex items-center justify-between gap-4">
            <p aria-live="polite" class="text-sm">Foto <span x-text="i + 1"></span> dari <span x-text="foto.length"></span></p>
            <button type="button" x-on:click="$refs.lightbox.close()" aria-label="Tutup galeri"><x-ui.icon name="x-mark" size="24" /></button>
        </div>
        <img :src="foto[i].url" :alt="foto[i].alt" class="mx-auto max-h-[72dvh] w-auto max-w-full rounded-kontrol">
        <div class="mt-3 flex min-h-11 items-center justify-between gap-4">
            <button type="button" x-on:click="geser(-1)" x-show="foto.length > 1" aria-label="Foto sebelumnya"><x-ui.icon name="chevron-left" size="24" /></button>
            <p x-text="foto[i].caption" class="flex-1 text-center"></p>
            <button type="button" x-on:click="geser(1)" x-show="foto.length > 1" aria-label="Foto berikutnya"><x-ui.icon name="chevron-right" size="24" /></button>
        </div>
    </dialog>
</section>
