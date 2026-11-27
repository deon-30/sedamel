<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SesiOperasional;
use Illuminate\Http\Request;

class SesiOperasionalController extends Controller
{
    public function index()
    {
        $sesiList = SesiOperasional::orderBy('jam_mulai')->paginate(15);
        return view('admin.sesi.index', compact('sesiList'));
    }

    public function create()
    {
        return view('admin.sesi.form');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_sesi'    => ['required', 'string', 'max:50'],
            'jam_mulai'    => ['required', 'date_format:H:i'],
            'jam_selesai'  => ['required', 'date_format:H:i', 'after:jam_mulai'],
            'is_active'    => ['boolean'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        SesiOperasional::create($validated);

        return redirect()->route('admin.sesi.index')
            ->with('success', 'Sesi operasional berhasil ditambahkan.');
    }

    public function edit(SesiOperasional $sesi)
    {
        return view('admin.sesi.form', compact('sesi'));
    }

    public function update(Request $request, SesiOperasional $sesi)
    {
        $validated = $request->validate([
            'nama_sesi'    => ['required', 'string', 'max:50'],
            'jam_mulai'    => ['required', 'date_format:H:i'],
            'jam_selesai'  => ['required', 'date_format:H:i', 'after:jam_mulai'],
            'is_active'    => ['boolean'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        $sesi->update($validated);

        return redirect()->route('admin.sesi.index')
            ->with('success', 'Sesi operasional berhasil diperbarui.');
    }

    public function destroy(SesiOperasional $sesi)
    {
        if ($sesi->reservasi()->aktif()->count() > 0) {
            return back()->with('error', 'Sesi tidak dapat dihapus karena masih ada reservasi aktif.');
        }

        $sesi->delete();

        return redirect()->route('admin.sesi.index')
            ->with('success', 'Sesi operasional berhasil dihapus.');
    }
}
