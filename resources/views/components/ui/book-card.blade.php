@props(['buku', 'href'])

<a href="{{ $href }}" {{ $attributes->merge(['class' => 'ui-book-card']) }}
    aria-label="Lihat detail {{ $buku->judul_buku }}">
    <div class="ui-book-card__meta">
        <span>Tersedia {{ $buku->tersedia_count }} dari {{ $buku->item_buku_count }}</span>
        <span>{{ $buku->tahun_terbit_buku ?: '-' }}</span>
    </div>
    <div class="ui-book-card__cover">
        <x-ui.book-cover :judul="$buku->judul_buku" :penulis="$buku->penulis_buku" />
    </div>
    <span class="t-12-medium">Lihat detail</span>
</a>
