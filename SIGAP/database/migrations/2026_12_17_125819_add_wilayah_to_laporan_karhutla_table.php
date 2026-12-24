<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('laporan_karhutla', function (Blueprint $table) {
            $table->string('kecamatan')->nullable();
            $table->string('desa_kelurahan')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('laporan_karhutla', function (Blueprint $table) {
            $table->dropColumn(['kecamatan', 'desa_kelurahan']);
        });
    }
};