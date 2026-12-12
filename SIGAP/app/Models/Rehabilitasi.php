<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rehabilitasi extends Model
{
    protected $table = 'rehabilitasi';

    public const JENIS = [
        'Penanaman kembali (reboisasi)',
        'Pembasahan / pembasahan ulang lahan gambut',
        'Pembuatan sekat kanal',
        'Pembersihan lahan',
        'Pemulihan lahan pertanian',
        'Pemantauan pasca rehabilitasi',
    ];

    public const STATUS = ['Direncanakan', 'Berlangsung', 'Selesai'];

    protected $fillable = [
        'kerusakan_lahan_id', 'laporan_karhutla_id', 'jenis_kegiatan', 'lokasi',
        'tanggal_pelaksanaan', 'deskripsi', 'persentase_progres', 'status', 'user_id',
    ];

    protected $casts = ['tanggal_pelaksanaan' => 'date'];

    public function kerusakanLahan()
    {
        return $this->belongsTo(KerusakanLahan::class, 'kerusakan_lahan_id');
    }

    public function laporan()
    {
        return $this->belongsTo(LaporanKarhutla::class, 'laporan_karhutla_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function foto()
    {
        return $this->hasMany(RehabilitasiFoto::class, 'rehabilitasi_id')->latest();
    }

    public function evaluasi()
    {
        return $this->hasMany(RehabilitasiEvaluasi::class, 'rehabilitasi_id')->latest();
    }

    public function getBadgeStatusAttribute(): string
    {
        return match ($this->status) {
            'Selesai' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            'Berlangsung' => 'bg-amber-50 text-amber-700 border-amber-200',
            default => 'bg-slate-100 text-slate-600 border-slate-200',
        };
    }
}
