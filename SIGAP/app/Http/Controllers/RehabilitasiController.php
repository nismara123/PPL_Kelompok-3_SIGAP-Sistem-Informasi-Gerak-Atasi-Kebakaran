<?php

namespace App\Http\Controllers;

use App\Models\KerusakanLahan;
use App\Models\LaporanKarhutla;
use App\Models\Rehabilitasi;
use App\Models\RehabilitasiFoto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class RehabilitasiController extends Controller
{
    // rr = BPBD Divisi RR (kelola), pusdalops = BPBD Pusdalops (lihat saja)
    private function izinkan(array $roles): void
    {
        abort_unless(
            in_array(auth()->user()->role ?? null, $roles, true),
            403,
            'Anda tidak memiliki akses ke halaman ini.'
        );
    }

    public function index(Request $request)
    {
        $this->izinkan(['rr', 'pusdalops']);

        $data = Rehabilitasi::with(['kerusakanLahan.wilayah', 'laporan'])
            ->withCount('foto')
            ->when($request->q, fn ($q, $v) => $q->where(function ($w) use ($v) {
                $w->where('lokasi', 'like', "%{$v}%")->orWhere('jenis_kegiatan', 'like', "%{$v}%");
            }))
            ->when($request->status, fn ($q, $v) => $q->where('status', $v))
            ->latest('tanggal_pelaksanaan')
            ->paginate(10)
            ->withQueryString();

        return view('rehabilitasi.index', [
            'data' => $data,
            'statusList' => Rehabilitasi::STATUS,
            'bisaKelola' => auth()->user()->role === 'rr',
            'stat' => [
                'total' => Rehabilitasi::count(),
                'berlangsung' => Rehabilitasi::where('status', 'Berlangsung')->count(),
                'selesai' => Rehabilitasi::where('status', 'Selesai')->count(),
            ],
        ]);
    }

    // PBI-028: form pencatatan rencana & kegiatan rehabilitasi
    public function create()
    {
        $this->izinkan(['rr']);

        return view('rehabilitasi.create', $this->dataForm());
    }

    public function store(Request $request)
    {
        $this->izinkan(['rr']);

        $validated = $request->validate([
            'kerusakan_lahan_id' => ['nullable', 'required_without:laporan_karhutla_id', 'exists:kerusakan_lahan,id'],
            'laporan_karhutla_id' => ['nullable', 'required_without:kerusakan_lahan_id', 'exists:laporan_karhutla,id'],
            'jenis_kegiatan' => ['required', Rule::in(Rehabilitasi::JENIS)],
            'lokasi' => ['required', 'string', 'max:255'],
            'tanggal_pelaksanaan' => ['required', 'date'],
            'deskripsi' => ['nullable', 'string', 'max:2000'],
        ], [
            'kerusakan_lahan_id.required_without' => 'Pilih data lahan terdampak atau data kejadian karhutla.',
            'laporan_karhutla_id.required_without' => 'Pilih data kejadian karhutla atau data lahan terdampak.',
            'jenis_kegiatan.required' => 'Jenis kegiatan rehabilitasi wajib dipilih.',
            'jenis_kegiatan.in' => 'Jenis kegiatan tidak valid.',
            'lokasi.required' => 'Lokasi wajib diisi.',
            'tanggal_pelaksanaan.required' => 'Tanggal pelaksanaan wajib diisi.',
            'tanggal_pelaksanaan.date' => 'Tanggal pelaksanaan tidak valid.',
        ]);

        $validated['user_id'] = auth()->id();

        $rehab = Rehabilitasi::create($validated);

        return redirect()->route('rehabilitasi.show', $rehab)
            ->with('success', 'Kegiatan rehabilitasi lahan berhasil disimpan.');
    }

    public function show(Rehabilitasi $rehabilitasi)
    {
        $this->izinkan(['rr', 'pusdalops']);

        $rehabilitasi->load(['kerusakanLahan.wilayah', 'laporan', 'user', 'foto', 'evaluasi.user']);

        return view('rehabilitasi.show', [
            'item' => $rehabilitasi,
            'statusList' => Rehabilitasi::STATUS,
            'bisaKelola' => auth()->user()->role === 'rr',
        ]);
    }

    // PBI-029: unggah foto dokumentasi (validasi format & ukuran)
    public function unggahFoto(Request $request, Rehabilitasi $rehabilitasi)
    {
        $this->izinkan(['rr']);

        $request->validate([
            'foto' => ['required', 'array', 'min:1', 'max:10'],
            'foto.*' => ['required', 'file', 'mimes:jpg,jpeg,png', 'max:2048'],
            'keterangan' => ['nullable', 'string', 'max:255'],
        ], [
            'foto.required' => 'Pilih minimal satu file foto.',
            'foto.max' => 'Maksimal 10 foto dalam satu kali unggah.',
            'foto.*.mimes' => 'Format foto harus JPG, JPEG, atau PNG.',
            'foto.*.max' => 'Ukuran setiap foto maksimal 2 MB.',
            'foto.*.file' => 'File yang diunggah tidak valid.',
        ]);

        foreach ($request->file('foto') as $file) {
            $rehabilitasi->foto()->create([
                'path' => $file->store('dokumentasi-rehabilitasi', 'public'),
                'nama_asli' => $file->getClientOriginalName(),
                'keterangan' => $request->keterangan,
                'user_id' => auth()->id(),
            ]);
        }

        return back()->with('success', 'Foto dokumentasi berhasil diunggah.');
    }

    public function hapusFoto(Rehabilitasi $rehabilitasi, RehabilitasiFoto $foto)
    {
        $this->izinkan(['rr']);
        abort_unless($foto->rehabilitasi_id === $rehabilitasi->id, 404);

        Storage::disk('public')->delete($foto->path);
        $foto->delete();

        return back()->with('success', 'Foto dokumentasi berhasil dihapus.');
    }

    // PBI-030: perbarui progres + catatan evaluasi (riwayat tersimpan)
    public function perbaruiProgres(Request $request, Rehabilitasi $rehabilitasi)
    {
        $this->izinkan(['rr']);

        $validated = $request->validate([
            'persentase_progres' => ['required', 'integer', 'between:0,100'],
            'status' => ['required', Rule::in(Rehabilitasi::STATUS)],
            'catatan_evaluasi' => ['nullable', 'string', 'max:2000'],
        ], [
            'persentase_progres.required' => 'Persentase progres wajib diisi.',
            'persentase_progres.integer' => 'Persentase progres harus berupa angka bulat.',
            'persentase_progres.between' => 'Persentase progres harus antara 0 sampai 100.',
            'status.required' => 'Status pemulihan wajib dipilih.',
            'status.in' => 'Status pemulihan tidak valid.',
        ]);

        // Konsistensi: 100% = Selesai
        if ((int) $validated['persentase_progres'] === 100) {
            $validated['status'] = 'Selesai';
        } elseif ($validated['status'] === 'Selesai') {
            return back()->withInput()->withErrors([
                'status' => 'Status "Selesai" hanya dapat dipilih jika progres 100%.',
            ]);
        }

        DB::transaction(function () use ($rehabilitasi, $validated) {
            $rehabilitasi->update([
                'persentase_progres' => $validated['persentase_progres'],
                'status' => $validated['status'],
            ]);

            $rehabilitasi->evaluasi()->create($validated + ['user_id' => auth()->id()]);
        });

        return back()->with('success', 'Progres dan evaluasi pemulihan lahan berhasil diperbarui.');
    }

    private function dataForm(): array
    {
        return [
            'lahanList' => KerusakanLahan::with('wilayah')->latest('tanggal_pencatatan')->get(),
            'laporanList' => LaporanKarhutla::whereIn('status', ['Terverifikasi', 'Disetujui'])->latest()->get(),
            'jenisList' => Rehabilitasi::JENIS,
        ];
    }
}
