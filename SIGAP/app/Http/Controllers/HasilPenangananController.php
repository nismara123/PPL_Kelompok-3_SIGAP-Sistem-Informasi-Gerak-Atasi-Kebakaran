<?php

namespace App\Http\Controllers;

use App\Models\HasilPenanganan;
use App\Models\KoordinasiDamkar;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;

class HasilPenangananController extends Controller
{
    // Menampilkan daftar penanganan milik petugas Damkar
    public function index(): View
    {
        if (Auth::user()->role !== 'damkar') {
            abort(403, 'Akses hanya untuk petugas Damkar.');
        }

        $koordinasi = KoordinasiDamkar::with('laporan')
            ->where('petugas_damkar_id', Auth::id())
            ->where('status', 'Diterima')
            ->latest()
            ->get();

        $hasilPenanganan = HasilPenanganan::with('laporan')
            ->where('petugas_damkar_id', Auth::id())
            ->latest()
            ->get();

        return view('hasil-penanganan.damkar.index', compact(
            'koordinasi',
            'hasilPenanganan'
        ));
    }

    // Menampilkan hasil penanganan untuk BPBD Pusdalops
    public function bpbdIndex(): View
    {
        if (Auth::user()->role !== 'pusdalops') {
            abort(403, 'Akses hanya untuk petugas BPBD Pusdalops.');
        }

        $hasilPenanganan = HasilPenanganan::with([
            'laporan',
            'petugasDamkar'
        ])
            ->latest()
            ->get();

        return view(
            'hasil-penanganan.bpbd.index',
            compact('hasilPenanganan')
        );
    }

    // Menampilkan formulir pencatatan hasil penanganan
    public function create($koordinasiId): View
    {
        if (Auth::user()->role !== 'damkar') {
            abort(403, 'Akses hanya untuk petugas Damkar.');
        }

        $koordinasi = KoordinasiDamkar::with('laporan')
            ->where('id', $koordinasiId)
            ->where('petugas_damkar_id', Auth::id())
            ->where('status', 'Diterima')
            ->firstOrFail();

        return view('hasil-penanganan.damkar.create', compact('koordinasi'));
    }

    // Menyimpan hasil penanganan beserta dokumentasi foto
    public function store(Request $request, $koordinasiId): RedirectResponse
    {
        if (Auth::user()->role !== 'damkar') {
            abort(403, 'Akses hanya untuk petugas Damkar.');
        }

        $koordinasi = KoordinasiDamkar::where('id', $koordinasiId)
            ->where('petugas_damkar_id', Auth::id())
            ->where('status', 'Diterima')
            ->firstOrFail();

        // Validasi data hasil penanganan dan foto
        $validated = $request->validate([
            'tanggal_penanganan' => ['required', 'date'],
            'hasil_penanganan' => ['required', 'string', 'min:3'],
            'catatan' => ['nullable', 'string', 'max:2000'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ]);

        // Menyimpan foto ke storage
        $pathFoto = null;

        if ($request->hasFile('foto')) {
            $pathFoto = $request->file('foto')
                ->store('dokumentasi-penanganan', 'public');
        }

        // Menyimpan data ke database
        HasilPenanganan::create([
            'laporan_karhutla_id' => $koordinasi->laporan_karhutla_id,
            'koordinasi_damkar_id' => $koordinasi->id,
            'petugas_damkar_id' => Auth::id(),
            'tanggal_penanganan' => $validated['tanggal_penanganan'],
            'hasil_penanganan' => $validated['hasil_penanganan'],
            'catatan' => $validated['catatan'] ?? null,
            'foto' => $pathFoto,
        ]);

        return redirect()
            ->route('hasil-penanganan.index')
            ->with('success', 'Hasil penanganan dan dokumentasi foto berhasil disimpan.');
    }
}
