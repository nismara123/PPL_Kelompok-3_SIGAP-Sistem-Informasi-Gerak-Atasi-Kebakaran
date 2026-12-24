<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\LaporanKarhutla;
use App\Models\KoordinasiDamkar;

class KoordinasiDamkarSeeder extends Seeder
{
    public function run(): void
    {
        // Ambil akun petugas Damkar
        $damkar = User::where('role', 'damkar')->first();

        if (!$damkar) {
            $this->command->error('Akun petugas Damkar belum tersedia.');
            return;
        }

        // Ambil akun Pusdalops sebagai pengirim koordinasi
        $bpbd = User::where('role', 'pusdalops')->first();

        if (!$bpbd) {
            $this->command->error('Akun Pusdalops belum tersedia.');
            return;
        }

        // Ambil laporan yang sudah memiliki koordinat
        $laporan = LaporanKarhutla::whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->get();

        if ($laporan->isEmpty()) {
            $this->command->warn('Belum ada laporan dengan koordinat.');
            return;
        }

        foreach ($laporan as $index => $item) {

            // Hindari membuat koordinasi ganda
            KoordinasiDamkar::firstOrCreate(
                [
                    'laporan_karhutla_id' => $item->id,
                    'petugas_damkar_id' => $damkar->id,
                ],
                [
                    'bpbd_user_id' => $bpbd->id,
                    'metode_komunikasi' => 'WhatsApp',
                    'waktu_koordinasi' => now(),
                    'prioritas' => 'Tinggi',
                    'status' => $index % 2 === 0
                        ? 'Terkirim'
                        : 'Diterima',
                    'catatan' => 'Koordinasi penanganan kejadian kebakaran.',
                ]
            );
        }

        $this->command->info(
            'Seeder koordinasi Damkar berhasil dijalankan.'
        );
    }
}