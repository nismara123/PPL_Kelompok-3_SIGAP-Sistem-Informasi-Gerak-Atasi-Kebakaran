<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HasilPenanganan extends Model
{
    protected $table = 'hasil_penanganan';

    protected $fillable = [
        'laporan_karhutla_id',
        'koordinasi_damkar_id',
        'petugas_damkar_id',
        'tanggal_penanganan',
        'hasil_penanganan',
        'catatan',
        'foto',
    ];

    protected $casts = [
        'tanggal_penanganan' => 'datetime',
    ];

    // Relasi ke laporan kebakaran
    public function laporan(): BelongsTo
    {
        return $this->belongsTo(
            LaporanKarhutla::class,
            'laporan_karhutla_id'
        );
    }

    // Relasi ke koordinasi Damkar
    public function koordinasiDamkar(): BelongsTo
    {
        return $this->belongsTo(
            KoordinasiDamkar::class,
            'koordinasi_damkar_id'
        );
    }

    // Relasi ke petugas Damkar
    public function petugasDamkar(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'petugas_damkar_id'
        );
    }
}
