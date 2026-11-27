@extends('layouts.admin')
@section('page-title', 'Sesi Operasional')
@section('content')
<div class="max-w-2xl bg-white rounded-xl shadow-sm p-6">
    <div class="flex justify-between items-center mb-6">
        <h3 class="font-bold text-gray-800">Jadwal Sesi Makan</h3>
        <a href="{{ route('admin.sesi.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded-lg text-sm font-semibold">+ Tambah Sesi</a>
    </div>
    <div class="space-y-3">
        @foreach($sesiList as $s)
        <div class="border rounded-xl p-4 flex justify-between items-center">
            <div>
                <h4 class="font-bold text-gray-800">{{ $s->nama_sesi }}</h4>
                <p class="text-xs text-gray-500">🕐 Jam: {{ \Carbon\Carbon::parse($s->jam_mulai)->format('H:i') }} - {{ \Carbon\Carbon::parse($s->jam_selesai)->format('H:i') }}</p>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('admin.sesi.edit', $s) }}" class="text-blue-600 text-xs font-semibold mr-2">Edit</a>
                <form action="{{ route('admin.sesi.destroy', $s) }}" method="POST" onsubmit="return confirm('Hapus sesi?')">
                    @csrf @method('DELETE')
                    <button class="text-red-600 text-xs font-semibold">Hapus</button>
                </form>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection
