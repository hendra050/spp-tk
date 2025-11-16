<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Alert;
use Session;
use App\Models\Siswa;
use App\Models\Pembayaran;
use App\Models\AngsuranInfaq;
use App\Models\Kelas;
use App\Models\InfaqGedung;
use App\Models\Spp;
use App\Models\Tabungan;
use App\Models\UangTahunan;
use App\Models\BuktiPembayaran;
use Illuminate\Support\Facades\Hash;

class SiswaLoginController extends Controller
{
    // Method untuk halaman login
    public function siswaLogin()
    {
        if (session('nisn') != null) {  
            return redirect('dashboard/siswa');
        }
    
        return view('auth.siswa-login');
    }
    
    // Method proses login
    public function login(Request $request)
    {
        $request->validate([
            'nisn' => 'required|string',
            'password' => 'required|string',
        ]);
        
        $siswa = Siswa::where('nisn', $request->nisn)->first();
        
        if ($siswa) {
            if (Hash::check($request->password, $siswa->password)) {
                Session::put('id', $siswa->id);
                Session::put('nama', $siswa->nama);
                Session::put('nisn', $siswa->nisn);
                Session::put('id_kelas', $siswa->id_kelas);
                Session::put('nomor_telp', $siswa->nomor_telp);
                Session::put('alamat', $siswa->alamat);
                
                return redirect('dashboard/siswa');
            } else {
                Alert::error('Gagal Login!', 'Password salah');
                return back();
            }
        } else {
            Alert::error('Gagal Login!', 'Data siswa dengan NISN ini tidak ditemukan');
            return back();
        }
    }
    
    // Method logout
    public function logout()
    {
        Session::flush();
        return redirect('login/siswa');
    }
    
    // Method halaman histori pembayaran
    public function index()
    {
        if (session('nisn') == null) {  
            return redirect('login/siswa');
        }
        
        $siswa = Siswa::with('kelas')->find(Session::get('id'));
        
        $data = [
            'pembayaran' => Pembayaran::where('id_siswa', Session::get('id'))->paginate(10),
            'siswa' => $siswa,
            'kelas' => Kelas::all(),
            'infaqGedung' => InfaqGedung::all(),
            'spp' => Spp::all()
        ];
        
        return view('dashboard.siswa.index', $data);
    }

    // Method halaman infaq
    public function infaq()
    {
        if (session('nisn') == null) {  
            return redirect('login/siswa');
        }
        
        $siswa = Siswa::find(Session::get('id'));
        
        $data = [
            'infaqHistori' => AngsuranInfaq::with(['siswa.kelas', 'infaqGedung'])
                            ->where('id_siswa', $siswa->id)
                            ->orderBy('created_at', 'DESC')
                            ->paginate(10),
            'siswa' => $siswa
        ];
        
        return view('dashboard.siswa.infaq', $data);
    }

    public function uangTahunan()
    {
        if (session('nisn') == null) {  
            return redirect('login/siswa');
        }
        
        $siswa = Siswa::find(Session::get('id'));
        
        $data = [
            'uangTahunanHistori' => UangTahunan::with(['siswa.kelas', 'petugas'])
                                ->where('id_siswa', $siswa->id)
                                ->orderBy('created_at', 'DESC')
                                ->paginate(10),
            'siswa' => $siswa,
            'saldo' => UangTahunan::where('id_siswa', $siswa->id)
                        ->latest()
                        ->first()
                        ->saldo ?? 0
        ];
        
        return view('dashboard.siswa.uang-tahunan', $data);
    }

    // Method untuk mendapatkan data siswa (AJAX)
    public function getData()
    {
        if (!session('id')) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $siswa = Siswa::with('kelas')->find(session('id'));
        
        return response()->json([
            'siswa' => $siswa,
            'kelas' => Kelas::all()
        ]);
    }

    // Method untuk update profil
    public function updateProfile(Request $request)
    {
        if (session('nisn') == null) {  
            return redirect('login/siswa');
        }
        
        $id = Session::get('id');
        $siswa = Siswa::findOrFail($id);
        
        $messages = [
            'required' => ':attribute tidak boleh kosong!',
            'numeric' => ':attribute harus berupa angka!',
            'integer' => ':attribute harus berupa bilangan bulat!',
            'max' => ':attribute maksimal :max karakter!'
        ];
        
        $validasi = $request->validate([
            'nama' => 'required|max:35',
            'id_kelas' => 'required|integer|exists:kelas,id',
            'nomor_telp' => 'required|numeric',
            'alamat' => 'required',
            'password' => 'nullable|min:6|confirmed',
            'password_confirmation' => 'nullable|min:6'
        ], $messages);

        try {
            $data = [
                'nama' => $request->nama,
                'id_kelas' => $request->id_kelas,
                'nomor_telp' => $request->nomor_telp,
                'alamat' => $request->alamat,
            ];
            
            if ($request->filled('password')) {
                $data['password'] = Hash::make($request->password);
            }
            
            $siswa->update($data);
            
            // Update session data
            Session::put('nama', $request->nama);
            Session::put('id_kelas', $request->id_kelas);
            Session::put('nomor_telp', $request->nomor_telp);
            Session::put('alamat', $request->alamat);
            
            Alert::success('Berhasil!', 'Data profil berhasil diperbarui');
            return redirect('dashboard/siswa/histori');
        } catch (\Exception $e) {
            Alert::error('Error!', 'Terjadi kesalahan: '.$e->getMessage());
            return back()->withInput();
        }
    }

    public function tabungan()
    {
        if (session('nisn') == null) {  
            return redirect('login/siswa');
        }
        
        $siswa = Siswa::find(Session::get('id'));
        
        $data = [
            'tabunganHistori' => Tabungan::with(['siswa.kelas', 'petugas'])
                                ->where('id_siswa', $siswa->id)
                                ->orderBy('created_at', 'DESC')
                                ->paginate(10),
            'siswa' => $siswa,
            'saldo' => Tabungan::where('id_siswa', $siswa->id)
                        ->latest()
                        ->first()
                        ->saldo ?? 0
        ];
        
        return view('dashboard.siswa.tabungan', $data);
    }

    public function dashboard()
{
    if (session('nisn') == null) {  
        return redirect('login/siswa');
    }
    
    $siswa = Siswa::with(['kelas', 'spp', 'tabungan', 'infaqGedung', 'angsuranInfaq'])->find(Session::get('id'));
    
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
    
    $currentMonthName = $bulanIndo[now()->format('F')];
    $currentMonthEnglish = strtolower(now()->format('F')); // Untuk query database
    $currentYear = now()->format('Y');
    
    // ========== STATUS PEMBAYARAN BULAN INI ==========
    // Cek apakah ada transaksi pembayaran pada bulan ini
    $statusPembayaran = Pembayaran::where('id_siswa', $siswa->id)
        ->where('bulan', $currentMonthEnglish)
        ->where('tahun', $currentYear)
        ->first();

    // Data pembayaran terakhir siswa
    $pembayaranTerakhir = Pembayaran::where('id_siswa', $siswa->id)
        ->orderBy('created_at', 'desc')
        ->limit(3)
        ->get();
    
    // Data infaq terakhir siswa
    $infaqTerakhir = AngsuranInfaq::where('id_siswa', $siswa->id)
        ->orderBy('created_at', 'desc')
        ->limit(3)
        ->get();
    
    // Total yang sudah dibayarkan untuk SPP
    $totalDibayarkan = Pembayaran::where('id_siswa', $siswa->id)
        ->whereYear('created_at', $currentYear)
        ->sum('jumlah_bayar');
    
    // Data tabungan siswa
    $tabungan = $siswa->tabungan()->orderBy('created_at', 'desc')->limit(3)->get();
    $saldoTabungan = $siswa->tabungan()->sum('debit') - $siswa->tabungan()->sum('kredit');
    $totalSetoran = $siswa->tabungan()->sum('debit');
    $totalPenarikan = $siswa->tabungan()->sum('kredit');
    
    // Data infaq gedung
    $totalDibayarInfaq = $siswa->angsuranInfaq->sum('jumlah_bayar');
    $totalTagihanInfaq = $siswa->infaqGedung->nominal ?? 0;
    $sisaPembayaranInfaq = max($totalTagihanInfaq - $totalDibayarInfaq, 0);
    $persentaseInfaq = $totalTagihanInfaq > 0 ? ($totalDibayarInfaq / $totalTagihanInfaq) * 100 : 0;
    
    // ========== DATA DAFTAR ULANG ==========
    // Ambil nominal_total dari tabel infaq_gedung berdasarkan id_infaq_gedung siswa
    $nominal_daftar_ulang = $siswa->infaqGedung->nominal_total ?? 0;
    
    // Tentukan tahun ajaran sekarang (format: 2024/2025)
    $tahunSekarang = date('Y');
    $tahunAjaranSekarang = $tahunSekarang . '/' . ($tahunSekarang + 1);
    
    // Cek apakah sudah ada pembayaran daftar ulang untuk tahun ajaran sekarang
    $pembayaran_daftar_ulang = AngsuranInfaq::where('id_siswa', $siswa->id)
        ->where('tahun_ajaran', $tahunAjaranSekarang)
        ->first();
    
    $status_daftar_ulang = $pembayaran_daftar_ulang ? 'Lunas' : 'Belum Lunas';
    $batas_waktu_daftar_ulang = '30 Juni ' . $tahunSekarang; // Contoh batas waktu
    
    return view('dashboard.siswa.dashboard', [
        'siswa' => $siswa,
        'pembayaranTerakhir' => $pembayaranTerakhir,
        'infaqTerakhir' => $infaqTerakhir,
        'statusPembayaran' => $statusPembayaran,
        'currentMonthName' => $currentMonthName,
        'currentMonthEnglish' => $currentMonthEnglish,
        'currentYear' => $currentYear,
        'totalDibayarkan' => $totalDibayarkan,
        'spp' => $siswa->spp,
        'tabungan' => $tabungan,
        'saldoTabungan' => $saldoTabungan,
        'totalSetoran' => $totalSetoran,
        'totalPenarikan' => $totalPenarikan,
        'totalDibayarInfaq' => $totalDibayarInfaq,
        'totalTagihanInfaq' => $totalTagihanInfaq,
        'sisaPembayaranInfaq' => $sisaPembayaranInfaq,
        'persentaseInfaq' => $persentaseInfaq,
        // Data daftar ulang
        'nominal_daftar_ulang' => $nominal_daftar_ulang,
        'tahun_ajaran_sekarang' => $tahunAjaranSekarang,
        'status_daftar_ulang' => $status_daftar_ulang,
        'batas_waktu_daftar_ulang' => $batas_waktu_daftar_ulang,
        'pembayaran_daftar_ulang' => $pembayaran_daftar_ulang
    ]);
}

    /**
     * Menampilkan halaman bukti pembayaran untuk siswa
     */
    public function bukti(Request $request)
    {
        $siswa = Siswa::where('nisn', session('nisn'))->first();
        
        if (!$siswa) {
            Alert::error('Error!', 'Data siswa tidak ditemukan.');
            return redirect()->back();
        }

        $data = [
            'user' => (object) [
                'name' => session('nama'),
                'email' => session('nisn') . '@siswa'
            ],
            'siswa' => $siswa,
            'buktiPembayaran' => BuktiPembayaran::where('id_siswa', $siswa->id)
                ->orderBy('created_at', 'desc')
                ->paginate(10),
        ];

        return view('dashboard.siswa.bukti', $data);
    }

    /**
     * Menyimpan bukti pembayaran dari siswa
     */
    public function storeBukti(Request $request)
    {
        $request->validate([
            'jenis' => 'required|in:spp,daftar_ulang', // tambahkan validasi jenis
            'bulan' => 'required|string',
            'tahun' => 'required|string',
            'keterangan' => 'nullable|string',
            'bukti_pembayaran' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $siswa = Siswa::where('nisn', session('nisn'))->first();
        
        if (!$siswa) {
            Alert::error('Error!', 'Data siswa tidak ditemukan.');
            return redirect()->back();
        }

        try {
            // Upload bukti pembayaran
            if ($request->hasFile('bukti_pembayaran')) {
                $file = $request->file('bukti_pembayaran');
                $fileName = time() . '_' . $file->getClientOriginalName();
                $filePath = $file->storeAs('bukti_pembayaran', $fileName, 'public');
            }

            // Simpan data bukti pembayaran
            BuktiPembayaran::create([
                'id_siswa' => $siswa->id,
                'jenis' => $request->jenis, // tambahkan jenis
                'kelas' => $siswa->kelas->nama_kelas ?? '-',
                'bulan' => $request->bulan,
                'tahun' => $request->tahun,
                'keterangan' => $request->keterangan,
                'bukti_pembayaran' => $filePath,
                'status' => 'pending',
            ]);

            Alert::success('Berhasil!', 'Bukti pembayaran berhasil diupload dan menunggu verifikasi admin.');
            return redirect()->route('siswa.bukti');

        } catch (\Exception $e) {
            Alert::error('Error!', 'Terjadi kesalahan saat upload: ' . $e->getMessage());
            return redirect()->back();
        }
    }
    /**
     * Menghapus bukti pembayaran
     */
    public function destroyBukti($id)
    {
        try {
            $siswa = Siswa::where('nisn', session('nisn'))->first();
            $buktiPembayaran = BuktiPembayaran::findOrFail($id);
            
            // Cek apakah bukti pembayaran milik siswa yang login
            if ($buktiPembayaran->id_siswa != $siswa->id) {
                Alert::error('Error!', 'Anda tidak memiliki akses untuk menghapus bukti pembayaran ini.');
                return back();
            }

            // Hanya bisa menghapus yang statusnya pending
            if ($buktiPembayaran->status != 'pending') {
                Alert::error('Error!', 'Bukti pembayaran yang sudah diverifikasi tidak dapat dihapus.');
                return back();
            }

            // Hapus file dari storage
            if (Storage::exists('public/' . $buktiPembayaran->bukti_pembayaran)) {
                Storage::delete('public/' . $buktiPembayaran->bukti_pembayaran);
            }

            $buktiPembayaran->delete();
            Alert::success('Berhasil!', 'Bukti pembayaran berhasil dihapus.');

        } catch (\Exception $e) {
            Alert::error('Error!', 'Terjadi kesalahan: ' . $e->getMessage());
        }

        return back();
    }
}