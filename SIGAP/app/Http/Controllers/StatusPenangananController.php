<?php

namespace App\Http\Controllers;

use App\Models\LaporanKarhutla;
use App\Models\TindakLanjutLaporan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class StatusPenangananController extends Controller
{
    /**
     * Memastikan hanya role 'damkar' dan 'pusdalops' yang dapat mengakses.
     */
    private function pastikanAkses(Request $request)
    {
        $user = $request->user();

        if (!$user || !in_array($user->role, ['damkar', 'pusdalops'], true)) {
            abort(403, 'Akses ditolak. Hanya Petugas Damkar dan Petugas BPBD Pusdalops yang dapat mengakses halaman ini.');
        }

        return $user;
    }

    /**
     * PBI-022: Menampilkan daftar laporan kejadian beserta status penanganan saat ini dan riwayatnya.
     */
    public function index(Request $request): View
    {
        $this->pastikanAkses($request);

        $daftarStatus = TindakLanjutLaporan::DAFTAR_STATUS_PENANGANAN;

        $statusTerbaruPerLaporan = TindakLanjutLaporan::whereNotNull('status_penanganan')
            ->orderByDesc('waktu_pembaruan')
            ->orderByDesc('id')
            ->get()
            ->unique('laporan_karhutla_id');

        $ringkasan = [
            'total' => LaporanKarhutla::count(),
            'menuju_lokasi' => $statusTerbaruPerLaporan->where('status_penanganan', TindakLanjutLaporan::STATUS_MENUJU_LOKASI)->count(),
            'proses_pemadaman' => $statusTerbaruPerLaporan->where('status_penanganan', TindakLanjutLaporan::STATUS_PROSES_PEMADAMAN)->count(),
            'pendinginan' => $statusTerbaruPerLaporan->where('status_penanganan', TindakLanjutLaporan::STATUS_PENDINGINAN)->count(),
            'selesai' => $statusTerbaruPerLaporan->where('status_penanganan', TindakLanjutLaporan::STATUS_SELESAI)->count(),
        ];

        $query = LaporanKarhutla::with([
            'tindakLanjut' => function ($q) {
                $q->whereNotNull('status_penanganan')
                    ->orderByDesc('waktu_pembaruan')
                    ->orderByDesc('id');
            },
            'tindakLanjut.petugas',
        ])->latest();

        if ($request->filled('q')) {
            $keyword = trim($request->q);
            $query->where(function ($q) use ($keyword) {
                $q->where('kode_laporan', 'like', "%{$keyword}%")
                    ->orWhere('lokasi', 'like', "%{$keyword}%")
                    ->orWhere('deskripsi', 'like', "%{$keyword}%");
            });
        }

        if ($request->filled('status_penanganan') && $request->status_penanganan !== 'semua') {
            $filterStatus = $request->status_penanganan;

            if ($filterStatus === 'Belum Ditangani') {
                $sudahDitanganiIds = $statusTerbaruPerLaporan->pluck('laporan_karhutla_id');
                if ($sudahDitanganiIds->isNotEmpty()) {
                    $query->whereNotIn('id', $sudahDitanganiIds);
                }
            } else {
                $matchingIds = $statusTerbaruPerLaporan
                    ->where('status_penanganan', $filterStatus)
                    ->pluck('laporan_karhutla_id');
                $query->whereIn('id', $matchingIds->isEmpty() ? [-1] : $matchingIds);
            }
        }

        $laporans = $query->paginate(10)->withQueryString();

        return view('status-penanganan.index', compact(
            'laporans',
            'daftarStatus',
            'ringkasan'
        ));
    }

    /**
     * PBI-023: Menyimpan status perkembangan penanganan terbaru beserta riwayat dan waktunya.
     */
    public function perbarui(Request $request, int $id): RedirectResponse
    {
        $user = $this->pastikanAkses($request);

        $validated = $request->validate([
            'status_penanganan' => ['required', 'string', Rule::in(TindakLanjutLaporan::DAFTAR_STATUS_PENANGANAN)],
            'catatan' => ['nullable', 'string', 'max:2000'],
        ], [
            'status_penanganan.required' => 'Status penanganan wajib dipilih.',
            'status_penanganan.in' => 'Pilihan status penanganan harus salah satu dari: Menuju Lokasi, Proses Pemadaman, Pendinginan, atau Selesai.',
            'catatan.max' => 'Catatan lapangan maksimal 2000 karakter.',
        ]);

        $laporan = LaporanKarhutla::findOrFail($id);

        $catatan = filled($validated['catatan'] ?? null)
            ? trim($validated['catatan'])
            : 'Pembaruan status penanganan: ' . $validated['status_penanganan'];

        TindakLanjutLaporan::create([
            'laporan_karhutla_id' => $laporan->id,
            'user_id' => $user->id,
            'catatan' => $catatan,
            'status_penanganan' => $validated['status_penanganan'],
            'waktu_pembaruan' => now(),
        ]);

        return redirect()
            ->route('status-penanganan.index')
            ->with('success', "Status penanganan laporan {$laporan->kode_laporan} berhasil diperbarui menjadi {$validated['status_penanganan']}.");
    }
}
