<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TindakLanjutLaporan extends Model
{
    protected $table = 'tindak_lanjut_laporan';

    protected $fillable = [
        'laporan_karhutla_id',
        'user_id',
        'catatan',
    ];

    public function laporan(): BelongsTo
    {
        return $this->belongsTo(LaporanKarhutla::class, 'laporan_karhutla_id');
    }

    public function petugas(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
