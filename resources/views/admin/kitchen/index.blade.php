@extends('layouts.admin')
@section('page-title', 'Kitchen Display System')
@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center bg-white p-4 rounded-xl shadow-sm">
        <h3 class="font-bold text-gray-800">Antrean Dapur Hari Ini</h3>
        <div class="flex gap-2 text-xs">
            <a href="{{ route('admin.kitchen.index') }}" class="px-3 py-1.5 rounded-lg border {{ !request('status_masak') ? 'bg-indigo-600 text-white' : 'bg-gray-100' }}">Semua Aktif</a>
            <a href="{{ route('admin.kitchen.index', ['status_masak' => 'antrean']) }}" class="px-3 py-1.5 rounded-lg border {{ request('status_masak') == 'antrean' ? 'bg-red-600 text-white' : 'bg-gray-100' }}">🔴 Antrean</a>
            <a href="{{ route('admin.kitchen.index', ['status_masak' => 'dimasak']) }}" class="px-3 py-1.5 rounded-lg border {{ request('status_masak') == 'dimasak' ? 'bg-yellow-500 text-white' : 'bg-gray-100' }}">🟡 Dimasak</a>
            <a href="{{ route('admin.kitchen.index', ['status_masak' => 'siap_disajikan']) }}" class="px-3 py-1.5 rounded-lg border {{ request('status_masak') == 'siap_disajikan' ? 'bg-green-600 text-white' : 'bg-gray-100' }}">🟢 Siap</a>
        </div>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        @forelse($preorderItems as $item)
        <div class="bg-white rounded-xl shadow-sm p-5 border-l-4 {{ $item->status_masak === 'antrean' ? 'border-red-500' : ($item->status_masak === 'dimasak' ? 'border-yellow-500' : 'border-green-500') }}">
            <div class="flex justify-between items-start mb-2">
                <span class="text-xs font-bold text-gray-400">Meja: {{ $item->reservasi->meja->nomor_meja }}</span>
                <span class="text-xs font-semibold px-2 py-0.5 rounded bg-gray-100">{{ $item->status_label }}</span>
            </div>
            <h4 class="text-lg font-bold text-gray-800">{{ $item->menu->nama_menu }}</h4>
            <p class="text-2xl font-black text-indigo-600 my-2">× {{ $item->jumlah }}</p>
            @if($item->catatan_item)
                <p class="text-xs bg-yellow-50 p-2 rounded text-yellow-800 mb-3">📝 {{ $item->catatan_item }}</p>
            @endif
            <div class="pt-3 border-t flex justify-end">
                <form action="{{ route('admin.kitchen.updateStatus', $item) }}" method="POST" class="flex gap-2">
                    @csrf @method('PATCH')
                    @if($item->status_masak === 'antrean')
                        <input type="hidden" name="status_masak" value="dimasak">
                        <button class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1.5 rounded text-xs font-bold">Mulai Masak 🟡</button>
                    @elseif($item->status_masak === 'dimasak')
                        <input type="hidden" name="status_masak" value="siap_disajikan">
                        <button class="bg-green-600 hover:bg-green-700 text-white px-3 py-1.5 rounded text-xs font-bold">Siap Saji 🟢</button>
                    @elseif($item->status_masak === 'siap_disajikan')
                        <input type="hidden" name="status_masak" value="disajikan">
                        <button class="bg-gray-800 hover:bg-black text-white px-3 py-1.5 rounded text-xs font-bold">Selesai Antar ✅</button>
                    @endif
                </form>
            </div>
        </div>
        @empty
        <div class="col-span-3 text-center py-12 text-gray-400 bg-white rounded-xl">Tidak ada antrean masakan saat ini.</div>
        @endforelse
    </div>
</div>
@endsection
