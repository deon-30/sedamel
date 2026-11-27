<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservasi', function (Blueprint $table) {
            $table->id('id_reservasi');
            $table->unsignedBigInteger('id_pelanggan');
            $table->unsignedBigInteger('id_meja');
            $table->unsignedBigInteger('id_sesi');
            $table->date('tgl_reservasi');
            $table->unsignedInteger('jumlah_tamu');
            $table->enum('status_reservasi', [
                'pending', 'confirmed', 'cancelled', 'completed'
            ])->default('pending');
            $table->string('kode_qr')->nullable()->unique();
            $table->text('catatan_khusus')->nullable();
            $table->timestamps();

            $table->foreign('id_pelanggan')
                  ->references('id_pelanggan')
                  ->on('pelanggan')
                  ->onDelete('cascade');

            $table->foreign('id_meja')
                  ->references('id_meja')
                  ->on('meja')
                  ->onDelete('cascade');

            $table->foreign('id_sesi')
                  ->references('id_sesi')
                  ->on('sesi_operasional')
                  ->onDelete('cascade');

            // Mencegah double-booking: satu meja hanya bisa di-reservasi
            // sekali per tanggal per sesi (kecuali yang sudah cancelled)
            $table->unique(['id_meja', 'tgl_reservasi', 'id_sesi'], 'unique_meja_tanggal_sesi');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservasi');
    }
};
