<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InfaqGedung extends Model
{
    protected $table = 'infaq_gedung';
    protected $fillable = [
        'paket', 
        'nominal_buku',
        'nominal_kbm',
        'nominal_kegiatan',
        'pendaftaran',
        'seragam',
        'pangkal',
        'infaq',
        'nominal_total',
        'jumlah_angsuran',
        'nominal_per_angsuran'
    ];

    public function siswa()
    {
        return $this->hasMany(Siswa::class, 'id_infaq_gedung');
    }
}