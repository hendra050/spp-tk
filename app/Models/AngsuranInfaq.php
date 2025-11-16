<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AngsuranInfaq extends Model
{
    protected $table = 'angsuran_infaq';
    protected $fillable = [
        'id_siswa', 'angsuran_ke', 'jumlah_bayar', 'tgl_bayar', 'tahun_ajaran', 'semester'
    ];

    protected $casts = [
        'tgl_bayar' => 'date'
    ];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'id_siswa');
    }

    public function infaqGedung()
    {
        return $this->hasOneThrough(
            InfaqGedung::class,
            Siswa::class,
            'id', // Foreign key on siswa table
            'id', // Foreign key on infaq_gedung table
            'id_siswa', // Local key on angsuran_infaq table
            'id_infaq_gedung' // Local key on siswa table
        );
    }

    // Scope untuk tahun ajaran tertentu
    public function scopeTahunAjaran($query, $tahun_ajaran)
    {
        return $query->where('tahun_ajaran', $tahun_ajaran);
    }

    // Method untuk mendapatkan tahun ajaran aktif
    public static function getTahunAjaranAktif()
    {
        $bulan = date('n');
        $tahun = date('Y');
        
        if ($bulan >= 6) {
            return $tahun . '/' . ($tahun + 1);
        } else {
            return ($tahun - 1) . '/' . $tahun;
        }
    }

    // Method untuk mendapatkan semester aktif
    public static function getSemesterAktif()
    {
        $bulan = date('n');
        return ($bulan >= 1 && $bulan <= 6) ? 'genap' : 'ganjil';
    }

    // Method untuk mendapatkan list tahun ajaran yang tersedia
    public static function getListTahunAjaran()
    {
        return self::select('tahun_ajaran')
            ->distinct()
            ->orderBy('tahun_ajaran', 'desc')
            ->pluck('tahun_ajaran');
    }

    // Method untuk generate list tahun ajaran (opsional)
    public static function generateTahunAjaran($start = 2020)
    {
        $currentYear = date('Y');
        $tahunAjaran = [];
        
        for ($year = $start; $year <= $currentYear; $year++) {
            $tahunAjaran[] = $year . '/' . ($year + 1);
        }
        
        return array_reverse($tahunAjaran);
    }
}