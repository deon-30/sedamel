@extends('layouts.admin')
@section('page-title', 'Daftar Reservasi')
@section('content')
<div class="bg-white rounded-xl shadow-sm p-6">
    <div class="flex flex-col sm:flex-row justify-between items-center mb-6 gap-4">
        <h3 class="font-bold text-gray-800 text-lg">Semua Reservasi Masuk</h3>
        <form method="GET" class="flex gap-2">
            <select name="status" class="border rounded-lg px-3 py-2 text-sm" onchange="this.form.submit()">
                <option value="">Semua Status</option>
                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="confirmed" {{ request('status') == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
            </select>
        </form>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-gray-600">
                <tr>
                    <th class="text-left px-4 py-3">Kode</th>
                    <th class="text-left px-4 py-3">Pelanggan</th>
                    <th class="text-left px-4 py-3">Tanggal</th>
                    <th class="text-left px-4 py-3">Sesi</th>
                    <th class="text-left px-4 py-3">Meja</th>
                    <th class="text-left px-4 py-3">Tamu</th>
                    <th class="text-left px-4 py-3">Status</th>
                    <th class="text-left px-4 py-3">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse($reservasiList as $r)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3 font-mono font-bold">{{ $r->kode_qr }}</td>
                    <td class="px-4 py-3">{{ $r->pelanggan->nama_lengkap }}</td>
                    <td class="px-4 py-3">{{ $r->tgl_reservasi->format('d M Y') }}</td>
                    <td class="px-4 py-3">{{ $r->sesiOperasional->nama_sesi }}</td>
                    <td class="px-4 py-3">{{ $r->meja->nomor_meja }}</td>
                    <td class="px-4 py-3">{{ $r->jumlah_tamu }} Org</td>
                    <td class="px-4 py-3">
                        <span class="px-2 py-1 rounded text-xs font-semibold uppercase
                            {{ $r->status_reservasi === 'confirmed' ? 'bg-green-100 text-green-700' : ($r->status_reservasi === 'pending' ? 'bg-yellow-100 text-yellow-700' : 'bg-red-100 text-red-700') }}">
                            {{ $r->status_reservasi }}
                        </span>
                    </td>
                    <td class="px-4 py-3">
                        <a href="{{ route('admin.reservasi.show', $r) }}" class="text-indigo-600 hover:underline font-medium">Detail</a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="text-center py-6 text-gray-400">Belum ada data reservasi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $reservasiList->links() }}</div>
</div>
@endsection
