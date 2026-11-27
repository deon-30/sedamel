<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Meja;
use App\Models\Pembayaran;
use App\Models\Reservasi;

class DashboardController extends Controller
{
    public function index()
    {
        // Statistik Hari Ini
        $reservasiHariIni = Reservasi::hariIni()->count();

        $reservasiPerStatus = Reservasi::hariIni()
            ->selectRaw('status_reservasi, COUNT(*) as total')
            ->groupBy('status_reservasi')
            ->pluck('total', 'status_reservasi');

        $pendapatanDeposit = Pembayaran::verified()
            ->whereHas('reservasi', fn ($q) => $q->hariIni())
            ->sum('jumlah_deposit');

        $mejaTersedia = Meja::tersedia()->count();
        $totalMeja    = Meja::count();

        // 5 reservasi terbaru
        $reservasiTerbaru = Reservasi::with(['pelanggan', 'meja', 'sesiOperasional'])
            ->orderByDesc('created_at')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'reservasiHariIni',
            'reservasiPerStatus',
            'pendapatanDeposit',
            'mejaTersedia',
            'totalMeja',
            'reservasiTerbaru'
        ));
    }
}
