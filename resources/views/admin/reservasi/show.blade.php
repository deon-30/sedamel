@extends('layouts.admin')

@section('page-title', 'Detail Reservasi #' . $reservasi->id_reservasi)

@section('content')
<div class="space-y-6">
    {{-- Navigasi Balik & Aksi Cepat --}}
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <a href="{{ route('admin.reservasi.index') }}" class="text-sm text-gray-500 hover:text-gray-700">
            ← Kembali ke Dashboard
        </a>

        {{-- Tombol Aksi Status Reservasi --}}
        <div class="flex items-center space-x-2">
            @if($reservasi->status_reservasi === 'pending')
                <form action="{{ route('admin.reservasi.confirm', $reservasi) }}" method="POST" onsubmit="return confirm('Konfirmasi reservasi ini?')">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-green-700 font-medium">
                        ✓ Setujui (Confirm)
                    </button>
                </form>
                <form action="{{ route('admin.reservasi.cancel', $reservasi) }}" method="POST" onsubmit="return confirm('Batalkan reservasi ini?')">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-red-700 font-medium">
                        ✕ Batalkan
                    </button>
                </form>
            @elseif($reservasi->status_reservasi === 'confirmed')
                <form action="{{ route('admin.reservasi.complete', $reservasi) }}" method="POST" onsubmit="return confirm('Tandai tamu sudah selesai makan?')">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-blue-700 font-medium">
                        🏁 Selesai (Complete)
                    </button>
                </form>
                <form action="{{ route('admin.reservasi.cancel', $reservasi) }}" method="POST" onsubmit="return confirm('Batalkan reservasi ini?')">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-red-700 font-medium">
                        ✕ Batalkan
                    </button>
                </form>
            @endif
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Kolom Kiri: Informasi Tamu & Meja --}}
        <div class="lg:col-span-2 space-y-6">
            {{-- Kartu Info Pelanggan & Reservasi --}}
            <div class="bg-white rounded-xl shadow-sm p-6">
                <div class="flex justify-between items-start border-b pb-4 mb-4">
                    <div>
                        <h3 class="text-xl font-bold text-gray-800">{{ $reservasi->pelanggan->nama_lengkap }}</h3>
                        <p class="text-sm text-gray-500">No. HP: {{ $reservasi->pelanggan->no_hp ?? '-' }} | Email: {{ $reservasi->pelanggan->user->email ?? '-' }}</p>
                    </div>
                    @php
                        $bc = match($reservasi->status_reservasi) {
                            'pending'   => 'bg-yellow-100 text-yellow-700',
                            'confirmed' => 'bg-green-100 text-green-700',
                            'cancelled' => 'bg-red-100 text-red-700',
                            'completed' => 'bg-blue-100 text-blue-700',
                            default     => 'bg-gray-100 text-gray-700',
                        };
                    @endphp
                    <span class="px-3 py-1.5 rounded-full text-xs font-semibold uppercase tracking-wider {{ $bc }}">
                        {{ $reservasi->status_reservasi }}
                    </span>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 text-sm">
                    <div>
                        <p class="text-gray-500">Tanggal</p>
                        <p class="font-semibold text-gray-800">{{ $reservasi->tgl_reservasi->format('d M Y') }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500">Sesi Operasional</p>
                        <p class="font-semibold text-gray-800">{{ $reservasi->sesiOperasional->nama_sesi }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500">Meja</p>
                        <p class="font-semibold text-gray-800">{{ $reservasi->meja->nomor_meja }} ({{ $reservasi->meja->area }})</p>
                    </div>
                    <div>
                        <p class="text-gray-500">Jumlah Tamu</p>
                        <p class="font-semibold text-gray-800">{{ $reservasi->jumlah_tamu }} Orang</p>
                    </div>
                </div>

                @if($reservasi->catatan_khusus)
                <div class="mt-4 p-3 bg-yellow-50 border border-yellow-200 rounded-lg text-sm text-yellow-800">
                    <span class="font-semibold">Catatan Khusus Tamu:</span> {{ $reservasi->catatan_khusus }}
                </div>
                @endif
            </div>

            {{-- Kartu Daftar Pesanan Pre-Order --}}
            <div class="bg-white rounded-xl shadow-sm p-6">
                <h4 class="font-bold text-gray-800 mb-4">🍕 Menu Pre-Order yang Dipesan</h4>
                @if($reservasi->detailPreorder->count() > 0)
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="text-left px-4 py-2">Menu</th>
                                <th class="text-center px-4 py-2">Qty</th>
                                <th class="text-right px-4 py-2">Harga</th>
                                <th class="text-right px-4 py-2">Subtotal</th>
                                <th class="text-center px-4 py-2">Status Dapur</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y">
                            @foreach ($reservasi->detailPreorder as $item)
                            <tr>
                                <td class="px-4 py-3">
                                    <p class="font-medium text-gray-800">{{ $item->menu->nama_menu }}</p>
                                    @if($item->catatan_item)
                                        <p class="text-xs text-gray-500">Catatan: {{ $item->catatan_item }}</p>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-center">{{ $item->jumlah }}</td>
                                <td class="px-4 py-3 text-right">Rp {{ number_format($item->harga_satuan, 0, ',', '.') }}</td>
                                <td class="px-4 py-3 text-right font-medium">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                                <td class="px-4 py-3 text-center">
                                    <span class="px-2 py-1 text-xs rounded bg-gray-100 font-medium">
                                        {{ $item->status_label }}
                                    </span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="border-t font-semibold">
                            <tr>
                                <td colspan="3" class="px-4 py-3 text-right">Total Pre-order:</td>
                                <td class="px-4 py-3 text-right text-orange-600">Rp {{ number_format($reservasi->total_preorder, 0, ',', '.') }}</td>
                                <td></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
                @else
                <p class="text-gray-400 text-sm italic">Tamu ini tidak memesan makanan sebelumnya (hanya reservasi meja).</p>
                @endif
            </div>
        </div>

        {{-- Kolom Kanan: QR Code & Pembayaran --}}
        <div class="space-y-6">
            {{-- QR Code Tamu --}}
            <div class="bg-white rounded-xl shadow-sm p-6 text-center">
                <h4 class="font-semibold text-gray-700 mb-3">Kode QR Check-In</h4>
                <div class="bg-gray-50 p-4 rounded-xl inline-block">
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=180x180&data={{ urlencode($reservasi->kode_qr) }}"
                         alt="QR Code" class="mx-auto rounded">
                    <p class="font-mono text-sm font-bold text-gray-700 mt-2">{{ $reservasi->kode_qr }}</p>
                </div>
            </div>

            {{-- Status Deposit & Pembayaran --}}
            <div class="bg-white rounded-xl shadow-sm p-6">
                <h4 class="font-semibold text-gray-700 mb-4">Informasi Pembayaran Deposit</h4>
                @if($reservasi->pembayaran)
                <div class="space-y-3 text-sm">
                    <div class="flex justify-between">
                        <span class="text-gray-500">Nominal Deposit:</span>
                        <span class="font-bold text-green-600 text-base">{{ $reservasi->pembayaran->jumlah_formatted }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Metode Bayar:</span>
                        <span class="font-medium text-gray-800">{{ ucfirst(str_replace('_', ' ', $reservasi->pembayaran->metode_bayar)) }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-gray-500">Status Bayar:</span>
                        <span class="px-2 py-1 rounded text-xs font-semibold
                            {{ $reservasi->pembayaran->status_bayar === 'verified' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
                            {{ ucfirst($reservasi->pembayaran->status_bayar) }}
                        </span>
                    </div>

                    @if($reservasi->pembayaran->status_bayar === 'pending')
                    <div class="pt-3 border-t">
                        <form action="{{ route('admin.pembayaran.verify', $reservasi->pembayaran) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="w-full bg-indigo-600 text-white py-2 rounded-lg text-sm hover:bg-indigo-700 font-medium">
                                Verifikasi Pembayaran Ini
                            </button>
                        </form>
                    </div>
                    @endif
                </div>
                @else
                <p class="text-gray-400 text-sm">Belum ada catatan pembayaran.</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection