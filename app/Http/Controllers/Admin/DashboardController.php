<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\AktivitasPerpustakaan;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request, AktivitasPerpustakaan $laporan): View
    {
        $request->validate([
            'start' => ['nullable', 'date_format:Y-m-d', 'before_or_equal:today'],
            'end'   => ['nullable', 'date_format:Y-m-d', 'before_or_equal:today',
                        ...($request->filled('start') ? ['after_or_equal:start'] : [])],
        ]);

        $sampai = $request->date('end') ?? today();
        $mulai = $request->date('start') ?? $sampai->copy()->startOfMonth()->subMonths(5);

        return view('admin.dashboard.index', [
            'mulai' => $mulai,
            'sampai' => $sampai,
            'rentangCepat' => AktivitasPerpustakaan::rentangCepat(),
            'aktivitas' => $laporan->untuk($mulai, $sampai),
        ]);
    }
}