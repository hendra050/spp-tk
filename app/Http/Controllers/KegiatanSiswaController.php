<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\PembayaranKegiatan;
use App\Models\SiswaKegiatan;
use App\Models\Siswa;
use App\Models\KegiatanTahunan;
use App\Models\User;
use Alert;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class KegiatanSiswaController extends Controller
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
    // Pastikan menggunakan model PembayaranKegiatan, bukan SiswaKegiatan
    $query = \App\Models\PembayaranKegiatan::with(['siswa', 'kegiatan']);

    // Fitur Pencarian
    if ($request->filled('search')) {
        $search = $request->search;
        $query->whereHas('siswa', function($q) use ($search) {
            $q->where('nama', 'like', '%' . $search . '%')
              ->orWhere('nisn', 'like', '%' . $search . '%');
        });
    }

    $pembayaran = $query->orderBy('created_at', 'desc')->paginate(10);

    return view('dashboard.entri-kegiatan.index', [
        'pembayaran' => $pembayaran,
        'user' => User::find(auth()->user()->id),
        'search' => $request->search ?? '',
    ]);
}

public function cariSiswa(Request $request)
{
    $request->validate([
        'nisn' => 'required|exists:siswa,nisn'
    ]);

    $siswa = Siswa::with(['kegiatanTahunan'])->where('nisn', $request->nisn)->first();
    
    // Hanya ambil kegiatan yang diikuti siswa saja
    $kegiatanDiikuti = $siswa->kegiatanTahunan;

    // Hitung total untuk setiap kegiatan yang diikuti (PER BULAN)
    $detailKegiatan = [];
    $totalSemuaKegiatan = 0;
    $totalDibayarSemua = 0;
    $sisaSemua = 0;

    // Tentukan bulan yang aktif (bisa dari input atau default bulan ini)
    $bulanAktif = $request->bulan ?? date('Y-m');

    foreach ($kegiatanDiikuti as $kegiatan) {
        // Nominal sudah per bulan, jadi langsung pakai
        $nominalPerBulan = $kegiatan->nominal;

        // Hitung total yang sudah dibayar untuk BULAN INI
        $totalDibayarBulanIni = \App\Models\PembayaranKegiatan::where('siswa_id', $siswa->id)
            ->where('kegiatan_tahunan_id', $kegiatan->id)
            ->where('bulan', $bulanAktif)
            ->sum('jumlah_bayar');
        
        $sisaPembayaran = max($nominalPerBulan - $totalDibayarBulanIni, 0);
        $isLunas = ($totalDibayarBulanIni >= $nominalPerBulan);

        $detailKegiatan[] = [
            'kegiatan' => $kegiatan,
            'partisipasi' => 'ikut',
            'alasan_tidak_ikut' => null,
            'total_dibayar' => $totalDibayarBulanIni,
            'sisa_pembayaran' => $sisaPembayaran,
            'is_lunas' => $isLunas,
            'nominal_per_bulan' => $nominalPerBulan
        ];

        // Hitung total
        $totalSemuaKegiatan += $nominalPerBulan;
        $totalDibayarSemua += $totalDibayarBulanIni;
    }

    $sisaSemua = max($totalSemuaKegiatan - $totalDibayarSemua, 0);

    return view('dashboard.entri-kegiatan.index', [
        'pembayaran' => \App\Models\PembayaranKegiatan::with(['siswa', 'kegiatan'])
                        ->where('siswa_id', $siswa->id)
                        ->orderBy('tgl_bayar', 'desc')
                        ->paginate(10),
        'siswa' => $siswa,
        'detailKegiatan' => $detailKegiatan,
        'total_semua_kegiatan' => $totalSemuaKegiatan,
        'total_dibayar_semua' => $totalDibayarSemua,
        'sisa_semua' => $sisaSemua,
        'bulan_aktif' => $bulanAktif,
        'user' => User::find(auth()->user()->id)
    ]);
}

    public function updatePartisipasi(Request $request, $siswaId)
    {
        $request->validate([
            'kegiatan_id' => 'required|exists:kegiatan_tahunan,id',
            'partisipasi' => 'required|in:ikut,tidak_ikut',
            'alasan_tidak_ikut' => 'nullable|string|max:255'
        ]);

        try {
            $siswa = Siswa::findOrFail($siswaId);
            
            if ($request->partisipasi === 'ikut') {
                // Tambahkan ke kegiatan_siswa
                SiswaKegiatan::firstOrCreate([
                    'siswa_id' => $siswaId,
                    'kegiatan_tahunan_id' => $request->kegiatan_id
                ]);
            } else {
                // Hapus dari kegiatan_siswa
                SiswaKegiatan::where('siswa_id', $siswaId)
                    ->where('kegiatan_tahunan_id', $request->kegiatan_id)
                    ->delete();
            }

            Alert::success('Berhasil!', 'Status partisipasi berhasil diperbarui');
            return redirect()->route('entri-kegiatan.cari-siswa', [
                'nisn' => $siswa->nisn
            ]);

        } catch (\Exception $e) {
            Log::error('Error updating partisipasi: '.$e->getMessage());
            Alert::error('Error!', 'Terjadi kesalahan saat memperbarui status partisipasi');
            return back();
        }
    }

public function store(Request $request)
{
    $validator = Validator::make($request->all(), [
        'id_siswa' => 'required|exists:siswa,id',
        'nisn' => 'required|exists:siswa,nisn',
        'id_kegiatan' => 'required|exists:kegiatan_tahunan,id',
        'jumlah_bayar' => 'required|numeric|min:1',
        'tgl_bayar' => 'required|date',
        'bulan' => 'required|date_format:Y-m'
    ], [
        'required' => 'Field :attribute wajib diisi',
        'min' => 'Pembayaran tidak boleh kurang dari :min',
        'date_format' => 'Format bulan harus YYYY-MM'
    ]);

    if ($validator->fails()) {
        return redirect()
                ->route('entri-kegiatan.cari-siswa', ['nisn' => $request->nisn])
                ->withErrors($validator)
                ->withInput();
    }

    try {
        $siswa = Siswa::findOrFail($request->id_siswa);
        $kegiatan = KegiatanTahunan::findOrFail($request->id_kegiatan);
        
        // Pastikan siswa berpartisipasi dalam kegiatan ini
        \App\Models\SiswaKegiatan::firstOrCreate([
            'siswa_id' => $request->id_siswa,
            'kegiatan_tahunan_id' => $request->id_kegiatan
        ]);

        // Nominal sudah per bulan, jadi langsung pakai
        $nominalPerBulan = $kegiatan->nominal;

        // Hitung total yang sudah dibayar untuk BULAN INI
        $totalDibayarBulanIni = \App\Models\PembayaranKegiatan::where('siswa_id', $request->id_siswa)
            ->where('kegiatan_tahunan_id', $request->id_kegiatan)
            ->where('bulan', $request->bulan)
            ->sum('jumlah_bayar');
        
        $totalSetelahBayar = $totalDibayarBulanIni + $request->jumlah_bayar;
        $isLunas = ($totalSetelahBayar >= $nominalPerBulan);
        
        // Hitung angsuran keberapa untuk BULAN INI
        $angsuranKe = \App\Models\PembayaranKegiatan::where('siswa_id', $request->id_siswa)
            ->where('kegiatan_tahunan_id', $request->id_kegiatan)
            ->where('bulan', $request->bulan)
            ->count() + 1;

        // Buat pembayaran baru
        $pembayaran = \App\Models\PembayaranKegiatan::create([
            'siswa_id' => $request->id_siswa,
            'kegiatan_tahunan_id' => $request->id_kegiatan,
            'jumlah_bayar' => $request->jumlah_bayar,
            'tgl_bayar' => $request->tgl_bayar,
            'bulan' => $request->bulan,
            'angsuran_ke' => $angsuranKe,
            'is_lunas' => $isLunas,
            'keterangan' => 'Angsuran ke-' . $angsuranKe . ' Bulan ' . $request->bulan
        ]);

        // Jika lunas, update SEMUA angsuran untuk BULAN INI
        if ($isLunas) {
            \App\Models\PembayaranKegiatan::where('siswa_id', $request->id_siswa)
                ->where('kegiatan_tahunan_id', $request->id_kegiatan)
                ->where('bulan', $request->bulan)
                ->update(['is_lunas' => true]);
        }

        Alert::success('Berhasil!', 'Pembayaran kegiatan berhasil disimpan!');
        return redirect()->route('entri-kegiatan.cari-siswa', [
            'nisn' => $siswa->nisn,
            'bulan' => $request->bulan
        ]);

    } catch (\Exception $e) {
        Log::error('Error creating pembayaran kegiatan: '.$e->getMessage());
        Alert::error('Error!', 'Terjadi kesalahan saat menyimpan pembayaran kegiatan: ' . $e->getMessage());
        return redirect()->route('entri-kegiatan.cari-siswa', ['nisn' => $request->nisn])
            ->withInput();
    }
}

    public function edit($id)
    {
        $pembayaran = SiswaKegiatan::with(['siswa', 'kegiatan'])->findOrFail($id);
        
        return view('dashboard.entri-kegiatan.edit', [
            'edit' => $pembayaran,
            'user' => User::find(auth()->user()->id)
        ]);
    }

    // public function update(Request $request, $id)
    // {
    //     // Implementasi update jika diperlukan
    // }

    public function destroy($id)
    {
        $siswaKegiatan = SiswaKegiatan::findOrFail($id);
        
        if($siswaKegiatan->delete()) {
            Alert::success('Berhasil!', 'Partisipasi kegiatan berhasil dihapus!');
        } else {
            Alert::error('Terjadi Kesalahan!', 'Partisipasi kegiatan gagal dihapus!');
        }
        
        return back();
    }

    public function history(Request $request)
{
    $query = \App\Models\PembayaranKegiatan::with(['siswa', 'kegiatan']);

    // Filter Tahun
    if ($request->filled('tahun')) {
        $query->whereYear('tgl_bayar', $request->tahun);
    }

    // Filter Bulan
    if ($request->filled('bulan')) {
        $query->whereMonth('tgl_bayar', $request->bulan);
    }

    // Filter Status
    if ($request->filled('status')) {
        if ($request->status == 'lunas') {
            $query->where('is_lunas', true);
        } elseif ($request->status == 'belum_lunas') {
            $query->where('is_lunas', false);
        }
    }

    // Fitur Pencarian
    if ($request->filled('search')) {
        $search = $request->search;
        $query->whereHas('siswa', function($q) use ($search) {
            $q->where('nama', 'like', '%' . $search . '%')
              ->orWhere('nisn', 'like', '%' . $search . '%');
        });
    }

    $pembayaran = $query->orderBy('tgl_bayar', 'desc')
                       ->orderBy('created_at', 'desc')
                       ->paginate(10);

    // Get available years from database
    $availableYears = \App\Models\PembayaranKegiatan::selectRaw('YEAR(tgl_bayar) as year')
        ->distinct()
        ->orderBy('year', 'desc')
        ->pluck('year');

    return view('dashboard.history-kegiatan.index', [
        'pembayaran' => $pembayaran,
        'user' => User::find(auth()->user()->id),
        'search' => $request->search ?? '',
        'tahun' => $request->tahun ?? '',
        'bulan' => $request->bulan ?? '',
        'status' => $request->status ?? '',
        'availableYears' => $availableYears
    ]);
}

    // Tambahkan method untuk menghapus pembayaran kegiatan
    public function destroyPembayaran($id)
    {
        try {
            $pembayaran = \App\Models\PembayaranKegiatan::findOrFail($id);
            $pembayaran->delete();

            Alert::success('Berhasil!', 'Data pembayaran kegiatan berhasil dihapus!');
            return redirect()->route('history-kegiatan.index');
            
        } catch (\Exception $e) {
            Log::error('Error deleting pembayaran kegiatan: '.$e->getMessage());
            Alert::error('Error!', 'Terjadi kesalahan saat menghapus data pembayaran');
            return back();
        }
    }
    

    public function cetak($id)
{
    try {
        $pembayaran = \App\Models\PembayaranKegiatan::with(['siswa', 'kegiatan'])->findOrFail($id);
        
        $data = [
            'pembayaran' => $pembayaran,
            'user' => User::find(auth()->user()->id)
        ];

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.cetak-kegiatan', $data)
            ->setPaper('a4', 'portrait');
            
        return $pdf->download('Bukti-Pembayaran-Kegiatan-' . $pembayaran->siswa->nisn . '-' . $pembayaran->id . '.pdf');
        
    } catch (\Exception $e) {
        Log::error('Error cetak pembayaran kegiatan: '.$e->getMessage());
        Alert::error('Error!', 'Data pembayaran tidak ditemukan');
        return back();
    }
}
}