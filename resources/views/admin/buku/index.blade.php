<x-app-layout :nav="config('menu.superadmin')" title="Buku - Perpustakaan SMP IT">
    <div class="w-full max-w-7xl mx-auto">
        @if (session('success'))
            <div class="mb-4 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                {{ session('success') }}
            </div>
        @endif

        <x-ui.page-header title="Buku">
            <x-ui.button variant="primary" :href="route('admin.buku.create')">
                + Tambah Buku
            </x-ui.button>
        </x-ui.page-header>

        <div class="ui-section">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3 mb-4">
                <div id="filter-tabs" class="inline-flex flex-wrap items-center gap-1 rounded-2xl sm:rounded-full bg-slate-100 p-1 text-sm">
                    <button type="button" data-filter="all"
                            class="filter-tab rounded-full bg-white px-4 py-1.5 font-medium text-slate-900 shadow-xs transition">
                        Semua
                    </button>
                    @foreach ($kategoriList as $kat)
                        <button type="button" data-filter="{{ $kat['id'] }}"
                                class="filter-tab rounded-full px-4 py-1.5 font-medium text-slate-500 hover:text-slate-800 transition">
                            {{ $kat['nama'] }}
                        </button>
                    @endforeach
                </div>

                <div class="relative w-full md:w-72">
                    <input id="search-buku" type="text" placeholder="Cari judul atau penulis..."
                           class="w-full rounded-full border border-slate-200 bg-white pl-4 pr-9 py-2 text-sm text-slate-800 placeholder:text-slate-400 focus:border-[#242468] focus:outline-none transition">
                    <button id="clear-search" type="button" aria-label="Hapus pencarian"
                            class="hidden absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 text-sm leading-none">
                        &times;
                    </button>
                </div>
            </div>

            @if ($buku->isEmpty())
                <div class="w-full rounded-3xl bg-white border border-slate-100 p-10 text-center">
                    <p class="text-slate-500 text-sm mb-4">Belum ada data buku yang tercatat.</p>
                    <x-ui.button variant="primary" :href="route('admin.buku.create')">
                        Tambah Buku Pertama
                    </x-ui.button>
                </div>
            @else
                <div id="buku-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 justify-items-center">
                    @foreach ($buku as $item)
                        @php
                            $totalUnit = $item->items_count > 0 ? $item->items_count : (int) $item->stok_buku;
                            $tersediaUnit = $item->items_count > 0 ? $item->available_items_count : (int) $item->stok_buku;
                        @endphp
                        <article class="buku-card w-full max-w-[302px] h-[350px] rounded-3xl bg-white border border-slate-100 p-5 shadow-[0_2px_12px_rgba(15,23,42,0.03)] hover:border-slate-200 transition flex flex-col justify-between"
                                 data-kategori="{{ $item->id_kategori ?? '' }}"
                                 data-search="{{ mb_strtolower(($item->judul_buku ?? '') . ' ' . ($item->penulis_buku ?? ''), 'UTF-8') }}">
                            <div>
                                <div class="flex items-center justify-between gap-2 text-xs text-slate-400 mb-3">
                                    <span class="{{ $tersediaUnit > 0 ? 'text-emerald-700 font-medium' : 'text-rose-600 font-medium' }}">
                                        Tersedia {{ $tersediaUnit }} dari {{ $totalUnit }}
                                    </span>
                                    <span>{{ $item->tahun_terbit_buku ?? '-' }}</span>
                                </div>

                                <div class="w-[160px] h-[226px] mx-auto rounded-2xl bg-[#b4b7e8] px-4 py-4 flex flex-col justify-between text-slate-900">
                                    <h2 class="text-base font-bold leading-snug break-words line-clamp-4">
                                        {{ $item->judul_buku }}
                                    </h2>
                                    <p class="text-xs text-slate-800/80 mt-4 truncate">
                                        {{ $item->penulis_buku }}
                                    </p>
                                </div>
                            </div>

                            <div class="pt-3 mt-2 border-t border-slate-100 text-center">
                                <a href="{{ route('admin.buku.show', $item) }}"
                                   class="inline-block text-xs font-medium text-slate-700 hover:text-[#242468] transition">
                                    Lihat detail
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>

                <p id="empty-filter-msg" class="hidden mt-6 text-center text-sm text-slate-400">
                    Tidak ada buku yang cocok dengan filter atau kata kunci pencarian.
                </p>
            @endif
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const tabs = document.querySelectorAll('.filter-tab');
            const searchInput = document.getElementById('search-buku');
            const clearBtn = document.getElementById('clear-search');
            const cards = document.querySelectorAll('.buku-card');
            const emptyMsg = document.getElementById('empty-filter-msg');

            let activeKategori = 'all';

            function applyFilter() {
                const keyword = (searchInput?.value || '').trim().toLowerCase();
                let visibleCount = 0;

                if (clearBtn) {
                    clearBtn.classList.toggle('hidden', keyword === '');
                }

                cards.forEach((card) => {
                    const cardKat = card.dataset.kategori || '';
                    const searchText = card.dataset.search || '';
                    const matchKat = activeKategori === 'all' || cardKat === String(activeKategori);
                    const matchSearch = keyword === '' || searchText.includes(keyword);
                    const isVisible = matchKat && matchSearch;

                    card.classList.toggle('hidden', !isVisible);
                    card.classList.toggle('flex', isVisible);
                    if (isVisible) {
                        visibleCount++;
                    }
                });

                if (emptyMsg) {
                    emptyMsg.classList.toggle('hidden', !(cards.length > 0 && visibleCount === 0));
                }
            }

            tabs.forEach((tab) => {
                tab.addEventListener('click', () => {
                    activeKategori = tab.dataset.filter;
                    tabs.forEach((t) => {
                        t.classList.remove('bg-white', 'text-slate-900', 'shadow-xs');
                        t.classList.add('text-slate-500');
                    });
                    tab.classList.add('bg-white', 'text-slate-900', 'shadow-xs');
                    tab.classList.remove('text-slate-500');
                    applyFilter();
                });
            });

            searchInput?.addEventListener('input', applyFilter);

            clearBtn?.addEventListener('click', () => {
                if (!searchInput) return;
                searchInput.value = '';
                applyFilter();
                searchInput.focus();
            });
        });
    </script>
</x-app-layout>