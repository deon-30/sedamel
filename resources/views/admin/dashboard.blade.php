@extends('layouts.admin')

@section('page-title', 'Dashboard')

@section('content')
<div class="space-y-6">
    {{-- Stat Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-xl shadow-sm p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Reservasi Hari Ini</p>
                    <p class="text-3xl font-bold text-gray-800">{{ $reservasiHariIni }}</p>
                </div>
                <span class="text-3xl">📋</span>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Pending</p>
                    <p class="text-3xl font-bold text-yellow-600">{{ $reservasiPerStatus['pending'] ?? 0 }}</p>
                </div>
                <span class="text-3xl">⏳</span>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Pendapatan Deposit</p>
                    <p class="text-2xl font-bold text-green-600">Rp {{ number_format($pendapatanDeposit, 0, ',', '.') }}</p>
                </div>
                <span class="text-3xl">💰</span>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Meja Tersedia</p>
                    <p class="text-3xl font-bold text-blue-600">{{ $mejaTersedia }}<span class="text-lg text-gray-400">/{{ $totalMeja }}</span></p>
                </div>
                <span class="text-3xl">🪑</span>
            </div>
        </div>
    </div>

    {{-- Reservasi Terbaru --}}
    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b flex items-center justify-between">
            <h3 class="font-semibold text-gray-700">Reservasi Terbaru</h3>
            <a href="{{ route('admin.reservasi.index') }}" class="text-sm text-indigo-600 hover:underline">Lihat Semua →</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="text-left px-6 py-3 font-medium text-gray-600">Pelanggan</th>
                        <th class="text-left px-6 py-3 font-medium text-gray-600">Tanggal</th>
                        <th class="text-left px-6 py-3 font-medium text-gray-600">Sesi</th>
                        <th class="text-left px-6 py-3 font-medium text-gray-600">Meja</th>
                        <th class="text-left px-6 py-3 font-medium text-gray-600">Status</th>
                        <th class="text-left px-6 py-3 font-medium text-gray-600">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse ($reservasiTerbaru as $r)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-3">{{ $r->pelanggan->nama_lengkap }}</td>
                        <td class="px-6 py-3">{{ $r->tgl_reservasi->format('d M Y') }}</td>
                        <td class="px-6 py-3">{{ $r->sesiOperasional->nama_sesi }}</td>
                        <td class="px-6 py-3">{{ $r->meja->nomor_meja }}</td>
                        <td class="px-6 py-3">
                            @php
                                $bc = match($r->status_reservasi) {
                                    'pending'   => 'bg-yellow-100 text-yellow-700',
                                    'confirmed' => 'bg-green-100 text-green-700',
                                    'cancelled' => 'bg-red-100 text-red-700',
                                    'completed' => 'bg-blue-100 text-blue-700',
                                    default     => 'bg-gray-100 text-gray-700',
                                };
                            @endphp
                            <span class="px-2 py-1 rounded-full text-xs font-medium {{ $bc }}">
                                {{ ucfirst($r->status_reservasi) }}
                            </span>
                        </td>
                        <td class="px-6 py-3">
                            <a href="{{ route('admin.reservasi.show', $r) }}" class="text-indigo-600 hover:underline">Detail</a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-8 text-center text-gray-400">Belum ada reservasi.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
