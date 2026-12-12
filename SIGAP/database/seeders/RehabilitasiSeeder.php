<?php

namespace Database\Seeders;

use App\Models\KerusakanLahan;
use App\Models\LaporanKarhutla;
use App\Models\Rehabilitasi;
use App\Models\User;
use Illuminate\Database\Seeder;

// Data contoh FSI-10 (10 kegiatan, lokasi di Kabupaten Banyumas).
// Jalankan: php artisan db:seed --class=RehabilitasiSeeder
// Syarat: PetugasSeeder & KerusakanLahanSeeder sudah dijalankan (LaporanKarhutlaSeeder opsional).
// Aman dijalankan ulang: data yang sama (jenis + lokasi + tanggal) tidak diduplikasi.
class RehabilitasiSeeder extends Seeder
{
    public function run(): void
    {
        $lahan = KerusakanLahan::orderBy('id')->get();

        if ($lahan->isEmpty()) {
            $this->command->warn('Data kerusakan lahan masih kosong. Jalankan KerusakanLahanSeeder dulu.');
            return;
        }

        $user = User::where('role', 'rr')->first();
        $laporanIds = LaporanKarhutla::orderBy('id')->pluck('id');

        // [jenis, lokasi, tanggal, deskripsi, progres, status, riwayat: [[persen, status, catatan], ...]]
        $contoh = [
            [
                'Penanaman kembali (reboisasi)',
                'Desa Karangsalam, Kec. Baturraden, Kab. Banyumas',
                '2026-09-28',
                'Penanaman bibit pinus dan tanaman penutup tanah pada lereng Gunung Slamet yang terbakar.',
                100, 'Selesai',
                [
                    [0, 'Direncanakan', 'Rencana disusun, bibit disiapkan bersama kelompok tani hutan.'],
                    [45, 'Berlangsung', 'Penanaman tahap pertama selesai di sisi barat lereng.'],
                    [100, 'Selesai', 'Seluruh bibit tertanam, tingkat hidup awal baik.'],
                ],
            ],
            [
                'Pembersihan lahan',
                'Desa Kemutug Lor, Kec. Baturraden, Kab. Banyumas',
                '2026-10-03',
                'Pembersihan sisa vegetasi terbakar sebelum penanaman ulang.',
                80, 'Berlangsung',
                [
                    [0, 'Direncanakan', null],
                    [80, 'Berlangsung', 'Sisa semak terbakar dibersihkan, tinggal petak bagian timur.'],
                ],
            ],
            [
                'Penanaman kembali (reboisasi)',
                'Desa Ketenger, Kec. Baturraden, Kab. Banyumas',
                '2026-10-10',
                'Penanaman kembali pada kawasan hutan pinus yang terdampak karhutla.',
                60, 'Berlangsung',
                [
                    [30, 'Berlangsung', 'Penanaman 500 bibit pinus selesai.'],
                    [60, 'Berlangsung', 'Penanaman tahap kedua berjalan, kendala hujan deras di sore hari.'],
                ],
            ],
            [
                'Pemulihan lahan pertanian',
                'Desa Windujaya, Kec. Kedungbanteng, Kab. Banyumas',
                '2026-10-14',
                'Pemulihan kesuburan tanah ladang dan pendampingan petani terdampak.',
                35, 'Berlangsung',
                [
                    [35, 'Berlangsung', 'Uji tanah awal dilakukan, pemupukan organik dijadwalkan.'],
                ],
            ],
            [
                'Pembuatan sekat kanal',
                'Desa Kalisalak, Kec. Kebasen, Kab. Banyumas',
                '2026-10-18',
                'Pembuatan sekat untuk menjaga kelembapan lahan agar tidak mudah terbakar kembali.',
                50, 'Berlangsung',
                [
                    [20, 'Berlangsung', 'Survei titik sekat selesai.'],
                    [50, 'Berlangsung', '2 dari 4 sekat selesai dibangun.'],
                ],
            ],
            [
                'Pemulihan lahan pertanian',
                'Desa Gandatapa, Kec. Sumbang, Kab. Banyumas',
                '2026-10-22',
                'Pengolahan kembali lahan sawah tadah hujan yang terdampak api.',
                100, 'Selesai',
                [
                    [0, 'Direncanakan', null],
                    [70, 'Berlangsung', 'Pengolahan tanah dan perbaikan pematang hampir selesai.'],
                    [100, 'Selesai', 'Lahan siap ditanami musim tanam berikutnya.'],
                ],
            ],
            [
                'Pembersihan lahan',
                'Desa Karangtengah, Kec. Cilongok, Kab. Banyumas',
                '2026-11-02',
                'Pembersihan area kebun yang terbakar dan pembuatan sekat bakar alami.',
                40, 'Berlangsung',
                [
                    [40, 'Berlangsung', 'Pembersihan dilakukan bersama relawan desa, akses alat berat terbatas.'],
                ],
            ],
            [
                'Penanaman kembali (reboisasi)',
                'Desa Semedo, Kec. Pekuncen, Kab. Banyumas',
                '2026-11-15',
                'Reboisasi dengan tanaman lokal pada kawasan hutan rakyat.',
                15, 'Berlangsung',
                [
                    [15, 'Berlangsung', 'Persiapan lubang tanam dan distribusi bibit.'],
                ],
            ],
            [
                'Pemantauan pasca rehabilitasi',
                'Desa Pandak, Kec. Baturraden, Kab. Banyumas',
                '2026-12-20',
                'Pemantauan kondisi lahan dan pertumbuhan tanaman secara berkala.',
                0, 'Direncanakan',
                [],
            ],
            [
                'Pemantauan pasca rehabilitasi',
                'Desa Pasir Wetan, Kec. Karanglewas, Kab. Banyumas',
                '2027-01-10',
                'Evaluasi daya hidup tanaman dan kondisi tanah pada lahan yang telah direhabilitasi.',
                0, 'Direncanakan',
                [],
            ],
        ];

        $dibuat = 0;

        foreach ($contoh as $i => [$jenis, $lokasi, $tgl, $deskripsi, $persen, $status, $riwayat]) {
            $rehab = Rehabilitasi::firstOrCreate(
                ['jenis_kegiatan' => $jenis, 'lokasi' => $lokasi, 'tanggal_pelaksanaan' => $tgl],
                [
                    'kerusakan_lahan_id' => $lahan[$i % $lahan->count()]->id,
                    'laporan_karhutla_id' => $laporanIds[$i % max($laporanIds->count(), 1)] ?? null,
                    'deskripsi' => $deskripsi,
                    'persentase_progres' => $persen,
                    'status' => $status,
                    'user_id' => $user?->id,
                ]
            );

            if (! $rehab->wasRecentlyCreated) {
                continue;
            }

            $dibuat++;

            foreach ($riwayat as [$p, $s, $catatan]) {
                $rehab->evaluasi()->create([
                    'persentase_progres' => $p,
                    'status' => $s,
                    'catatan_evaluasi' => $catatan,
                    'user_id' => $user?->id,
                ]);
            }
        }

        $this->command->info("RehabilitasiSeeder: {$dibuat} kegiatan rehabilitasi contoh ditambahkan.");
    }
}
