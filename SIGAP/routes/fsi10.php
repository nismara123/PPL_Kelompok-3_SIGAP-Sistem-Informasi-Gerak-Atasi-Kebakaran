<?php

use App\Http\Controllers\RehabilitasiController;
use Illuminate\Support\Facades\Route;

// FSI-10: Rehabilitasi Lahan Pascakebakaran
// PBI-028 catat rencana & kegiatan | PBI-029 unggah foto dokumentasi
// PBI-030 perbarui progres & evaluasi hasil pemulihan
Route::middleware('auth')->group(function () {
    Route::resource('rehabilitasi', RehabilitasiController::class)
        ->only(['index', 'create', 'store', 'show']);

    Route::post('rehabilitasi/{rehabilitasi}/foto', [RehabilitasiController::class, 'unggahFoto'])
        ->name('rehabilitasi.foto.store');
    Route::delete('rehabilitasi/{rehabilitasi}/foto/{foto}', [RehabilitasiController::class, 'hapusFoto'])
        ->name('rehabilitasi.foto.destroy');
    Route::put('rehabilitasi/{rehabilitasi}/progres', [RehabilitasiController::class, 'perbaruiProgres'])
        ->name('rehabilitasi.progres.update');
});
