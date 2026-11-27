@extends('layouts.admin')
@section('page-title', isset($menu) ? 'Edit Menu' : 'Tambah Menu')
@section('content')
<div class="max-w-md bg-white rounded-xl shadow-sm p-6">
    <form action="{{ isset($menu) ? route('admin.menu.update', $menu) : route('admin.menu.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf @if(isset($menu)) @method('PUT') @endif
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Kategori</label>
            <select name="id_kategori" class="w-full border rounded-lg p-2 text-sm">
                @foreach($kategoris as $kat)
                <option value="{{ $kat->id_kategori }}" {{ (isset($menu) && $menu->id_kategori == $kat->id_kategori) ? 'selected' : '' }}>{{ $kat->nama_kategori }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Nama Menu</label>
            <input type="text" name="nama_menu" value="{{ old('nama_menu', $menu->nama_menu ?? '') }}" required class="w-full border rounded-lg p-2 text-sm">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Harga (Rp)</label>
            <input type="number" name="harga" value="{{ old('harga', $menu->harga ?? '') }}" required class="w-full border rounded-lg p-2 text-sm">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
            <textarea name="deskripsi" rows="2" class="w-full border rounded-lg p-2 text-sm">{{ old('deskripsi', $menu->deskripsi ?? '') }}</textarea>
        </div>
        <div class="flex justify-end gap-2 pt-4">
            <a href="{{ route('admin.menu.index') }}" class="px-4 py-2 border rounded-lg text-sm">Batal</a>
            <button class="bg-indigo-600 text-white px-4 py-2 rounded-lg text-sm font-semibold">Simpan</button>
        </div>
    </form>
</div>
@endsection
