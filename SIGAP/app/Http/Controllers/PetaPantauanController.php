<?php

namespace App\Http\Controllers;


use App\Models\LaporanKarhutla;

class PetaPantauanController extends Controller
{  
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

    return view('peta-pantauan', compact(
        'laporan',
        'statistik'
    ));
}

public function pusdalops()
{
    $laporan = \App\Models\LaporanKarhutla::latest()->get();

    $statistik = [
        'total_laporan' => \App\Models\LaporanKarhutla::count(),

        'total_titik' => \App\Models\LaporanKarhutla::whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->count(),

        'terverifikasi' => \App\Models\LaporanKarhutla::where('status', 'Terverifikasi')->count(),

        'menunggu' => \App\Models\LaporanKarhutla::where('status', 'Menunggu')->count(),
    ];

    return view('petugas.pusdalops.peta-pantauan', compact(
        'laporan',
        'statistik'
    ));
}
}