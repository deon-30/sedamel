@extends('layouts.admin')
@section('page-title', 'Kelola Meja')
@section('content')
<div class="bg-white rounded-xl shadow-sm p-6">
    <div class="flex justify-between items-center mb-6">
        <h3 class="font-bold text-gray-800">Daftar Meja Restoran</h3>
        <a href="{{ route('admin.meja.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-indigo-700">+ Tambah Meja</a>
    </div>
    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4">
        @foreach($mejaList as $m)
        <div class="border rounded-xl p-4 text-center hover:shadow-md transition">
            <span class="text-2xl font-bold text-gray-800 block">{{ $m->nomor_meja }}</span>
            <span class="text-xs bg-gray-100 text-gray-600 px-2 py-0.5 rounded my-1 inline-block">{{ $m->area }}</span>
            <p class="text-xs text-gray-500">Kapasitas: {{ $m->kapasitas_max }} Orang</p>
            <div class="mt-3 flex justify-center gap-2">
                <a href="{{ route('admin.meja.edit', $m) }}" class="text-blue-600 text-xs font-semibold hover:underline">Edit</a>
                <form action="{{ route('admin.meja.destroy', $m) }}" method="POST" onsubmit="return confirm('Hapus meja?')">
                    @csrf @method('DELETE')
                    <button class="text-red-600 text-xs font-semibold hover:underline">Hapus</button>
                </form>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection
