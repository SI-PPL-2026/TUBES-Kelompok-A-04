<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePeminjamanRequest;
use App\Http\Requests\UpdatePeminjamanRequest;
use App\Models\Aturan;
use App\Models\ItemBuku;
use App\Models\JenisDenda;
use App\Models\Peminjaman;
use App\Models\Siswa;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PeminjamanController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status');
        $q = trim((string) $request->query('q', ''));
        $hariIni = today()->toDateString();

        $jumlahPerStatus = [
            'Semua' => Peminjaman::count(),
            Peminjaman::STATUS_DIPINJAM => Peminjaman::where('status_peminjaman', Peminjaman::STATUS_DIPINJAM)
                ->whereDate('tanggal_harus_kembali', '>=', $hariIni)
                ->count(),
            Peminjaman::STATUS_TERLAMBAT => Peminjaman::where('status_peminjaman', Peminjaman::STATUS_DIPINJAM)
                ->whereDate('tanggal_harus_kembali', '<', $hariIni)
                ->count(),
            Peminjaman::STATUS_DIKEMBALIKAN => Peminjaman::where('status_peminjaman', Peminjaman::STATUS_DIKEMBALIKAN)
                ->count(),
        ];

        $query = Peminjaman::with(['siswa', 'itemBuku.buku'])
            ->latest('id_peminjaman');

        if ($status === Peminjaman::STATUS_DIPINJAM) {
            $query->where('status_peminjaman', Peminjaman::STATUS_DIPINJAM)
                  ->whereDate('tanggal_harus_kembali', '>=', $hariIni);
        } elseif ($status === Peminjaman::STATUS_TERLAMBAT) {
            $query->where('status_peminjaman', Peminjaman::STATUS_DIPINJAM)
                  ->whereDate('tanggal_harus_kembali', '<', $hariIni);
        } elseif ($status === Peminjaman::STATUS_DIKEMBALIKAN) {
            $query->where('status_peminjaman', Peminjaman::STATUS_DIKEMBALIKAN);
        }

        if ($q !== '') {
            $query->where(function ($sub) use ($q) {
                $sub->whereHas('siswa', fn ($s) => $s->where('nama_siswa', 'like', "%{$q}%")
                    ->orWhere('NISN_siswa', 'like', "%{$q}%"))
                    ->orWhereHas('itemBuku', fn ($i) => $i->where('kode_buku', 'like', "%{$q}%")
                        ->orWhereHas('buku', fn ($b) => $b->where('judul_buku', 'like', "%{$q}%")));
            });
        }

        $peminjaman = $query->paginate(10)->withQueryString();

        return view('petugas.peminjaman.index', [
            'peminjaman' => $peminjaman,
            'jumlahPerStatus' => $jumlahPerStatus,
        ]);
    }

    public function create(): View
    {
        return view('petugas.peminjaman.form', [
            'peminjaman' => null,
            'siswa' => Siswa::orderBy('nama_siswa')->get(),
            'itemTersedia' => ItemBuku::with('buku')
                ->where('status_buku', 'Tersedia')
                ->orderBy('kode_buku')
                ->get(),
            'aturan' => Aturan::all(),
        ]);
    }

    public function store(StorePeminjamanRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $peminjaman = DB::transaction(function () use ($data) {
            $peminjaman = Peminjaman::create([
                ...$data,
                'status_peminjaman' => Peminjaman::STATUS_DIPINJAM,
                'id_pengguna' => Auth::id(),
            ]);

            ItemBuku::where('id_item_buku', $data['id_item_buku'])
                ->update(['status_buku' => 'Dipinjam']);

            return $peminjaman;
        });

        return redirect()
            ->route('petugas.peminjaman.show', $peminjaman)
            ->with('sukses', 'Peminjaman berhasil dicatat.');
    }

    public function show(Peminjaman $peminjaman): View
    {
        $peminjaman->load(['siswa', 'itemBuku.buku', 'petugas', 'denda.jenisDenda']);

        return view('petugas.peminjaman.show', [
            'peminjaman' => $peminjaman,
            'jenisDenda' => JenisDenda::orderBy('nama_denda')->get(),
        ]);
    }

    public function edit(Peminjaman $peminjaman): View
    {
        return view('petugas.peminjaman.form', [
            'peminjaman' => $peminjaman,
            'siswa' => Siswa::orderBy('nama_siswa')->get(),
            'itemTersedia' => ItemBuku::with('buku')
                ->where('status_buku', 'Tersedia')
                ->orWhere('id_item_buku', $peminjaman->id_item_buku)
                ->orderBy('kode_buku')
                ->get(),
            'aturan' => Aturan::all(),
        ]);
    }

    public function update(UpdatePeminjamanRequest $request, Peminjaman $peminjaman): RedirectResponse
    {
        $data = $request->validated();

        if ($data['status_peminjaman'] === Peminjaman::STATUS_DIPINJAM) {
            $data['tanggal_kembali'] = null;
        }

        DB::transaction(function () use ($peminjaman, $data) {
            $itemLamaId = $peminjaman->id_item_buku;
            $itemBaruId = (int) $data['id_item_buku'];

            // Jika eksemplar buku diganti, kembalikan status buku lama ke Tersedia
            if ($itemLamaId !== $itemBaruId) {
                ItemBuku::where('id_item_buku', $itemLamaId)
                    ->update(['status_buku' => 'Tersedia']);
            }

            // Sinkronkan status buku baru sesuai status peminjaman
            $statusBukuBaru = $data['status_peminjaman'] === Peminjaman::STATUS_DIKEMBALIKAN
                ? 'Tersedia'
                : 'Dipinjam';

            ItemBuku::where('id_item_buku', $itemBaruId)
                ->update(['status_buku' => $statusBukuBaru]);

            $peminjaman->update($data);
        });

        return redirect()
            ->route('petugas.peminjaman.show', $peminjaman)
            ->with('sukses', 'Perubahan peminjaman berhasil disimpan.');
    }

    public function kembalikan(Request $request, Peminjaman $peminjaman): RedirectResponse
    {
        $validated = $request->validate([
            'tanggal_kembali' => [
                'required',
                'date',
                'after_or_equal:' . $peminjaman->tanggal_peminjaman->toDateString(),
            ],
        ], [
            'tanggal_kembali.required' => 'Tanggal kembali wajib diisi.',
            'tanggal_kembali.after_or_equal' => 'Tanggal kembali tidak boleh sebelum tanggal pinjam.',
        ]);

        DB::transaction(function () use ($peminjaman, $validated) {
            $peminjaman->update([
                'status_peminjaman' => Peminjaman::STATUS_DIKEMBALIKAN,
                'tanggal_kembali' => $validated['tanggal_kembali'],
            ]);

            $peminjaman->itemBuku()->update([
                'status_buku' => 'Tersedia',
            ]);
        });

        return redirect()
            ->route('petugas.peminjaman.show', $peminjaman)
            ->with('sukses', 'Buku berhasil dikembalikan.');
    }

    public function destroy(Peminjaman $peminjaman): RedirectResponse
    {
        DB::transaction(function () use ($peminjaman) {
            if ($peminjaman->status_peminjaman === Peminjaman::STATUS_DIPINJAM) {
                $peminjaman->itemBuku()->update(['status_buku' => 'Tersedia']);
            }

            $peminjaman->delete();
        });

        return redirect()
            ->route('petugas.peminjaman.index')
            ->with('sukses', 'Data peminjaman berhasil dihapus.');
    }
}