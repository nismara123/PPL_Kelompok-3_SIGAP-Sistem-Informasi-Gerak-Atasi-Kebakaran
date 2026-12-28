<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('koordinasi_damkar', function (Blueprint $table) {
            $table->foreignId('petugas_damkar_id')->nullable()->change();
            $table->string('metode_komunikasi')->nullable()->change();
        });
    }

    public function down(): void
    {
        // Tidak mengubah kembali ke NOT NULL karena data permintaan baru
        // memang menyimpan kedua kolom tersebut sebagai NULL.
    }
};
