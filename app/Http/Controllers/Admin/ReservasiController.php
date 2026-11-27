<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservasi;
use Illuminate\Http\Request;

class ReservasiController extends Controller
{
    /**
     * Daftar semua reservasi (filterable by status & tanggal).
     */
    public function index(Request $request)
    {
        $query = Reservasi::with(['pelanggan', 'meja', 'sesiOperasional', 'pembayaran']);

        // Filter by status
        if ($request->filled('status')) {
            $query->status($request->input('status'));
        }

        // Filter by tanggal
        if ($request->filled('tanggal')) {
            $query->where('tgl_reservasi', $request->input('tanggal'));
        }

        $reservasiList = $query->orderByDesc('tgl_reservasi')
            ->orderByDesc('created_at')
            ->paginate(15)
            ->withQueryString();

        return view('admin.reservasi.index', compact('reservasiList'));
    }

    /**
     * Detail reservasi lengkap.
     */
    public function show(Reservasi $reservasi)
    {
        $reservasi->load([
            'pelanggan.user',
            'meja',
            'sesiOperasional',
            'pembayaran',
            'detailPreorder.menu',
        ]);

        return view('admin.reservasi.show', compact('reservasi'));
    }

    /**
     * Konfirmasi reservasi.
     */
    public function confirm(Reservasi $reservasi)
    {
        if ($reservasi->status_reservasi !== 'pending') {
            return back()->with('error', 'Hanya reservasi berstatus pending yang dapat dikonfirmasi.');
        }

        $reservasi->update(['status_reservasi' => 'confirmed']);

        return back()->with('success', "Reservasi #{$reservasi->id_reservasi} telah dikonfirmasi.");
    }

    /**
     * Batalkan reservasi.
     */
    public function cancel(Reservasi $reservasi)
    {
        if (! in_array($reservasi->status_reservasi, ['pending', 'confirmed'])) {
            return back()->with('error', 'Reservasi ini tidak dapat dibatalkan.');
        }

        $reservasi->update(['status_reservasi' => 'cancelled']);

        // Jika sudah ada pembayaran verified, ubah ke refunded
        if ($reservasi->pembayaran && $reservasi->pembayaran->status_bayar === 'verified') {
            $reservasi->pembayaran->update(['status_bayar' => 'refunded']);
        }

        return back()->with('success', "Reservasi #{$reservasi->id_reservasi} telah dibatalkan.");
    }

    /**
     * Tandai reservasi sebagai completed.
     */
    public function complete(Reservasi $reservasi)
    {
        if ($reservasi->status_reservasi !== 'confirmed') {
            return back()->with('error', 'Hanya reservasi berstatus confirmed yang dapat diselesaikan.');
        }

        $reservasi->update(['status_reservasi' => 'completed']);

        return back()->with('success', "Reservasi #{$reservasi->id_reservasi} selesai.");
    }
}
