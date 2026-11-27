@extends('layouts.admin')
@section('page-title', isset($kategori) ? 'Edit Kategori' : 'Tambah Kategori')
@section('content')
<div class="max-w-md bg-white rounded-xl shadow-sm p-6">
    <form action="{{ isset($kategori) ? route('admin.kategori.update', $kategori) : route('admin.kategori.store') }}" method="POST" class="space-y-4">
        @csrf @if(isset($kategori)) @method('PUT') @endif
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Nama Kategori</label>
            <input type="text" name="nama_kategori" value="{{ old('nama_kategori', $kategori->nama_kategori ?? '') }}" required class="w-full border rounded-lg p-2 text-sm">
        </div>
        <div class="flex justify-end gap-2 pt-4">
            <a href="{{ route('admin.kategori.index') }}" class="px-4 py-2 border rounded-lg text-sm">Batal</a>
            <button class="bg-indigo-600 text-white px-4 py-2 rounded-lg text-sm font-semibold">Simpan</button>
        </div>
    </form>
</div>
@endsection
