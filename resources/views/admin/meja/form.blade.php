@extends('layouts.admin')
@section('page-title', isset($meja) ? 'Edit Meja' : 'Tambah Meja')
@section('content')
<div class="max-w-md bg-white rounded-xl shadow-sm p-6">
    <form action="{{ isset($meja) ? route('admin.meja.update', $meja) : route('admin.meja.store') }}" method="POST" class="space-y-4">
        @csrf @if(isset($meja)) @method('PUT') @endif
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Nomor Meja</label>
            <input type="text" name="nomor_meja" value="{{ old('nomor_meja', $meja->nomor_meja ?? '') }}" required class="w-full border rounded-lg p-2 text-sm">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Kapasitas Maksimal</label>
            <input type="number" name="kapasitas_max" value="{{ old('kapasitas_max', $meja->kapasitas_max ?? 4) }}" required class="w-full border rounded-lg p-2 text-sm">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Area</label>
            <select name="area" class="w-full border rounded-lg p-2 text-sm">
                <option value="Indoor">Indoor</option>
                <option value="Outdoor">Outdoor</option>
                <option value="VIP">VIP</option>
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Status Meja</label>
            <select name="status_meja" class="w-full border rounded-lg p-2 text-sm">
                <option value="tersedia">Tersedia</option>
                <option value="terisi">Terisi</option>
                <option value="nonaktif">Nonaktif</option>
            </select>
        </div>
        <div class="flex justify-end gap-2 pt-4">
            <a href="{{ route('admin.meja.index') }}" class="px-4 py-2 border rounded-lg text-sm">Batal</a>
            <button class="bg-indigo-600 text-white px-4 py-2 rounded-lg text-sm font-semibold">Simpan</button>
        </div>
    </form>
</div>
@endsection
