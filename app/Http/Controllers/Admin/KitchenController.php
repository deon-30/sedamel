<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DetailPreorder;
use App\Models\Reservasi;
use Illuminate\Http\Request;

class KitchenController extends Controller
{
    /**
     * Tampilkan Kitchen Display: semua item pre-order yang perlu diproses.
     */
    public function index(Request $request)
    {
        $query = DetailPreorder::with(['reservasi.pelanggan', 'reservasi.meja', 'menu'])
            ->whereHas('reservasi', function ($q) {
                $q->whereIn('status_reservasi', ['confirmed', 'completed'])
                  ->where('tgl_reservasi', today());
            });

        // Filter by status_masak
        if ($request->filled('status_masak')) {
            $query->where('status_masak', $request->input('status_masak'));
        } else {
            // Default: tampilkan yang belum disajikan
            $query->whereIn('status_masak', ['antrean', 'dimasak', 'siap_disajikan']);
        }

        $preorderItems = $query->orderByRaw("
            FIELD(status_masak, 'antrean', 'dimasak', 'siap_disajikan', 'disajikan')
        ")->orderBy('created_at')->paginate(20);

        return view('admin.kitchen.index', compact('preorderItems'));
    }

    /**
     * Update status masak sebuah item.
     */
    public function updateStatus(Request $request, DetailPreorder $detail)
    {
        $validated = $request->validate([
            'status_masak' => ['required', 'in:antrean,dimasak,siap_disajikan,disajikan'],
        ]);

        $detail->update($validated);

        return back()->with('success', "Status item \"{$detail->menu->nama_menu}\" diubah ke {$detail->status_label}.");
    }

    /**
     * Bulk update status masak (untuk kitchen display yang efisien).
     */
    public function bulkUpdateStatus(Request $request)
    {
        $validated = $request->validate([
            'detail_ids'   => ['required', 'array'],
            'detail_ids.*' => ['exists:detail_preorder,id_detail'],
            'status_masak' => ['required', 'in:antrean,dimasak,siap_disajikan,disajikan'],
        ]);

        DetailPreorder::whereIn('id_detail', $validated['detail_ids'])
            ->update(['status_masak' => $validated['status_masak']]);

        return back()->with('success', count($validated['detail_ids']) . ' item berhasil diperbarui.');
    }
}
