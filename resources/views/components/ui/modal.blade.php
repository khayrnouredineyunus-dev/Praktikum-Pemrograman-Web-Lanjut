{{-- Satu dialog konfirmasi untuk semua form yang memakai x-ui.confirm. Elemen dialog sudah menahan fokus dan menutup dengan Esc. --}}
<dialog
    x-data="{ form: null, judul: '', pesan: '', tombol: '' }"
    x-on:konfirmasi.window="form = $event.detail; judul = form.dataset.judul; pesan = form.dataset.pesan; tombol = form.dataset.tombol; $el.showModal()"
    x-on:click.self="$el.close()"
    aria-labelledby="konfirmasi-judul"
    aria-describedby="konfirmasi-pesan"
    class="w-[calc(100%-2rem)] max-w-md rounded-kartu border border-netral-200 bg-permukaan p-0 text-netral-900 shadow-angkat backdrop:bg-black/50"
>
    <div class="p-6">
        <h2 id="konfirmasi-judul" class="text-h3" x-text="judul"></h2>
        <p id="konfirmasi-pesan" class="mt-2 text-netral-600" x-text="pesan"></p>
        <div class="mt-6 flex flex-wrap justify-end gap-3">
            <x-ui.button type="button" varian="secondary" autofocus x-on:click="$root.close()">Batal</x-ui.button>
            <x-ui.button type="button" varian="danger" x-on:click="$root.close(); form.submit()"><span x-text="tombol"></span></x-ui.button>
        </div>
    </div>
</dialog>
