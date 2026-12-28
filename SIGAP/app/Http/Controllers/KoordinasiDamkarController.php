<?php

namespace App\Http\Controllers;

use App\Models\KoordinasiDamkar;
use App\Models\LaporanKarhutla;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KoordinasiDamkarController extends Controller
{
    /**
     * Menampilkan daftar permintaan koordinasi.
     * PBI-016 dan PBI-017.
     */
    public function index(Request $request)
    {
        if (!auth()->check() || !in_array(auth()->user()->role, ['pusdalops', 'damkar'])) {
            abort(403, 'Akses ditolak.');
        }

        // Semua akun dengan role Damkar dapat melihat seluruh permintaan.
        $dasar = KoordinasiDamkar::query();

        $ringkasan = [
            'total' => (clone $dasar)->count(),
            'menunggu' => (clone $dasar)->where('status', 'Menunggu Konfirmasi')->count(),
            'diterima' => (clone $dasar)->where('status', 'Diterima')->count(),
            'ditolak' => (clone $dasar)->where('status', 'Ditolak')->count(),
        ];

        $query = (clone $dasar)->with([
            'laporan',
            'petugasDamkar',
            'petugasBpbd'
        ])->latest();

        if ($request->filled('status') && $request->status !== 'semua') {
            $query->where('status', $request->status);
        }

        if ($request->filled('q')) {
            $kata = $request->q;
            $query->where(function ($q) use ($kata) {
                $q->whereHas('laporan', function ($l) use ($kata) {
                    $l->where('kode_laporan', 'like', "%{$kata}%")
                      ->orWhere('lokasi', 'like', "%{$kata}%");
                })->orWhereHas('petugasDamkar', function ($u) use ($kata) {
                    $u->where('name', 'like', "%{$kata}%");
                })->orWhereHas('petugasBpbd', function ($u) use ($kata) {
                    $u->where('name', 'like', "%{$kata}%");
                });
            });
        }

        $koordinasi = $query->paginate(10)->withQueryString();

        return view('koordinasi-damkar.index', compact('koordinasi', 'ringkasan'));
    }

    /**
     * Menampilkan formulir pengiriman permintaan penanganan.
     * PBI-016.
     */
    public function create()
    {
        if (!auth()->check() || auth()->user()->role !== 'pusdalops') {
            abort(403, 'Akses ditolak. Hanya Pusdalops yang dapat mengirim permintaan.');
        }

        // Hanya laporan yang sudah memiliki tingkat risiko valid yang ditawarkan.
        $laporans = LaporanKarhutla::latest()->get();

        return view('koordinasi-damkar.create', compact('laporans'));
    }

    /**
     * Menyimpan permintaan penanganan untuk seluruh role Damkar.
     * PBI-016.
     */
    public function store(Request $request)
    {
        if (!auth()->check() || auth()->user()->role !== 'pusdalops') {
            abort(403, 'Akses ditolak. Hanya Pusdalops yang dapat mengirim permintaan.');
        }

        $validated = $request->validate([
            'laporan_karhutla_id' => 'required|exists:laporan_karhutla,id',
            'catatan' => 'nullable|string|max:2000',
        ]);

        $laporan = LaporanKarhutla::findOrFail($validated['laporan_karhutla_id']);

        $prioritas = match (trim((string) $laporan->tingkat_risiko)) {
            'Tinggi' => 'Tinggi',
            'Sedang' => 'Sedang',
            'Rendah' => 'Rendah',
            default => null,
        };

        if ($prioritas === null) {
            return back()
                ->withInput()
                ->withErrors([
                    'laporan_karhutla_id' =>
                        'Laporan belum memiliki tingkat risiko Tinggi, Sedang, atau Rendah. Lakukan penilaian risiko terlebih dahulu.'
                ]);
        }

        DB::transaction(function () use ($validated, $prioritas) {
            KoordinasiDamkar::create([
                'laporan_karhutla_id' => $validated['laporan_karhutla_id'],
                // Permintaan ditujukan kepada seluruh role Damkar, bukan individu.
                'petugas_damkar_id' => null,
                'bpbd_user_id' => auth()->id(),
                // Kolom lama dipertahankan untuk kompatibilitas data sebelumnya.
                'metode_komunikasi' => null,
                'waktu_koordinasi' => now(),
                'prioritas' => $prioritas,
                'status' => 'Menunggu Konfirmasi',
                'catatan' => $validated['catatan'] ?? null,
            ]);
        });

        return redirect()
            ->route('koordinasi-damkar.index')
            ->with(
                'success',
                'Permintaan penanganan berhasil dikirim kepada seluruh Petugas Damkar. Tingkat risiko: ' . $prioritas . '.'
            );
    }

    /**
     * Menampilkan detail permintaan untuk akun Damkar.
     * PBI-018.
     */
    public function show($id)
    {
        if (!auth()->check() || auth()->user()->role !== 'damkar') {
            abort(403, 'Akses ditolak. Hanya petugas Damkar yang dapat melihat detail permintaan.');
        }

        $koordinasi = KoordinasiDamkar::with([
            'laporan',
            'petugasDamkar',
            'petugasBpbd'
        ])->findOrFail($id);

        return view('koordinasi-damkar.show', compact('koordinasi'));
    }

    /**
     * Konfirmasi pertama dari salah satu petugas Damkar menjadi keputusan final.
     * PBI-018.
     */
    public function confirm(Request $request, $id)
    {
        if (!auth()->check() || auth()->user()->role !== 'damkar') {
            abort(403, 'Akses ditolak. Hanya petugas Damkar yang dapat memberikan konfirmasi.');
        }

        $validated = $request->validate([
            'status' => 'required|in:Diterima,Ditolak',
            'tim_ditugaskan' => 'required_if:status,Diterima|nullable|string|max:255',
            'catatan_konfirmasi' => 'required_if:status,Ditolak|nullable|string|max:2000',
        ], [
            'tim_ditugaskan.required_if' => 'Nama tim wajib diisi jika permintaan diterima.',
            'catatan_konfirmasi.required_if' => 'Alasan penolakan wajib diisi jika permintaan ditolak.',
        ]);

        $hasil = DB::transaction(function () use ($id, $validated) {
            // Mengunci baris agar dua akun Damkar tidak dapat mengonfirmasi bersamaan.
            $koordinasi = KoordinasiDamkar::whereKey($id)
                ->lockForUpdate()
                ->firstOrFail();

            if (!in_array($koordinasi->status, ['Menunggu Konfirmasi', 'Terkirim'])) {
                return false;
            }

            $koordinasi->update([
                'status' => $validated['status'],
                'petugas_damkar_id' => auth()->id(),
                'tim_ditugaskan' => $validated['status'] === 'Diterima'
                    ? $validated['tim_ditugaskan']
                    : null,
                'waktu_konfirmasi' => now(),
                'catatan_konfirmasi' => $validated['catatan_konfirmasi'] ?? null,
            ]);

            return true;
        });

        if (!$hasil) {
            return redirect()
                ->route('koordinasi-damkar.index')
                ->with('error', 'Permintaan ini sudah dikonfirmasi oleh petugas Damkar lain.');
        }

        return redirect()
            ->route('koordinasi-damkar.index')
            ->with('success', 'Konfirmasi permintaan penanganan berhasil disimpan.');
    }
}
