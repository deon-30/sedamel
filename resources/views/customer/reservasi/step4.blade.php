@extends('layouts.app')

@section('title', 'Reservasi - Review & Checkout')

@section('content')
<div class="max-w-3xl mx-auto px-4 py-8">
    <h1 class="text-2xl font-bold text-gray-800 text-center mb-2">Buat Reservasi Baru</h1>

    <x-wizard-progress :currentStep="4" />

    <div class="space-y-6">
        {{-- Ringkasan Reservasi --}}
        <div class="bg-white rounded-xl shadow-md p-6">
            <h2 class="text-lg font-semibold text-gray-700 mb-4">📋 Ringkasan Reservasi</h2>

            <div class="grid grid-cols-2 gap-4 text-sm">
                <div>
                    <p class="text-gray-500">Tanggal</p>
                    <p class="font-medium">{{ \Carbon\Carbon::parse($step1['tgl_reservasi'])->format('d M Y') }}</p>
                </div>
                <div>
                    <p class="text-gray-500">Sesi</p>
                    <p class="font-medium">{{ $sesi->nama_sesi }}
                        ({{ \Carbon\Carbon::parse($sesi->jam_mulai)->format('H:i') }} -
                         {{ \Carbon\Carbon::parse($sesi->jam_selesai)->format('H:i') }})
                    </p>
                </div>
                <div>
                    <p class="text-gray-500">Meja</p>
                    <p class="font-medium">{{ $meja->nomor_meja }} — {{ $meja->area }}</p>
                </div>
                <div>
                    <p class="text-gray-500">Jumlah Tamu</p>
                    <p class="font-medium">{{ $step1['jumlah_tamu'] }} orang</p>
                </div>
            </div>
        </div>

        {{-- Detail Pre-order --}}
        @if($preorderDetails->count() > 0)
        <div class="bg-white rounded-xl shadow-md p-6">
            <h2 class="text-lg font-semibold text-gray-700 mb-4">🍕 Detail Pre-order</h2>

            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="text-left px-4 py-2 font-medium text-gray-600">Menu</th>
                            <th class="text-center px-4 py-2 font-medium text-gray-600">Qty</th>
                            <th class="text-right px-4 py-2 font-medium text-gray-600">Harga</th>
                            <th class="text-right px-4 py-2 font-medium text-gray-600">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @foreach ($preorderDetails as $item)
                        <tr>
                            <td class="px-4 py-3">
                                {{ $item['menu']->nama_menu }}
                                @if($item['catatan_item'])
                                    <p class="text-xs text-gray-400 mt-0.5">📝 {{ $item['catatan_item'] }}</p>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-center">{{ $item['jumlah'] }}</td>
                            <td class="px-4 py-3 text-right">{{ $item['menu']->harga_formatted }}</td>
                            <td class="px-4 py-3 text-right font-medium">
                                Rp {{ number_format($item['subtotal'], 0, ',', '.') }}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="border-t-2">
                        <tr>
                            <td colspan="3" class="px-4 py-3 text-right font-semibold">Total Pre-order</td>
                            <td class="px-4 py-3 text-right font-bold text-orange-600">
                                Rp {{ number_format($totalPreorder, 0, ',', '.') }}
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
        @endif

        {{-- Pembayaran Deposit --}}
        <div class="bg-orange-50 border-2 border-orange-200 rounded-xl p-6">
            <h2 class="text-lg font-semibold text-orange-700 mb-2">💰 Deposit Pembayaran</h2>
            <p class="text-sm text-orange-600 mb-4">
                @if($totalPreorder > 0)
                    Deposit sebesar 50% dari total pre-order (minimum Rp 50.000).
                @else
                    Deposit minimum untuk reservasi tanpa pre-order.
                @endif
            </p>
            <p class="text-3xl font-bold text-orange-700">
                Rp {{ number_format($jumlahDeposit, 0, ',', '.') }}
            </p>
        </div>

        {{-- Form Checkout --}}
        <form method="POST" action="{{ route('customer.reservasi.store') }}" class="bg-white rounded-xl shadow-md p-6">
            @csrf

            {{-- Catatan Khusus --}}
            <div class="mb-5">
                <label for="catatan_khusus" class="block text-sm font-medium text-gray-700 mb-1">
                    Catatan Khusus <span class="text-gray-400">(Opsional)</span>
                </label>
                <textarea name="catatan_khusus" id="catatan_khusus" rows="3"
                          placeholder="Misal: acara ulang tahun, butuh kursi bayi, alergi makanan, dll."
                          class="w-full px-4 py-2.5 border rounded-lg focus:ring-2 focus:ring-orange-500">{{ old('catatan_khusus') }}</textarea>
            </div>

            {{-- Metode Pembayaran --}}
            <div class="mb-6" x-data="{ method: '{{ old('metode_bayar', 'transfer_bank') }}' }">
                <label class="block text-sm font-medium text-gray-700 mb-3">Metode Pembayaran</label>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                    @php
                        $methods = [
                            ['value' => 'transfer_bank', 'icon' => '🏦', 'label' => 'Transfer Bank'],
                            ['value' => 'e_wallet',      'icon' => '📱', 'label' => 'E-Wallet'],
                            ['value' => 'tunai',          'icon' => '💵', 'label' => 'Tunai di Tempat'],
                        ];
                    @endphp
                    @foreach ($methods as $m)
                    <label class="cursor-pointer">
                        <input type="radio" name="metode_bayar" value="{{ $m['value'] }}"
                               x-model="method" class="sr-only peer">
                        <div class="border-2 rounded-lg p-4 text-center transition
                                    peer-checked:border-orange-500 peer-checked:bg-orange-50
                                    hover:border-orange-300">
                            <span class="text-2xl">{{ $m['icon'] }}</span>
                            <p class="text-sm font-medium mt-1">{{ $m['label'] }}</p>
                        </div>
                    </label>
                    @endforeach
                </div>
                @error('metode_bayar') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="flex justify-between items-center pt-4 border-t">
                <a href="{{ route('customer.reservasi.step3') }}"
                   class="text-gray-600 hover:text-gray-800">← Kembali</a>
                <button type="submit"
                        class="bg-orange-600 text-white px-8 py-3 rounded-lg hover:bg-orange-700 transition font-semibold text-lg"
                        onclick="return confirm('Apakah Anda yakin ingin membuat reservasi ini?')">
                    ✅ Konfirmasi Reservasi
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
