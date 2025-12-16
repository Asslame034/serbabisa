<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Mengubah kolom google_id menjadi nullable
        DB::statement('ALTER TABLE users MODIFY google_id VARCHAR(255) NULL');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Mengembalikan kolom google_id menjadi NOT NULL
        DB::statement('ALTER TABLE users MODIFY google_id VARCHAR(255) NOT NULL');
    }
};
