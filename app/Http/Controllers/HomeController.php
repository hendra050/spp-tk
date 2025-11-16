<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\User;
use App\Models\Pembayaran;
use App\Models\Kelas;
use App\Models\AngsuranInfaq;
use App\Models\Siswa;
use Illuminate\Support\Str;
use Carbon\Carbon;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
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
        $years = [
            $currentYear - 1 => $currentYear - 1,
            $currentYear => $currentYear,
            $currentYear + 1 => $currentYear + 1
        ];

        // Ambil data jenjang unik dari database
        $jenjangList = Kelas::distinct()->whereNotNull('jenjang')->pluck('jenjang');

        $bulanIndo = [
            'January' => 'Januari',
            'February' => 'Februari',
            'March' => 'Maret',
            'April' => 'April',
            'May' => 'Mei',
            'June' => 'Juni',
            'July' => 'Juli',
            'August' => 'Agustus',
            'September' => 'September',
            'October' => 'Oktober',
            'November' => 'November',
            'December' => 'Desember'
        ];

        // Gunakan bulan dan tahun dari filter
        $currentMonthName = $months[$selectedMonth];
        $previousMonthDate = Carbon::create($selectedYear, $selectedMonth, 1)->subMonth();
        $previousMonthName = $bulanIndo[$previousMonthDate->format('F')];
        $previousYear = $previousMonthDate->format('Y');

        // Get only classes that have students
        $kelasQuery = Kelas::whereHas('siswa')->with(['siswa']);
        
        // Filter jenjang untuk statistik kartu
        if ($selectedJenjang !== 'all') {
            $kelasQuery->where('jenjang', $selectedJenjang);
        }
        
        // Filter kelas untuk statistik kartu
        if ($selectedKelas !== 'all') {
            $kelasQuery->where('id', $selectedKelas);
        }

        $kelasList = $kelasQuery->get();
        
        // Payment statistics
        $pemasukanSPPPerKelas = [];

        foreach ($kelasList as $kelas) {
            // Skip kelas yang tidak memiliki siswa
            if ($kelas->siswa->count() == 0) {
                continue;
            }

            $targetSPP = 0;
            $targetKonsumsi = 0;
            $targetFullday = 0;
            $targetInklusi = 0; 
            
            foreach ($kelas->siswa as $siswa) {
                $targetSPP += $siswa->spp->nominal_spp ?? 0;
                $targetKonsumsi += $siswa->spp->nominal_konsumsi ?? 0;
                $targetFullday += $siswa->spp->nominal_fullday ?? 0;
                $targetInklusi += $siswa->spp->nominal_inklusi ?? 0; 
            }
            
            $targetPenerimaan = $targetSPP + $targetKonsumsi + $targetFullday + $targetInklusi;

            // Current month payments (gunakan nama bulan lowercase)
            $currentPayments = Pembayaran::whereHas('siswa', function($query) use ($kelas) {
                $query->where('id_kelas', $kelas->id);
            })
            ->where('bulan', strtolower($currentMonthName))
            ->where('tahun', $selectedYear)
            ->get()
            ->sum(function($item) {
                return $item->jumlah_bayar - $item->kembalian;
            });

            // Previous month payments
            $previousPayments = Pembayaran::whereHas('siswa', function($query) use ($kelas) {
                $query->where('id_kelas', $kelas->id);
            })
            ->where('bulan', strtolower($previousMonthName))
            ->where('tahun', $previousYear)
            ->get()
            ->sum(function($item) {
                return $item->jumlah_bayar - $item->kembalian;
            });

            // Unpaid students calculation
            $paidStudents = Pembayaran::whereHas('siswa', function($query) use ($kelas) {
                $query->where('id_kelas', $kelas->id);
            })
            ->where('bulan', strtolower($currentMonthName))
            ->where('tahun', $selectedYear)
            ->pluck('id_siswa');

            $unpaid = $kelas->siswa->whereNotIn('id', $paidStudents);
            
            $pemasukanSPPPerKelas[] = [
                'kelas' => $kelas->nama_kelas,
                'jenjang' => $kelas->jenjang,
                'current' => $currentPayments,
                'previous' => $previousPayments,
                'target_penerimaan' => $targetPenerimaan,
                'target_spp' => $targetSPP,
                'target_konsumsi' => $targetKonsumsi,
                'target_fullday' => $targetFullday,
                'target_inklusi' => $targetInklusi,
                'unpaid_count' => $unpaid->count(),
                'unpaid_students' => $unpaid,
                'total_students' => $kelas->siswa->count(),
                'payment_rate' => $kelas->siswa->count() > 0 ? 
                    round(($kelas->siswa->count() - $unpaid->count()) / $kelas->siswa->count() * 100, 2) : 0
            ];
        }

        // Data untuk chart perbandingan 1 tahun AJARAN
        $chartData = $this->getChartData($selectedYear, $selectedKelas, $selectedJenjang);

        // Histori pembayaran dengan filter bulan/tahun
        $pembayaranQuery = Pembayaran::with(['siswa.kelas', 'siswa.spp'])
                            ->where('bulan', strtolower($currentMonthName))
                            ->where('tahun', $selectedYear);

        // Filter kelas untuk histori SPP
        if ($selectedKelas !== 'all') {
            $pembayaranQuery->whereHas('siswa', function($query) use ($selectedKelas) {
                $query->where('id_kelas', $selectedKelas);
            });
        }

        // Filter jenjang untuk histori SPP
        if ($selectedJenjang !== 'all') {
            $pembayaranQuery->whereHas('siswa.kelas', function($query) use ($selectedJenjang) {
                $query->where('jenjang', $selectedJenjang);
            });
        }

        $pembayaran = $pembayaranQuery->orderBy('created_at', 'desc')
                            ->limit(5)
                            ->get();

        return view('dashboard.index', [
            'user' => User::find(auth()->user()->id),
            'pembayaran' => $pembayaran,
            'infaqHistori' => AngsuranInfaq::with(['siswa.kelas', 'infaqGedung'])
                            ->orderBy('created_at', 'desc')
                            ->limit(5)
                            ->get(),
            'pemasukanSPPPerKelas' => $pemasukanSPPPerKelas,
            'currentMonthName' => $currentMonthName,
            'previousMonthName' => $previousMonthName,
            'kelasList' => Kelas::whereHas('siswa')->get(), // Untuk dropdown, selalu ambil semua kelas
            'jenjangList' => $jenjangList, // Data jenjang untuk dropdown
            // Data untuk filter
            'months' => $months,
            'years' => $years,
            'selectedMonth' => $selectedMonth,
            'selectedYear' => $selectedYear,
            'selectedKelas' => $selectedKelas,
            'selectedJenjang' => $selectedJenjang,
            'chartData' => $chartData,
        ]);
    }

    private function getChartData($year, $kelasFilter = 'all', $jenjangFilter = 'all')
    {
        $months = [
            '01' => 'Januari', '02' => 'Februari', '03' => 'Maret', 
            '04' => 'April', '05' => 'Mei', '06' => 'Juni',
            '07' => 'Juli', '08' => 'Agustus', '09' => 'September',
            '10' => 'Oktober', '11' => 'November', '12' => 'Desember'
        ];

        // Tahun ajaran: Juli tahun ini - Juni tahun depan
        $tahunAjaranAwal = $year; // Tahun untuk semester 1 (Juli-Des)
        $tahunAjaranAkhir = $year; // Tahun untuk semester 2 (Jan-Jun) - tetap tahun yang sama

        // Labels untuk tahun ajaran (Juli-Juni)
        $labels = ['Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des', 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun'];
        
        $semester1 = []; // Semester 1: Juli-Desember
        $semester2 = []; // Semester 2: Januari-Juni

        // Bulan untuk semester 1 (Juli-Desember)
        for ($month = 7; $month <= 12; $month++) {
            $monthName = strtolower($months[str_pad($month, 2, '0', STR_PAD_LEFT)]);
            
            $pembayaranQuery = Pembayaran::where('tahun', $tahunAjaranAwal)
                ->where('bulan', $monthName);

            if ($kelasFilter !== 'all') {
                $pembayaranQuery->whereHas('siswa', function($query) use ($kelasFilter) {
                    $query->where('id_kelas', $kelasFilter);
                });
            }

            if ($jenjangFilter !== 'all') {
                $pembayaranQuery->whereHas('siswa.kelas', function($query) use ($jenjangFilter) {
                    $query->where('jenjang', $jenjangFilter);
                });
            }

            $totalPembayaran = $pembayaranQuery->sum('jumlah_bayar');
            $totalKembalian = $pembayaranQuery->sum('kembalian');
            $penerimaanBersih = $totalPembayaran - $totalKembalian;

            $semester1[] = $penerimaanBersih;
            $semester2[] = 0;
        }

        // Bulan untuk semester 2 (Januari-Juni) - MASIH TAHUN YANG SAMA
        for ($month = 1; $month <= 6; $month++) {
            $monthName = strtolower($months[str_pad($month, 2, '0', STR_PAD_LEFT)]);
            
            $pembayaranQuery = Pembayaran::where('tahun', $tahunAjaranAwal) // Tetap tahun yang sama
                ->where('bulan', $monthName);

            if ($kelasFilter !== 'all') {
                $pembayaranQuery->whereHas('siswa', function($query) use ($kelasFilter) {
                    $query->where('id_kelas', $kelasFilter);
                });
            }

            if ($jenjangFilter !== 'all') {
                $pembayaranQuery->whereHas('siswa.kelas', function($query) use ($jenjangFilter) {
                    $query->where('jenjang', $jenjangFilter);
                });
            }

            $totalPembayaran = $pembayaranQuery->sum('jumlah_bayar');
            $totalKembalian = $pembayaranQuery->sum('kembalian');
            $penerimaanBersih = $totalPembayaran - $totalKembalian;

            $semester1[] = 0;
            $semester2[] = $penerimaanBersih;
        }

        return [
            'labels' => $labels,
            'semester1' => $semester1,
            'semester2' => $semester2,
            'tahun_ajaran' => $tahunAjaranAwal . '/' . $tahunAjaranAwal // Tahun ajaran sama
        ];
    }
}