<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Meja;
use Illuminate\Http\Request;

class MejaController extends Controller
{
    public function index()
    {
        $mejaList = Meja::orderBy('area')->orderBy('nomor_meja')->paginate(15);
        return view('admin.meja.index', compact('mejaList'));
    }

    public function create()
    {
        return view('admin.meja.form');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nomor_meja'     => ['required', 'string', 'max:10', 'unique:meja,nomor_meja'],
            'kapasitas_max'  => ['required', 'integer', 'min:1', 'max:20'],
            'area'           => ['required', 'string', 'max:50'],
            'status_meja'    => ['required', 'in:tersedia,terisi,nonaktif'],
        ]);

        Meja::create($validated);

        return redirect()->route('admin.meja.index')
            ->with('success', 'Meja berhasil ditambahkan.');
    }

    public function edit(Meja $meja)
    {
        return view('admin.meja.form', compact('meja'));
    }

    public function update(Request $request, Meja $meja)
    {
        $validated = $request->validate([
            'nomor_meja'     => ['required', 'string', 'max:10', 'unique:meja,nomor_meja,' . $meja->id_meja . ',id_meja'],
            'kapasitas_max'  => ['required', 'integer', 'min:1', 'max:20'],
            'area'           => ['required', 'string', 'max:50'],
            'status_meja'    => ['required', 'in:tersedia,terisi,nonaktif'],
        ]);

        $meja->update($validated);

        return redirect()->route('admin.meja.index')
            ->with('success', 'Data meja berhasil diperbarui.');
    }

    public function destroy(Meja $meja)
    {
        $meja->delete();

        return redirect()->route('admin.meja.index')
            ->with('success', 'Meja berhasil dihapus.');
    }
}
