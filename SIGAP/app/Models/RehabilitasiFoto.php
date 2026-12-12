<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RehabilitasiFoto extends Model
{
    protected $table = 'rehabilitasi_foto';

    protected $fillable = ['rehabilitasi_id', 'path', 'nama_asli', 'keterangan', 'user_id'];

    public function rehabilitasi()
    {
        return $this->belongsTo(Rehabilitasi::class, 'rehabilitasi_id');
    }

    public function getUrlAttribute(): string
    {
        // asset() mengikuti alamat akses saat ini (aman untuk XAMPP di subfolder)
        return asset('storage/' . $this->path);
    }
}
