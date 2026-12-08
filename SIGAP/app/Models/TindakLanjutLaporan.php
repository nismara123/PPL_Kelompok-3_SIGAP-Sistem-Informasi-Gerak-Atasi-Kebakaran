<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TindakLanjutLaporan extends Model
{
    protected $table = 'tindak_lanjut_laporan';

    public const STATUS_MENUJU_LOKASI = 'Menuju Lokasi';
    public const STATUS_PROSES_PEMADAMAN = 'Proses Pemadaman';
    public const STATUS_PENDINGINAN = 'Pendinginan';
    public const STATUS_SELESAI = 'Selesai';

    public const DAFTAR_STATUS_PENANGANAN = [
        self::STATUS_MENUJU_LOKASI,
        self::STATUS_PROSES_PEMADAMAN,
        self::STATUS_PENDINGINAN,
        self::STATUS_SELESAI,
    ];

    protected $fillable = [
        'laporan_karhutla_id',
        'user_id',
        'catatan',
        'status_penanganan',
        'waktu_pembaruan',
    ];

    protected function casts(): array
    {
        return [
            'waktu_pembaruan' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (TindakLanjutLaporan $tindakLanjut): void {
            if ($tindakLanjut->status_penanganan !== null && $tindakLanjut->waktu_pembaruan === null) {
                $tindakLanjut->waktu_pembaruan = now();
            }
        });
    }

    public function laporan(): BelongsTo
    {
        return $this->belongsTo(LaporanKarhutla::class, 'laporan_karhutla_id');
    }

    public function petugas(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
