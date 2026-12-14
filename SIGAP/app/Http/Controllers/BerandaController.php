<?php

namespace App\Http\Controllers;
use App\Models\LaporanKarhutla;

class BerandaController extends Controller
{
    public function index()
    {
        $laporanPeta = LaporanKarhutla::whereNotNull('latitude')
    ->whereNotNull('longitude')
    ->get();

return view('beranda', compact('laporanPeta'));
    }
}