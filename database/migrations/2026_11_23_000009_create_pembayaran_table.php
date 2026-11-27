<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pembayaran', function (Blueprint $table) {
            $table->id('id_pembayaran');
            $table->unsignedBigInteger('id_reservasi');
            $table->dateTime('tgl_bayar')->nullable();
            $table->decimal('jumlah_deposit', 12, 2);
            $table->enum('metode_bayar', ['transfer_bank', 'e_wallet', 'tunai'])->default('transfer_bank');
            $table->enum('status_bayar', ['pending', 'verified', 'rejected', 'refunded'])->default('pending');
            $table->string('bukti_bayar')->nullable();  // path ke file bukti pembayaran
            $table->timestamps();

            $table->foreign('id_reservasi')
                  ->references('id_reservasi')
                  ->on('reservasi')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayaran');
    }
};
