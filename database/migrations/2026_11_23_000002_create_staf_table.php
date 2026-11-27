<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('staf', function (Blueprint $table) {
            $table->id('id_staf');
            $table->unsignedBigInteger('id_user');
            $table->string('nip')->unique();
            $table->string('nama_staf');
            $table->string('jabatan')->nullable();
            $table->string('no_hp', 20)->nullable();
            $table->timestamps();

            $table->foreign('id_user')
                  ->references('id_user')
                  ->on('users')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('staf');
    }
};
