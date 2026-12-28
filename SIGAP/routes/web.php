<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\WilayahKarhutlaController;
use App\Http\Controllers\LaporanKarhutlaController;
use App\Http\Controllers\StatusPenangananController;
use App\Http\Controllers\TindakLanjutLaporanController;
use App\Models\LaporanKarhutla;
use App\Models\WilayahKarhutla;
use App\Models\TindakLanjutLaporan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HasilPenangananController;
use App\Http\Controllers\PenilaianRisikoController;
use App\Http\Controllers\PetaPantauanController;

Route::get('/n', function () {
    return view('welcome');
});

use App\Http\Controllers\BerandaController;

Route::get('/', [BerandaController::class, 'index'])
    ->name('beranda');
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/login-berhasil', function () {
    return 'Login SIGAP berhasil!';
})->middleware('auth')->name('login.berhasil');


Route::middleware(['auth'])->group(function () {
    Route::resource('wilayah', WilayahKarhutlaController::class);
});

Route::get('/pusdalops/dashboard', function () {
    $totalLaporan = LaporanKarhutla::count();
    $menunggu = LaporanKarhutla::where('status', 'Menunggu')->count();
    $terverifikasi = LaporanKarhutla::whereIn('status', ['Terverifikasi', 'Disetujui'])->count();
    $perluPenilaian = LaporanKarhutla::whereIn('status', ['Terverifikasi', 'Disetujui'])->whereNull('tingkat_risiko')->count();
    $risikoTinggiKritis = LaporanKarhutla::whereIn('tingkat_risiko', ['Kritis', 'Tinggi'])->count();
    $totalWilayah = \App\Models\WilayahKarhutla::count();

    $laporanTerbaru = LaporanKarhutla::latest()->take(6)->get();
    $semuaLaporan = LaporanKarhutla::latest()->get();

    $ringkasan = [
        'total' => $totalLaporan,
        'menunggu' => $menunggu,
        'terverifikasi' => $terverifikasi,
        'perlu_penilaian' => $perluPenilaian,
        'risiko_tinggi_kritis' => $risikoTinggiKritis,
        'total_wilayah' => $totalWilayah,
    ];

    $totalKejadian = $totalLaporan;

    $totalLuasTerdampak = LaporanKarhutla::whereNotNull('estimasi_luas_terdampak')
        ->pluck('estimasi_luas_terdampak')
        ->sum(function ($nilai) {
            preg_match('/-?\d+(?:[.,]\d+)?/', (string) $nilai, $hasil);

            return isset($hasil[0])
                ? (float) str_replace(',', '.', $hasil[0])
                : 0;
        });

    $statusTerbaruSelesai = TindakLanjutLaporan::query()
        ->whereNotNull('status_penanganan')
        ->whereNotNull('waktu_pembaruan')
        ->whereRaw("
            tindak_lanjut_laporan.id = (
                SELECT t2.id
                FROM tindak_lanjut_laporan AS t2
                WHERE t2.laporan_karhutla_id = tindak_lanjut_laporan.laporan_karhutla_id
                AND t2.status_penanganan IS NOT NULL
                ORDER BY t2.waktu_pembaruan DESC, t2.id DESC
                LIMIT 1
            )
        ")
        ->where('status_penanganan', TindakLanjutLaporan::STATUS_SELESAI);

    $rataRataMenit = (clone $statusTerbaruSelesai)
        ->join(
            'laporan_karhutla',
            'tindak_lanjut_laporan.laporan_karhutla_id',
            '=',
            'laporan_karhutla.id'
        )
        ->whereNotNull('laporan_karhutla.waktu_kejadian')
        ->whereRaw('tindak_lanjut_laporan.waktu_pembaruan >= laporan_karhutla.waktu_kejadian')
        ->selectRaw("
            AVG(
                TIMESTAMPDIFF(
                    MINUTE,
                    laporan_karhutla.waktu_kejadian,
                    tindak_lanjut_laporan.waktu_pembaruan
                )
            ) AS rata_rata
        ")
        ->value('rata_rata');

    $rataRataWaktuPenanganan = $rataRataMenit !== null
        ? round($rataRataMenit / 60, 2)
        : null;

    $statistikBulanan = LaporanKarhutla::query()
        ->whereNotNull('waktu_kejadian')
        ->where('waktu_kejadian', '>=', now()->subMonths(11)->startOfMonth())
        ->selectRaw("
            YEAR(waktu_kejadian) AS tahun,
            MONTH(waktu_kejadian) AS bulan,
            COUNT(*) AS jumlah
        ")
        ->groupByRaw('YEAR(waktu_kejadian), MONTH(waktu_kejadian)')
        ->orderByRaw('YEAR(waktu_kejadian), MONTH(waktu_kejadian)')
        ->get();

    return view('petugas.pusdalops.dashboard', compact(
        'ringkasan',
        'laporanTerbaru',
        'semuaLaporan',
        'totalKejadian',
        'totalLuasTerdampak',
        'rataRataWaktuPenanganan',
        'statistikBulanan'
    ));
})->middleware('auth')->name('pusdalops.dashboard');

Route::get('/damkar/dashboard', function () {
    $dasar = \App\Models\KoordinasiDamkar::where('petugas_damkar_id', Auth::id());

    $ringkasan = [
        'total' => (clone $dasar)->count(),
        'menunggu' => (clone $dasar)->where('status', 'Menunggu Konfirmasi')->count(),
        'diterima' => (clone $dasar)->where('status', 'Diterima')->count(),
        'prioritas_tinggi' => (clone $dasar)->where('prioritas', 'Tinggi')->count(),
    ];

    $koordinasiTerbaru = (clone $dasar)->with(['laporan', 'petugasBpbd'])->latest()->take(5)->get();

    return view('petugas.damkar.dashboard', compact('ringkasan', 'koordinasiTerbaru'));
})->middleware('auth')->name('damkar.dashboard');

Route::get('/rr/dashboard', function () {
    $ringkasan = [
        'total' => \App\Models\KerusakanLahan::count(),
        'luas' => (float) \App\Models\KerusakanLahan::sum('luas_ha'),
        'wilayah' => \App\Models\KerusakanLahan::distinct('wilayah_id')->count('wilayah_id'),
        'jenis' => \App\Models\KerusakanLahan::distinct('jenis_kerusakan')->count('jenis_kerusakan'),
    ];

    $dataTerbaru = \App\Models\KerusakanLahan::latest()->take(5)->get();

    return view('petugas.rr.dashboard', compact('ringkasan', 'dataTerbaru'));
})->middleware('auth')->name('rr.dashboard');

require __DIR__.'/fsi02.php';
require __DIR__.'/fsi05.php';
require __DIR__.'/fsi06.php';
require __DIR__.'/fsi10.php';

Route::get('/laporan/create', [LaporanKarhutlaController::class, 'create'])
    ->name('laporan.create');

Route::post('/laporan', [LaporanKarhutlaController::class, 'store'])
    ->name('laporan.store');

Route::get('/cek-status', [LaporanKarhutlaController::class, 'cekStatus'])
    ->name('laporan.cekStatus');

Route::post('/cek-status', [LaporanKarhutlaController::class, 'hasilStatus'])
    ->name('laporan.hasilStatus');

Route::middleware(['auth'])->group(function () {
    Route::get('/laporan', [LaporanKarhutlaController::class, 'index'])->name('laporan.index');
    // FSI-12 PBI-036: Cetak dan unduh rekapitulasi laporan.
    Route::get('/laporan/rekapitulasi/cetak', [LaporanKarhutlaController::class, 'cetakRekapitulasi'])
        ->name('laporan.rekapitulasi.cetak');
    Route::get('/laporan/rekapitulasi/excel', [LaporanKarhutlaController::class, 'unduhRekapitulasiExcel'])
        ->name('laporan.rekapitulasi.excel');
    Route::get('/laporan/{id}', [LaporanKarhutlaController::class, 'show'])->whereNumber('id')->name('laporan.show');
    Route::post('/laporan/{id}/setujui', [LaporanKarhutlaController::class, 'setujui'])->whereNumber('id')->name('laporan.setujui');
    Route::post('/laporan/{id}/tolak', [LaporanKarhutlaController::class, 'tolak'])->whereNumber('id')->name('laporan.tolak');
    Route::put('/laporan/{id}/perbarui-alasan', [LaporanKarhutlaController::class, 'perbaruiAlasan'])->whereNumber('id')->name('laporan.perbaruiAlasan');
    Route::post('/laporan/{id}/tindak-lanjut', [TindakLanjutLaporanController::class, 'store'])->whereNumber('id')->name('laporan.tindakLanjut.store');
    Route::put('/laporan/{id}/tindak-lanjut/{tindakLanjutId}', [TindakLanjutLaporanController::class, 'update'])->whereNumber(['id', 'tindakLanjutId'])->name('laporan.tindakLanjut.update');

    // FSI-08 (PBI-022 & PBI-023): Pemantauan Status Penanganan
    Route::get('/update-status-penanganan', [StatusPenangananController::class, 'index'])->name('status-penanganan.index');
    Route::post('/update-status-penanganan/{id}/simpan', [StatusPenangananController::class, 'perbarui'])->whereNumber('id')->name('status-penanganan.perbarui');

    // FSI-06 (PBI-014): Edit dan Perbarui Penilaian Risiko
    Route::get('/penilaian-risiko/{id}/edit', [PenilaianRisikoController::class, 'edit'])
        ->whereNumber('id')
        ->name('penilaian-risiko.edit');

    Route::put('/penilaian-risiko/{id}', [PenilaianRisikoController::class, 'update'])
        ->whereNumber('id')
        ->name('penilaian-risiko.update');


    // FSI-09 (PBI-025, PBI-026, PBI-027): Hasil Penanganan Damkar
    Route::get('/hasil-penanganan', [HasilPenangananController::class, 'index'])
        ->name('hasil-penanganan.index');

    Route::get('/hasil-penanganan/{koordinasiId}/create', [HasilPenangananController::class, 'create'])
        ->whereNumber('koordinasiId')
        ->name('hasil-penanganan.create');

    Route::post('/hasil-penanganan/{koordinasiId}', [HasilPenangananController::class, 'store'])
        ->whereNumber('koordinasiId')
        ->name('hasil-penanganan.store');
    
    Route::get('/hasil-penanganan-bpbd', [HasilPenangananController::class, 'bpbdIndex'])
        ->name('hasil-penanganan.bpbd.index');


    // Endpoint API untuk mengambil daftar dan detail laporan serta persetujuan
    Route::prefix('api')->group(function () {
        Route::get('/laporan', [LaporanKarhutlaController::class, 'apiIndex'])->name('api.laporan.index');
        Route::get('/laporan/{id}', [LaporanKarhutlaController::class, 'apiShow'])->whereNumber('id')->name('api.laporan.show');
        Route::post('/laporan/{id}/setujui', [LaporanKarhutlaController::class, 'setujui'])->whereNumber('id')->name('api.laporan.setujui');
        Route::post('/laporan/{id}/tolak', [LaporanKarhutlaController::class, 'tolak'])->whereNumber('id')->name('api.laporan.tolak');
    });

    //PBI 31
    // PBI-031
Route::get('/peta-pantauan', [PetaPantauanController::class, 'index'])
    ->name('peta.pantauan');

Route::get('/peta', [PetaPantauanController::class, 'index'])
    ->name('peta.index');

// Peta khusus Pusdalops
Route::get('/pusdalops/peta', [PetaPantauanController::class, 'pusdalops'])
    ->name('pusdalops.peta');


    Route::get('/damkar/peta', [PetaPantauanController::class, 'damkar'])
    ->name('damkar.peta');
});


require __DIR__.'/auth.php';
