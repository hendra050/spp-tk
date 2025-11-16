<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\InfaqGedung;
use App\Models\User;
use RealRashid\SweetAlert\Facades\Alert;

class InfaqGedungController extends Controller
{
    public function __construct(){
        $this->middleware([
            'auth',
            'privilege:admin'
        ]);
    }

    public function index()
    {
        $data = [
            'user' => User::find(auth()->user()->id),
            'infaq' => InfaqGedung::orderBy('id', 'DESC')->paginate(10),
        ];

        return view('dashboard.infaq-gedung.index', $data);
    }

    public function create()
    {
        return view('dashboard.infaq-gedung.create', [
            'user' => User::find(auth()->user()->id)
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'paket' => 'required|max:50',
            'nominal_buku' => 'required|integer',
            'nominal_kbm' => 'nullable|integer',
            'nominal_kegiatan' => 'nullable|integer',
            'pendaftaran' => 'nullable|integer',
            'seragam' => 'nullable|integer',
            'pangkal' => 'nullable|integer',
            'infaq' => 'nullable|integer',
            'jumlah_angsuran' => 'required|integer',
            // nominal_per_angsuran dihapus dari validasi karena auto calculate
        ]);

        // Hitung nominal_total
        $nominal_total = $request->nominal_buku 
            + ($request->nominal_kbm ?? 0) 
            + ($request->nominal_kegiatan ?? 0)
            + ($request->pendaftaran ?? 0)
            + ($request->seragam ?? 0)
            + ($request->pangkal ?? 0)
            + ($request->infaq ?? 0);

        // Hitung nominal_per_angsuran
        $nominal_per_angsuran = ceil($nominal_total / $request->jumlah_angsuran);

        InfaqGedung::create([
            'paket' => $request->paket,
            'nominal_buku' => $request->nominal_buku,
            'nominal_kbm' => $request->nominal_kbm,
            'nominal_kegiatan' => $request->nominal_kegiatan,
            'pendaftaran' => $request->pendaftaran,
            'seragam' => $request->seragam,
            'pangkal' => $request->pangkal,
            'infaq' => $request->infaq,
            'nominal_total' => $nominal_total,
            'jumlah_angsuran' => $request->jumlah_angsuran,
            'nominal_per_angsuran' => $nominal_per_angsuran
        ]);

        Alert::success('Berhasil!', 'Data berhasil ditambahkan');
        return redirect()->route('infaq-gedung.index');
    }

    public function edit($id)
    {
        return view('dashboard.infaq-gedung.edit', [
            'user' => User::find(auth()->user()->id),
            'infaq' => InfaqGedung::findOrFail($id),
        ]);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'paket' => 'required|max:50',
            'nominal_buku' => 'required|integer',
            'nominal_kbm' => 'nullable|integer',
            'nominal_kegiatan' => 'nullable|integer',
            'pendaftaran' => 'nullable|integer',
            'seragam' => 'nullable|integer',
            'pangkal' => 'nullable|integer',
            'infaq' => 'nullable|integer',
            'jumlah_angsuran' => 'required|integer',
        ]);

        // Hitung nominal_total
        $nominal_total = $request->nominal_buku 
            + ($request->nominal_kbm ?? 0) 
            + ($request->nominal_kegiatan ?? 0)
            + ($request->pendaftaran ?? 0)
            + ($request->seragam ?? 0)
            + ($request->pangkal ?? 0)
            + ($request->infaq ?? 0);

        // Hitung nominal_per_angsuran
        $nominal_per_angsuran = ceil($nominal_total / $request->jumlah_angsuran);

        $infaq = InfaqGedung::findOrFail($id);
        $infaq->update([
            'paket' => $request->paket,
            'nominal_buku' => $request->nominal_buku,
            'nominal_kbm' => $request->nominal_kbm,
            'nominal_kegiatan' => $request->nominal_kegiatan,
            'pendaftaran' => $request->pendaftaran,
            'seragam' => $request->seragam,
            'pangkal' => $request->pangkal,
            'infaq' => $request->infaq,
            'nominal_total' => $nominal_total,
            'jumlah_angsuran' => $request->jumlah_angsuran,
            'nominal_per_angsuran' => $nominal_per_angsuran
        ]);

        Alert::success('Berhasil!', 'Data berhasil diupdate');
        return redirect()->route('infaq-gedung.index');
}

    public function destroy($id) 
    {
        try {
            $infaq = InfaqGedung::withCount('siswa')->findOrFail($id);

            if ($infaq->siswa_count > 0) {
                Alert::error('Gagal!', 'Tidak dapat menghapus karena ada siswa yang terkait');
                return back();
            }

            if ($infaq->delete()) {
                Alert::success('Berhasil!', 'Data berhasil dihapus');
            } else {
                Alert::error('Gagal!', 'Data gagal dihapus');
            }

        } catch (\Exception $e) {
            Alert::error('Error!', 'Terjadi kesalahan: ' . $e->getMessage());
        }

        return back();
    }
}