<?php

namespace App\Http\Controllers;

use App\Models\KoordinasiDamkar;
use App\Models\HasilPenanganan;
use App\Models\LaporanKarhutla;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PetaPantauanController extends Controller
{
    // PETA UNTUK MASYARAKAT
    public function index()
    {
        $laporan = LaporanKarhutla::whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->get();

        $statistik = [
            'total_laporan' => LaporanKarhutla::count(),

            'total_titik' => LaporanKarhutla::whereNotNull('latitude')
                ->whereNotNull('longitude')
                ->count(),

            'menunggu' => LaporanKarhutla::where('status', 'Menunggu')->count(),

            'terverifikasi' => LaporanKarhutla::whereIn('status', [
                'Terverifikasi',
                'Disetujui'
            ])->count(),

            'ditolak' => LaporanKarhutla::where('status', 'Ditolak')->count(),
        ];

        return view('peta-pantauan', compact('laporan', 'statistik'));
    }

    // PETA UNTUK PUSDALOPS
    public function pusdalops()
    {
        $laporan = LaporanKarhutla::latest()->get();

        $statistik = [
            'total_laporan' => LaporanKarhutla::count(),

            'total_titik' => LaporanKarhutla::whereNotNull('latitude')
                ->whereNotNull('longitude')
                ->count(),

            'terverifikasi' => LaporanKarhutla::where('status', 'Terverifikasi')->count(),

            'menunggu' => LaporanKarhutla::where('status', 'Menunggu')->count(),
        ];

        return view('petugas.pusdalops.peta-pantauan', compact(
            'laporan',
            'statistik'
        ));
    }

    // PETA PERSEBARAN UNTUK PETUGAS DAMKAR
    public function damkar(Request $request)
    {
        // Memastikan hanya petugas Damkar yang dapat mengakses
        if (!Auth::check() || Auth::user()->role !== 'damkar') {
            abort(403, 'Akses hanya untuk petugas Damkar.');
        }

        // Filter status penanganan
        $status = $request->query('status', 'semua');

        // Mengambil koordinasi milik Damkar yang sedang login
        $koordinasi = KoordinasiDamkar::with('laporan')
            ->where('petugas_damkar_id', Auth::id())
            ->latest()
            ->get();

        // Mengambil hasil penanganan berdasarkan koordinasi
        $hasilIds = HasilPenanganan::whereIn(
            'koordinasi_damkar_id',
            $koordinasi->pluck('id')
        )->pluck('koordinasi_damkar_id')->unique();

        // Mengolah data laporan dan status penanganan
        $dataLaporan = $koordinasi
            ->filter(function ($item) use ($status, $hasilIds) {

                if (!$item->laporan) {
                    return false;
                }

                $sudahDitangani = $hasilIds->contains($item->id);

                if ($status === 'terkirim') {
                    return $item->status === 'Terkirim';
                }

                if ($status === 'diterima') {
                    return $item->status === 'Diterima' && !$sudahDitangani;
                }

                if ($status === 'selesai') {
                    return $sudahDitangani;
                }

                return true;
            })
            ->map(function ($item) use ($hasilIds) {

                $laporan = clone $item->laporan;

                $laporan->status_penanganan = $hasilIds->contains($item->id)
                    ? 'Sudah Ditangani'
                    : $item->status;

                return $laporan;
            })
            ->filter(function ($laporan) {
                return $laporan->latitude !== null
                    && $laporan->longitude !== null;
            })
            ->unique('id')
            ->values();

        // Mengambil laporan yang terkait dengan koordinasi Damkar
        $laporanTerkait = $koordinasi
            ->pluck('laporan')
            ->filter()
            ->unique('id');

        // Statistik peta Damkar
        $statistik = [
            'total_laporan' => $laporanTerkait->count(),

            'total_titik' => $laporanTerkait
                ->filter(fn ($item) =>
                    $item->latitude !== null &&
                    $item->longitude !== null
                )->count(),

            'terkirim' => $koordinasi
                ->where('status', 'Terkirim')
                ->count(),

            'diterima' => $koordinasi
                ->where('status', 'Diterima')
                ->count(),

            'selesai' => $hasilIds->count(),

            // Statistik status laporan, bukan status penanganan
            'menunggu' => $laporanTerkait
                ->where('status', 'Menunggu')
                ->count(),

            'terverifikasi' => $laporanTerkait
                ->whereIn('status', ['Terverifikasi', 'Disetujui'])
                ->count(),

            'ditolak' => $laporanTerkait
                ->where('status', 'Ditolak')
                ->count(),
        ];

        return view('petugas.damkar.peta-pantauan', [
            'laporan' => $dataLaporan,
            'statistik' => $statistik,
            'statusAktif' => $status,
        ]);
    }
}