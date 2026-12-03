<?php

namespace Database\Seeders;

use App\Models\KategoriMenu;
use App\Models\Menu;
use Illuminate\Database\Seeder;

/**
 * Idempotent: adds only the categories and menu items that are missing
 * (matched by name). Never updates or deletes existing rows.
 */
class MenuSeeder extends Seeder
{
    public function run(): void
    {
        $kategoris = ['Makanan Utama', 'Appetizer', 'Minuman', 'Dessert'];
        $ids = [];
        foreach ($kategoris as $nama) {
            $ids[$nama] = KategoriMenu::firstOrCreate(['nama_kategori' => $nama])->id_kategori;
        }

        $menuItems = [
            ['kategori' => $kategoris[0], 'nama_menu' => 'Nasi Goreng Spesial', 'harga' => 45000, 'foto' => 'https://images.unsplash.com/photo-1603133872878-684f208fb84b?auto=format&fit=crop&w=800&q=80', 'deskripsi' => 'Nasi goreng harum rempah nusantara disajikan dengan telur mata sapi, suwiran ayam gurih, acar segar, dan kerupuk renyah.'],
            ['kategori' => $kategoris[0], 'nama_menu' => 'Mie Goreng Seafood', 'harga' => 55000, 'foto' => 'https://images.unsplash.com/photo-1585032226651-759b368d7246?auto=format&fit=crop&w=800&q=80', 'deskripsi' => 'Mie kenyal ditumis dengan udang windu segar, cumi empuk, bakso ikan, dan sawi manis dengan aroma smokey wok hei.'],
            ['kategori' => $kategoris[0], 'nama_menu' => 'Steak Daging Sapi Tenderloin', 'harga' => 125000, 'foto' => 'https://images.unsplash.com/photo-1544025162-d76694265947?auto=format&fit=crop&w=800&q=80', 'deskripsi' => 'Potongan daging sapi tenderloin impor yang dipanggang sempurna, disiram saus creamy mushroom dan mashed potato lembut.'],
            ['kategori' => $kategoris[0], 'nama_menu' => 'Ayam Bakar Madu Spesial', 'harga' => 65000, 'foto' => 'https://images.unsplash.com/photo-1598515214211-89d3c73ae83b?auto=format&fit=crop&w=800&q=80', 'deskripsi' => 'Ayam pejantan utuh dimarinasi bumbu rempah kelapa dan glaze madu hutan murni, dibakar hingga karamelisasi sempurna.'],
            ['kategori' => $kategoris[1], 'nama_menu' => 'Salad Caesar Klasik', 'harga' => 35000, 'foto' => 'https://images.unsplash.com/photo-1550304943-4f24f54ddde9?auto=format&fit=crop&w=800&q=80', 'deskripsi' => 'Selada romaine segar organik, potongan roti panggang garlic crouton, taburan keju parmesan, dan dressing caesar kaya rasa.'],
            ['kategori' => $kategoris[1], 'nama_menu' => 'Crispy Spring Roll', 'harga' => 25000, 'foto' => 'https://images.unsplash.com/photo-1548946526-f69e2424cf45?auto=format&fit=crop&w=800&q=80', 'deskripsi' => 'Lumpia renyah keemasan dengan isian sayur bengkoang, wortel, dan daging ayam cincang, ditemani saus asam manis pedas.'],
            ['kategori' => $kategoris[1], 'nama_menu' => 'Creamy Corn Soup', 'harga' => 20000, 'foto' => 'https://images.unsplash.com/photo-1547592166-23ac45744acd?auto=format&fit=crop&w=800&q=80', 'deskripsi' => 'Sup krim jagung manis lembut dengan serpihan daging kepiting dan parsley cincang yang disajikan hangat.'],
            ['kategori' => $kategoris[2], 'nama_menu' => 'Es Teh Leci Segar', 'harga' => 18000, 'foto' => 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?auto=format&fit=crop&w=800&q=80', 'deskripsi' => 'Seduhan teh melati premium berpadu dengan sirup leci manis dan buah leci utuh yang sangat menyegarkan.'],
            ['kategori' => $kategoris[2], 'nama_menu' => 'Jus Alpukat Kocok', 'harga' => 25000,     'foto'        => 'https://images.unsplash.com/photo-1540420773420-3366772f4999?auto=format&fit=crop&w=800&q=80', 'deskripsi' => 'Alpukat mentega pilihan bertekstur kental dengan lelehan sirup cokelat pekat dan susu kental manis.'],
            ['kategori' => $kategoris[2], 'nama_menu' => 'Caffe Latte Art', 'harga' => 30000, 'foto' => 'https://images.unsplash.com/photo-1541167760496-1628856ab772?auto=format&fit=crop&w=800&q=80', 'deskripsi' => 'Single shot espresso dari biji kopi arabika nusantara dengan steamed milk lembut berbusa mikro yang seimbang.'],
            ['kategori' => $kategoris[2], 'nama_menu' => 'Tropical Sunshine Mocktail', 'harga' => 35000, 'foto' => 'https://images.unsplash.com/photo-1513558161293-cdaf765ed2fd?auto=format&fit=crop&w=800&q=80', 'deskripsi' => 'Paduan sari buah markisa, jeruk sunkist, daun mint segar, dan soda yang menghadirkan sensasi kesegaran tropis.'],
            ['kategori' => $kategoris[3], 'nama_menu' => 'Fudge Brownies Ice Cream', 'harga' => 30000, 'foto' => 'https://images.unsplash.com/photo-1606313564200-e75d5e30476c?auto=format&fit=crop&w=800&q=80', 'deskripsi' => 'Brownies cokelat panggang dengan tekstur fudgy lumer di tengah, disajikan hangat berdampingan dengan es krim vanilla premium.'],
            ['kategori' => $kategoris[3], 'nama_menu' => 'Caramel Custard Pudding', 'harga' => 20000, 'foto' => 'https://images.unsplash.com/photo-1587314168485-3236d6710814?auto=format&fit=crop&w=800&q=80', 'deskripsi' => 'Puding susu sutra telur lembut bergoyang dengan saus karamel wangi sedikit pahit yang elegan.'],
        ];

        foreach ($menuItems as $item) {
            $kategori = $item['kategori'];
            unset($item['kategori']);
            Menu::firstOrCreate(
                ['nama_menu' => $item['nama_menu']],
                $item + ['id_kategori' => $ids[$kategori], 'is_available' => true]
            );
        }
    }
}
