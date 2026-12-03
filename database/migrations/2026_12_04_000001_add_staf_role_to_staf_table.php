<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('staf', 'staf_role')) {
            return;
        }

        // 'kasir' | 'dapur'. NULL = no staff permissions (deny by default).
        Schema::table('staf', function (Blueprint $table) {
            $table->string('staf_role', 20)->nullable()->after('jabatan')->index();
        });
    }

    public function down(): void
    {
        // Intentionally empty: never drop data.
    }
};
