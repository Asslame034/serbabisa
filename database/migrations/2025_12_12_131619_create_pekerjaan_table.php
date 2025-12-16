<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pekerjaan', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->text('deskripsi');
            $table->string('perusahaan');
            $table->string('lokasi');
            $table->string('gaji')->nullable();
            $table->string('tipe_pekerjaan')->nullable(); // Full-time, Part-time, Contract, dll
            $table->string('kategori')->nullable(); // IT, Marketing, Design, dll
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pekerjaan');
    }
};
