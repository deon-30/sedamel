<?php

namespace Database\Seeders;

use App\Models\KategoriMenu;
use App\Models\Meja;
use App\Models\Menu;
use App\Models\Pelanggan;
use App\Models\SesiOperasional;
use App\Models\Staf;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Users
        $admin = User::create([
            'username'     => 'admin',
            'email'        => 'admin@sedamel.com',
            'password'     => Hash::make('password'),
            'role'         => 'admin',
            'status_aktif' => true,
        ]);

        Staf::create([
            'id_user'   => $admin->id_user,
            'nip'       => 'NIP001',
            'nama_staf' => 'Admin SEDAMEL',
            'jabatan'   => 'Administrator',
            'no_hp'     => '081234567890',
        ]);

        $staf = User::create([
            'username'     => 'staf1',
            'email'        => 'staf@sedamel.com',
            'password'     => Hash::make('password'),
            'role'         => 'staf',
            'status_aktif' => true,
        ]);

        Staf::create([
            'id_user'   => $staf->id_user,
            'nip'       => 'NIP002',
            'nama_staf' => 'Budi Santoso',
            'jabatan'   => 'Kepala Dapur',
            'no_hp'     => '081234567891',
        ]);

        $pelangganUser = User::create([
            'username'     => 'pelanggan1',
            'email'        => 'pelanggan@sedamel.com',
            'password'     => Hash::make('password'),
            'role'         => 'pelanggan',
            'status_aktif' => true,
        ]);

        Pelanggan::create([
            'id_user'      => $pelangganUser->id_user,
            'nama_lengkap' => 'Ani Susanti',
            'no_hp'        => '081234567892',
            'alamat'       => 'Jl. Merdeka No. 10, Jakarta',
        ]);

        // 2. Sesi Operasional
        SesiOperasional::insert([
            ['nama_sesi' => 'Lunch', 'jam_mulai' => '11:00', 'jam_selesai' => '14:00', 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['nama_sesi' => 'Dinner', 'jam_mulai' => '17:00', 'jam_selesai' => '21:00', 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['nama_sesi' => 'Weekend Brunch', 'jam_mulai' => '09:00', 'jam_selesai' => '12:00', 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
        ]);

        // 3. Meja
        $areas = ['Indoor', 'Outdoor', 'VIP'];
        $mejaData = [];
        $counter = 1;

        foreach ($areas as $area) {
            $count = $area === 'VIP' ? 3 : 5;
            for ($i = 1; $i <= $count; $i++) {
                $mejaData[] = [
                    'nomor_meja'    => sprintf('%s-%02d', strtoupper(substr($area, 0, 1)), $counter),
                    'kapasitas_max' => $area === 'VIP' ? rand(6, 10) : rand(2, 6),
                    'area'          => $area,
                    'status_meja'   => 'tersedia',
                    'created_at'    => now(),
                    'updated_at'    => now(),
                ];
                $counter++;
            }
        }
        Meja::insert($mejaData);

        // 4. Kategori Menu
        $kategoris = ['Makanan Utama', 'Appetizer', 'Minuman', 'Dessert'];
        foreach ($kategoris as $k) {
            KategoriMenu::create(['nama_kategori' => $k]);
        }

        // 5. Menu dengan Foto HD
        $menuItems = [
            ['id_kategori' => 1, 'nama_menu' => 'Nasi Goreng Spesial', 'harga' => 45000, 'foto' => 'https://images.unsplash.com/photo-1603133872878-684f208fb84b?auto=format&fit=crop&w=800&q=80', 'deskripsi' => 'Nasi goreng harum rempah nusantara disajikan dengan telur mata sapi, suwiran ayam gurih, acar segar, dan kerupuk renyah.'],
            ['id_kategori' => 1, 'nama_menu' => 'Mie Goreng Seafood', 'harga' => 55000, 'foto' => 'https://images.unsplash.com/photo-1585032226651-759b368d7246?auto=format&fit=crop&w=800&q=80', 'deskripsi' => 'Mie kenyal ditumis dengan udang windu segar, cumi empuk, bakso ikan, dan sawi manis dengan aroma smokey wok hei.'],
            ['id_kategori' => 1, 'nama_menu' => 'Steak Daging Sapi Tenderloin', 'harga' => 125000, 'foto' => 'https://images.unsplash.com/photo-1544025162-d76694265947?auto=format&fit=crop&w=800&q=80', 'deskripsi' => 'Potongan daging sapi tenderloin impor yang dipanggang sempurna, disiram saus creamy mushroom dan mashed potato lembut.'],
            ['id_kategori' => 1, 'nama_menu' => 'Ayam Bakar Madu Spesial', 'harga' => 65000, 'foto' => 'https://images.unsplash.com/photo-1598515214211-89d3c73ae83b?auto=format&fit=crop&w=800&q=80', 'deskripsi' => 'Ayam pejantan utuh dimarinasi bumbu rempah kelapa dan glaze madu hutan murni, dibakar hingga karamelisasi sempurna.'],
            ['id_kategori' => 2, 'nama_menu' => 'Salad Caesar Klasik', 'harga' => 35000, 'foto' => 'https://images.unsplash.com/photo-1550304943-4f24f54ddde9?auto=format&fit=crop&w=800&q=80', 'deskripsi' => 'Selada romaine segar organik, potongan roti panggang garlic crouton, taburan keju parmesan, dan dressing caesar kaya rasa.'],
            ['id_kategori' => 2, 'nama_menu' => 'Crispy Spring Roll', 'harga' => 25000, 'foto' => 'https://images.unsplash.com/photo-1548946526-f69e2424cf45?auto=format&fit=crop&w=800&q=80', 'deskripsi' => 'Lumpia renyah keemasan dengan isian sayur bengkoang, wortel, dan daging ayam cincang, ditemani saus asam manis pedas.'],
            ['id_kategori' => 2, 'nama_menu' => 'Creamy Corn Soup', 'harga' => 20000, 'foto' => 'https://images.unsplash.com/photo-1547592166-23ac45744acd?auto=format&fit=crop&w=800&q=80', 'deskripsi' => 'Sup krim jagung manis lembut dengan serpihan daging kepiting dan parsley cincang yang disajikan hangat.'],
            ['id_kategori' => 3, 'nama_menu' => 'Es Teh Leci Segar', 'harga' => 18000, 'foto' => 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?auto=format&fit=crop&w=800&q=80', 'deskripsi' => 'Seduhan teh melati premium berpadu dengan sirup leci manis dan buah leci utuh yang sangat menyegarkan.'],
            ['id_kategori' => 3, 'nama_menu' => 'Jus Alpukat Kocok', 'harga' => 25000,     'foto'        => 'https://images.unsplash.com/photo-1540420773420-3366772f4999?auto=format&fit=crop&w=800&q=80', 'deskripsi' => 'Alpukat mentega pilihan bertekstur kental dengan lelehan sirup cokelat pekat dan susu kental manis.'],
            ['id_kategori' => 3, 'nama_menu' => 'Caffe Latte Art', 'harga' => 30000, 'foto' => 'https://images.unsplash.com/photo-1541167760496-1628856ab772?auto=format&fit=crop&w=800&q=80', 'deskripsi' => 'Single shot espresso dari biji kopi arabika nusantara dengan steamed milk lembut berbusa mikro yang seimbang.'],
            ['id_kategori' => 3, 'nama_menu' => 'Tropical Sunshine Mocktail', 'harga' => 35000, 'foto' => 'https://images.unsplash.com/photo-1513558161293-cdaf765ed2fd?auto=format&fit=crop&w=800&q=80', 'deskripsi' => 'Paduan sari buah markisa, jeruk sunkist, daun mint segar, dan soda yang menghadirkan sensasi kesegaran tropis.'],
            ['id_kategori' => 4, 'nama_menu' => 'Fudge Brownies Ice Cream', 'harga' => 30000, 'foto' => 'https://images.unsplash.com/photo-1606313564200-e75d5e30476c?auto=format&fit=crop&w=800&q=80', 'deskripsi' => 'Brownies cokelat panggang dengan tekstur fudgy lumer di tengah, disajikan hangat berdampingan dengan es krim vanilla premium.'],
            ['id_kategori' => 4, 'nama_menu' => 'Caramel Custard Pudding', 'harga' => 20000, 'foto' => 'https://images.unsplash.com/photo-1587314168485-3236d6710814?auto=format&fit=crop&w=800&q=80', 'deskripsi' => 'Puding susu sutra telur lembut bergoyang dengan saus karamel wangi sedikit pahit yang elegan.'],
        ];

        foreach ($menuItems as $item) {
            Menu::create(array_merge($item, ['is_available' => true]));
        }
    }
}