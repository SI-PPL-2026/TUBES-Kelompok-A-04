<x-layout role="superadmin" title="Tambah Detail Buku - Perpustakaan SMP IT">
    <a href="{{ route('admin.buku.index') }}" class="inline-flex items-center gap-1.5 t-12-regular text-gray mb-4">
        <span aria-hidden="true">&larr;</span>
        <span>Kembali ke Buku</span>
    </a>

    <x-ui.page-header title="Tambahkan Informasi Detail Buku" />

    <div class="ui-section mt-5">
        <form action="{{ route('admin.buku.store') }}" method="POST"
              class="rounded-3xl bg-white p-6 sm:p-8 space-y-5">
            @csrf

            <x-ui.input
                label="Judul"
                name="judul_buku"
                placeholder="Masukan judul buku"
                required
            />

            <x-ui.field-row class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div class="ui-field">
                    <label for="id_kategori" class="ui-field__label">Kategori</label>
                    <select id="id_kategori" name="id_kategori"
                            style="padding-right: 2.5rem;"
                            class="ui-control bg-white @error('id_kategori') ui-control--invalid @enderror">
                        <option value="">Pilih kategori buku</option>
                        @foreach ($kategoriList as $kat)
                            <option value="{{ $kat['id'] }}" {{ (string) old('id_kategori') === (string) $kat['id'] ? 'selected' : '' }}>
                                {{ $kat['nama'] }}
                            </option>
                        @endforeach
                    </select>
                    @error('id_kategori')
                        <p class="ui-field__error" role="alert">{{ $message }}</p>
                    @enderror
                </div>

                <x-ui.input
                    label="Penulis"
                    name="penulis_buku"
                    placeholder="Masukan penulis"
                    required
                />
            </x-ui.field-row>

            <x-ui.field-row class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <x-ui.input
                    label="Penerbit (opsional)"
                    name="penerbit_buku"
                    placeholder="Masukan penerbit buku"
                />

                <x-ui.input
                    label="Tahun Terbit (opsional)"
                    name="tahun_terbit_buku"
                    type="number"
                    min="1000"
                    max="{{ date('Y') }}"
                    placeholder="Masukan tahun terbit buku"
                />
            </x-ui.field-row>

            <div class="pt-3 flex items-center justify-end gap-3">
                <x-ui.button variant="secondary" :href="route('admin.buku.index')">
                    Batal
                </x-ui.button>
                <x-ui.button variant="primary" type="submit">
                    Simpan Perubahan
                </x-ui.button>
            </div>
        </form>
    </div>
</x-layout>