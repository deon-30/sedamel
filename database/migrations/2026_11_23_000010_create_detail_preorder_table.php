<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detail_preorder', function (Blueprint $table) {
            $table->id('id_detail');
            $table->unsignedBigInteger('id_reservasi');
            $table->unsignedBigInteger('id_menu');
            $table->unsignedInteger('jumlah');
            $table->decimal('harga_satuan', 12, 2);
            $table->text('catatan_item')->nullable();
            $table->enum('status_masak', [
                'antrean', 'dimasak', 'siap_disajikan', 'disajikan'
            ])->default('antrean');
            $table->timestamps();

            $table->foreign('id_reservasi')
                  ->references('id_reservasi')
                  ->on('reservasi')
                  ->onDelete('cascade');

            $table->foreign('id_menu')
                  ->references('id_menu')
                  ->on('menu')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_preorder');
    }
};
