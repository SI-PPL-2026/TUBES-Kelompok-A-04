<x-app-layout :nav="config('menu.petugas')" title="Denda - Perpustakaan SMP IT">
    <div class="w-full max-w-7xl mx-auto">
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

        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-5">
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">Denda</h1>
            <x-ui.button type="button" id="open-create-modal" variant="primary">
                + Tambah Denda
            </x-ui.button>
        </div>

        <div class="ui-section">
            <div class="flex flex-wrap items-center justify-between gap-4 mb-5">
                <div class="inline-flex items-center gap-1 rounded-full bg-slate-100 p-1 text-sm shrink-0">
                    <a href="{{ route('petugas.denda.index', array_filter(['q' => $searchQuery])) }}"
                       class="rounded-full px-4 py-1.5 font-medium whitespace-nowrap transition {{ $activeStatus === 'all' ? 'bg-white text-slate-900 shadow-xs' : 'text-slate-500 hover:text-slate-800' }}">
                        Semua <span class="ml-1 text-xs text-slate-400">{{ $countAll }}</span>
                    </a>
                    <a href="{{ route('petugas.denda.index', array_filter(['status' => 'Belum Lunas', 'q' => $searchQuery])) }}"
                       class="rounded-full px-4 py-1.5 font-medium whitespace-nowrap transition {{ $activeStatus === 'Belum Lunas' ? 'bg-white text-slate-900 shadow-xs' : 'text-slate-500 hover:text-slate-800' }}">
                        Belum Lunas <span class="ml-1 text-xs text-slate-400">{{ $countBelumLunas }}</span>
                    </a>
                    <a href="{{ route('petugas.denda.index', array_filter(['status' => 'Lunas', 'q' => $searchQuery])) }}"
                       class="rounded-full px-4 py-1.5 font-medium whitespace-nowrap transition {{ $activeStatus === 'Lunas' ? 'bg-white text-slate-900 shadow-xs' : 'text-slate-500 hover:text-slate-800' }}">
                        Lunas <span class="ml-1 text-xs text-slate-400">{{ $countLunas }}</span>
                    </a>
                </div>

                <div class="flex items-center gap-4 shrink-0 ml-auto">
                    <div class="text-xs text-slate-500 whitespace-nowrap">
                        Belum lunas:
                        <span class="font-semibold text-slate-900">Rp{{ number_format($totalBelumLunas, 0, ',', '.') }}</span>
                    </div>

                    <div class="w-64 sm:w-72">
                        <x-ui.search
                            placeholder="Cari data denda..."
                            name="q"
                            :action="route('petugas.denda.index')"
                            class="w-full"
                        />
                    </div>
                </div>
            </div>

            <div class="rounded-3xl border border-slate-100 bg-white shadow-[0_2px_12px_rgba(15,23,42,0.03)] overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full text-xs">
                        <thead class="border-b border-slate-100 bg-slate-50/70 text-left text-slate-500">
                            <tr>
                                <th class="px-4 py-3.5 font-medium">Nama Siswa</th>
                                <th class="px-4 py-3.5 font-medium">Peminjaman</th>
                                <th class="px-4 py-3.5 font-medium">Jenis Denda</th>
                                <th class="px-4 py-3.5 font-medium">Jumlah</th>
                                <th class="px-4 py-3.5 font-medium">Total Denda</th>
                                <th class="px-4 py-3.5 font-medium">Status</th>
                                <th class="px-4 py-3.5 font-medium">Tgl Bayar</th>
                                <th class="px-4 py-3.5 font-medium text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($denda as $item)
                                @php
                                    $namaSiswa = '-';
                                    $labelPeminjaman = $item->id_peminjaman ? 'Peminjaman #' . $item->id_peminjaman : '-';
                                    $namaJenis = $item->jenisDenda->nama_denda ?? '-';
                                    $isLunas = $item->status_denda === \App\Models\Denda::STATUS_LUNAS;
                                @endphp
                                <tr class="hover:bg-slate-50/70 transition">
                                    <td class="px-4 py-3.5 font-medium text-slate-900 whitespace-nowrap">{{ $namaSiswa }}</td>
                                    <td class="px-4 py-3.5 text-indigo-700 whitespace-nowrap">{{ $labelPeminjaman }}</td>
                                    <td class="px-4 py-3.5 text-slate-700 whitespace-nowrap">{{ $namaJenis }}</td>
                                    <td class="px-4 py-3.5 text-slate-700 whitespace-nowrap">{{ $item->jumlah_denda }}</td>
                                    <td class="px-4 py-3.5 font-medium text-slate-900 whitespace-nowrap">
                                        Rp{{ number_format($item->total_denda, 0, ',', '.') }}
                                    </td>
                                    <td class="px-4 py-3.5 whitespace-nowrap">
                                        @if ($isLunas)
                                            <span class="inline-flex rounded-full bg-emerald-50 px-2.5 py-0.5 text-[11px] font-medium text-emerald-700">
                                                Lunas
                                            </span>
                                        @else
                                            <span class="inline-flex rounded-full bg-rose-50 px-2.5 py-0.5 text-[11px] font-medium text-rose-700">
                                                Belum Lunas
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3.5 text-slate-500 whitespace-nowrap">
                                        {{ $item->tanggal_bayar ? $item->tanggal_bayar->translatedFormat('d M Y') : '-' }}
                                    </td>
                                    <td class="px-4 py-3.5 text-right whitespace-nowrap">
                                        <div class="inline-flex items-center gap-2">
                                            <x-ui.icon-button
                                                type="button"
                                                icon="pencil-simple"
                                                :label="'Ubah Denda ' . ($namaSiswa !== '-' ? $namaSiswa : $namaJenis)"
                                                class="edit-btn text-slate-400 hover:text-slate-700 transition"
                                                data-update-url="{{ route('petugas.denda.update', $item->id_denda) }}"
                                                data-siswa="{{ $namaSiswa }}"
                                                data-peminjaman="{{ $item->id_peminjaman ?? '' }}"
                                                data-jenis="{{ $item->id_jenis_denda }}"
                                                data-jumlah="{{ $item->jumlah_denda }}"
                                                data-total="{{ $item->total_denda }}"
                                                data-status="{{ $item->status_denda }}"
                                                data-tanggal-bayar="{{ $item->tanggal_bayar ? $item->tanggal_bayar->format('Y-m-d') : '' }}" />

                                            <x-ui.icon-button
                                                type="button"
                                                icon="trash"
                                                :label="'Hapus Denda ' . ($namaSiswa !== '-' ? $namaSiswa : $namaJenis)"
                                                class="delete-btn text-rose-500 hover:text-rose-700 transition"
                                                data-delete-url="{{ route('petugas.denda.destroy', $item->id_denda) }}"
                                                data-siswa="{{ $namaSiswa }}"
                                                data-jenis="{{ $namaJenis }}" />
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="px-4 py-8 text-center text-slate-400">
                                        Belum ada data denda yang tercatat.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="px-4 py-3 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 text-xs text-slate-400">
                    <div>
                        @if ($denda->total() > 0)
                            Menampilkan {{ $denda->firstItem() }}–{{ $denda->lastItem() }} dari {{ $denda->total() }}
                        @else
                            Menampilkan 0 data
                        @endif
                    </div>
                    <div>
                        {{ $denda->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="create-modal" class="modal-backdrop fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/40 p-4">
        <div class="w-full max-w-md rounded-3xl bg-white p-6 shadow-xl">
            <div class="text-center mb-5">
                <div class="mx-auto mb-3 h-10 w-10 rounded-full bg-indigo-50 text-[#242468] flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                </div>
                <h2 class="text-lg font-bold text-slate-900">Tambah Denda</h2>
                <p class="text-xs text-slate-400 mt-1">Catat denda yang dikenakan pada peminjaman siswa</p>
            </div>

            <form action="{{ route('petugas.denda.store') }}" method="POST" class="space-y-4">
                @csrf

                @if (!empty($peminjamanList))
                    <div>
                        <label for="create-peminjaman" class="block text-xs font-medium text-slate-700 mb-1">Peminjaman</label>
                        <select id="create-peminjaman" name="id_peminjaman" required
                                class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm bg-white focus:border-[#242468] focus:outline-none">
                            <option value="">Cari siswa, buku, atau kode buku</option>
                            @foreach ($peminjamanList as $p)
                                <option value="{{ $p->id_peminjaman }}">
                                    {{ $p->siswa->nama_siswa ?? 'Siswa' }} — {{ $p->buku->judul_buku ?? ('Peminjaman #' . $p->id_peminjaman) }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                @else
                    <div>
                        <label for="create-peminjaman" class="block text-xs font-medium text-slate-700 mb-1">Peminjaman</label>
                        <input id="create-peminjaman" type="number" name="id_peminjaman"
                               placeholder="Cari siswa, buku, atau kode buku (ID Peminjaman)"
                               class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-[#242468] focus:outline-none">
                    </div>
                @endif

                <div>
                    <label for="create-jenis" class="block text-xs font-medium text-slate-700 mb-1">Jenis Denda</label>
                    <select id="create-jenis" name="id_jenis_denda" required
                            class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm bg-white focus:border-[#242468] focus:outline-none">
                        <option value="" data-nominal="0">Cari jenis denda</option>
                        @foreach ($jenisDendaList as $jd)
                            <option value="{{ $jd->id_jenis_denda }}" data-nominal="{{ $jd->nominal_denda }}">
                                {{ $jd->nama_denda }} (Rp{{ number_format($jd->nominal_denda, 0, ',', '.') }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="create-jumlah" class="block text-xs font-medium text-slate-700 mb-1">Jumlah</label>
                    <input id="create-jumlah" type="number" name="jumlah_denda" min="1" required
                           placeholder="Masukan jumlah denda"
                           class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-[#242468] focus:outline-none">
                </div>

                <div>
                    <label for="create-total-display" class="block text-xs font-medium text-slate-700 mb-1">Total Denda</label>
                    <input id="create-total-display" type="text" readonly value="Rp0"
                           class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm font-medium text-slate-700">
                </div>

                <div>
                    <label for="create-status" class="block text-xs font-medium text-slate-700 mb-1">Status</label>
                    <select id="create-status" name="status_denda" required
                            class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm bg-white focus:border-[#242468] focus:outline-none">
                        <option value="" selected disabled>Pilih status denda</option>
                        <option value="Belum Lunas">Belum Lunas</option>
                        <option value="Lunas">Lunas</option>
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-3 pt-2">
                    <x-ui.button type="button" variant="secondary" :block="true" data-close-modal="create-modal">
                        Batal
                    </x-ui.button>
                    <x-ui.button type="submit" variant="primary" :block="true">
                        Tambah
                    </x-ui.button>
                </div>
            </form>
        </div>
    </div>

    <div id="edit-modal" class="modal-backdrop fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/40 p-4 overflow-y-auto">
        <div class="w-full max-w-md rounded-3xl bg-white p-5 sm:p-6 shadow-xl my-auto">
            <div class="text-center mb-4">
                <div class="mx-auto mb-2.5 h-10 w-10 rounded-full bg-indigo-50 text-[#242468] flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                </div>
                <h2 id="edit-modal-title" class="text-lg font-bold text-slate-900">Ubah Denda</h2>
                <p class="text-xs text-slate-400 mt-1">Perbarui jika ada perubahan terkait dengan denda</p>
            </div>

            <form id="edit-form" method="POST" class="space-y-3.5">
                @csrf
                @method('PUT')

                <div>
                    <label for="edit-peminjaman" class="block text-xs font-medium text-slate-700 mb-1">Peminjaman</label>
                    <input id="edit-peminjaman" type="number" name="id_peminjaman"
                           placeholder="ID Peminjaman"
                           class="w-full rounded-xl border border-slate-200 px-3.5 py-2 text-sm focus:border-[#242468] focus:outline-none">
                </div>

                <div>
                    <label for="edit-jenis" class="block text-xs font-medium text-slate-700 mb-1">Jenis Denda</label>
                    <select id="edit-jenis" name="id_jenis_denda" required
                            class="w-full rounded-xl border border-slate-200 px-3.5 py-2 text-sm bg-white focus:border-[#242468] focus:outline-none">
                        @foreach ($jenisDendaList as $jd)
                            <option value="{{ $jd->id_jenis_denda }}" data-nominal="{{ $jd->nominal_denda }}">
                                {{ $jd->nama_denda }} (Rp{{ number_format($jd->nominal_denda, 0, ',', '.') }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="edit-jumlah" class="block text-xs font-medium text-slate-700 mb-1">Jumlah</label>
                    <input id="edit-jumlah" type="number" name="jumlah_denda" min="1" required
                           placeholder="Masukan jumlah denda"
                           class="w-full rounded-xl border border-slate-200 px-3.5 py-2 text-sm focus:border-[#242468] focus:outline-none">
                </div>

                <div>
                    <label for="edit-total-display" class="block text-xs font-medium text-slate-700 mb-1">Total Denda</label>
                    <input id="edit-total-display" type="text" readonly value="Rp0"
                           class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2 text-sm font-medium text-slate-700">
                </div>

                <div>
                    <label for="edit-status" class="block text-xs font-medium text-slate-700 mb-1">Status</label>
                    <select id="edit-status" name="status_denda" required
                            class="w-full rounded-xl border border-slate-200 px-3.5 py-2 text-sm bg-white focus:border-[#242468] focus:outline-none">
                        <option value="Belum Lunas">Belum Lunas</option>
                        <option value="Lunas">Lunas</option>
                    </select>
                </div>

                <div id="edit-tanggal-bayar-wrap">
                    <label for="edit-tanggal-bayar" class="block text-xs font-medium text-slate-700 mb-1">Tanggal Bayar</label>
                    <input id="edit-tanggal-bayar" type="date" name="tanggal_bayar"
                           class="w-full rounded-xl border border-slate-200 px-3.5 py-2 text-sm focus:border-[#242468] focus:outline-none">
                </div>

                <div class="grid grid-cols-2 gap-3 pt-2">
                    <x-ui.button type="button" variant="secondary" :block="true" data-close-modal="edit-modal">
                        Batal
                    </x-ui.button>
                    <x-ui.button type="submit" variant="primary" :block="true">
                        Simpan Perubahan
                    </x-ui.button>
                </div>
            </form>
        </div>
    </div>

    <x-ui.confirm-delete
        name="delete-modal"
        title="Hapus Denda?"
        description="Jika anda menghapus denda ini, maka data denda ini akan hilang"
        action=""
    />

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const formatRupiah = (num) => 'Rp' + Number(num || 0).toLocaleString('id-ID');

            const openModal = (id) => {
                window.dispatchEvent(new CustomEvent('open-modal', { detail: id }));
                const el = document.getElementById(id);
                if (!el) return;
                el.classList.remove('hidden');
                el.classList.add('flex');
            };

            const closeModal = (id) => {
                window.dispatchEvent(new CustomEvent('close-modal', { detail: id }));
                const el = document.getElementById(id);
                if (!el) return;
                el.classList.add('hidden');
                el.classList.remove('flex');
            };

            const closeAllModals = () => {
                window.dispatchEvent(new CustomEvent('close-all-modals'));
                document.querySelectorAll('.modal-backdrop').forEach((backdrop) => {
                    backdrop.classList.add('hidden');
                    backdrop.classList.remove('flex');
                });
            };

            document.querySelectorAll('[data-close-modal]').forEach((btn) => {
                btn.addEventListener('click', () => closeModal(btn.dataset.closeModal));
            });

            document.querySelectorAll('.modal-backdrop').forEach((backdrop) => {
                backdrop.addEventListener('click', (e) => {
                    if (e.target === backdrop) {
                        closeAllModals();
                    }
                });
            });

            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') {
                    closeAllModals();
                }
            });

            const createJenis = document.getElementById('create-jenis');
            const createJumlah = document.getElementById('create-jumlah');
            const createTotalDisplay = document.getElementById('create-total-display');

            const updateCreateTotal = () => {
                const nominal = Number(createJenis?.selectedOptions[0]?.dataset.nominal || 0);
                const jumlah = Number(createJumlah?.value || 0);
                createTotalDisplay.value = formatRupiah(nominal * jumlah);
            };

            document.getElementById('open-create-modal')?.addEventListener('click', () => {
                updateCreateTotal();
                openModal('create-modal');
            });

            createJenis?.addEventListener('change', updateCreateTotal);
            createJumlah?.addEventListener('input', updateCreateTotal);

            const editForm = document.getElementById('edit-form');
            const editTitle = document.getElementById('edit-modal-title');
            const editPeminjaman = document.getElementById('edit-peminjaman');
            const editJenis = document.getElementById('edit-jenis');
            const editJumlah = document.getElementById('edit-jumlah');
            const editTotalDisplay = document.getElementById('edit-total-display');
            const editStatus = document.getElementById('edit-status');
            const editTanggalBayar = document.getElementById('edit-tanggal-bayar');

            const updateEditTotal = () => {
                const nominal = Number(editJenis?.selectedOptions[0]?.dataset.nominal || 0);
                const jumlah = Number(editJumlah?.value || 0);
                editTotalDisplay.value = formatRupiah(nominal * jumlah);
            };

            editJenis?.addEventListener('change', updateEditTotal);
            editJumlah?.addEventListener('input', updateEditTotal);

            editStatus?.addEventListener('change', () => {
                if (editStatus.value === 'Lunas' && editTanggalBayar && !editTanggalBayar.value) {
                    const today = new Date();
                    const yyyy = today.getFullYear();
                    const mm = String(today.getMonth() + 1).padStart(2, '0');
                    const dd = String(today.getDate()).padStart(2, '0');
                    editTanggalBayar.value = `${yyyy}-${mm}-${dd}`;
                }
            });

            document.querySelectorAll('.edit-btn').forEach((btn) => {
                btn.addEventListener('click', () => {
                    editForm.action = btn.dataset.updateUrl;
                    const siswa = btn.dataset.siswa || '-';
                    editTitle.textContent = siswa !== '-' ? `Ubah Denda ${siswa}` : 'Ubah Denda';
                    editPeminjaman.value = btn.dataset.peminjaman || '';
                    editJenis.value = btn.dataset.jenis || '';
                    editJumlah.value = btn.dataset.jumlah || 1;
                    editStatus.value = btn.dataset.status || 'Belum Lunas';
                    editTanggalBayar.value = btn.dataset.tanggalBayar || '';
                    updateEditTotal();
                    openModal('edit-modal');
                });
            });

            document.querySelectorAll('.delete-btn').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const modalEl = document.getElementById('delete-modal');
                    const form = modalEl ? modalEl.querySelector('form') : null;
                    if (form) {
                        form.action = btn.dataset.deleteUrl;
                    }

                    const jenis = btn.dataset.jenis || 'Denda';
                    const siswa = btn.dataset.siswa || '-';
                    const titleEl = modalEl ? modalEl.querySelector('h1, h2, h3, [data-modal-title]') : null;
                    if (titleEl) {
                        titleEl.textContent = `Hapus Denda ${jenis}?`;
                    }

                    const descEl = modalEl ? modalEl.querySelector('p, [data-modal-description]') : null;
                    if (descEl) {
                        descEl.textContent = siswa !== '-'
                            ? `Jika anda menghapus denda ${siswa} ini, maka data denda ini akan hilang`
                            : 'Jika anda menghapus denda ini, maka data denda ini akan hilang';
                    }

                    openModal('delete-modal');
                });
            });
        });
    </script>
</x-app-layout>