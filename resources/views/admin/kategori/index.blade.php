@extends('layouts.admin')
@section('page-title', 'Kategori Menu')
@section('content')
<div class="max-w-2xl bg-white rounded-xl shadow-sm p-6">
    <div class="flex justify-between items-center mb-6">
        <h3 class="font-bold text-gray-800">Kategori Hidangan</h3>
        <a href="{{ route('admin.kategori.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded-lg text-sm font-semibold">+ Tambah Kategori</a>
    </div>
    <table class="w-full text-sm">
        <thead class="bg-gray-50 text-gray-600">
            <tr><th class="text-left px-4 py-2">Nama Kategori</th><th class="text-center px-4 py-2">Jumlah Menu</th><th class="text-right px-4 py-2">Aksi</th></tr>
        </thead>
        <tbody class="divide-y">
            @foreach($kategoris as $k)
            <tr>
                <td class="px-4 py-3 font-semibold">{{ $k->nama_kategori }}</td>
                <td class="px-4 py-3 text-center">{{ $k->menu_count }} menu</td>
                <td class="px-4 py-3 text-right">
                    <a href="{{ route('admin.kategori.edit', $k) }}" class="text-blue-600 text-xs font-semibold mr-2">Edit</a>
                    <form action="{{ route('admin.kategori.destroy', $k) }}" method="POST" class="inline" onsubmit="return confirm('Hapus kategori?')">
                        @csrf @method('DELETE')
                        <button class="text-red-600 text-xs font-semibold">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
