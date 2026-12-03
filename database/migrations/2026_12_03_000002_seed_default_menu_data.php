<?php

use Database\Seeders\MenuSeeder;
use Illuminate\Database\Migrations\Migration;

// One-time data migration: inserts the original menu/categories if missing.
return new class extends Migration
{
    public function up(): void
    {
        (new MenuSeeder())->run();
    }

    public function down(): void
    {
        // Intentionally empty: never delete menu data.
    }
};
