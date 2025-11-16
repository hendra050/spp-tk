<?php

namespace App\Http\Controllers;

use App\Models\BuktiPembayaran;
use App\Models\User;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;

class BuktiPembayaranController extends Controller
{
    public function __construct(){
        $this->middleware([
            'auth',
            'privilege:admin'
        ]);
    }

    public function index(Request $request)
    {
        $buktiPembayaran = BuktiPembayaran::with('siswa')
            ->when($request->search, function($query) use ($request) {
                return $query->whereHas('siswa', function($q) use ($request) {
                    $q->where('nama', 'like', "%{$request->search}%")
                      ->orWhere('nisn', 'like', "%{$request->search}%");
                });
            })
            ->when($request->tahun, function($query) use ($request) {
                return $query->where('tahun', $request->tahun);
            })
            ->when($request->bulan, function($query) use ($request) {
                return $query->where('bulan', $request->bulan);
            })
            ->when($request->status, function($query) use ($request) {
                return $query->where('status', $request->status);
            })
            ->when($request->jenis, function($query) use ($request) { // tambahkan filter jenis
                return $query->where('jenis', $request->jenis);
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        // Ambil tahun-tahun yang tersedia untuk filter
        $availableYears = BuktiPembayaran::select('tahun')
            ->distinct()
            ->orderBy('tahun', 'desc')
            ->pluck('tahun')
            ->toArray();

        $data = [
            'user' => User::find(auth()->user()->id),
            'buktiPembayaran' => $buktiPembayaran,
            'availableYears' => $availableYears,
        ];

        return view('dashboard.bukti-pembayaran.index', $data);
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,disetujui,ditolak'
        ]);

        $buktiPembayaran = BuktiPembayaran::findOrFail($id);
        $buktiPembayaran->update([
            'status' => $request->status
        ]);

        Alert::success('Berhasil!', 'Status berhasil diperbarui.');
        return redirect()->back();
    }
}