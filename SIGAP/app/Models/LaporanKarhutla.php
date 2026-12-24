<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LaporanKarhutla extends Model
{
      protected $table = 'laporan_karhutla';

    protected $fillable = [
        'kode_laporan',
        'lokasi',
        'kecamatan',
        'desa_kelurahan',
        'latitude',
        'longitude',
        'waktu_kejadian',
        'deskripsi',
        'foto',
        'status',
        'alasan_penolakan',
        'riwayat_status',
        'diubah_oleh',
        'diubah_pada',
        'tingkat_risiko',
        'prioritas_penanganan',
        'estimasi_luas_terdampak',
        'potensi_bahaya',
        'catatan_penilaian',
        'dinilai_oleh',
        'dinilai_pada',
        'riwayat_penilaian',
    ];

    protected $casts = [
        'latitude' => 'decimal:7',
        'longitude' => 'decimal:7',
        'waktu_kejadian' => 'datetime',
        'diubah_pada' => 'datetime',
        'dinilai_pada' => 'datetime',
        'riwayat_status' => 'array',
        'riwayat_penilaian' => 'array',
    ];

    const STATUS_MENUNGGU = 'Menunggu';
    const STATUS_TERVERIFIKASI = 'Terverifikasi';
    const STATUS_TIDAK_TERVERIFIKASI = 'Tidak Terverifikasi';

    public static $daftarStatus = [
        self::STATUS_MENUNGGU => 'Menunggu Verifikasi',
        self::STATUS_TERVERIFIKASI => 'Terverifikasi',
        self::STATUS_TIDAK_TERVERIFIKASI => 'Tidak Terverifikasi',
    ];

    public function getBadgeTingkatRisikoAttribute(): string
    {
        return match ($this->tingkat_risiko) {
            'Kritis' => 'bg-danger text-white',
            'Tinggi' => 'bg-warning text-dark',
            'Sedang' => 'bg-info text-dark',
            'Rendah' => 'bg-success text-white',
            default => 'bg-secondary text-white',
        };
    }

    public function getBadgePrioritasAttribute(): string
    {
        return match ($this->prioritas_penanganan) {
            'Darurat' => 'bg-danger text-white',
            'Tinggi' => 'bg-warning text-dark',
            'Sedang' => 'bg-info text-dark',
            'Rendah' => 'bg-success text-white',
            default => 'bg-secondary text-white',
        };
    }

    public function tindakLanjut()
    {
        return $this->hasMany(TindakLanjutLaporan::class, 'laporan_karhutla_id')->latest();
    }
}
