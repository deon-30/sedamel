@extends('layouts.admin')
@section('page-title', 'Kelola Menu')
@section('content')
<div class="bg-white rounded-xl shadow-sm p-6">
    <div class="flex justify-between items-center mb-6">
        <h3 class="font-bold text-gray-800">Daftar Menu Hidangan</h3>
        <a href="{{ route('admin.menu.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded-lg text-sm font-semibold">+ Tambah Menu</a>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        @foreach($menuList as $m)
        <div class="border rounded-xl p-4 flex gap-4 items-center">
            <div class="w-16 h-16 bg-orange-100 rounded-lg flex items-center justify-center text-2xl font-bold text-orange-600">🍽️</div>
            <div class="flex-1">
                <span class="text-xs text-indigo-600 font-bold block">{{ $m->kategori->nama_kategori }}</span>
                <h4 class="font-bold text-gray-800">{{ $m->nama_menu }}</h4>
                <p class="text-sm font-bold text-orange-600">{{ $m->harga_formatted }}</p>
            </div>
            <div class="text-right">
                <a href="{{ route('admin.menu.edit', $m) }}" class="text-blue-600 text-xs block font-semibold mb-1">Edit</a>
                <form action="{{ route('admin.menu.destroy', $m) }}" method="POST" onsubmit="return confirm('Hapus menu?')">
                    @csrf @method('DELETE')
                    <button class="text-red-600 text-xs font-semibold">Hapus</button>
                </form>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection
