<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Pasien extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama', 'nik', 'umur', 'alamat', 'tgl_lahir',
        
        'kategori', 'sub_kategori','pembayaran', 'harga',
        
        'suhu_tensi', 'obat', 'diagnosa','pengobatan',
        
        'no_reg', 'nama_suami', 'nama_ayah','tgl_partus', 'jam_partus', 'jk', 'bb_pb_lk', 'as_score', 'tgl_keluar',
        
        'bb', 'tb', 'jenis_imunisasi',
        
        'kunjungan_ke', 'tgl_kunjungan_ulang', 
    ];

    /**
     * Relasi: Satu pasien bisa memiliki banyak rekam medis.
     */
    public function rekamMedis() 
    {
        return $this->hasMany(RekamMedis::class);
    }
}