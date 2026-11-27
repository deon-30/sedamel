@extends('layouts.app')

@section('title', 'Detail Reservasi')

@section('content')
<div class="max-w-3xl mx-auto px-4 py-8">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Detail Reservasi</h1>
        <a href="{{ route('customer.dashboard') }}" class="text-gray-500 hover:text-gray-700">← Kembali</a>
    </div>

    <div class="space-y-6">
        {{-- Status & QR --}}
        <div class="bg-white rounded-xl shadow-md p-6 flex flex-col md:flex-row items-center gap-6">
            <div class="text-center">
                <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data={{ urlencode($reservasi->kode_qr) }}"
                     alt="QR Code" class="rounded mx-auto">
                <p class="font-mono text-sm mt-2">{{ $reservasi->kode_qr }}</p>
            </div>
            <div class="flex-1 text-center md:text-left">
                @php
                    $statusConfig = match($reservasi->status_reservasi) {
                        'pending'   => ['bg' => 'bg-yellow-100', 'text' => 'text-yellow-700', 'icon' => '⏳'],
                        'confirmed' => ['bg' => 'bg-green-100',  'text' => 'text-green-700',  'icon' => '✅'],
                        'cancelled' => ['bg' => 'bg-red-100',    'text' => 'text-red-700',    'icon' => '❌'],
                        'completed' => ['bg' => 'bg-blue-100',   'text' => 'text-blue-700',   'icon' => '🏁'],
                        default     => ['bg' => 'bg-gray-100',   'text' => 'text-gray-700',   'icon' => '❓'],
                    };
                @endphp
                <span class="inline-block px-4 py-2 rounded-full text-sm font-semibold {{ $statusConfig['bg'] }} {{ $statusConfig['text'] }}">
                    {{ $statusConfig['icon'] }} {{ ucfirst($reservasi->status_reservasi) }}
                </span>
                <div class="mt-4 grid grid-cols-2 gap-3 text-sm">
                    <div>
                        <p class="text-gray-500">Tanggal</p>
                        <p class="font-medium">{{ $reservasi->tgl_reservasi->format('d M Y') }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500">Sesi</p>
                        <p class="font-medium">{{ $reservasi->sesiOperasional->nama_sesi }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500">Meja</p>
                        <p class="font-medium">{{ $reservasi->meja->nomor_meja }} ({{ $reservasi->meja->area }})</p>
                    </div>
                    <div>
                        <p class="text-gray-500">Tamu</p>
                        <p class="font-medium">{{ $reservasi->jumlah_tamu }} orang</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Pre-order Items --}}
        @if($reservasi->detailPreorder->count() > 0)
        <div class="bg-white rounded-xl shadow-md p-6">
            <h2 class="font-semibold text-gray-700 mb-4">🍕 Pre-order Menu</h2>
            <div class="space-y-3">
                @foreach ($reservasi->detailPreorder as $item)
                <div class="flex items-center justify-between border-b pb-3">
                    <div>
                        <p class="font-medium text-gray-800">{{ $item->menu->nama_menu }}</p>
                        <p class="text-xs text-gray-500">× {{ $item->jumlah }} — {{ $item->subtotal_formatted }}</p>
                        @if($item->catatan_item)
                            <p class="text-xs text-gray-400 mt-0.5">📝 {{ $item->catatan_item }}</p>
                        @endif
                    </div>
                    <span class="text-sm">{!! $item->status_label !!}</span>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        {{-- Pembayaran --}}
        @if($reservasi->pembayaran)
        <div class="bg-white rounded-xl shadow-md p-6">
            <h2 class="font-semibold text-gray-700 mb-4">💰 Info Pembayaran</h2>
            <div class="grid grid-cols-2 gap-4 text-sm">
                <div>
                    <p class="text-gray-500">Jumlah Deposit</p>
                    <p class="font-bold text-orange-600 text-lg">{{ $reservasi->pembayaran->jumlah_formatted }}</p>
                </div>
                <div>
                    <p class="text-gray-500">Status Pembayaran</p>
                    <p class="font-medium">{{ ucfirst($reservasi->pembayaran->status_bayar) }}</p>
                </div>
                <div>
                    <p class="text-gray-500">Metode</p>
                    <p class="font-medium">{{ ucfirst(str_replace('_', ' ', $reservasi->pembayaran->metode_bayar)) }}</p>
                </div>
                @if($reservasi->pembayaran->tgl_bayar)
                <div>
                    <p class="text-gray-500">Tanggal Bayar</p>
                    <p class="font-medium">{{ $reservasi->pembayaran->tgl_bayar->format('d M Y H:i') }}</p>
                </div>
                @endif
            </div>

            @if($reservasi->pembayaran->status_bayar === 'pending')
            <div class="mt-4 bg-yellow-50 border border-yellow-200 rounded-lg p-4 text-sm text-yellow-700">
                <p class="font-semibold">📌 Instruksi Pembayaran</p>
                <ul class="mt-2 space-y-1 list-disc list-inside">
                    <li>Transfer ke rekening: <strong>BCA 1234567890 a.n SEDAMEL</strong></li>
                    <li>Nominal: <strong>{{ $reservasi->pembayaran->jumlah_formatted }}</strong></li>
                    <li>Cantumkan kode <strong>{{ $reservasi->kode_qr }}</strong> pada berita transfer</li>
                    <li>Pembayaran akan diverifikasi oleh admin dalam 1×24 jam</li>
                </ul>
            </div>
            @endif
        </div>
        @endif
    </div>
</div>
@endsection
