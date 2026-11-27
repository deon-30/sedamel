@extends('layouts.app')

@section('title', 'Reservasi - Pre-order Menu')

@section('content')
<div class="max-w-5xl mx-auto px-4 py-8">
    <h1 class="text-2xl font-bold text-gray-800 text-center mb-2">Buat Reservasi Baru</h1>

    <x-wizard-progress :currentStep="3" />

    <div class="bg-white rounded-xl shadow-md p-8"
         x-data="{
            items: [],
            addItem(id, nama, harga) {
                const existing = this.items.find(i => i.id_menu == id);
                if (existing) {
                    existing.jumlah++;
                } else {
                    this.items.push({ id_menu: id, nama: nama, harga: parseFloat(harga), jumlah: 1, catatan_item: '' });
                }
            },
            removeItem(index) { this.items.splice(index, 1); },
            get total() {
                return this.items.reduce((sum, i) => sum + (i.harga * i.jumlah), 0);
            },
            formatRp(val) {
                return 'Rp ' + new Intl.NumberFormat('id-ID').format(val);
            }
         }">

        <h2 class="text-lg font-semibold text-gray-700 mb-2">🍕 Pre-order Menu <span class="text-sm font-normal text-gray-400">(Opsional)</span></h2>
        <p class="text-sm text-gray-500 mb-6">Pesan makanan terlebih dahulu agar siap saat Anda datang. Anda bisa melewati langkah ini.</p>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            {{-- Menu List --}}
            <div class="lg:col-span-2 space-y-6 max-h-[60vh] overflow-y-auto pr-2">
                @foreach ($menuList as $kategori => $menus)
                <div>
                    <h3 class="font-semibold text-orange-600 mb-3 sticky top-0 bg-white py-1">{{ $kategori }}</h3>
                    <div class="space-y-2">
                        @foreach ($menus as $menu)
                        <div class="flex items-center justify-between border rounded-lg p-3 hover:bg-orange-50 transition">
                            <div class="flex-1">
                                <p class="font-medium text-gray-800">{{ $menu->nama_menu }}</p>
                                <p class="text-sm text-gray-500">{{ $menu->harga_formatted }}</p>
                            </div>
                            <button type="button"
                                    @click="addItem({{ $menu->id_menu }}, '{{ $menu->nama_menu }}', '{{ $menu->harga }}')"
                                    class="bg-orange-100 text-orange-600 px-3 py-1.5 rounded-lg hover:bg-orange-200 transition text-sm font-medium">
                                + Tambah
                            </button>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endforeach
            </div>

            {{-- Cart / Keranjang --}}
            <div class="bg-gray-50 rounded-xl p-5 h-fit sticky top-4">
                <h3 class="font-semibold text-gray-700 mb-4">🛒 Keranjang Pre-order</h3>

                <template x-if="items.length === 0">
                    <p class="text-sm text-gray-400 text-center py-4">Belum ada item dipilih</p>
                </template>

                <div class="space-y-3 max-h-[40vh] overflow-y-auto">
                    <template x-for="(item, index) in items" :key="index">
                        <div class="bg-white rounded-lg p-3 shadow-sm">
                            <div class="flex justify-between items-start">
                                <div class="flex-1">
                                    <p class="font-medium text-sm text-gray-800" x-text="item.nama"></p>
                                    <p class="text-xs text-gray-500" x-text="formatRp(item.harga) + ' × ' + item.jumlah"></p>
                                </div>
                                <button @click="removeItem(index)" class="text-red-400 hover:text-red-600 text-sm">✕</button>
                            </div>
                            <div class="flex items-center mt-2 space-x-2">
                                <button type="button" @click="item.jumlah = Math.max(1, item.jumlah - 1)"
                                        class="w-7 h-7 bg-gray-200 rounded text-sm">-</button>
                                <span class="text-sm font-medium w-8 text-center" x-text="item.jumlah"></span>
                                <button type="button" @click="item.jumlah++"
                                        class="w-7 h-7 bg-gray-200 rounded text-sm">+</button>
                            </div>
                            <input type="text" x-model="item.catatan_item"
                                   placeholder="Catatan (opsional)"
                                   class="mt-2 w-full text-xs px-2 py-1.5 border rounded focus:ring-1 focus:ring-orange-500">
                        </div>
                    </template>
                </div>

                <template x-if="items.length > 0">
                    <div class="border-t mt-4 pt-4">
                        <div class="flex justify-between font-semibold text-gray-800">
                            <span>Total</span>
                            <span x-text="formatRp(total)" class="text-orange-600"></span>
                        </div>
                    </div>
                </template>
            </div>
        </div>

        {{-- Form Submit (hidden inputs populated by Alpine) --}}
        <form method="POST" action="{{ route('customer.reservasi.step3.post') }}" class="mt-8">
            @csrf
            <template x-for="(item, index) in items" :key="'form-'+index">
                <div>
                    <input type="hidden" :name="'preorder['+index+'][id_menu]'" :value="item.id_menu">
                    <input type="hidden" :name="'preorder['+index+'][jumlah]'" :value="item.jumlah">
                    <input type="hidden" :name="'preorder['+index+'][catatan_item]'" :value="item.catatan_item">
                </div>
            </template>

            <div class="flex justify-between">
                <a href="{{ route('customer.reservasi.step2') }}"
                   class="text-gray-600 hover:text-gray-800 py-2.5">← Kembali</a>
                <button type="submit"
                        class="bg-orange-600 text-white px-8 py-2.5 rounded-lg hover:bg-orange-700 transition font-semibold">
                    Lanjut: Review →
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
