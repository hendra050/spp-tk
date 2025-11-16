<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pembayaran;
use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\User;
use Carbon\Carbon;

class TunggakanController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        // Filter parameter
        $selectedMonth = $request->get('month', date('m'));
        $selectedYear = $request->get('year', date('Y'));
        $selectedKelas = $request->get('kelas', 'all');
        $selectedJenjang = $request->get('jenjang', 'all');

        // Data untuk dropdown filter
        $months = [
            '01' => 'Januari', '02' => 'Februari', '03' => 'Maret', 
            '04' => 'April', '05' => 'Mei', '06' => 'Juni',
            '07' => 'Juli', '08' => 'Agustus', '09' => 'September',
            '10' => 'Oktober', '11' => 'November', '12' => 'Desember'
        ];

        $currentYear = date('Y');
        $years = range(2024, $currentYear + 1);

        // Ambil data jenjang unik dari database
        $jenjangList = Kelas::distinct()->whereNotNull('jenjang')->pluck('jenjang');

        $currentMonthName = $months[$selectedMonth];

        // Get only classes that have students
        $kelasQuery = Kelas::whereHas('siswa')->with(['siswa']);
        
        // Filter jenjang
        if ($selectedJenjang !== 'all') {
            $kelasQuery->where('jenjang', $selectedJenjang);
        }
        
        // Filter kelas
        if ($selectedKelas !== 'all') {
            $kelasQuery->where('id', $selectedKelas);
        }

        $kelasList = $kelasQuery->get();
        
        // Data tunggakan per kelas
        $tunggakanPerKelas = [];

        foreach ($kelasList as $kelas) {
            // Skip kelas yang tidak memiliki siswa
            if ($kelas->siswa->count() == 0) {
                continue;
            }

            // Hitung siswa yang belum bayar
            $paidStudents = Pembayaran::whereHas('siswa', function($query) use ($kelas) {
                $query->where('id_kelas', $kelas->id);
            })
            ->where('bulan', strtolower($currentMonthName))
            ->where('tahun', $selectedYear)
            ->pluck('id_siswa');

            $unpaidStudents = $kelas->siswa->whereNotIn('id', $paidStudents);

            // Jika tidak ada tunggakan, skip kelas ini
            if ($unpaidStudents->count() == 0) {
                continue;
            }

            // Hitung total tunggakan
            $totalTunggakan = 0;
            $detailTunggakan = [];

            foreach ($unpaidStudents as $siswa) {
                $tunggakanSiswa = [
                    'nama' => $siswa->nama,
                    'nisn' => $siswa->nisn,
                    'nominal_spp' => $siswa->spp->nominal_spp ?? 0,
                    'nominal_konsumsi' => $siswa->spp->nominal_konsumsi ?? 0,
                    'nominal_fullday' => $siswa->spp->nominal_fullday ?? 0,
                    'nominal_inklusi' => $siswa->spp->nominal_inklusi ?? 0,
                    'total_tunggakan' => ($siswa->spp->nominal_spp ?? 0) + 
                                       ($siswa->spp->nominal_konsumsi ?? 0) + 
                                       ($siswa->spp->nominal_fullday ?? 0) + 
                                       ($siswa->spp->nominal_inklusi ?? 0)
                ];

                $totalTunggakan += $tunggakanSiswa['total_tunggakan'];
                $detailTunggakan[] = $tunggakanSiswa;
            }

            $tunggakanPerKelas[] = [
                'kelas' => $kelas->nama_kelas,
                'jenjang' => $kelas->jenjang,
                'total_tunggakan' => $totalTunggakan,
                'jumlah_siswa_menunggak' => $unpaidStudents->count(),
                'total_siswa' => $kelas->siswa->count(),
                'persentase_tunggakan' => $kelas->siswa->count() > 0 ? 
                    round(($unpaidStudents->count() / $kelas->siswa->count()) * 100, 2) : 0,
                'detail_siswa' => $detailTunggakan
            ];
        }

        // Data untuk grafik - GUNAKAN VERSI YANG LEBIH SEDERHANA
        $chartData = $this->getSimpleChartData($selectedYear, $selectedMonth, $selectedKelas, $selectedJenjang);

        // TAMBAHKAN INI - Ambil data user yang login
        $user = User::find(auth()->user()->id);

        return view('dashboard.tunggakan.index', [
            'user' => $user,
            'tunggakanPerKelas' => $tunggakanPerKelas,
            'currentMonthName' => $currentMonthName,
            'kelasList' => Kelas::whereHas('siswa')->get(),
            'jenjangList' => $jenjangList,
            'months' => $months,
            'years' => $years,
            'selectedMonth' => $selectedMonth,
            'selectedYear' => $selectedYear,
            'selectedKelas' => $selectedKelas,
            'selectedJenjang' => $selectedJenjang,
            'chartData' => $chartData,
        ]);
    }

// TAMBAHKAN METHOD INI SETELAH METHOD index()
/**
 * Get data chart yang lebih sederhana untuk testing
 */
private function getSimpleChartData($year, $month, $kelasFilter = 'all', $jenjangFilter = 'all')
{
    $months = [
        '01' => 'Januari', '02' => 'Februari', '03' => 'Maret', 
        '04' => 'April', '05' => 'Mei', '06' => 'Juni',
        '07' => 'Juli', '08' => 'Agustus', '09' => 'September',
        '10' => 'Oktober', '11' => 'November', '12' => 'Desember'
    ];

    // Data dummy untuk testing - 6 bulan terakhir
    $labels = [];
    $tunggakanData = [];
    $siswaMenunggakData = [];

    for ($i = 5; $i >= 0; $i--) {
        $date = Carbon::create($year, $month, 1)->subMonths($i);
        $monthNumber = $date->format('m');
        $yearValue = $date->format('Y');
        
        $labels[] = $months[$monthNumber] . ' ' . $yearValue;
        
        // Data dummy untuk testing
        $tunggakanData[] = rand(500000, 2000000); // Random antara 500rb - 2jt
        $siswaMenunggakData[] = rand(5, 20); // Random antara 5-20 siswa
    }

    return [
        'labels' => $labels,
        'tunggakan' => $tunggakanData,
        'siswa_menunggak' => $siswaMenunggakData
    ];
}

    public function export(Request $request)
    {
        return response()->json(['message' => 'Export feature coming soon']);
    }
}