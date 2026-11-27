@extends('layouts.app')

@section('title', 'Reservasi Berhasil')

@section('content')
<div class="max-w-2xl mx-auto px-4 py-12 text-center">
    <div class="bg-white rounded-2xl shadow-lg p-10">
        <div class="text-6xl mb-4">🎉</div>
        <h1 class="text-2xl font-bold text-green-700 mb-2">Reservasi Berhasil Dibuat!</h1>
        <p class="text-gray-500 mb-8">Berikut detail reservasi Anda. Silakan lakukan pembayaran deposit.</p>

        {{-- QR Code --}}
        <div class="bg-gray-50 rounded-xl p-6 mb-6 inline-block">
            <p class="text-sm text-gray-500 mb-2">Kode QR Check-in</p>
            {{-- Menggunakan API QR Code generator --}}
            <img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data={{ urlencode($reservasi->kode_qr) }}"
                 alt="QR Code" class="mx-auto rounded">
            <p class="font-mono text-lg font-bold text-gray-700 mt-3">{{ $reservasi->kode_qr }}</p>
        </div>

        {{-- Detail --}}
        <div class="text-left bg-gray-50 rounded-xl p-6 space-y-3 text-sm">
            <div class="flex justify-between">
                <span class="text-gray-500">Tanggal</span>
                <span class="font-medium">{{ $reservasi->tgl_reservasi->format('d M Y') }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-500">Sesi</span>
                <span class="font-medium">{{ $reservasi->sesiOperasional->nama_sesi }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-500">Meja</span>
                <span class="font-medium">{{ $reservasi->meja->nomor_meja }} ({{ $reservasi->meja->area }})</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-500">Jumlah Tamu</span>
                <span class="font-medium">{{ $reservasi->jumlah_tamu }} orang</span>
            </div>
            @if($reservasi->detailPreorder->count() > 0)
            <div class="border-t pt-3">
                <p class="text-gray-500 mb-2">Pre-order ({{ $reservasi->detailPreorder->count() }} item)</p>
                @foreach ($reservasi->detailPreorder as $item)
                <div class="flex justify-between text-xs">
                    <span>{{ $item->menu->nama_menu }} × {{ $item->jumlah }}</span>
                    <span>{{ $item->subtotal_formatted }}</span>
                </div>
                @endforeach
            </div>
            @endif
            @if($reservasi->pembayaran)
            <div class="border-t pt-3 flex justify-between font-semibold text-orange-600">
                <span>Deposit</span>
                <span>{{ $reservasi->pembayaran->jumlah_formatted }}</span>
            </div>
            <div class="flex justify-between text-xs">
                <span class="text-gray-500">Metode</span>
                <span>{{ ucfirst(str_replace('_', ' ', $reservasi->pembayaran->metode_bayar)) }}</span>
            </div>
            @endif
        </div>

        <div class="mt-8 flex flex-col sm:flex-row gap-3 justify-center">
            <a href="{{ route('customer.dashboard') }}"
               class="bg-orange-600 text-white px-6 py-2.5 rounded-lg hover:bg-orange-700 transition font-semibold">
                Lihat Dashboard
            </a>
            <a href="{{ route('customer.reservasi.step1') }}"
               class="border border-gray-300 text-gray-700 px-6 py-2.5 rounded-lg hover:bg-gray-50 transition">
                Buat Reservasi Lain
            </a>
        </div>
    </div>
</div>
@endsection
