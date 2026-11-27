<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KategoriMenu;
use Illuminate\Http\Request;

class KategoriMenuController extends Controller
{
    public function index()
    {
        $kategoris = KategoriMenu::withCount('menu')->paginate(15);
        return view('admin.kategori.index', compact('kategoris'));
    }

    public function create()
    {
        return view('admin.kategori.form');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_kategori' => ['required', 'string', 'max:50', 'unique:kategori_menu,nama_kategori'],
        ]);

        KategoriMenu::create($validated);

        return redirect()->route('admin.kategori.index')
            ->with('success', 'Kategori menu berhasil ditambahkan.');
    }

    public function edit(KategoriMenu $kategori)
    {
        return view('admin.kategori.form', compact('kategori'));
    }

    public function update(Request $request, KategoriMenu $kategori)
    {
        $validated = $request->validate([
            'nama_kategori' => ['required', 'string', 'max:50',
                'unique:kategori_menu,nama_kategori,' . $kategori->id_kategori . ',id_kategori'],
        ]);

        $kategori->update($validated);

        return redirect()->route('admin.kategori.index')
            ->with('success', 'Kategori menu berhasil diperbarui.');
    }

    public function destroy(KategoriMenu $kategori)
    {
        if ($kategori->menu()->count() > 0) {
            return back()->with('error', 'Kategori tidak bisa dihapus karena masih memiliki menu.');
        }

        $kategori->delete();

        return redirect()->route('admin.kategori.index')
            ->with('success', 'Kategori menu berhasil dihapus.');
    }
}
