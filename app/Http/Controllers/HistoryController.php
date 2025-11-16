<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Alert;
use App\Models\Pembayaran;
use App\Models\AngsuranInfaq;
use App\Models\User;
use App\Models\Siswa;
use App\Models\Kelas;
use App\Models\UangTahunan;
use Barryvdh\DomPDF\Facade\Pdf;

class HistoryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
public function index(Request $request)
{
    $query = Pembayaran::with(['siswa.kelas', 'siswa.spp', 'siswa.paketInklusi', 'petugas'])
                ->orderBy('created_at', 'DESC');

    // Filter kelas
    if ($request->has('kelas') && $request->kelas != '') {
        $query->whereHas('siswa', function($q) use ($request) {
            $q->where('id_kelas', $request->kelas);
        });
    }

    // Filter bulan
    if ($request->has('bulan') && $request->bulan != '') {
        $query->where('bulan', $request->bulan);
    }

    // Filter tahun — ambil dari kolom tahun, bukan created_at
    if ($request->has('tahun') && $request->tahun != '') {
        $query->where('tahun', $request->tahun);
    }

    // Filter status
    if ($request->has('status') && $request->status != '') {
        if ($request->status == 'lunas') {
            $query->where('is_lunas', true);
        } elseif ($request->status == 'belum_lunas') {
            $query->where('is_lunas', false);
        }
    }

    $data = [
        'pembayaran' => $query->paginate(15),
        'user' => User::find(auth()->user()->id),
        'kelasList' => Kelas::all(),
        'bulanList' => [
            'januari', 'februari', 'maret', 'april', 'mei', 'juni',
            'juli', 'agustus', 'september', 'oktober', 'november', 'desember'
        ],
        // Ambil daftar tahun langsung dari kolom tahun
        'tahunList' => Pembayaran::select('tahun')
                            ->distinct()
                            ->orderBy('tahun', 'DESC')
                            ->pluck('tahun'),
        'selectedKelas' => $request->kelas ?? '',
        'selectedBulan' => $request->bulan ?? '',
        'selectedTahun' => $request->tahun ?? '',
        'selectedStatus' => $request->status ?? ''
    ];
    
    return view('dashboard.history-pembayaran.index', $data);
}


/**
 * Display infaq payment history
 *
 * @return \Illuminate\Http\Response
 */
public function infaq(Request $request)
{
    $query = AngsuranInfaq::with(['siswa.kelas', 'InfaqGedung'])
                ->orderBy('created_at', 'DESC');

    // Filter kelas
    if ($request->has('kelas') && $request->kelas != '') {
        $query->whereHas('siswa', function($q) use ($request) {
            $q->where('id_kelas', $request->kelas);
        });
    }

    // Filter tahun ajaran
    if ($request->filled('tahun_ajaran')) {
        $query->where('tahun_ajaran', $request->tahun_ajaran);
    }

    // Filter semester
    if ($request->filled('semester')) {
        $query->where('semester', $request->semester);
    }


    // Filter status
    if ($request->has('status') && $request->status != '') {
        if ($request->status == 'lunas') {
            $query->where('is_lunas', true);
        } elseif ($request->status == 'belum_lunas') {
            $query->where('is_lunas', false);
        }
    }

    $data = [
        'infaqHistori' => $query->paginate(15),
        'user' => User::find(auth()->user()->id),
        'kelasList' => Kelas::all(),
        // Dropdown Tahun Ajaran diambil dari relasi tabel InfaqGedung
        'tahunAjaranList' => \App\Models\AngsuranInfaq::getListTahunAjaran(),

        // Dropdown Semester
        'semesterList' => ['ganjil' => 'Ganjil', 'genap' => 'Genap'],
        'selectedKelas' => $request->kelas ?? '',
        'selectedTahunAjaran' => $request->tahun_ajaran ?? '',
        'selectedSemester' => $request->semester ?? '',
        'selectedStatus' => $request->status ?? ''
    ];
    
    return view('dashboard.history-infaq.index', $data);
}



    /**
     * Display annual fund payment history
     *
     * @return \Illuminate\Http\Response
     */
    public function uangTahunan(Request $request)
    {
        $query = UangTahunan::with(['siswa.kelas', 'petugas'])
                    ->orderBy('created_at', 'DESC');

        // Filter pencarian
        if ($request->has('search')) {
            $search = $request->search;
            $query->whereHas('siswa', function($q) use ($search) {
                $q->where('nisn', 'like', "%{$search}%")
                ->orWhere('nama', 'like', "%{$search}%");
            });
        }

        // Filter tahun ajaran
        if ($request->has('tahun') && $request->tahun != '') {
            $query->where('tahun_ajaran', $request->tahun);
        }

        $data = [
            'uangTahunanHistori' => $query->paginate(15),
            'tahunAjaran' => UangTahunan::select('tahun_ajaran')
                                ->distinct()
                                ->orderBy('tahun_ajaran', 'DESC')
                                ->pluck('tahun_ajaran'),
            'user' => User::find(auth()->user()->id),
            'search' => $request->search,
            'tahun' => $request->tahun
        ];
        
        return view('dashboard.history-uang-tahunan.index', $data);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    // Tambahkan method ini di HistoryController

/**
 * Print detail pembayaran per ID
 *
 * @param  int  $id
 * @return \Illuminate\Http\Response
 */
public function print($id)
{
    $pembayaran = Pembayaran::with(['siswa.kelas', 'siswa.spp', 'petugas'])
                    ->findOrFail($id);

    $data = [
        'pembayaran' => $pembayaran
    ];

    // Load view PDF
    Pdf::setOptions([
        'dpi' => 150, 
        'defaultFont' => 'sans-serif',
        'isHtml5ParserEnabled' => true,
        'isRemoteEnabled' => true,
    ]);

    $pdf = Pdf::loadView('pdf.print-pembayaran', $data)
            ->setPaper('a4', 'portrait');

    return $pdf->stream('print-pembayaran-' . $pembayaran->siswa->nama . '-' . $pembayaran->bulan . '-' . $pembayaran->tahun . '.pdf');
}

/**
 * Print infaq payment history for specific student
 *
 * @param  int  $id_siswa
 * @return \Illuminate\Http\Response
 */
public function printInfaq($id_siswa)
{
    // Cari siswa dengan data yang diperlukan
    $siswa = Siswa::with(['kelas', 'InfaqGedung'])->findOrFail($id_siswa);
    
    // Ambil tahun ajaran aktif atau dari infaq gedung
    $tahunAjaran = $siswa->InfaqGedung->tahun_ajaran ?? now()->format('Y');
    
    // Ambil angsuran infaq berdasarkan tahun ajaran
    $angsuranInfaq = AngsuranInfaq::where('id_siswa', $id_siswa)
        ->where(function($query) use ($tahunAjaran) {
            $query->whereHas('InfaqGedung', function($q) use ($tahunAjaran) {
                $q->where('tahun_ajaran', $tahunAjaran);
            })->orWhereYear('created_at', $tahunAjaran);
        })
        ->orderBy('angsuran_ke', 'ASC')
        ->get();

    // Hitung total dibayar hanya untuk tahun ajaran ini
    $totalDibayar = $angsuranInfaq->sum('jumlah_bayar');
    $sisaPembayaran = ($siswa->InfaqGedung->nominal_total ?? 0) - $totalDibayar;
    
    // Status berdasarkan apakah sudah lunas atau belum
    // Jika sisa pembayaran <= 0, maka lunas
    $status = $sisaPembayaran <= 0 ? 'LUNAS' : 'BELUM LUNAS';

    $data = [
        'siswa' => $siswa,
        'angsuranInfaq' => $angsuranInfaq,
        'totalDibayar' => $totalDibayar,
        'sisaPembayaran' => $sisaPembayaran,
        'status' => $status,
        'tahunAjaran' => $tahunAjaran,
        'tanggalCetak' => now()->format('d F Y H:i:s'),
        'user' => User::find(auth()->user()->id)
    ];

    $pdf = Pdf::loadView('pdf.laporan-infaq-siswa', $data);
    return $pdf->download('laporan-infaq-' . $siswa->nama . '-' . $tahunAjaran . '.pdf');
}
    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}