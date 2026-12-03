<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Denda;
use App\Models\JenisDenda;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DendaController extends Controller
{
    public function index(Request $request): View
    {
        $q = $request->string('q')->trim()->toString();
        $status = $request->string('status')->trim()->toString();

        $validStatuses = [Denda::STATUS_BELUM_LUNAS, Denda::STATUS_LUNAS];
        if (!in_array($status, $validStatuses, true)) {
            $status = 'all';
        }

        $baseQuery = Denda::query()->with('jenisDenda');

        if ($q !== '') {
            $baseQuery->where(function ($w) use ($q) {
                $w->where('status_denda', 'like', "%{$q}%")
                    ->orWhere('jumlah_denda', 'like', "%{$q}%")
                    ->orWhere('total_denda', 'like', "%{$q}%")
                    ->orWhereHas('jenisDenda', function ($jq) use ($q) {
                        $jq->where('nama_denda', 'like', "%{$q}%")
                            ->orWhere('keterangan_denda', 'like', "%{$q}%");
                    });
            });
        }

        $countAll = (clone $baseQuery)->count();
        $countBelumLunas = (clone $baseQuery)->where('status_denda', Denda::STATUS_BELUM_LUNAS)->count();
        $countLunas = (clone $baseQuery)->where('status_denda', Denda::STATUS_LUNAS)->count();
        $totalBelumLunas = (int) (clone $baseQuery)
            ->where('status_denda', Denda::STATUS_BELUM_LUNAS)
            ->sum('total_denda');

        $denda = (clone $baseQuery)
            ->when($status !== 'all', function ($query) use ($status) {
                $query->where('status_denda', $status);
            })
            ->orderByDesc('id_denda')
            ->paginate(15)
            ->withQueryString();

        $jenisDendaList = JenisDenda::query()
            ->orderBy('nama_denda')
            ->get(['id_jenis_denda', 'nama_denda', 'nominal_denda']);

        return view('petugas.denda.index', [
            'denda' => $denda,
            'jenisDendaList' => $jenisDendaList,
            'activeStatus' => $status,
            'searchQuery' => $q,
            'countAll' => $countAll,
            'countBelumLunas' => $countBelumLunas,
            'countLunas' => $countLunas,
            'totalBelumLunas' => $totalBelumLunas,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'id_peminjaman' => ['nullable', 'integer'],
            'id_jenis_denda' => ['required', 'integer', 'exists:jenis_denda,id_jenis_denda'],
            'jumlah_denda' => ['required', 'integer', 'min:1'],
            'status_denda' => ['required', Rule::in([Denda::STATUS_BELUM_LUNAS, Denda::STATUS_LUNAS])],
            'tanggal_bayar' => ['nullable', 'date'],
        ]);

        $jenisDenda = JenisDenda::findOrFail($validated['id_jenis_denda']);
        $totalDenda = (int) $validated['jumlah_denda'] * (int) $jenisDenda->nominal_denda;

        $isLunas = $validated['status_denda'] === Denda::STATUS_LUNAS;
        $tanggalBayar = $isLunas
            ? ($validated['tanggal_bayar'] ?? now()->toDateString())
            : null;

        Denda::create([
            'id_peminjaman' => $validated['id_peminjaman'] ?? null,
            'id_jenis_denda' => $jenisDenda->id_jenis_denda,
            'jumlah_denda' => (int) $validated['jumlah_denda'],
            'total_denda' => $totalDenda,
            'status_denda' => $validated['status_denda'],
            'tanggal_bayar' => $tanggalBayar,
        ]);

        return redirect()
            ->route('petugas.denda.index')
            ->with('success', 'Denda berhasil ditambahkan.');
    }

    public function update(Request $request, Denda $denda): RedirectResponse
    {
        $validated = $request->validate([
            'id_peminjaman' => ['nullable', 'integer'],
            'id_jenis_denda' => ['required', 'integer', 'exists:jenis_denda,id_jenis_denda'],
            'jumlah_denda' => ['required', 'integer', 'min:1'],
            'status_denda' => ['required', Rule::in([Denda::STATUS_BELUM_LUNAS, Denda::STATUS_LUNAS])],
            'tanggal_bayar' => ['nullable', 'date'],
        ]);

        $jenisDenda = JenisDenda::findOrFail($validated['id_jenis_denda']);
        $totalDenda = (int) $validated['jumlah_denda'] * (int) $jenisDenda->nominal_denda;

        $isLunas = $validated['status_denda'] === Denda::STATUS_LUNAS;
        $tanggalBayar = $isLunas
            ? ($validated['tanggal_bayar'] ?? ($denda->tanggal_bayar?->toDateString() ?? now()->toDateString()))
            : null;

        $denda->update([
            'id_peminjaman' => array_key_exists('id_peminjaman', $validated) ? $validated['id_peminjaman'] : $denda->id_peminjaman,
            'id_jenis_denda' => $jenisDenda->id_jenis_denda,
            'jumlah_denda' => (int) $validated['jumlah_denda'],
            'total_denda' => $totalDenda,
            'status_denda' => $validated['status_denda'],
            'tanggal_bayar' => $tanggalBayar,
        ]);

        return redirect()
            ->route('petugas.denda.index')
            ->with('success', 'Data denda berhasil diperbarui.');
    }

    public function destroy(Denda $denda): RedirectResponse
    {
        $denda->delete();

        return redirect()
            ->route('petugas.denda.index')
            ->with('success', 'Data denda berhasil dihapus.');
    }
}