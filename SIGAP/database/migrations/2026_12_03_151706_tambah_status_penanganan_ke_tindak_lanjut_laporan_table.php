<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tindak_lanjut_laporan', function (Blueprint $table) {
            $table->string('status_penanganan')->nullable();
            $table->dateTime('waktu_pembaruan')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('tindak_lanjut_laporan', function (Blueprint $table) {
            $table->dropColumn(['status_penanganan', 'waktu_pembaruan']);
        });
    }
};
