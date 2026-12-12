
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('hasil_penanganan', function (Blueprint $table) {
            $table->foreignId('laporan_karhutla_id')
                ->constrained('laporan_karhutla')
                ->cascadeOnDelete();

            $table->foreignId('koordinasi_damkar_id')
                ->nullable()
                ->constrained('koordinasi_damkar')
                ->nullOnDelete();

            $table->foreignId('petugas_damkar_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->dateTime('tanggal_penanganan');
            $table->text('hasil_penanganan');
            $table->text('catatan')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('hasil_penanganan', function (Blueprint $table) {
            $table->dropForeign(['laporan_karhutla_id']);
            $table->dropForeign(['koordinasi_damkar_id']);
            $table->dropForeign(['petugas_damkar_id']);

            $table->dropColumn([
                'laporan_karhutla_id',
                'koordinasi_damkar_id',
                'petugas_damkar_id',
                'tanggal_penanganan',
                'hasil_penanganan',
                'catatan',
            ]);
        });
    }
};
