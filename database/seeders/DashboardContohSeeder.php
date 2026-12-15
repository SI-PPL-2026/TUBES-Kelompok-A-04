<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

/** Data uji dashboard. Hanya untuk database lokal, jalankan sekali saja. */
class DashboardContohSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $waktu = ['created_at' => now(), 'updated_at' => now()];
            $tgl = fn (int $selisih) => today()->addDays($selisih)->toDateString();

            $petugas = DB::table('pengguna')->insertGetId([
                'nama_pengguna' => 'Penjaga Uji',
                'username_pengguna' => 'penjaga_uji',
                'password_pengguna' => Hash::make(str()->random(32)),
                'role_pengguna' => 'Penjaga',
            ]);

            [$andi, $siti] = array_map(fn ($s) => DB::table('siswa')->insertGetId([
                'NISN_siswa' => $s[0],
                'nama_siswa' => $s[1],
                'jenis_kelamin_siswa' => $s[2],
                'status_siswa' => 'Aktif',
            ]), [
                ['UJI0001', 'Andi (uji)', 'Laki-laki'],
                ['UJI0002', 'Siti (uji)', 'Perempuan'],
            ]);

            $fiksi = DB::table('kategori_buku')->insertGetId([
                'nama_kategori' => 'Fiksi',
                'deskripsi_kategori' => 'Data uji',
            ]);

            $buku = DB::table('buku')->insertGetId([
                'judul_buku' => 'Laskar Pelangi',
                'penulis_buku' => 'Andrea Hirata',
                'penerbit_buku' => 'Bentang Pustaka',
                'tahun_terbit_buku' => 2005,
                'stok_buku' => 3,
                'id_kategori' => $fiksi,
            ] + $waktu);

            $item = array_map(fn ($kode) => DB::table('item_buku')->insertGetId([
                'kode_buku' => $kode,
                'status_buku' => 'Tersedia',
                'tanggal_pembelian' => $tgl(-365),
                'id_buku' => $buku,
            ] + $waktu), ['UJI-001', 'UJI-002', 'UJI-003']);

            $pinjam = fn (int $siswa, int $idItem, int $mulai, ?int $kembali) => DB::table('peminjaman')->insertGetId([
                'jenis_peminjaman' => 'Harian',
                'tanggal_peminjaman' => $tgl($mulai),
                'tanggal_harus_kembali' => $tgl($mulai + 7),
                'tanggal_kembali' => $kembali === null ? null : $tgl($kembali),
                'status_peminjaman' => $kembali === null ? 'Dipinjam' : 'Dikembalikan',
                'id_siswa' => $siswa,
                'id_item_buku' => $idItem,
                'id_pengguna' => $petugas,
            ] + $waktu);

            $tepat = $pinjam($andi, $item[0], -30, -25);   // kembali tepat waktu
            $pinjam($andi, $item[1], -2, null);            // masih dipinjam
            $telat = $pinjam($siti, $item[2], -20, null);  // terlambat

            $jenis = fn (string $nama, int $nominal) => DB::table('jenis_denda')->insertGetId([
                'nama_denda' => $nama,
                'nominal_denda' => $nominal,
                'keterangan_denda' => 'Data uji',
            ]);

            $denda = fn (int $idPinjam, int $idJenis, int $jumlah, int $total, bool $lunas) => DB::table('denda')->insert([
                'jumlah_denda' => $jumlah,
                'total_denda' => $total,
                'status_denda' => $lunas ? 'Lunas' : 'Belum Lunas',
                'tanggal_bayar' => $lunas ? today()->toDateString() : null,
                'id_peminjaman' => $idPinjam,
                'id_jenis_denda' => $idJenis,
            ] + $waktu);

            $denda($telat, $jenis('Keterlambatan', 1000), 13, 13000, false);
            $denda($tepat, $jenis('Kerusakan Buku', 25000), 1, 25000, true);
        });
    }
}
