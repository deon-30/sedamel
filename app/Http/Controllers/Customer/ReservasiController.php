<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreReservasiRequest;
use App\Models\DetailPreorder;
use App\Models\Meja;
use App\Models\Menu;
use App\Models\Pembayaran;
use App\Models\Reservasi;
use App\Models\SesiOperasional;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ReservasiController extends Controller
{
    // ═══════════════════════════════════════════════════════════
    //  STEP 1: Pilih Tanggal & Sesi
    // ═══════════════════════════════════════════════════════════

    public function step1()
    {
        $sesiList = SesiOperasional::active()->get();

        return view('customer.reservasi.step1', compact('sesiList'));
    }

    public function postStep1(Request $request)
    {
        $validated = $request->validate([
            'tgl_reservasi' => ['required', 'date', 'after_or_equal:today'],
            'id_sesi'       => ['required', 'exists:sesi_operasional,id_sesi'],
            'jumlah_tamu'   => ['required', 'integer', 'min:1', 'max:50'],
        ]);

        // Simpan di session untuk wizard multi-step
        $request->session()->put('reservasi.step1', $validated);

        return redirect()->route('customer.reservasi.step2');
    }

    // ═══════════════════════════════════════════════════════════
    //  STEP 2: Pilih Meja
    // ═══════════════════════════════════════════════════════════

    public function step2(Request $request)
    {
        $step1 = $request->session()->get('reservasi.step1');

        if (! $step1) {
            return redirect()->route('customer.reservasi.step1')
                ->with('warning', 'Silakan pilih tanggal dan sesi terlebih dahulu.');
        }

        // Ambil meja yang tersedia pada tanggal & sesi yang dipilih,
        // dan kapasitas >= jumlah tamu
        $mejaList = Meja::availableOn($step1['tgl_reservasi'], $step1['id_sesi'])
            ->where('kapasitas_max', '>=', $step1['jumlah_tamu'])
            ->orderBy('area')
            ->orderBy('nomor_meja')
            ->get();

        $sesi = SesiOperasional::find($step1['id_sesi']);

        return view('customer.reservasi.step2', compact('mejaList', 'step1', 'sesi'));
    }

    public function postStep2(Request $request)
    {
        $validated = $request->validate([
            'id_meja' => ['required', 'exists:meja,id_meja'],
        ]);

        // Validasi ulang: pastikan meja masih tersedia (race condition guard)
        $step1 = $request->session()->get('reservasi.step1');
        $mejaAvailable = Meja::availableOn($step1['tgl_reservasi'], $step1['id_sesi'])
            ->where('id_meja', $validated['id_meja'])
            ->exists();

        if (! $mejaAvailable) {
            return back()->with('error', 'Maaf, meja ini sudah tidak tersedia. Silakan pilih meja lain.');
        }

        $request->session()->put('reservasi.step2', $validated);

        return redirect()->route('customer.reservasi.step3');
    }

    // ═══════════════════════════════════════════════════════════
    //  STEP 3: Pre-order Menu (Opsional)
    // ═══════════════════════════════════════════════════════════

    public function step3(Request $request)
    {
        $step1 = $request->session()->get('reservasi.step1');
        $step2 = $request->session()->get('reservasi.step2');

        if (! $step1 || ! $step2) {
            return redirect()->route('customer.reservasi.step1')
                ->with('warning', 'Silakan lengkapi langkah sebelumnya.');
        }

        $menuList = Menu::with('kategori')
            ->available()
            ->orderBy('id_kategori')
            ->get()
            ->groupBy('kategori.nama_kategori');

        return view('customer.reservasi.step3', compact('menuList'));
    }

    public function postStep3(Request $request)
    {
        $validated = $request->validate([
            'preorder'                => ['nullable', 'array'],
            'preorder.*.id_menu'      => ['required', 'exists:menu,id_menu'],
            'preorder.*.jumlah'       => ['required', 'integer', 'min:1', 'max:100'],
            'preorder.*.catatan_item' => ['nullable', 'string', 'max:255'],
        ]);

        $request->session()->put('reservasi.step3', $validated['preorder'] ?? []);

        return redirect()->route('customer.reservasi.step4');
    }

    // ═══════════════════════════════════════════════════════════
    //  STEP 4: Review & Checkout
    // ═══════════════════════════════════════════════════════════

    public function step4(Request $request)
    {
        $step1     = $request->session()->get('reservasi.step1');
        $step2     = $request->session()->get('reservasi.step2');
        $preorders = $request->session()->get('reservasi.step3', []);

        if (! $step1 || ! $step2) {
            return redirect()->route('customer.reservasi.step1')
                ->with('warning', 'Silakan lengkapi langkah sebelumnya.');
        }

        $sesi = SesiOperasional::find($step1['id_sesi']);
        $meja = Meja::find($step2['id_meja']);

        // Ambil detail menu untuk pre-order
        $preorderDetails = collect($preorders)->map(function ($item) {
            $menu = Menu::find($item['id_menu']);
            return [
                'menu'         => $menu,
                'jumlah'       => $item['jumlah'],
                'harga_satuan' => $menu->harga,
                'subtotal'     => $menu->harga * $item['jumlah'],
                'catatan_item' => $item['catatan_item'] ?? null,
            ];
        });

        $totalPreorder = $preorderDetails->sum('subtotal');
        $jumlahDeposit = $totalPreorder > 0
            ? max(50000, $totalPreorder * 0.5)
            : 50000;

        return view('customer.reservasi.step4', compact(
            'step1', 'sesi', 'meja', 'preorderDetails',
            'totalPreorder', 'jumlahDeposit'
        ));
    }

    // ═══════════════════════════════════════════════════════════
    //  SUBMIT: Simpan Reservasi (DB Transaction)
    // ═══════════════════════════════════════════════════════════

    public function store(StoreReservasiRequest $request)
    {
        $step1     = $request->session()->get('reservasi.step1');
        $step2     = $request->session()->get('reservasi.step2');
        $preorders = $request->session()->get('reservasi.step3', []);

        // Ambil data pelanggan dari user yang login
        $pelanggan = $request->user()->pelanggan;

        if (! $pelanggan) {
            return back()->with('error', 'Data pelanggan tidak ditemukan. Silakan lengkapi profil Anda.');
        }

        // ── Final availability check (double-booking prevention) ──
        $mejaStillAvailable = Meja::availableOn(
            $step1['tgl_reservasi'],
            $step1['id_sesi']
        )->where('id_meja', $step2['id_meja'])->exists();

        if (! $mejaStillAvailable) {
            return redirect()->route('customer.reservasi.step2')
                ->with('error', 'Maaf, meja sudah terisi oleh pelanggan lain. Silakan pilih meja lain.');
        }

        try {
            $reservasi = DB::transaction(function () use ($step1, $step2, $preorders, $pelanggan, $request) {

                // 1️⃣ Simpan Reservasi
                $reservasi = Reservasi::create([
                    'id_pelanggan'     => $pelanggan->id_pelanggan,
                    'id_meja'          => $step2['id_meja'],
                    'id_sesi'          => $step1['id_sesi'],
                    'tgl_reservasi'    => $step1['tgl_reservasi'],
                    'jumlah_tamu'      => $step1['jumlah_tamu'],
                    'status_reservasi' => 'pending',
                    'catatan_khusus'   => $request->input('catatan_khusus'),
                ]);

                // 2️⃣ Simpan Detail Pre-order
                $totalPreorder = 0;
                foreach ($preorders as $item) {
                    $menu = Menu::findOrFail($item['id_menu']);

                    DetailPreorder::create([
                        'id_reservasi' => $reservasi->id_reservasi,
                        'id_menu'      => $menu->id_menu,
                        'jumlah'       => $item['jumlah'],
                        'harga_satuan' => $menu->harga,
                        'catatan_item' => $item['catatan_item'] ?? null,
                        'status_masak' => 'antrean',
                    ]);

                    $totalPreorder += ($menu->harga * $item['jumlah']);
                }

                // 3️⃣ Hitung dan Simpan Pembayaran Deposit
                $jumlahDeposit = $totalPreorder > 0
                    ? max(50000, $totalPreorder * 0.5)
                    : 50000;

                Pembayaran::create([
                    'id_reservasi'  => $reservasi->id_reservasi,
                    'jumlah_deposit' => $jumlahDeposit,
                    'metode_bayar'  => $request->input('metode_bayar'),
                    'status_bayar'  => 'pending',
                ]);

                return $reservasi;
            });

            // Bersihkan session wizard
            $request->session()->forget('reservasi');

            return redirect()->route('customer.reservasi.success', $reservasi->id_reservasi)
                ->with('success', 'Reservasi berhasil dibuat! Silakan lakukan pembayaran deposit.');

        } catch (\Exception $e) {
            Log::error('Gagal membuat reservasi: ' . $e->getMessage(), [
                'user_id' => $request->user()->id_user,
                'trace'   => $e->getTraceAsString(),
            ]);

            return back()->with('error', 'Terjadi kesalahan saat memproses reservasi. Silakan coba lagi.');
        }
    }

    // ═══════════════════════════════════════════════════════════
    //  SUCCESS PAGE
    // ═══════════════════════════════════════════════════════════

    public function success(Reservasi $reservasi)
    {
        // Pastikan pelanggan hanya bisa melihat reservasi miliknya
        $pelanggan = auth()->user()->pelanggan;
        if ($reservasi->id_pelanggan !== $pelanggan->id_pelanggan) {
            abort(403);
        }

        $reservasi->load(['meja', 'sesiOperasional', 'pembayaran', 'detailPreorder.menu']);

        return view('customer.reservasi.success', compact('reservasi'));
    }
}
