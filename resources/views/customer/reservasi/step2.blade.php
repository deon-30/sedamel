@extends('layouts.app')

@section('title', 'Reservasi - Pilih Meja')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-8">
    <h1 class="text-2xl font-bold text-gray-800 text-center mb-2">Buat Reservasi Baru</h1>

    <x-wizard-progress :currentStep="2" />

    {{-- Info Ringkasan Step 1 --}}
    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6 text-sm">
        <span class="font-medium text-blue-700">📅 {{ \Carbon\Carbon::parse($step1['tgl_reservasi'])->format('d M Y') }}</span>
        <span class="mx-2 text-blue-300">|</span>
        <span class="text-blue-700">🕐 {{ $sesi->nama_sesi }}</span>
        <span class="mx-2 text-blue-300">|</span>
        <span class="text-blue-700">👥 {{ $step1['jumlah_tamu'] }} tamu</span>
        <a href="{{ route('customer.reservasi.step1') }}" class="ml-4 text-blue-600 hover:underline text-xs">Ubah</a>
    </div>

    <div class="bg-white rounded-xl shadow-md p-8">
        <h2 class="text-lg font-semibold text-gray-700 mb-6">🪑 Pilih Meja Tersedia</h2>

        @if($mejaList->count() > 0)
        <form method="POST" action="{{ route('customer.reservasi.step2.post') }}">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4" x-data="{ selected: '{{ old('id_meja', session('reservasi.step2.id_meja', '')) }}' }">
                @foreach ($mejaList as $meja)
                <label class="relative cursor-pointer">
                    <input type="radio" name="id_meja" value="{{ $meja->id_meja }}"
                           x-model="selected"
                           class="sr-only peer">
                    <div class="border-2 rounded-xl p-5 transition
                                peer-checked:border-orange-500 peer-checked:bg-orange-50 peer-checked:shadow-md
                                hover:border-orange-300 hover:shadow-sm">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-2xl font-bold text-gray-700">{{ $meja->nomor_meja }}</span>
                            <span class="px-2 py-1 bg-gray-100 rounded text-xs text-gray-600">{{ $meja->area }}</span>
                        </div>
                        <p class="text-sm text-gray-500">
                            👥 Kapasitas: <span class="font-medium">{{ $meja->kapasitas_max }} orang</span>
                        </p>
                    </div>
                </label>
                @endforeach
            </div>
            @error('id_meja') <p class="text-red-500 text-xs mt-2">{{ $message }}</p> @enderror

            <div class="flex justify-between pt-6">
                <a href="{{ route('customer.reservasi.step1') }}"
                   class="text-gray-600 hover:text-gray-800 py-2.5">← Kembali</a>
                <button type="submit"
                        class="bg-orange-600 text-white px-8 py-2.5 rounded-lg hover:bg-orange-700 transition font-semibold">
                    Lanjut: Pre-order Menu →
                </button>
            </div>
        </form>
        @else
        <div class="text-center py-10 text-gray-500">
            <p class="text-lg">😔 Tidak ada meja tersedia untuk tanggal dan sesi ini.</p>
            <a href="{{ route('customer.reservasi.step1') }}"
               class="text-orange-600 hover:underline mt-2 inline-block">← Pilih tanggal/sesi lain</a>
        </div>
        @endif
    </div>
</div>
@endsection
