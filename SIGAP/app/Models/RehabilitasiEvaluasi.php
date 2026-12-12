<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RehabilitasiEvaluasi extends Model
{
    protected $table = 'rehabilitasi_evaluasi';

    protected $fillable = ['rehabilitasi_id', 'persentase_progres', 'status', 'catatan_evaluasi', 'user_id'];

    public function rehabilitasi()
    {
        return $this->belongsTo(Rehabilitasi::class, 'rehabilitasi_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
