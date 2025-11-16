<?php

namespace App\Http\Controllers;

use Alert;
use App\Models\InfaqGedung;
use App\Models\Inklusi;
use App\Models\KegiatanTahunan;
use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\Spp;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class SiswaController extends Controller
{
    public function __construct()
    {
        $this->middleware([
            'auth',
            'privilege:admin',
        ]);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $query = Siswa::with(['kelas', 'spp', 'infaqGedung', 'kegiatanTahunan']);

        $perPage = $request->get('per_page', 10);

        if ($request->filled('kelas_id')) {
            $query->where('id_kelas', $request->kelas_id);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', '%'.$search.'%')
                    ->orWhere('nisn', 'like', '%'.$search.'%');
            });
        }

        if ($request->filled('sort_by') && $request->filled('order')) {
            $query->orderBy($request->sort_by, $request->order);
        } else {
            $query->orderBy('id', 'desc');
        }

        return view('dashboard.data-siswa.index', [
            'user' => User::find(auth()->user()->id),
            'siswa' => $query->paginate($perPage)->appends($request->all()),
            'allKelas' => Kelas::all(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $data = [
            'user' => User::find(auth()->user()->id),
            'kelas' => Kelas::all(),
            'spp' => Spp::with('kelas')->get(),
            'infaq' => InfaqGedung::all(),
            'kegiatan_tahunan' => KegiatanTahunan::all(),
        ];

        return view('dashboard.data-siswa.create', $data);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        Log::debug('Data Request:', $request->all());

        $messages = [
            'required' => ':attribute tidak boleh kosong!',
            'numeric' => ':attribute harus berupa angka!',
            'integer' => ':attribute harus berupa bilangan bulat!',
            'unique' => ':attribute sudah terdaftar!',
        ];

        $validasi = $request->validate([
            'nisn' => 'required|numeric|unique:siswa,nisn|digits:10',
            'nama' => 'required|max:35',
            'id_kelas' => 'required|integer|exists:kelas,id',
            'nomor_telp' => 'required|numeric',
            'alamat' => 'required',
            'id_infaq_gedung' => 'nullable|integer|exists:infaq_gedung,id',
            'id_spp' => 'required|integer|exists:spp,id',
            'kegiatan_tahunan' => 'nullable|array',
            'kegiatan_tahunan.*' => 'integer|exists:kegiatan_tahunan,id',
            'potongan_spp' => 'nullable|boolean',
        ], $messages);

        try {
            $siswa = Siswa::create([
                'nisn' => $request->nisn,
                'nama' => $request->nama,
                'id_kelas' => $request->id_kelas,
                'nomor_telp' => $request->nomor_telp,
                'alamat' => $request->alamat,
                'id_infaq_gedung' => $request->id_infaq_gedung,
                'id_spp' => $request->id_spp,
                'potongan_spp' => $request->has('potongan_spp') ? 1 : 0,
            ]);

            if ($request->has('kegiatan_tahunan')) {
                $siswa->kegiatanTahunan()->attach($request->kegiatan_tahunan);
            }

            Alert::success('Berhasil!', 'Data Berhasil di Tambahkan');

            return redirect()->route('data-siswa.index');
        } catch (\Exception $e) {
            Alert::error('Error!', 'Terjadi kesalahan: '.$e->getMessage());
            return back()->withInput()->withErrors($e->getMessage());
        }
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
        $siswa = Siswa::with('kegiatanTahunan')->find($id);
        
        $data = [
            'user' => User::find(auth()->user()->id),
            'siswa' => $siswa,
            'kelas' => Kelas::all(),
            'spp' => Spp::all(),
            'infaq' => InfaqGedung::all(),
            'kegiatan_tahunan' => KegiatanTahunan::all(),
            'selected_kegiatan' => $siswa->kegiatanTahunan->pluck('id')->toArray(),
        ];

        return view('dashboard.data-siswa.edit', $data);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        Log::debug('Data Request Update:', $request->all());

        $messages = [
            'required' => ':attribute tidak boleh kosong!',
            'numeric' => ':attribute harus berupa angka!',
            'integer' => ':attribute harus berupa bilangan bulat!',
            'max' => ':attribute maksimal :max karakter!',
            'array' => ':attribute harus berupa array!',
        ];

        $validasi = $request->validate([
            'nisn' => 'required|numeric|unique:siswa,nisn,'.$id,
            'nama' => 'required|max:50',
            'id_kelas' => 'required|integer|exists:kelas,id',
            'nomor_telp' => 'required|numeric',
            'alamat' => 'required',
            'id_infaq_gedung' => 'nullable|integer|exists:infaq_gedung,id',
            'id_spp' => 'required|integer|exists:spp,id',
            'kegiatan_tahunan' => 'nullable|array',
            'kegiatan_tahunan.*' => 'integer|exists:kegiatan_tahunan,id',
            'potongan_spp' => 'nullable|boolean',
        ], $messages);

        try {
            $siswa = Siswa::findOrFail($id);
            $update = $siswa->update([
                'nisn' => $request->nisn,
                'nama' => $request->nama,
                'id_kelas' => $request->id_kelas,
                'nomor_telp' => $request->nomor_telp,
                'alamat' => $request->alamat,
                'id_infaq_gedung' => $request->id_infaq_gedung,
                'id_spp' => $request->id_spp,
                'potongan_spp' => $request->has('potongan_spp') ? 1 : 0,
            ]);

            if ($request->has('kegiatan_tahunan')) {
                $siswa->kegiatanTahunan()->sync($request->kegiatan_tahunan);
            } else {
                $siswa->kegiatanTahunan()->detach();
            }

            if ($update) {
                Alert::success('Berhasil!', 'Data Berhasil di Update');
                return redirect()->route('data-siswa.index');
            }
        } catch (\Exception $e) {
            Alert::error('Error!', 'Terjadi kesalahan: '.$e->getMessage());
            return back()->withInput()->withErrors($e->getMessage());
        }

        Alert::error('Error!', 'Gagal mengupdate data siswa');
        return back()->withInput();
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */

    public function destroy($id)
    {
        $siswa = Siswa::find($id);
        
        if ($siswa) {
            // Detach semua relasi kegiatan tahunan sebelum hapus
            $siswa->kegiatanTahunan()->detach();
            
            if ($siswa->delete()) {
                Alert::success('Berhasil!', 'Data Berhasil di Hapus');
            } else {
                Alert::error('Terjadi Kesalahan!', 'Data Gagal di Hapus');
            }
        } else {
            Alert::error('Terjadi Kesalahan!', 'Data tidak ditemukan');
        }

        return back();
    }
}