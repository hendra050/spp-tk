<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pembayaran;
use App\Models\User;
use App\Models\Siswa;
use App\Models\Kelas;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Log;

class LaporanController extends Controller
{
   
   public function __construct(){
         $this->middleware([
            'auth',
            'privilege:admin'
         ]);
    }
   
    public function index(){
   
       $data = [
          'user' => User::find(auth()->user()->id),
          'kelas' => Kelas::orderBy('nama_kelas', 'ASC')->get(),
        ];
      
        return view('dashboard.generate-laporan.index', $data);
    }
   
    public function create(){
      
        Pdf::setOptions(['dpi' => 150, 'defaultFont' => 'sans-serif']);
     
        $data = [
            'pembayaran' => Pembayaran::orderBy('created_at', 'DESC')->get()
        ];

        $pdf = Pdf::loadView('pdf.laporan', $data) ->setPaper('a4', 'landscape');
        return $pdf->download('Laporan-pembayaran-spp.pdf');
    }

    public function generateMultiLaporan(Request $request)
    {
        try {
            // Validasi
            if (!$request->kelas_id || !$request->bulan || !$request->tahun) {
                return back()->with('error', 'Semua field harus diisi!');
            }

            $kelasId = $request->kelas_id;
            $bulan = $request->bulan;
            $tahun = $request->tahun;
            
            $kelas = Kelas::find($kelasId);
            
            if (!$kelas) {
                return back()->with('error', 'Kelas tidak ditemukan!');
            }
            
            // Ambil data siswa
            $siswa = Siswa::where('id_kelas', $kelasId)->get();
            
            // Ambil semua data pembayaran SPP untuk kelas, bulan, dan tahun yang dipilih
            $allData = Pembayaran::join('siswa', 'pembayaran.id_siswa', '=', 'siswa.id')
                ->where('siswa.id_kelas', $kelasId)
                ->where('pembayaran.bulan', $bulan)
                ->whereYear('pembayaran.created_at', $tahun)
                ->select('pembayaran.*')
                ->with(['siswa.kelas', 'siswa.spp', 'petugas'])
                ->get();
            
            // Cek apakah ada data
            if ($allData->count() === 0) {
                return back()->with('error', 'Tidak ada data pembayaran untuk kelas ' . $kelas->nama_kelas . ' bulan ' . $bulan . ' tahun ' . $tahun . '. Silakan pilih kelas/bulan/tahun lain atau pastikan sudah ada pembayaran.');
            }

            $data = [
                'kelas' => $kelas,
                'bulan' => $bulan,
                'tahun' => $tahun,
                'siswa' => $siswa,
                'user' => auth()->user(),
                'allData' => $allData->sortBy('siswa.nama')
            ];

            // Set options PDF dengan landscape
            Pdf::setOptions([
                'dpi' => 150, 
                'defaultFont' => 'sans-serif',
                'isHtml5ParserEnabled' => true,
                'isRemoteEnabled' => true,
            ]);
            
            // Load view PDF
            $pdf = Pdf::loadView('pdf.multi_laporan', $data)
                    ->setPaper('a4', 'landscape');
            
            // Return sebagai stream
            $filename = 'laporan-pembayaran-' . $kelas->nama_kelas . '-' . $bulan . '-' . $tahun . '.pdf';
            return $pdf->stream($filename);

        } catch (\Exception $e) {
            Log::error('Error generating multi laporan: ' . $e->getMessage());
            
            return back()->with('error', 'Terjadi kesalahan saat generate laporan: ' . $e->getMessage());
        }
    }
}