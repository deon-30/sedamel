<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KategoriMenu;
use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MenuController extends Controller
{
    public function index()
    {
        $menuList = Menu::with('kategori')
            ->orderBy('id_kategori')
            ->paginate(15);

        return view('admin.menu.index', compact('menuList'));
    }

    public function create()
    {
        $kategoris = KategoriMenu::all();
        return view('admin.menu.form', compact('kategoris'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_kategori' => ['required', 'exists:kategori_menu,id_kategori'],
            'nama_menu'   => ['required', 'string', 'max:100'],
            'harga'       => ['required', 'numeric', 'min:0'],
            'foto'        => ['nullable', 'image', 'max:2048'],
            'deskripsi'   => ['nullable', 'string', 'max:500'],
            'is_available' => ['boolean'],
        ]);

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('menu', 'public');
        }

        $validated['is_available'] = $request->boolean('is_available');

        Menu::create($validated);

        return redirect()->route('admin.menu.index')
            ->with('success', 'Menu berhasil ditambahkan.');
    }

    public function edit(Menu $menu)
    {
        $kategoris = KategoriMenu::all();
        return view('admin.menu.form', compact('menu', 'kategoris'));
    }

    public function update(Request $request, Menu $menu)
    {
        $validated = $request->validate([
            'id_kategori' => ['required', 'exists:kategori_menu,id_kategori'],
            'nama_menu'   => ['required', 'string', 'max:100'],
            'harga'       => ['required', 'numeric', 'min:0'],
            'foto'        => ['nullable', 'image', 'max:2048'],
            'deskripsi'   => ['nullable', 'string', 'max:500'],
            'is_available' => ['boolean'],
        ]);

        if ($request->hasFile('foto')) {
            // Hapus foto lama
            if ($menu->foto) {
                Storage::disk('public')->delete($menu->foto);
            }
            $validated['foto'] = $request->file('foto')->store('menu', 'public');
        }

        $validated['is_available'] = $request->boolean('is_available');

        $menu->update($validated);

        return redirect()->route('admin.menu.index')
            ->with('success', 'Menu berhasil diperbarui.');
    }

    public function destroy(Menu $menu)
    {
        if ($menu->foto) {
            Storage::disk('public')->delete($menu->foto);
        }

        $menu->delete();

        return redirect()->route('admin.menu.index')
            ->with('success', 'Menu berhasil dihapus.');
    }
}
