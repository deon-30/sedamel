@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
<div x-data="{
    menuModal: false,
    selectedMenu: null,
    areaModal: false,
    selectedArea: null,
    areaData: {
        'Indoor': {
            title: 'Area Indoor (Dining Hall)',
            badge: 'Bebas Asap Rokok • Full AC',
            desc: 'Suasana santap ber-AC yang nyaman dengan pencahayaan hangat, sofa empuk, dan alunan musik santai. Cocok untuk makan siang bisnis maupun makan malam keluarga.',
            img: 'https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&w=1000&q=80',
            facilities: ['Pendingin Ruangan (Full AC)', 'Sofa & Kursi Ergonomis', 'Stopkontak di Setiap Meja', 'Wi-Fi Cepat']
        },
        'Outdoor': {
            title: 'Area Outdoor (Garden Terrace)',
            badge: 'Area Terbuka • Smoking Friendly',
            desc: 'Nuansa taman terbuka berangin sejuk dengan pemandangan tanaman hijau asri dan lampu gantung estetik di malam hari. Tempat favorit untuk nongkrong dan bersantai.',
            img: 'https://images.unsplash.com/photo-1543007630-9710e4a00a20?auto=format&fit=crop&w=1000&q=80',
            facilities: ['Udara Segar Terbuka', 'Diperbolehkan Merokok (Smoking Area)', 'Suasana Romantis Malam Hari', 'Ramah Hewan Peliharaan']
        },
        'VIP': {
            title: 'Area VIP (Private Dining Room)',
            badge: 'Eksklusif & Private',
            desc: 'Ruang makan privat yang tenang dan mewah dengan layanan pelayan khusus. Sangat ideal untuk perayaan ulang tahun, arisan, pertemuan keluarga besar, atau rapat privat.',
            img: 'https://images.unsplash.com/photo-1550966871-3ed3cdb5ed0c?auto=format&fit=crop&w=1000&q=80',
            facilities: ['Pintu Privat Terpisah', 'Dedicated Butler / Pelayan Khusus', 'Fasilitas Layar & Smart TV', 'Kapasitas Meja Besar (Hingga 10 Orang)']
        }
    },
    openArea(name) {
        this.selectedArea = this.areaData[name] || {
            title: name + ' Area',
            badge: 'Area Restoran',
            desc: 'Area makan restoran dengan kenyamanan maksimal untuk santap kuliner Anda.',
            img: 'https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&w=1000&q=80',
            facilities: ['Meja Nyaman', 'Pelayanan Ramah']
        };
        this.areaModal = true;
    },
    openMenu(menu) {
        this.selectedMenu = menu;
        this.menuModal = true;
    }
}">

    {{-- Hero Banner --}}
    <section class="relative bg-gradient-to-r from-orange-600 to-amber-700 text-white py-24 px-4 overflow-hidden">
        <div class="absolute inset-0 opacity-20 bg-[radial-gradient(#fff_1px,transparent_1px)] [background-size:16px_16px]"></div>
        <div class="relative max-w-5xl mx-auto text-center">
            <span class="inline-block px-4 py-1.5 rounded-full bg-white/20 backdrop-blur-md text-orange-100 text-sm font-semibold mb-4">
                ✨ Pengalaman Kuliner Berkelas & Praktis
            </span>
            <h1 class="text-4xl md:text-6xl font-extrabold tracking-tight mb-6">
                Santap Hidangan Favorit Tanpa Antre di <span class="text-amber-200">SEDAMEL</span>
            </h1>
            <p class="text-lg md:text-xl text-orange-100 max-w-2xl mx-auto mb-8 font-light">
                Pilih meja terbaik pilihan Anda, pesan hidangan lezat lebih awal, dan langsung nikmati saat Anda tiba di restoran.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
                <a href="{{ route('customer.reservasi.step1') }}"
                   class="bg-white text-orange-600 px-8 py-3.5 rounded-xl font-bold shadow-lg hover:bg-orange-50 hover:scale-105 transition duration-200 text-lg flex items-center gap-2">
                    <span>📅</span> Reservasi Meja Sekarang
                </a>
                <a href="#menu"
                   class="border-2 border-white/80 text-white px-8 py-3.5 rounded-xl font-semibold hover:bg-white/10 transition duration-200 text-lg">
                    Lihat Daftar Menu
                </a>
            </div>
        </div>
    </section>

    {{-- Area Restoran (Interaktif & Bisa Diklik) --}}
    <section class="max-w-7xl mx-auto px-4 py-16">
        <div class="text-center max-w-2xl mx-auto mb-12">
            <h2 class="text-3xl font-extrabold text-gray-800">🪑 Pilihan Area Restoran</h2>
            <p class="text-gray-500 mt-2">Klik salah satu area di bawah untuk melihat foto suasana dan fasilitas yang tersedia!</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            {{-- Card Indoor --}}
            <div @click="openArea('Indoor')"
                 class="group relative bg-white rounded-2xl shadow-md overflow-hidden cursor-pointer hover:shadow-2xl hover:-translate-y-2 transition-all duration-300 border border-gray-100">
                <div class="h-56 overflow-hidden relative">
                    <img src="https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&w=600&q=80"
                         alt="Indoor" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/20 to-transparent"></div>
                    <span class="absolute bottom-4 left-4 text-white text-2xl font-bold flex items-center gap-2">
                        <span>🏢</span> Area Indoor
                    </span>
                </div>
                <div class="p-5">
                    <span class="px-2.5 py-1 bg-blue-100 text-blue-700 rounded-full text-xs font-semibold">Full AC • Non-Smoking</span>
                    <p class="text-sm text-gray-600 mt-3 line-clamp-2">Ruangan ber-AC yang dingin dengan sofa empuk, sangat tenang dan nyaman.</p>
                    <span class="mt-4 text-orange-600 text-sm font-bold flex items-center gap-1 group-hover:translate-x-1 transition">
                        Lihat Foto & Detail Area →
                    </span>
                </div>
            </div>

            {{-- Card Outdoor --}}
            <div @click="openArea('Outdoor')"
                 class="group relative bg-white rounded-2xl shadow-md overflow-hidden cursor-pointer hover:shadow-2xl hover:-translate-y-2 transition-all duration-300 border border-gray-100">
                <div class="h-56 overflow-hidden relative">
                    <img src="https://images.unsplash.com/photo-1543007630-9710e4a00a20?auto=format&fit=crop&w=600&q=80"
                         alt="Outdoor" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/20 to-transparent"></div>
                    <span class="absolute bottom-4 left-4 text-white text-2xl font-bold flex items-center gap-2">
                        <span>🌿</span> Area Outdoor
                    </span>
                </div>
                <div class="p-5">
                    <span class="px-2.5 py-1 bg-green-100 text-green-700 rounded-full text-xs font-semibold">Garden • Smoking Area</span>
                    <p class="text-sm text-gray-600 mt-3 line-clamp-2">Balkon taman terbuka yang asri dengan angin segar dan gemerlap lampu malam.</p>
                    <span class="mt-4 text-orange-600 text-sm font-bold flex items-center gap-1 group-hover:translate-x-1 transition">
                        Lihat Foto & Detail Area →
                    </span>
                </div>
            </div>

            {{-- Card VIP --}}
            <div @click="openArea('VIP')"
                 class="group relative bg-white rounded-2xl shadow-md overflow-hidden cursor-pointer hover:shadow-2xl hover:-translate-y-2 transition-all duration-300 border border-gray-100">
                <div class="h-56 overflow-hidden relative">
                    <img src="https://images.unsplash.com/photo-1550966871-3ed3cdb5ed0c?auto=format&fit=crop&w=600&q=80"
                         alt="VIP" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/20 to-transparent"></div>
                    <span class="absolute bottom-4 left-4 text-white text-2xl font-bold flex items-center gap-2">
                        <span>👑</span> Area VIP Room
                    </span>
                </div>
                <div class="p-5">
                    <span class="px-2.5 py-1 bg-amber-100 text-amber-800 rounded-full text-xs font-semibold">Private • Dedicated Butler</span>
                    <p class="text-sm text-gray-600 mt-3 line-clamp-2">Ruang khusus eksklusif untuk acara keluarga, arisan, maupun meeting bisnis.</p>
                    <span class="mt-4 text-orange-600 text-sm font-bold flex items-center gap-1 group-hover:translate-x-1 transition">
                        Lihat Foto & Detail Area →
                    </span>
                </div>
            </div>
        </div>
    </section>

    {{-- Menu Restoran (Bisa Diklik & Muncul Popup) --}}
    <section id="menu" class="bg-gray-100/70 py-16">
        <div class="max-w-7xl mx-auto px-4">
            <div class="text-center max-w-2xl mx-auto mb-12">
                <span class="text-orange-600 font-bold text-sm tracking-wider uppercase">Menu Andalan Kami</span>
                <h2 class="text-3xl font-extrabold text-gray-800 mt-1">🍽️ Sajian Kuliner Istimewa</h2>
                <p class="text-gray-500 mt-2">Sentuh atau klik menu mana saja untuk melihat foto besar & detail sajian!</p>
            </div>

            @foreach ($kategoris as $kategori)
                @if($kategori->menu->count() > 0)
                <div class="mb-14">
                    <div class="flex items-center gap-3 mb-6 border-b pb-3 border-orange-200">
                        <span class="text-2xl">✨</span>
                        <h3 class="text-2xl font-bold text-gray-800">{{ $kategori->nama_kategori }}</h3>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                        @foreach ($kategori->menu as $menu)
                        <div @click="openMenu({
                                name: '{{ addslashes($menu->nama_menu) }}',
                                category: '{{ addslashes($kategori->nama_kategori) }}',
                                price: '{{ $menu->harga_formatted }}',
                                desc: '{{ addslashes($menu->deskripsi ?? 'Hidangan lezat racikan koki terbaik SEDAMEL.') }}',
                                img: '{{ $menu->foto ? (str_starts_with($menu->foto, 'http') ? $menu->foto : asset('storage/' . $menu->foto)) : 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?auto=format&fit=crop&w=600&q=80' }}'
                             })"
                             class="bg-white rounded-2xl shadow-sm hover:shadow-xl transition-all duration-300 overflow-hidden cursor-pointer group border border-gray-100 flex flex-col justify-between">
                            <div>
                                <div class="h-44 overflow-hidden relative">
                                    <img src="{{ $menu->foto ? (str_starts_with($menu->foto, 'http') ? $menu->foto : asset('storage/' . $menu->foto)) : 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?auto=format&fit=crop&w=600&q=80' }}"
                                         alt="{{ $menu->nama_menu }}"
                                         class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                                    <div class="absolute inset-0 bg-black/10 group-hover:bg-transparent transition"></div>
                                </div>
                                <div class="p-4">
                                    <h4 class="font-bold text-gray-800 text-base group-hover:text-orange-600 transition">{{ $menu->nama_menu }}</h4>
                                    <p class="text-gray-500 text-xs mt-1 line-clamp-2">{{ $menu->deskripsi ?? 'Hidangan lezat racikan koki terbaik SEDAMEL.' }}</p>
                                </div>
                            </div>
                            <div class="p-4 pt-0 flex justify-between items-center mt-2 border-t pt-3">
                                <span class="font-bold text-orange-600 text-base">{{ $menu->harga_formatted }}</span>
                                <span class="text-xs bg-orange-50 text-orange-600 px-2.5 py-1 rounded-full font-semibold group-hover:bg-orange-600 group-hover:text-white transition">
                                    Detail Menu →
                                </span>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif
            @endforeach
        </div>
    </section>

    {{-- MODAL POPUP DETAIL AREA --}}
    <div x-show="areaModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto" style="display: none;">
        <div class="fixed inset-0 bg-black/60 backdrop-blur-sm transition-opacity" @click="areaModal = false"></div>
        <div class="flex min-h-full items-center justify-center p-4">
            <div class="relative w-full max-w-2xl bg-white rounded-3xl shadow-2xl overflow-hidden transform transition-all"
                 @click.away="areaModal = false">
                <template x-if="selectedArea">
                    <div>
                        <div class="relative h-64 sm:h-72">
                            <img :src="selectedArea.img" :alt="selectedArea.title" class="w-full h-full object-cover">
                            <button @click="areaModal = false"
                                    class="absolute top-4 right-4 bg-black/50 hover:bg-black/80 text-white rounded-full p-2 transition">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                            <span class="absolute bottom-4 left-4 bg-orange-600 text-white px-3 py-1 rounded-full text-xs font-bold" x-text="selectedArea.badge"></span>
                        </div>
                        <div class="p-6">
                            <h3 class="text-2xl font-bold text-gray-800" x-text="selectedArea.title"></h3>
                            <p class="text-gray-600 mt-2 leading-relaxed text-sm" x-text="selectedArea.desc"></p>
                            
                            <h4 class="font-bold text-gray-800 mt-5 text-sm uppercase tracking-wider">Fasilitas Area Ini:</h4>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 mt-3">
                                <template x-for="f in selectedArea.facilities" :key="f">
                                    <div class="flex items-center gap-2 text-sm text-gray-700 bg-gray-50 p-2.5 rounded-xl border border-gray-100">
                                        <span class="text-green-500 font-bold">✓</span>
                                        <span x-text="f"></span>
                                    </div>
                                </template>
                            </div>

                            <div class="mt-6 flex justify-end gap-3 pt-4 border-t">
                                <button @click="areaModal = false" class="px-5 py-2.5 text-sm font-semibold text-gray-600 hover:text-gray-800">
                                    Tutup
                                </button>
                                <a href="{{ route('customer.reservasi.step1') }}" class="bg-orange-600 hover:bg-orange-700 text-white px-6 py-2.5 rounded-xl text-sm font-bold shadow-md transition">
                                    Pilih Area Ini & Reservasi
                                </a>
                            </div>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </div>

    {{-- MODAL POPUP DETAIL MENU --}}
    <div x-show="menuModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto" style="display: none;">
        <div class="fixed inset-0 bg-black/60 backdrop-blur-sm transition-opacity" @click="menuModal = false"></div>
        <div class="flex min-h-full items-center justify-center p-4">
            <div class="relative w-full max-w-lg bg-white rounded-3xl shadow-2xl overflow-hidden transform transition-all"
                 @click.away="menuModal = false">
                <template x-if="selectedMenu">
                    <div>
                        <div class="relative h-64">
                            <img :src="selectedMenu.img" :alt="selectedMenu.name" class="w-full h-full object-cover">
                            <button @click="menuModal = false"
                                    class="absolute top-4 right-4 bg-black/50 hover:bg-black/80 text-white rounded-full p-2 transition">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                            <span class="absolute bottom-4 left-4 bg-black/70 backdrop-blur-md text-white px-3 py-1 rounded-full text-xs font-semibold" x-text="selectedMenu.category"></span>
                        </div>
                        <div class="p-6">
                            <div class="flex justify-between items-baseline mb-2">
                                <h3 class="text-2xl font-bold text-gray-800" x-text="selectedMenu.name"></h3>
                                <span class="text-2xl font-extrabold text-orange-600" x-text="selectedMenu.price"></span>
                            </div>
                            <p class="text-gray-600 text-sm leading-relaxed mt-3" x-text="selectedMenu.desc"></p>
                            
                            <div class="bg-orange-50 border border-orange-100 rounded-2xl p-3.5 mt-5 flex items-center gap-3">
                                <span class="text-2xl">💡</span>
                                <p class="text-xs text-orange-800">
                                    Menu ini bisa langsung Anda masukkan ke keranjang <strong>Pre-Order</strong> saat melakukan reservasi meja.
                                </p>
                            </div>

                            <div class="mt-6 flex justify-end gap-3 pt-4 border-t">
                                <button @click="menuModal = false" class="px-5 py-2.5 text-sm font-semibold text-gray-600 hover:text-gray-800">
                                    Tutup
                                </button>
                                <a href="{{ route('customer.reservasi.step1') }}" class="bg-orange-600 hover:bg-orange-700 text-white px-6 py-2.5 rounded-xl text-sm font-bold shadow-md transition flex items-center gap-2">
                                    <span>🛒</span> Pesan Sekarang (Reservasi)
                                </a>
                            </div>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </div>

</div>
@endsection
