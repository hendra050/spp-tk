<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Spp;
use App\Models\User;
use App\Models\Kelas;
use Alert;

class SppController extends Controller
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
            'spp' => Spp::with('kelas')->orderBy('id', 'ASC')->paginate(10),
            'user' => User::find(auth()->user()->id),
            'kelas' => Kelas::all()
        ];
      
        return view('dashboard.data-spp.index', $data);
    }

    public function create()
    {
        $data = [
            'kelas' => Kelas::all(),
            'user' => User::find(auth()->user()->id)
        ];
        
        return view('dashboard.data-spp.create', $data);
    }

    public function store(Request $request)
    {
        $messages = [
            'required' => ':attribute tidak boleh kosong!',
            'numeric' => ':attribute harus berupa angka!',
            'min' => ':attribute minimal harus :min angka!',
            'max' => ':attribute maksimal harus :max angka!',
            'integer' => ':attribute harus berupa nilai uang tanpa titik!'
        ];
        
        $validasi = $request->validate([
            'tahun' => 'required|min:4|max:4',
            'id_kelas' => 'required|exists:kelas,id',
            'nominal_spp' => 'required|integer'
        ], $messages);
        
        if($validasi) :
            $store = Spp::create([
                'tahun' => $request->tahun,
                'id_kelas' => $request->id_kelas,
                'nominal_spp' => $request->nominal_spp
            ]);
            
            if($store) :
                Alert::success('Berhasil!', 'Data SPP Berhasil Ditambahkan');
            else :
                Alert::error('Gagal!', 'Data SPP Gagal Ditambahkan');
            endif;
        endif;
        
        return redirect('dashboard/data-spp');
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
        $data = [
            'edit' => Spp::with(['kelas'])->find($id),
            'kelas' => Kelas::all(),
            'user' => User::find(auth()->user()->id)
        ];
    
        return view('dashboard.data-spp.edit', $data);
    }

    public function update(Request $req, $id)
    {
        $messages = [
            'required' => ':attribute tidak boleh kosong!',
            'numeric' => ':attribute harus berupa angka!',
            'min' => ':attribute minimal harus :min angka!',
            'max' => ':attribute maksimal harus :max angka!',
            'integer' => ':attribute harus berupa nilai uang tanpa titik!'
        ];
        
        $validasi = $req->validate([
            'tahun' => 'required|min:4|max:4',
            'id_kelas' => 'required|exists:kelas,id',
            'nominal_spp' => 'required|integer'
        ], $messages);
        
        if($update = Spp::find($id)) :         
            $stat = $update->update([
                'tahun' => $req->tahun,
                'id_kelas' => $req->id_kelas,
                'nominal_spp' => $req->nominal_spp
            ]);
            
            if($stat) :
                Alert::success('Berhasil!', 'Data SPP Berhasil di Edit');
            else :
                Alert::error('Terjadi Kesalahan!', 'Data SPP Gagal di Edit');
                return back();
            endif;
        endif;
        
        return redirect('dashboard/data-spp');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        try {
            $spp = Spp::findOrFail($id);
            
            if ($spp->pembayaran()->exists()) {
                Alert::error('Gagal!', 'Tidak dapat menghapus SPP karena sudah ada data pembayaran terkait');
                return back();
            }
            
            if ($spp->delete()) {
                Alert::success('Berhasil!', 'Data SPP berhasil dihapus');
            } else {
                Alert::error('Gagal!', 'Data SPP gagal dihapus');
            }
        } catch (\Exception $e) {
            Alert::error('Error!', 'Terjadi kesalahan: ' . $e->getMessage());
        }
        
        return back();
    }
}