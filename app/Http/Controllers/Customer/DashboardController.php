<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Dashboard pelanggan: riwayat reservasi & status.
     */
    public function index(Request $request)
    {
        $pelanggan = $request->user()->pelanggan;

        $reservasiList = $pelanggan->reservasi()
            ->with(['meja', 'sesiOperasional', 'pembayaran', 'detailPreorder.menu'])
            ->orderByDesc('tgl_reservasi')
            ->orderByDesc('created_at')
            ->paginate(10);

        return view('customer.dashboard', compact('reservasiList'));
    }

    /**
     * Detail reservasi lengkap dengan QR Code.
     */
    public function showReservasi(Request $request, int $id)
    {
        $pelanggan = $request->user()->pelanggan;

        $reservasi = $pelanggan->reservasi()
            ->with(['meja', 'sesiOperasional', 'pembayaran', 'detailPreorder.menu'])
            ->findOrFail($id);

        return view('customer.reservasi.detail', compact('reservasi'));
    }
}
