<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreReservasiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null && $this->user()->isPelanggan();
    }

        public function rules(): array
    {
        return [
            // Catatan & Metode Bayar dari form Step 4
            'catatan_khusus' => ['nullable', 'string', 'max:500'],
            'metode_bayar'   => ['required', 'in:transfer_bank,e_wallet,tunai'],
        ];
    }

    public function messages(): array
    {
        return [
            'tgl_reservasi.required'       => 'Tanggal reservasi wajib diisi.',
            'tgl_reservasi.after_or_equal'  => 'Tanggal reservasi tidak boleh di masa lalu.',
            'id_sesi.required'             => 'Silakan pilih sesi operasional.',
            'id_sesi.exists'               => 'Sesi yang dipilih tidak valid.',
            'jumlah_tamu.required'         => 'Jumlah tamu wajib diisi.',
            'jumlah_tamu.min'              => 'Minimal 1 tamu.',
            'id_meja.required'             => 'Silakan pilih meja.',
            'id_meja.exists'              => 'Meja yang dipilih tidak valid.',
            'preorder.*.id_menu.exists'    => 'Menu yang dipilih tidak tersedia.',
            'preorder.*.jumlah.min'        => 'Jumlah minimal 1 per item.',
            'metode_bayar.required'        => 'Metode pembayaran wajib dipilih.',
            'metode_bayar.in'             => 'Metode pembayaran tidak valid.',
        ];
    }
}
