<?php

namespace App\Support;

use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;

/**
 * Angka dashboard aktivitas perpustakaan dari database.
 *
 * Catatan:
 * - Satu baris peminjaman = satu item buku.
 * - denda.total_denda dianggap nominal rupiah tagihan.
 * - Tanggal denda dicatat diambil dari denda.created_at.
 */
class AktivitasPerpustakaan
{
    /** Rentang cepat pada pemilih tanggal. */
    public static function rentangCepat(): array
    {
        return [
            ['label' => '7 hari terakhir', 'start' => today()->subDays(6)->toDateString()],
            ['label' => '30 hari terakhir', 'start' => today()->subDays(29)->toDateString()],
            ['label' => 'Bulan ini', 'start' => today()->startOfMonth()->toDateString()],
            ['label' => '3 bulan terakhir', 'start' => today()->startOfMonth()->subMonths(2)->toDateString()],
            ['label' => '6 bulan terakhir', 'start' => today()->startOfMonth()->subMonths(5)->toDateString()],
            ['label' => '12 bulan terakhir', 'start' => today()->startOfMonth()->subMonths(11)->toDateString()],
            ['label' => 'Tahun ini', 'start' => today()->startOfYear()->toDateString()],
        ];
    }

    public function untuk(CarbonInterface $mulai, CarbonInterface $sampai): array
    {
        $mulai = CarbonImmutable::instance($mulai)->startOfDay();
        $sampai = CarbonImmutable::instance($sampai)->startOfDay();

        // Periode pembanding: sama panjang, tepat sebelum periode terpilih.
        $hari = (int) $mulai->diffInDays($sampai) + 1;
        $laluMulai = $mulai->subDays($hari);
        $laluSampai = $mulai->subDay();

        $totalPinjam = $this->pinjaman($mulai, $sampai)->count();
        $totalLalu = $this->pinjaman($laluMulai, $laluSampai)->count();

        $granularitas = match (true) {
            $hari <= 31 => 'hari',
            $hari <= 92 => 'minggu',
            default => 'bulan',
        };

        return [
            'hari' => $hari,
            'totalPinjam' => $totalPinjam,
            'deltaPinjam' => $this->delta($totalPinjam, $totalLalu),
            // Hanya siswa aktif, agar persentasenya tidak bisa melebihi 100%.
            'siswaPeminjam' => $this->pinjaman($mulai, $sampai)
                ->whereIn('id_siswa', DB::table('siswa')->where('status_siswa', 'Aktif')->select('id_siswa'))
                ->distinct()
                ->count('id_siswa'),
            'siswaTerdaftar' => DB::table('siswa')->where('status_siswa', 'Aktif')->count(),
            'rataLama' => $this->rataLama($mulai, $sampai),
            'granularitas' => $granularitas,
            'tren' => $this->tren($mulai, $sampai, $granularitas),
            'ketepatan' => $this->ketepatan($mulai, $sampai),
            'bukuPopuler' => $this->bukuPopuler($mulai, $sampai),
            'kategori' => $this->kategori($mulai, $sampai),
            'denda' => $this->denda($mulai, $sampai, $laluMulai, $laluSampai),
        ];
    }

    /** Batas atas memakai "< besok" supaya benar untuk kolom DATE maupun DATETIME. */
    private function dalamRentang(Builder $query, string $kolom, CarbonImmutable $mulai, CarbonImmutable $sampai): Builder
    {
        return $query->where($kolom, '>=', $mulai->toDateString())
            ->where($kolom, '<', $sampai->addDay()->toDateString());
    }

    private function pinjaman(CarbonImmutable $mulai, CarbonImmutable $sampai): Builder
    {
        return $this->dalamRentang(DB::table('peminjaman'), 'peminjaman.tanggal_peminjaman', $mulai, $sampai);
    }

    /** Persentase perubahan; null bila periode sebelumnya kosong. */
    private function delta(int $sekarang, int $lalu): ?int
    {
        return $lalu === 0 ? null : (int) round(($sekarang - $lalu) / $lalu * 100);
    }

    private function rataLama(CarbonImmutable $mulai, CarbonImmutable $sampai): float
    {
        $rata = $this->pinjaman($mulai, $sampai)
            ->where('jenis_peminjaman', 'Harian')
            ->whereNotNull('tanggal_kembali')
            ->get(['tanggal_peminjaman', 'tanggal_kembali'])
            ->avg(fn ($p) => CarbonImmutable::parse($p->tanggal_peminjaman)->startOfDay()
                ->diffInDays(CarbonImmutable::parse($p->tanggal_kembali)->startOfDay()));

        return round((float) $rata, 1);
    }

    private function tren(CarbonImmutable $mulai, CarbonImmutable $sampai, string $granularitas): array
    {
        $awalEmber = fn (CarbonImmutable $t) => match ($granularitas) {
            'hari' => $t->startOfDay(),
            'minggu' => $t->startOfWeek(CarbonInterface::MONDAY),
            'bulan' => $t->startOfMonth(),
        };

        $jumlah = $this->pinjaman($mulai, $sampai)
            ->pluck('tanggal_peminjaman')
            ->countBy(fn ($t) => $awalEmber(CarbonImmutable::parse($t))->toDateString());

        $hasil = [];

        for ($awal = $awalEmber($mulai); $awal <= $sampai; $awal = $berikut) {
            $berikut = match ($granularitas) {
                'hari' => $awal->addDay(),
                'minggu' => $awal->addWeek(),
                'bulan' => $awal->addMonth(),
            };

            $tampil = $awal->locale('id');
            // Terpotong rentang pilihan, atau periodenya belum selesai.
            $sebagian = $granularitas !== 'hari'
                && ($awal < $mulai || $berikut->subDay() > $sampai || $berikut->subDay() > today());

            $hasil[] = [
                'tick' => $tampil->translatedFormat($granularitas === 'bulan' ? 'M' : 'j M'),
                'label' => match ($granularitas) {
                    'hari' => $tampil->translatedFormat('j F Y'),
                    'minggu' => 'Minggu ' . $tampil->translatedFormat('j F Y'),
                    'bulan' => $tampil->translatedFormat('F Y'),
                } . ($sebagian ? ' (sebagian)' : ''),
                'value' => $jumlah->get($awal->toDateString(), 0),
            ];
        }

        return $hasil;
    }

    private function ketepatan(CarbonImmutable $mulai, CarbonImmutable $sampai): array
    {
        $hariIni = today()->toDateString();

        $tepat = $this->pinjaman($mulai, $sampai)
            ->whereNotNull('tanggal_kembali')
            ->whereRaw('DATE(tanggal_kembali) <= DATE(tanggal_harus_kembali)')
            ->count();

        $dipinjam = $this->pinjaman($mulai, $sampai)
            ->whereNull('tanggal_kembali')
            ->where('tanggal_harus_kembali', '>=', $hariIni)
            ->count();

        // Sisanya: kembali lewat jatuh tempo, atau belum kembali padahal sudah lewat.
        $terlambat = $this->pinjaman($mulai, $sampai)->count() - $tepat - $dipinjam;

        return compact('tepat', 'dipinjam', 'terlambat');
    }

    private function bukuPopuler(CarbonImmutable $mulai, CarbonImmutable $sampai): array
    {
        return $this->pinjaman($mulai, $sampai)
            ->join('item_buku', 'item_buku.id_item_buku', '=', 'peminjaman.id_item_buku')
            ->join('buku', 'buku.id_buku', '=', 'item_buku.id_buku')
            ->select('buku.judul_buku', 'buku.penulis_buku', DB::raw('COUNT(*) as jumlah'))
            ->groupBy('buku.id_buku', 'buku.judul_buku', 'buku.penulis_buku')
            ->orderByDesc('jumlah')
            ->orderBy('buku.judul_buku')
            ->limit(5)
            ->get()
            ->map(fn ($r) => ['label' => $r->judul_buku, 'meta' => $r->penulis_buku, 'value' => (int) $r->jumlah])
            ->all();
    }

    private function kategori(CarbonImmutable $mulai, CarbonImmutable $sampai): array
    {
        return $this->pinjaman($mulai, $sampai)
            ->join('item_buku', 'item_buku.id_item_buku', '=', 'peminjaman.id_item_buku')
            ->join('buku', 'buku.id_buku', '=', 'item_buku.id_buku')
            ->join('kategori_buku', 'kategori_buku.id_kategori', '=', 'buku.id_kategori')
            ->select('kategori_buku.nama_kategori', DB::raw('COUNT(*) as jumlah'))
            ->groupBy('kategori_buku.id_kategori', 'kategori_buku.nama_kategori')
            ->orderByDesc('jumlah')
            ->orderBy('kategori_buku.nama_kategori')
            ->limit(5)
            ->get()
            ->map(fn ($r) => ['label' => $r->nama_kategori, 'value' => (int) $r->jumlah])
            ->all();
    }

    private function denda(
        CarbonImmutable $mulai,
        CarbonImmutable $sampai,
        CarbonImmutable $laluMulai,
        CarbonImmutable $laluSampai,
    ): array {
        $query = fn (CarbonImmutable $a, CarbonImmutable $b) => $this->dalamRentang(DB::table('denda'), 'denda.created_at', $a, $b);

        $total = (int) $query($mulai, $sampai)->sum('total_denda');
        $lunas = (int) $query($mulai, $sampai)->where('status_denda', 'Lunas')->sum('total_denda');

        return [
            'total' => $total,
            'delta' => $this->delta($total, (int) $query($laluMulai, $laluSampai)->sum('total_denda')),
            'lunas' => $lunas,
            'belum' => $total - $lunas,
            'jumlah' => $query($mulai, $sampai)->count(),
            'perJenis' => $query($mulai, $sampai)
                ->join('jenis_denda', 'jenis_denda.id_jenis_denda', '=', 'denda.id_jenis_denda')
                ->select('jenis_denda.nama_denda', DB::raw('COUNT(*) as tagihan'), DB::raw('SUM(denda.total_denda) as nilai'))
                ->groupBy('jenis_denda.id_jenis_denda', 'jenis_denda.nama_denda')
                ->orderByDesc('nilai')
                ->limit(2)
                ->get()
                ->map(fn ($r) => [
                    'label' => $r->nama_denda,
                    'meta' => $r->tagihan . ' tagihan',
                    'value' => (int) $r->nilai,
                ])
                ->all(),
        ];
    }
}
