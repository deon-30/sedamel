@extends('layouts.admin')
@section('page-title', isset($sesi) ? 'Edit Sesi' : 'Tambah Sesi')
@section('content')
<div class="max-w-md bg-white rounded-xl shadow-sm p-6">
    <form action="{{ isset($sesi) ? route('admin.sesi.update', $sesi) : route('admin.sesi.store') }}" method="POST" class="space-y-4">
        @csrf @if(isset($sesi)) @method('PUT') @endif
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Nama Sesi (Misal: Lunch / Dinner)</label>
            <input type="text" name="nama_sesi" value="{{ old('nama_sesi', $sesi->nama_sesi ?? '') }}" required class="w-full border rounded-lg p-2 text-sm">
        </div>
        <div class="grid grid-cols-2 gap-2">
            <div>
                <label class="block text-xs font-medium text-gray-700 mb-1">Jam Mulai</label>
                <input type="text" name="jam_mulai" placeholder="11:00" value="{{ old('jam_mulai', isset($sesi) ? \Carbon\Carbon::parse($sesi->jam_mulai)->format('H:i') : '') }}" required class="w-full border rounded-lg p-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-700 mb-1">Jam Selesai</label>
                <input type="text" name="jam_selesai" placeholder="14:00" value="{{ old('jam_selesai', isset($sesi) ? \Carbon\Carbon::parse($sesi->jam_selesai)->format('H:i') : '') }}" required class="w-full border rounded-lg p-2 text-sm">
            </div>
        </div>
        <div class="flex justify-end gap-2 pt-4">
            <a href="{{ route('admin.sesi.index') }}" class="px-4 py-2 border rounded-lg text-sm">Batal</a>
            <button class="bg-indigo-600 text-white px-4 py-2 rounded-lg text-sm font-semibold">Simpan</button>
        </div>
    </form>
</div>
@endsection
