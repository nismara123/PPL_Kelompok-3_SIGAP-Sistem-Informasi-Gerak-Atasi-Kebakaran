
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RekapitulasiKarhutlaController;

// FSI-12: Dashboard Rekapitulasi Kejadian Karhutla
// PBI-034: Melihat Ringkasan Kejadian Karhutla pada Dashboard

Route::middleware(['auth'])->group(function () {

    Route::get(
        '/rekapitulasi-karhutla',
        [RekapitulasiKarhutlaController::class, 'index']
    )
        ->middleware('role:pusdalops')
        ->name('rekapitulasi-karhutla.index');

});
