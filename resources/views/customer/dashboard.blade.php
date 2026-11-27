@extends('layouts.app')

@section('title', 'Dashboard Saya')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Dashboard Saya</h1>
        <a href="{{ route('customer.reservasi.step1') }}"
           class="bg-orange-600 text-white px-5 py-2 rounded-lg hover:bg-orange-700 transition">
            + Reservasi Baru
        </a>
    </div>

    {{-- Daftar Reservasi --}}
    <div class="bg-white rounded-xl shadow-md overflow-hidden">
        <div class="px-6 py-4 border-b bg-gray-50">
            <h2 class="font-semibold text-gray-700">Riwayat Reservasi</h2>
        </div>

        @if($reservasiList->count() > 0)
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 text-left">
                    <tr>
                        <th class="px-6 py-3 font-medium text-gray-600">Kode</th>
                        <th class="px-6 py-3 font-medium text-gray-600">Tanggal</th>
                        <th class="px-6 py-3 font-medium text-gray-600">Sesi</th>
                        <th class="px-6 py-3 font-medium text-gray-600">Meja</th>
                        <th class="px-6 py-3 font-medium text-gray-600">Tamu</th>
                        <th class="px-6 py-3 font-medium text-gray-600">Status</th>
                        <th class="px-6 py-3 font-medium text-gray-600">Bayar</th>
                        <th class="px-6 py-3 font-medium text-gray-600">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @foreach ($reservasiList as $r)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-3 font-mono text-xs">{{ $r->kode_qr }}</td>
                        <td class="px-6 py-3">{{ $r->tgl_reservasi->format('d M Y') }}</td>
                        <td class="px-6 py-3">{{ $r->sesiOperasional->nama_sesi }}</td>
                        <td class="px-6 py-3">{{ $r->meja->nomor_meja }} ({{ $r->meja->area }})</td>
                        <td class="px-6 py-3">{{ $r->jumlah_tamu }}</td>
                        <td class="px-6 py-3">
                            @php
                                $badgeColor = match($r->status_reservasi) {
                                    'pending'   => 'bg-yellow-100 text-yellow-700',
                                    'confirmed' => 'bg-green-100 text-green-700',
                                    'cancelled' => 'bg-red-100 text-red-700',
                                    'completed' => 'bg-blue-100 text-blue-700',
                                    default     => 'bg-gray-100 text-gray-700',
                                };
                            @endphp
                            <span class="px-2 py-1 rounded-full text-xs font-medium {{ $badgeColor }}">
                                {{ ucfirst($r->status_reservasi) }}
                            </span>
                        </td>
                        <td class="px-6 py-3">
                            @if($r->pembayaran)
                                <span class="text-xs {{ $r->pembayaran->status_bayar === 'verified' ? 'text-green-600' : 'text-yellow-600' }}">
                                    {{ ucfirst($r->pembayaran->status_bayar) }}
                                </span>
                            @else
                                <span class="text-xs text-gray-400">-</span>
                            @endif
                        </td>
                        <td class="px-6 py-3">
                            <a href="{{ route('customer.reservasi.detail', $r->id_reservasi) }}"
                               class="text-orange-600 hover:underline text-sm">Detail</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="px-6 py-4 border-t">
            {{ $reservasiList->links() }}
        </div>
        @else
        <div class="px-6 py-12 text-center text-gray-500">
            <p class="text-lg">Belum ada reservasi.</p>
            <a href="{{ route('customer.reservasi.step1') }}" class="text-orange-600 hover:underline mt-2 inline-block">
                Buat reservasi pertama Anda →
            </a>
        </div>
        @endif
    </div>
</div>
@endsection
