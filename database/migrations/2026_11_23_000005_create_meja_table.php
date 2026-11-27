<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('meja', function (Blueprint $table) {
            $table->id('id_meja');
            $table->string('nomor_meja')->unique();
            $table->unsignedInteger('kapasitas_max');
            $table->string('area')->nullable();     // e.g. "Indoor", "Outdoor", "VIP"
            $table->enum('status_meja', ['tersedia', 'terisi', 'nonaktif'])->default('tersedia');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('meja');
    }
};
