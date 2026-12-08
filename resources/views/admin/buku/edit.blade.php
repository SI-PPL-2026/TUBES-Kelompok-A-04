<x-layout role="superadmin" title="Edit Detail Buku - Perpustakaan SMP IT">
    <div class="max-w-5xl mx-auto">
        @if (session('success'))
            <div class="mb-5 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-5 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="mb-5">
            <a href="{{ route('admin.buku.index') }}"
               class="inline-flex items-center gap-1.5 text-xs font-medium text-slate-500 hover:text-slate-900 transition mb-3">
                <span>&larr;</span>
                <span>Kembali ke Buku</span>
            </a>

            <h1 class="text-2xl font-bold tracking-tight text-slate-900">
                Edit Detail Informasi Buku Anda
            </h1>
        </div>

        <div class="rounded-[28px] bg-slate-100/80 p-4 sm:p-6">
            <form action="{{ route('admin.buku.update', $buku) }}" method="POST"
                  class="rounded-3xl bg-white border border-slate-100 p-6 sm:p-8 shadow-[0_2px_12px_rgba(15,23,42,0.03)] space-y-5">
                @csrf
                @method('PUT')

                @php
                    $selectedKategori = (string) old('id_kategori', $buku->id_kategori ?? '');
                @endphp

                <div class="ui-field">
                    <label for="judul_buku" class="ui-field__label">Judul</label>
                    <input type="text"
                           id="judul_buku"
                           name="judul_buku"
                           value="{{ old('judul_buku', $buku->judul_buku) }}"
                           required
                           placeholder="Masukan judul buku"
                           class="ui-control bg-white @error('judul_buku') ui-control--invalid @enderror">
                    @error('judul_buku')
                        <p class="ui-field__error" role="alert">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div class="ui-field">
                        <label for="id_kategori" class="ui-field__label">Kategori</label>
                        <select id="id_kategori"
                                name="id_kategori"
                                style="padding-left: 1rem; padding-right: 2.5rem;"
                                class="ui-control bg-white @error('id_kategori') ui-control--invalid @enderror">
                            <option value="">Pilih kategori buku</option>
                            @foreach ($kategoriList as $kat)
                                <option value="{{ $kat['id'] }}" {{ $selectedKategori === (string) $kat['id'] ? 'selected' : '' }}>
                                    {{ $kat['nama'] }}
                                </option>
                            @endforeach
                        </select>
                        @error('id_kategori')
                            <p class="ui-field__error" role="alert">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="ui-field">
                        <label for="penulis_buku" class="ui-field__label">Penulis</label>
                        <input type="text"
                               id="penulis_buku"
                               name="penulis_buku"
                               value="{{ old('penulis_buku', $buku->penulis_buku) }}"
                               required
                               placeholder="Masukan penulis"
                               class="ui-control bg-white @error('penulis_buku') ui-control--invalid @enderror">
                        @error('penulis_buku')
                            <p class="ui-field__error" role="alert">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div class="ui-field">
                        <label for="penerbit_buku" class="ui-field__label">Penerbit (opsional)</label>
                        <input type="text"
                               id="penerbit_buku"
                               name="penerbit_buku"
                               value="{{ old('penerbit_buku', $buku->penerbit_buku) }}"
                               placeholder="Masukan penerbit buku"
                               class="ui-control bg-white @error('penerbit_buku') ui-control--invalid @enderror">
                        @error('penerbit_buku')
                            <p class="ui-field__error" role="alert">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="ui-field">
                        <label for="tahun_terbit_buku" class="ui-field__label">Tahun Terbit (opsional)</label>
                        <input type="number"
                               id="tahun_terbit_buku"
                               name="tahun_terbit_buku"
                               min="1000"
                               max="{{ date('Y') }}"
                               value="{{ old('tahun_terbit_buku', $buku->tahun_terbit_buku) }}"
                               placeholder="Masukan tahun terbit buku"
                               class="ui-control bg-white @error('tahun_terbit_buku') ui-control--invalid @enderror">
                        @error('tahun_terbit_buku')
                            <p class="ui-field__error" role="alert">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="pt-3 flex items-center justify-end gap-3">
                    <x-ui.button variant="secondary" :href="route('admin.buku.show', $buku)">
                        Batal
                    </x-ui.button>
                    <x-ui.button variant="primary" type="submit">
                        Simpan Perubahan
                    </x-ui.button>
                </div>
            </form>
        </div>
    </div>
</x-layout>