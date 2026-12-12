<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // PBI-028: kegiatan rehabilitasi lahan
        Schema::create('rehabilitasi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kerusakan_lahan_id')->nullable()->constrained('kerusakan_lahan')->cascadeOnDelete();
            $table->foreignId('laporan_karhutla_id')->nullable()->constrained('laporan_karhutla')->nullOnDelete();
            $table->string('jenis_kegiatan');
            $table->string('lokasi');
            $table->date('tanggal_pelaksanaan');
            $table->text('deskripsi')->nullable();
            $table->unsignedTinyInteger('persentase_progres')->default(0); // PBI-030
            $table->string('status')->default('Direncanakan');             // PBI-030
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        // PBI-029: foto dokumentasi lapangan (boleh lebih dari satu)
        Schema::create('rehabilitasi_foto', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rehabilitasi_id')->constrained('rehabilitasi')->cascadeOnDelete();
            $table->string('path');
            $table->string('nama_asli');
            $table->string('keterangan')->nullable();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        // PBI-030: riwayat pembaruan progres + evaluasi berkala
        Schema::create('rehabilitasi_evaluasi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rehabilitasi_id')->constrained('rehabilitasi')->cascadeOnDelete();
            $table->unsignedTinyInteger('persentase_progres');
            $table->string('status');
            $table->text('catatan_evaluasi')->nullable();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rehabilitasi_evaluasi');
        Schema::dropIfExists('rehabilitasi_foto');
        Schema::dropIfExists('rehabilitasi');
    }
};
