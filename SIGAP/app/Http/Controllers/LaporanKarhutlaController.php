<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LaporanKarhutla;
use App\Models\TindakLanjutLaporan;
use Illuminate\Support\Str;

class LaporanKarhutlaController extends Controller
{
    /**
     * Menampilkan form pelaporan masyarakat.
     */
    public function create()
    {
        return view('laporan.create');
    }

    /**
     * Menyimpan laporan karhutla dari masyarakat.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'lokasi' => 'required|string|max:255',
            'kecamatan' => [
                'required',
                'in:Ajibarang,Banyumas,Baturraden,Cilongok,Gumelar,Jatilawang,Kalibagor,Karanglewas,Kebasen,Kedungbanteng,Kembaran,Kemranjen,Lumbir,Patikraja,Pekuncen,Purwojati,Purwokerto Barat,Purwokerto Selatan,Purwokerto Timur,Purwokerto Utara,Rawalo,Sokaraja,Somagede,Sumbang,Sumpiuh,Tambak,Wangon',
            ],
            'desa_kelurahan' => 'nullable|string|max:255',
            'waktu_kejadian' => 'required|date',
            'deskripsi' => 'required|string',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
        ]);

        // Membuat kode laporan unik.
        do {
            $kodeLaporan = 'KARHUTLA-' . strtoupper(Str::random(8));
        } while (
            LaporanKarhutla::where('kode_laporan', $kodeLaporan)->exists()
        );

        // Menyimpan foto jika tersedia.
        $foto = null;

        if ($request->hasFile('foto')) {
            $foto = $request->file('foto')
                ->store('laporan-karhutla', 'public');
        }

        // Menyimpan data laporan.
        $laporan = LaporanKarhutla::create([
            'kode_laporan' => $kodeLaporan,
            'lokasi' => $validated['lokasi'],
            'kecamatan' => $validated['kecamatan'],
            'desa_kelurahan' => $validated['desa_kelurahan'] ?? null,
            'waktu_kejadian' => $validated['waktu_kejadian'],
            'deskripsi' => $validated['deskripsi'],
            'foto' => $foto,
            'status' => 'Menunggu',
            'latitude' => $validated['latitude'],
            'longitude' => $validated['longitude'],
        ]);

        return redirect()
            ->route('laporan.cekStatus')
            ->with('success', 'Laporan berhasil dikirim!')
            ->with('kode_laporan', $laporan->kode_laporan);
    }

    /**
     * Menampilkan halaman pengecekan status laporan.
     */
    public function cekStatus()
    {
        return view('laporan.cek-status');
    }

    /**
     * Memproses pencarian status laporan.
     */
    public function hasilStatus(Request $request)
    {
        $request->validate([
            'kode_laporan' => 'required|string',
        ]);

        $laporan = LaporanKarhutla::where(
            'kode_laporan',
            strtoupper(trim($request->kode_laporan))
        )->first();

        if (!$laporan) {
            return back()
                ->withInput()
                ->with('error', 'Kode laporan tidak ditemukan.');
        }

        return view('laporan.hasil-status', compact('laporan'));
    }

    /**
     * Menampilkan daftar laporan karhutla.
     * Mendukung PBI-035: Filter Data Laporan.
     */
    public function index(Request $request)
    {
        // Menentukan mode halaman.
        $mode = $request->query('mode') === 'verifikasi'
            ? 'verifikasi'
            : 'daftar';

        // Query utama laporan.
        $query = LaporanKarhutla::query();

        // ==========================================
        // 1. FILTER PENCARIAN
        // ==========================================

        if ($request->filled('q')) {
            $keyword = trim($request->q);

            $query->where(function ($q) use ($keyword) {
                $q->where('kode_laporan', 'like', "%{$keyword}%")
                    ->orWhere('lokasi', 'like', "%{$keyword}%")
                    ->orWhere('deskripsi', 'like', "%{$keyword}%");
            });
        }

        // ==========================================
        // 2. FILTER STATUS VERIFIKASI
        // ==========================================

        $statusFilter = $request->query('status', 'semua');

        if ($statusFilter !== 'semua' && $statusFilter !== '') {
            if (in_array($statusFilter, ['Terverifikasi', 'Disetujui'], true)) {
                $query->whereIn('status', [
                    'Terverifikasi',
                    'Disetujui',
                ]);
            } else {
                $query->where('status', $statusFilter);
            }
        }

        // ==========================================
        // 3. FILTER PBI-035
        // Hanya untuk halaman daftar laporan.
        // ==========================================

        if ($mode === 'daftar') {

            // Filter tanggal mulai.
            if ($request->filled('tanggal_mulai')) {
                $query->whereDate(
                    'waktu_kejadian',
                    '>=',
                    $request->tanggal_mulai
                );
            }

            // Filter tanggal akhir.
            if ($request->filled('tanggal_akhir')) {
                $query->whereDate(
                    'waktu_kejadian',
                    '<=',
                    $request->tanggal_akhir
                );
            }

            // Filter kecamatan.
            if (
                $request->filled('kecamatan') &&
                $request->kecamatan !== 'semua'
            ) {
                $query->where(
                    'kecamatan',
                    $request->kecamatan
                );
            }

            // Filter status penanganan terbaru.
            if (
                $request->filled('status_penanganan') &&
                $request->status_penanganan !== 'semua'
            ) {
                $statusPenanganan = $request->status_penanganan;

                $query->whereIn('id', function ($subquery) use ($statusPenanganan) {

                    $subquery->select('tl.laporan_karhutla_id')
                        ->from('tindak_lanjut_laporan as tl')
                        ->whereNotNull('tl.status_penanganan')
                        ->where(
                            'tl.status_penanganan',
                            $statusPenanganan
                        )
                        ->whereRaw(
                            'tl.id = (
                                SELECT t2.id
                                FROM tindak_lanjut_laporan AS t2
                                WHERE t2.laporan_karhutla_id = tl.laporan_karhutla_id
                                AND t2.status_penanganan IS NOT NULL
                                ORDER BY
                                    t2.waktu_pembaruan DESC,
                                    t2.id DESC
                                LIMIT 1
                            )'
                        );
                });
            }
        }

        // ==========================================
        // 4. MENGAMBIL DATA LAPORAN
        // ==========================================

        $laporans = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        // ==========================================
        // 5. RINGKASAN DATA LAPORAN
        // ==========================================

        $ringkasan = [
            'total' => LaporanKarhutla::count(),

            'menunggu' => LaporanKarhutla::where(
                'status',
                'Menunggu'
            )->count(),

            'terverifikasi' => LaporanKarhutla::whereIn(
                'status',
                ['Terverifikasi', 'Disetujui']
            )->count(),

            'tidak_terverifikasi' => LaporanKarhutla::where(
                'status',
                'Tidak Terverifikasi'
            )->count(),
        ];

        // ==========================================
        // 6. DAFTAR KECAMATAN
        // ==========================================

        $pathGeoJson = public_path('geojson/banyumas.geojson');

        $daftarKecamatan = collect();

        if (file_exists($pathGeoJson)) {
            $geoJson = json_decode(
                file_get_contents($pathGeoJson),
                true
            );

            $daftarKecamatan = collect($geoJson['features'] ?? [])
                ->map(function ($feature) {
                    return data_get($feature, 'properties.WADMKC');
                })
                ->filter()
                ->unique()
                ->sort()
                ->values();
        }

        // ==========================================
        // 7. RESPONS API
        // ==========================================

        if ($request->wantsJson() || $request->is('api/*')) {
            return response()->json([
                'success' => true,
                'message' => 'Daftar laporan karhutla berhasil diambil.',
                'ringkasan' => $ringkasan,
                'data' => $laporans,
            ]);
        }

        // Menampilkan halaman laporan.
        return view('laporan.index', compact(
            'laporans',
            'ringkasan',
            'mode',
            'statusFilter',
            'daftarKecamatan'
        ));
    }

    /**
     * PBI-036: Menampilkan rekapitulasi laporan untuk dicetak / disimpan sebagai PDF.
     */
    public function cetakRekapitulasi(Request $request)
    {
        $laporans = $this->queryRekapitulasiPbi036($request)
            ->orderByDesc('waktu_kejadian')
            ->orderByDesc('id')
            ->get();

        $totalLuasTerdampak = $laporans->sum(function ($laporan) {
            preg_match('/-?\d+(?:[.,]\d+)?/', (string) $laporan->estimasi_luas_terdampak, $hasil);

            return isset($hasil[0])
                ? (float) str_replace(',', '.', $hasil[0])
                : 0;
        });

        $rekapBulanan = $laporans
            ->filter(fn ($laporan) => !empty($laporan->waktu_kejadian))
            ->groupBy(fn ($laporan) => \Carbon\Carbon::parse($laporan->waktu_kejadian)->format('Y-m'))
            ->map(function ($items, $periode) {
                $luas = $items->sum(function ($laporan) {
                    preg_match('/-?\d+(?:[.,]\d+)?/', (string) $laporan->estimasi_luas_terdampak, $hasil);

                    return isset($hasil[0])
                        ? (float) str_replace(',', '.', $hasil[0])
                        : 0;
                });

                return [
                    'periode' => \Carbon\Carbon::createFromFormat('Y-m', $periode)->translatedFormat('F Y'),
                    'jumlah' => $items->count(),
                    'luas' => $luas,
                ];
            })
            ->sortKeys()
            ->values();

        return view('laporan.cetak', [
            'laporans' => $laporans,
            'rekapBulanan' => $rekapBulanan,
            'totalKejadian' => $laporans->count(),
            'totalLuasTerdampak' => $totalLuasTerdampak,
            'filter' => $request->only([
                'q', 'status', 'tanggal_mulai', 'tanggal_akhir',
                'kecamatan', 'status_penanganan',
            ]),
        ]);
    }

    /**
     * PBI-036: Mengunduh data laporan dalam CSV yang kompatibel dengan Microsoft Excel.
     */
    public function unduhRekapitulasiExcel(Request $request)
    {
        $laporans = $this->queryRekapitulasiPbi036($request)
            ->orderByDesc('waktu_kejadian')
            ->orderByDesc('id')
            ->get();

        $namaFile = 'rekapitulasi-karhutla-' . now()->format('Ymd-His') . '.csv';

        return response()->streamDownload(function () use ($laporans) {
            $output = fopen('php://output', 'w');

            // BOM UTF-8 agar karakter Indonesia terbaca dengan baik di Excel.
            fwrite($output, "\xEF\xBB\xBF");

            fputcsv($output, [
                'No',
                'Kode Laporan',
                'Lokasi Kejadian',
                'Kecamatan',
                'Desa/Kelurahan',
                'Waktu Kejadian',
                'Deskripsi',
                'Estimasi Luas Terdampak',
                'Status Verifikasi',
                'Status Penanganan Terbaru',
            ], ';');

            foreach ($laporans as $index => $laporan) {
                fputcsv($output, [
                    $index + 1,
                    $laporan->kode_laporan,
                    $laporan->lokasi,
                    $laporan->kecamatan,
                    $laporan->desa_kelurahan,
                    $laporan->waktu_kejadian,
                    $laporan->deskripsi,
                    $laporan->estimasi_luas_terdampak,
                    $laporan->status,
                    $laporan->status_penanganan_terbaru,
                ], ';');
            }

            fclose($output);
        }, $namaFile, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * Query bersama PBI-036 agar hasil cetak dan unduhan mengikuti filter PBI-035.
     */
    private function queryRekapitulasiPbi036(Request $request)
    {
        $query = LaporanKarhutla::query()
            ->select('laporan_karhutla.*')
            ->addSelect([
                'status_penanganan_terbaru' => TindakLanjutLaporan::query()
                    ->select('status_penanganan')
                    ->whereColumn(
                        'tindak_lanjut_laporan.laporan_karhutla_id',
                        'laporan_karhutla.id'
                    )
                    ->whereNotNull('status_penanganan')
                    ->orderByDesc('waktu_pembaruan')
                    ->orderByDesc('id')
                    ->limit(1),
            ]);

        if ($request->filled('q')) {
            $keyword = trim($request->q);

            $query->where(function ($q) use ($keyword) {
                $q->where('kode_laporan', 'like', "%{$keyword}%")
                    ->orWhere('lokasi', 'like', "%{$keyword}%")
                    ->orWhere('deskripsi', 'like', "%{$keyword}%");
            });
        }

        $statusFilter = $request->query('status', 'semua');

        if ($statusFilter !== 'semua' && $statusFilter !== '') {
            if (in_array($statusFilter, ['Terverifikasi', 'Disetujui'], true)) {
                $query->whereIn('status', ['Terverifikasi', 'Disetujui']);
            } else {
                $query->where('status', $statusFilter);
            }
        }

        if ($request->filled('tanggal_mulai')) {
            $query->whereDate('waktu_kejadian', '>=', $request->tanggal_mulai);
        }

        if ($request->filled('tanggal_akhir')) {
            $query->whereDate('waktu_kejadian', '<=', $request->tanggal_akhir);
        }

        if ($request->filled('kecamatan') && $request->kecamatan !== 'semua') {
            $query->where('kecamatan', $request->kecamatan);
        }

        if ($request->filled('status_penanganan') && $request->status_penanganan !== 'semua') {
            $statusPenanganan = $request->status_penanganan;

            $query->whereIn('laporan_karhutla.id', function ($subquery) use ($statusPenanganan) {
                $subquery->select('tl.laporan_karhutla_id')
                    ->from('tindak_lanjut_laporan as tl')
                    ->where('tl.status_penanganan', $statusPenanganan)
                    ->whereNotNull('tl.status_penanganan')
                    ->whereRaw('tl.id = (
                        SELECT t2.id
                        FROM tindak_lanjut_laporan AS t2
                        WHERE t2.laporan_karhutla_id = tl.laporan_karhutla_id
                        AND t2.status_penanganan IS NOT NULL
                        ORDER BY t2.waktu_pembaruan DESC, t2.id DESC
                        LIMIT 1
                    )');
            });
        }

        return $query;
    }

    /**
     * Menampilkan rincian detail laporan.
     */
    public function show(Request $request, $id)
    {
        $laporan = LaporanKarhutla::findOrFail($id);

        if ($request->wantsJson() || $request->is('api/*')) {
            return response()->json([
                'success' => true,
                'message' => 'Detail laporan berhasil diambil.',
                'data' => $laporan,
            ]);
        }

        // Hanya Pusdalops yang dapat melakukan verifikasi.
        $bisaVerifikasi = auth()->check()
            && auth()->user()->role === 'pusdalops';

        return view('laporan.show', compact(
            'laporan',
            'bisaVerifikasi'
        ));
    }

    /**
     * Menyetujui atau memverifikasi laporan.
     */
    public function setujui(Request $request, $id)
    {
        if (
            !auth()->check() ||
            auth()->user()->role !== 'pusdalops'
        ) {
            abort(
                403,
                'Akses ditolak. Tombol ini hanya dapat digunakan oleh Petugas BPBD Pusdalops.'
            );
        }

        $laporan = LaporanKarhutla::findOrFail($id);
        $namaPetugas = auth()->user()->name;

        // Mencatat riwayat perubahan status.
        $riwayat = $laporan->riwayat_status ?? [];

        $riwayat[] = [
            'status_sebelumnya' => $laporan->status,
            'status_baru' => 'Terverifikasi',
            'diubah_oleh' => $namaPetugas,
            'alasan_penolakan' => null,
            'waktu' => now()->format('d-m-Y H:i') . ' WIB',
            'timestamp' => now()->toIso8601String(),
        ];

        $laporan->update([
            'status' => 'Terverifikasi',
            'riwayat_status' => $riwayat,
            'diubah_oleh' => $namaPetugas,
            'diubah_pada' => now(),
        ]);

        return redirect()
            ->route('laporan.show', $laporan->id)
            ->with(
                'success',
                'Laporan berhasil diverifikasi / disetujui.'
            );
    }

    /**
     * Menolak laporan dengan alasan penolakan wajib.
     */
    public function tolak(Request $request, $id)
    {
        if (
            !auth()->check() ||
            auth()->user()->role !== 'pusdalops'
        ) {
            abort(
                403,
                'Akses ditolak. Tombol ini hanya dapat digunakan oleh Petugas BPBD Pusdalops.'
            );
        }

        $request->validate([
            'alasan_penolakan' => 'required|string|min:5|max:1000',
        ], [
            'alasan_penolakan.required' =>
                'Alasan penolakan wajib diisi sebelum menyimpan keputusan penolakan.',
            'alasan_penolakan.min' =>
                'Alasan penolakan minimal 5 karakter.',
        ]);

        $laporan = LaporanKarhutla::findOrFail($id);
        $namaPetugas = auth()->user()->name;
        $alasan = trim($request->alasan_penolakan);

        // Mencatat riwayat perubahan status.
        $riwayat = $laporan->riwayat_status ?? [];

        $riwayat[] = [
            'status_sebelumnya' => $laporan->status,
            'status_baru' => 'Tidak Terverifikasi',
            'diubah_oleh' => $namaPetugas,
            'alasan_penolakan' => $alasan,
            'waktu' => now()->format('d-m-Y H:i') . ' WIB',
            'timestamp' => now()->toIso8601String(),
        ];

        $laporan->update([
            'status' => 'Tidak Terverifikasi',
            'alasan_penolakan' => $alasan,
            'riwayat_status' => $riwayat,
            'diubah_oleh' => $namaPetugas,
            'diubah_pada' => now(),
        ]);

        return redirect()
            ->route('laporan.show', $laporan->id)
            ->with(
                'success',
                'Laporan berhasil ditandai Tidak Terverifikasi dan alasan penolakan telah disimpan.'
            );
    }

    /**
     * Memperbarui alasan penolakan laporan.
     */
    public function perbaruiAlasan(Request $request, $id)
    {
        if (
            !auth()->check() ||
            auth()->user()->role !== 'pusdalops'
        ) {
            abort(403, 'Akses ditolak.');
        }

        $request->validate([
            'alasan_penolakan' => 'required|string|min:5|max:1000',
        ], [
            'alasan_penolakan.required' =>
                'Alasan penolakan tidak boleh kosong.',
        ]);

        $laporan = LaporanKarhutla::findOrFail($id);
        $namaPetugas = auth()->user()->name;
        $alasanBaru = trim($request->alasan_penolakan);

        // Mencatat riwayat pembaruan alasan.
        $riwayat = $laporan->riwayat_status ?? [];

        $riwayat[] = [
            'status_sebelumnya' => 'Tidak Terverifikasi',
            'status_baru' => 'Tidak Terverifikasi (Pembaruan Alasan)',
            'diubah_oleh' => $namaPetugas,
            'alasan_penolakan' => $alasanBaru,
            'waktu' => now()->format('d-m-Y H:i') . ' WIB',
            'timestamp' => now()->toIso8601String(),
        ];

        $laporan->update([
            'alasan_penolakan' => $alasanBaru,
            'riwayat_status' => $riwayat,
            'diubah_oleh' => $namaPetugas,
            'diubah_pada' => now(),
        ]);

        return redirect()
            ->route('laporan.show', $laporan->id)
            ->with(
                'success',
                'Alasan penolakan berhasil diperbarui.'
            );
    }

    /**
     * API untuk mengambil daftar laporan.
     */
    public function apiIndex(Request $request)
    {
        return $this->index($request);
    }

    /**
     * API untuk mengambil detail laporan.
     */
    public function apiShow(Request $request, $id)
    {
        return $this->show($request, $id);
    }
}
