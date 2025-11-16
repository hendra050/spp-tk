<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\AngsuranInfaq;
use App\Models\Siswa;
use App\Models\User;
use App\Models\InfaqGedung;
use App\Models\Kelas;
use Alert;
use PDF;
use Log;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class InfaqController extends Controller
{
    public function __construct()
    {
        $this->middleware([
            'auth',
            'privilege:admin&petugas'
        ]);
    }

    public function index(Request $request)
    {
        // Ambil tahun ajaran dari request atau default tahun aktif
        $tahun_ajaran = $request->tahun_ajaran ?? AngsuranInfaq::getTahunAjaranAktif();
        
        $query = AngsuranInfaq::with(['siswa', 'infaqGedung', 'siswa.kelas'])
                  ->where('tahun_ajaran', $tahun_ajaran);

        // Fitur Pencarian
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('siswa', function($q) use ($search) {
                $q->where('nama', 'like', '%' . $search . '%')
                  ->orWhere('nisn', 'like', '%' . $search . '%');
            });
        }

        // Filter Kelas
        if ($request->filled('kelas')) {
            $query->whereHas('siswa', function($q) use ($request) {
                $q->where('id_kelas', $request->kelas);
            });
        }

        // Filter Status
        if ($request->filled('status')) {
            if ($request->status == 'lunas') {
                $query->where('is_lunas', true);
            } elseif ($request->status == 'belum_lunas') {
                $query->where('is_lunas', false);
            }
        }

        // Fitur Sorting
        if ($request->filled('sort_by') && $request->filled('order')) {
            $validColumns = ['created_at', 'jumlah_bayar', 'angsuran_ke', 'tgl_bayar'];
            $sortBy = in_array($request->sort_by, $validColumns) ? $request->sort_by : 'created_at';
            
            $query->orderBy($sortBy, $request->order);
        } else {
            $query->orderBy('created_at', 'desc');
        }

        // Get list tahun ajaran yang tersedia
        $list_tahun_ajaran = AngsuranInfaq::getListTahunAjaran();
        $tahun_ajaran_aktif = AngsuranInfaq::getTahunAjaranAktif();

        // Get data kelas untuk filter
        $kelas = Kelas::orderBy('nama_kelas')->get();

        return view('dashboard.infaq.index', [
            'angsuran' => $query->paginate(10)->appends($request->all()),
            'user' => User::find(auth()->user()->id),
            'search' => $request->search ?? '',
            'sort_by' => $request->sort_by ?? 'created_at',
            'order' => $request->order ?? 'desc',
            'tahun_ajaran_aktif' => $tahun_ajaran_aktif,
            'tahun_ajaran_selected' => $tahun_ajaran,
            'list_tahun_ajaran' => $list_tahun_ajaran,
            'kelas' => $kelas,
            'kelas_selected' => $request->kelas ?? '',
            'status_selected' => $request->status ?? '',
        ]);
    }

    public function cariSiswa(Request $request)
    {
        $request->validate([
            'nisn' => 'required|exists:siswa,nisn'
        ]);

        // Ambil tahun ajaran dari request atau default tahun aktif
        $tahun_ajaran = $request->tahun_ajaran ?? AngsuranInfaq::getTahunAjaranAktif();

        $siswa = Siswa::with(['infaqGedung', 'angsuranInfaq' => function($query) use ($tahun_ajaran) {
            $query->where('tahun_ajaran', $tahun_ajaran);
        }])->where('nisn', $request->nisn)->first();

        if (!$siswa) {
            Alert::error('Error!', 'Siswa tidak ditemukan');
            return redirect()->route('infaq.index');
        }

        // Hitung total yang sudah dibayar untuk tahun ajaran yang dipilih
        $totalDibayar = $siswa->angsuranInfaq->sum('jumlah_bayar');
        $totalTagihan = $siswa->infaqGedung ? $siswa->infaqGedung->nominal_total : 0;
        $sisaPembayaran = $totalTagihan - $totalDibayar;

        // Get list tahun ajaran yang tersedia
        $list_tahun_ajaran = AngsuranInfaq::getListTahunAjaran();
        $tahun_ajaran_aktif = AngsuranInfaq::getTahunAjaranAktif();

        // Get data kelas untuk filter
        $kelas = Kelas::orderBy('nama_kelas')->get();

        return view('dashboard.infaq.index', [
            'angsuran' => AngsuranInfaq::with(['siswa'])
                          ->where('tahun_ajaran', $tahun_ajaran)
                          ->orderBy('id', 'DESC')->paginate(10),
            'siswa' => $siswa,
            'total_dibayar' => $totalDibayar,
            'sisa_pembayaran' => max($sisaPembayaran, 0),
            'tahun_ajaran_aktif' => $tahun_ajaran_aktif,
            'tahun_ajaran_selected' => $tahun_ajaran,
            'list_tahun_ajaran' => $list_tahun_ajaran,
            'kelas' => $kelas,
            'kelas_selected' => $request->kelas ?? '',
            'status_selected' => $request->status ?? '',
            'user' => User::find(auth()->user()->id)
        ]);
    }

    public function updateLunasStatus($idSiswa, $tahun_ajaran = null)
    {
        $tahun_ajaran = $tahun_ajaran ?? AngsuranInfaq::getTahunAjaranAktif();
        
        $siswa = Siswa::with(['infaqGedung', 'angsuranInfaq' => function($query) use ($tahun_ajaran) {
            $query->where('tahun_ajaran', $tahun_ajaran);
        }])->findOrFail($idSiswa);
        
        $totalDibayar = $siswa->angsuranInfaq->sum('jumlah_bayar');
        $totalTagihan = $siswa->infaqGedung->nominal_total ?? 0;
        $isLunas = ($totalDibayar >= $totalTagihan);
        
        if ($isLunas) {
            AngsuranInfaq::where('id_siswa', $idSiswa)
                ->where('tahun_ajaran', $tahun_ajaran)
                ->update(['is_lunas' => true]);
        }
        
        return $isLunas;
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id_siswa' => 'required|exists:siswa,id',
            'nisn' => 'required|exists:siswa,nisn',
            'jumlah_bayar' => 'required|numeric|min:1',
            'tgl_bayar' => 'required|date',
            'tahun_ajaran' => 'required|string'
        ], [
            'required' => 'Field :attribute wajib diisi',
            'min' => 'Pembayaran tidak boleh kurang dari :min'
        ]);

        if ($validator->fails()) {
            return redirect()
                    ->route('infaq.cari-siswa', [
                        'nisn' => $request->nisn,
                        'tahun_ajaran' => $request->tahun_ajaran
                    ])
                    ->withErrors($validator)
                    ->withInput();
        }

        try {
            $siswa = Siswa::with(['infaqGedung', 'angsuranInfaq' => function($query) use ($request) {
                $query->where('tahun_ajaran', $request->tahun_ajaran);
            }])->findOrFail($request->id_siswa);
            
            $totalDibayar = $siswa->angsuranInfaq->sum('jumlah_bayar') + $request->jumlah_bayar;
            $totalTagihan = $siswa->infaqGedung->nominal_total ?? 0;
            $sisaPembayaran = $totalTagihan - ($siswa->angsuranInfaq->sum('jumlah_bayar'));
            $isLunas = ($totalDibayar >= $totalTagihan);
            
            // Validasi jumlah bayar tidak melebihi sisa pembayaran
            if ($request->jumlah_bayar > $sisaPembayaran && $sisaPembayaran > 0) {
                Alert::error('Error!', 'Jumlah bayar melebihi sisa pembayaran yang tersisa: Rp ' . number_format($sisaPembayaran, 0, ',', '.'));
                return redirect()->route('infaq.cari-siswa', [
                    'nisn' => $request->nisn,
                    'tahun_ajaran' => $request->tahun_ajaran
                ])->withInput();
            }
            
            // Tentukan semester berdasarkan bulan
            $bulan = date('n', strtotime($request->tgl_bayar));
            $semester = ($bulan >= 1 && $bulan <= 6) ? 'genap' : 'ganjil';
            
            // Buat pembayaran baru
            $angsuran = AngsuranInfaq::create([
                'id_siswa' => $request->id_siswa,
                'angsuran_ke' => $siswa->angsuranInfaq->count() + 1,
                'jumlah_bayar' => $request->jumlah_bayar,
                'tgl_bayar' => $request->tgl_bayar,
                'is_lunas' => $isLunas,
                'tahun_ajaran' => $request->tahun_ajaran,
                'semester' => $semester
            ]);

            // Jika lunas, update SEMUA angsuran untuk siswa ini pada tahun ajaran yang sama
            if ($isLunas) {
                AngsuranInfaq::where('id_siswa', $request->id_siswa)
                    ->where('tahun_ajaran', $request->tahun_ajaran)
                    ->update(['is_lunas' => true]);
            }

            Alert::success('Berhasil!', 'Pembayaran infaq berhasil disimpan!');
            return redirect()->route('infaq.cari-siswa', [
                'nisn' => $siswa->nisn,
                'tahun_ajaran' => $request->tahun_ajaran
            ]);

        } catch (\Exception $e) {
            Log::error('Error creating pembayaran infaq: '.$e->getMessage());
            Alert::error('Error!', 'Terjadi kesalahan saat menyimpan pembayaran infaq');
            return redirect()->route('infaq.cari-siswa', [
                'nisn' => $request->nisn,
                'tahun_ajaran' => $request->tahun_ajaran
            ])->withInput();
        }
    }

    // Form Edit Pembayaran Infaq
    public function edit($id)
    {
        $angsuran = AngsuranInfaq::with(['siswa', 'infaqGedung'])->findOrFail($id);
        
        return view('dashboard.infaq.edit', [
            'edit' => $angsuran,
            'user' => User::find(auth()->user()->id)
        ]);
    }

    public function update(Request $request, $id)
    {
        $angsuran = AngsuranInfaq::with(['siswa', 'infaqGedung'])->findOrFail($id);
        
        $validator = Validator::make($request->all(), [
            'angsuran_ke' => 'required|numeric|min:1',
            'jumlah_bayar' => 'required|numeric|min:1',
            'tgl_bayar' => 'required|date'
        ], [
            'required' => 'Field :attribute wajib diisi',
            'min' => ':attribute tidak boleh kurang dari :min'
        ]);

        if ($validator->fails()) {
            return redirect()
                    ->back()
                    ->withErrors($validator)
                    ->withInput();
        }

        try {
            $angsuran->update([
                'angsuran_ke' => $request->angsuran_ke,
                'jumlah_bayar' => $request->jumlah_bayar,
                'tgl_bayar' => $request->tgl_bayar
            ]);

            $this->updateLunasStatus($angsuran->id_siswa);

            Alert::success('Berhasil!', 'Pembayaran infaq berhasil diperbarui');
            return redirect()->route('infaq.index');

        } catch (\Exception $e) {
            Log::error('Error updating pembayaran infaq: '.$e->getMessage());
            Alert::error('Error!', 'Terjadi kesalahan saat memperbarui pembayaran infaq');
            return back()->withInput();
        }
    }

    public function destroy($id)
    {
        $angsuran = AngsuranInfaq::findOrFail($id);
        $idSiswa = $angsuran->id_siswa;
        
        if($angsuran->delete()) {
            $this->updateLunasStatus($idSiswa);
            
            Alert::success('Berhasil!', 'Pembayaran infaq berhasil dihapus!');
        } else {
            Alert::error('Terjadi Kesalahan!', 'Pembayaran infaq gagal dihapus!');
        }
        
        return back();
    }

    public function generate($id)
    {
        ini_set('max_execution_time', 300);

        $user = Auth::user();
        $tanggal = Carbon::now()->format('d-m-Y');
        $angsuran = AngsuranInfaq::with(['siswa', 'infaqGedung'])->findOrFail($id);

        $logoPath = public_path('img/amanah31.png');
        $websitePath = public_path('img/icons/website.png');
        $instagramPath = public_path('img/icons/instagram.png');
        $facebookPath = public_path('img/icons/facebook.png');
        $youtubePath = public_path('img/icons/youtube.png');
        $whatsappPath = public_path('img/icons/whatsapp.png');
        $barcodePath = public_path('img/barcode/barcode-ita.png');

        $logoData = base64_encode(file_get_contents($logoPath));
        $websiteData = base64_encode(file_get_contents($websitePath));
        $instagramData = base64_encode(file_get_contents($instagramPath));
        $facebookData = base64_encode(file_get_contents($facebookPath));
        $youtubeData = base64_encode(file_get_contents($youtubePath));
        $whatsappData = base64_encode(file_get_contents($whatsappPath));
        $barcodeData = base64_encode(file_get_contents($barcodePath));
        
        $pdf = PDF::loadView('pdf.bukti-infaq', compact('angsuran', 'logoData', 'websiteData', 'instagramData', 'facebookData', 'youtubeData', 'whatsappData', 'barcodeData', 'user'))
                  ->setPaper('a5', 'portrait')
                  ->setOptions([
                      'isHtml5ParserEnabled' => true,
                      'isRemoteEnabled' => true,
                      'dpi' => 150
                  ]);
        
        $namaFile = 'Bukti-Pembayaran-Infaq-' . $angsuran->siswa->nama . '-' . $tanggal . '.pdf';
        return $pdf->download($namaFile);
    }
}