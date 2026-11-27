<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use Illuminate\Http\Request;

class PembayaranController extends Controller
{
    /**
     * Daftar semua pembayaran (filterable by status).
     */
    public function index(Request $request)
    {
        $query = Pembayaran::with(['reservasi.pelanggan', 'reservasi.meja']);

        if ($request->filled('status_bayar')) {
            $query->where('status_bayar', $request->input('status_bayar'));
        }

        $pembayaranList = $query->orderByDesc('created_at')
            ->paginate(15)
            ->withQueryString();

        return view('admin.pembayaran.index', compact('pembayaranList'));
    }

    /**
     * Verifikasi pembayaran deposit.
     */
    public function verify(Pembayaran $pembayaran)
    {
        if ($pembayaran->status_bayar !== 'pending') {
            return back()->with('error', 'Hanya pembayaran pending yang bisa diverifikasi.');
        }

        $pembayaran->update([
            'status_bayar' => 'verified',
            'tgl_bayar'    => now(),
        ]);

        return back()->with('success', 'Pembayaran berhasil diverifikasi.');
    }

    /**
     * Tolak pembayaran deposit.
     */
    public function reject(Pembayaran $pembayaran)
    {
        if ($pembayaran->status_bayar !== 'pending') {
            return back()->with('error', 'Hanya pembayaran pending yang bisa ditolak.');
        }

        $pembayaran->update([
            'status_bayar' => 'rejected',
        ]);

        return back()->with('success', 'Pembayaran ditolak.');
    }
}
