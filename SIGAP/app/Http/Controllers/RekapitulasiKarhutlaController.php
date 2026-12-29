<?php

namespace App\Http\Controllers;

use App\Models\LaporanKarhutla;
use App\Models\TindakLanjutLaporan;
use Illuminate\Support\Facades\DB;

class RekapitulasiKarhutlaController extends Controller
{
    public function index()
    {
        // 1. Mengambil seluruh data kejadian karhutla
        $queryLaporan = LaporanKarhutla::query();

        // 2. Menghitung jumlah keseluruhan kejadian
        $totalKejadian = (clone $queryLaporan)->count();

        // 3. Menghitung total luas area terdampak
        $totalLuasTerdampak = (clone $queryLaporan)
            ->sum('estimasi_luas_terdampak');

        // 4. Mengambil status penanganan terbaru setiap laporan
        $statusTerbaru = TindakLanjutLaporan::query()
            ->whereNotNull('status_penanganan')
            ->whereNotNull('waktu_pembaruan')
            ->whereRaw("
                id = (
                    SELECT t2.id
                    FROM tindak_lanjut_laporan AS t2
                    WHERE t2.laporan_karhutla_id =
                          tindak_lanjut_laporan.laporan_karhutla_id
                      AND t2.status_penanganan IS NOT NULL
                    ORDER BY t2.waktu_pembaruan DESC, t2.id DESC
                    LIMIT 1
                )
            ")
            ->where(
                'status_penanganan',
                TindakLanjutLaporan::STATUS_SELESAI
            );

        // 5. Menghitung rata-rata durasi penanganan dalam jam
        $durasiPenanganan = (clone $statusTerbaru)
            ->join(
                'laporan_karhutla',
                'tindak_lanjut_laporan.laporan_karhutla_id',
                '=',
                'laporan_karhutla.id'
            )
            ->whereNotNull('laporan_karhutla.waktu_kejadian')
            ->whereRaw(
                'tindak_lanjut_laporan.waktu_pembaruan >= laporan_karhutla.waktu_kejadian'
            )
            ->selectRaw(
                'AVG(TIMESTAMPDIFF(
                    MINUTE,
                    laporan_karhutla.waktu_kejadian,
                    tindak_lanjut_laporan.waktu_pembaruan
                )) AS rata_rata_menit'
            )
            ->value('rata_rata_menit');

        $rataRataWaktuPenanganan = $durasiPenanganan !== null
            ? round($durasiPenanganan / 60, 2)
            : 0;

        // 6. Mengambil statistik jumlah kejadian per bulan
        $statistikBulanan = (clone $queryLaporan)
            ->whereNotNull('waktu_kejadian')
            ->selectRaw(
                'MONTH(waktu_kejadian) AS bulan,
                 YEAR(waktu_kejadian) AS tahun,
                 COUNT(*) AS jumlah'
            )
            ->groupByRaw(
                'YEAR(waktu_kejadian), MONTH(waktu_kejadian)'
            )
            ->orderByRaw(
                'YEAR(waktu_kejadian), MONTH(waktu_kejadian)'
            )
            ->get();

        return view('rekapitulasi-karhutla.index', compact(
            'totalKejadian',
            'totalLuasTerdampak',
            'rataRataWaktuPenanganan',
            'statistikBulanan'
        ));
    }
}
