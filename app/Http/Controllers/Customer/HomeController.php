<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\KategoriMenu;
use App\Models\Meja;
use App\Models\Menu;
use App\Models\SesiOperasional;

class HomeController extends Controller
{
    /**
     * Landing Page publik.
     */
    public function index()
    {
        $kategoris = KategoriMenu::with(['menu' => function ($q) {
            $q->where('is_available', true);
        }])->get();

        $areas = Meja::tersedia()
            ->select('area')
            ->distinct()
            ->pluck('area');

        $sesiList = SesiOperasional::active()->get();

        return view('customer.home', compact('kategoris', 'areas', 'sesiList'));
    }
}
