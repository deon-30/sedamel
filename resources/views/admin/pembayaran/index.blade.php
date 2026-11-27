@extends('layouts.admin')
@section('page-title', 'Verifikasi Pembayaran')
@section('content')
<div class="bg-white rounded-xl shadow-sm p-6">
    <h3 class="font-bold text-gray-800 text-lg mb-6">Daftar Pembayaran Deposit</h3>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-gray-600">
                <tr>
                    <th class="text-left px-4 py-3">Tamu</th>
                    <th class="text-left px-4 py-3">Meja</th>
                    <th class="text-left px-4 py-3">Deposit</th>
                    <th class="text-left px-4 py-3">Metode</th>
                    <th class="text-left px-4 py-3">Status</th>
                    <th class="text-left px-4 py-3">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse($pembayaranList as $p)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3 font-semibold">{{ $p->reservasi->pelanggan->nama_lengkap }}</td>
                    <td class="px-4 py-3">{{ $p->reservasi->meja->nomor_meja }}</td>
                    <td class="px-4 py-3 font-bold text-green-600">{{ $p->jumlah_formatted }}</td>
                    <td class="px-4 py-3">{{ ucfirst(str_replace('_', ' ', $p->metode_bayar)) }}</td>
                    <td class="px-4 py-3">
                        <span class="px-2 py-1 rounded text-xs font-semibold {{ $p->status_bayar === 'verified' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
                            {{ ucfirst($p->status_bayar) }}
                        </span>
                    </td>
                    <td class="px-4 py-3 flex gap-2">
                        @if($p->status_bayar === 'pending')
                        <form action="{{ route('admin.pembayaran.verify', $p) }}" method="POST">
                            @csrf @method('PATCH')
                            <button class="bg-green-600 hover:bg-green-700 text-white px-3 py-1 rounded text-xs font-bold">Verifikasi</button>
                        </form>
                        <form action="{{ route('admin.pembayaran.reject', $p) }}" method="POST">
                            @csrf @method('PATCH')
                            <button class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded text-xs font-bold">Tolak</button>
                        </form>
                        @else
                        <span class="text-gray-400 text-xs">-</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center py-6 text-gray-400">Belum ada riwayat pembayaran.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
