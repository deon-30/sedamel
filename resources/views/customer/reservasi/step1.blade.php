@extends('layouts.app')

@section('title', 'Reservasi - Pilih Tanggal & Sesi')

@section('content')
<div class="max-w-3xl mx-auto px-4 py-8">
    <h1 class="text-2xl font-bold text-gray-800 text-center mb-2">Buat Reservasi Baru</h1>

    <x-wizard-progress :currentStep="1" />

    <div class="bg-white rounded-xl shadow-md p-8">
        <h2 class="text-lg font-semibold text-gray-700 mb-6">📅 Pilih Tanggal, Sesi & Jumlah Tamu</h2>

        <form method="POST" action="{{ route('customer.reservasi.step1.post') }}" class="space-y-5">
            @csrf

            {{-- Tanggal Reservasi --}}
            <div>
                <label for="tgl_reservasi" class="block text-sm font-medium text-gray-700 mb-1">Tanggal Reservasi</label>
                <input type="date" name="tgl_reservasi" id="tgl_reservasi"
                       value="{{ old('tgl_reservasi', session('reservasi.step1.tgl_reservasi', date('Y-m-d'))) }}"
                       min="{{ date('Y-m-d') }}"
                       class="w-full px-4 py-2.5 border rounded-lg focus:ring-2 focus:ring-orange-500 @error('tgl_reservasi') border-red-500 @enderror">
                @error('tgl_reservasi') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Sesi Operasional --}}
            <div>
                <label for="id_sesi" class="block text-sm font-medium text-gray-700 mb-1">Sesi Operasional</label>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3" x-data="{ selected: '{{ old('id_sesi', session('reservasi.step1.id_sesi', '')) }}' }">
                    @foreach ($sesiList as $sesi)
                    <label class="relative cursor-pointer">
                        <input type="radio" name="id_sesi" value="{{ $sesi->id_sesi }}"
                               x-model="selected"
                               class="sr-only peer">
                        <div class="border-2 rounded-lg p-4 transition
                                    peer-checked:border-orange-500 peer-checked:bg-orange-50
                                    hover:border-orange-300">
                            <p class="font-semibold text-gray-800">{{ $sesi->nama_sesi }}</p>
                            <p class="text-sm text-gray-500">
                                {{ \Carbon\Carbon::parse($sesi->jam_mulai)->format('H:i') }} -
                                {{ \Carbon\Carbon::parse($sesi->jam_selesai)->format('H:i') }}
                            </p>
                        </div>
                    </label>
                    @endforeach
                </div>
                @error('id_sesi') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Jumlah Tamu --}}
            <div>
                <label for="jumlah_tamu" class="block text-sm font-medium text-gray-700 mb-1">Jumlah Tamu</label>
                <input type="number" name="jumlah_tamu" id="jumlah_tamu" min="1" max="50"
                       value="{{ old('jumlah_tamu', session('reservasi.step1.jumlah_tamu', 2)) }}"
                       class="w-full px-4 py-2.5 border rounded-lg focus:ring-2 focus:ring-orange-500 @error('jumlah_tamu') border-red-500 @enderror">
                @error('jumlah_tamu') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="flex justify-end pt-4">
                <button type="submit"
                        class="bg-orange-600 text-white px-8 py-2.5 rounded-lg hover:bg-orange-700 transition font-semibold">
                    Lanjut: Pilih Meja →
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
