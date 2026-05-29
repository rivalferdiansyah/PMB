<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RekamMedis extends Model
{
    protected $fillable = ['pasien_id', 'tgl_periksa', 'keluhan', 'diagnosa', 'tindakan', 'keterangan'];

    // Relasi: Rekam medis ini miliknya si pasien
    public function pasien() {
        return $this->belongsTo(Pasien::class);
    }
}
