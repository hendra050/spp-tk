@extends('layouts.dashboard')

@section('breadcrumb')
    <li class="breadcrumb-item">Dashboard</li>
    <li class="breadcrumb-item">Kelas</li>
    <li class="breadcrumb-item active">Edit</li>
@endsection

@section('content')

    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    <div class="card-title">{{ __('Edit Kelas') }}</div>
                    
                    <form method="post" action="{{ url('/dashboard/data-kelas', $edit->id) }}">
                        @csrf
                        @method('put')
                        
                        <div class="form-group">
                            <label>Nama Kelas</label>
                            <input type="text" class="form-control @error('nama_kelas') is-invalid @enderror" 
                                name="nama_kelas" value="{{ old('nama_kelas', $edit->nama_kelas) }}">
                            <span class="text-danger">@error('nama_kelas') {{ $message }} @enderror</span>
                        </div>

                        <div class="form-group">
                            <label>Jenjang Pendidikan</label>
                            <select class="form-control @error('jenjang') is-invalid @enderror" name="jenjang">
                                <option value="">-- Pilih Jenjang --</option>
                                <option value="TK" {{ old('jenjang', $edit->jenjang) == 'TK' ? 'selected' : '' }}>TK</option>
                                <option value="SD" {{ old('jenjang', $edit->jenjang) == 'SD' ? 'selected' : '' }}>SD</option>
                                <option value="SMP" {{ old('jenjang', $edit->jenjang) == 'SMP' ? 'selected' : '' }}>SMP</option>
                                <option value="SMA" {{ old('jenjang', $edit->jenjang) == 'SMA' ? 'selected' : '' }}>SMA</option>
                            </select>
                            <span class="text-danger">
                                @error('jenjang')
                                    {{ $message }}
                                @enderror
                            </span>
                        </div>

                        <button type="submit" class="btn btn-success btn-rounded">
                            <i class="mdi mdi-check"></i> Simpan
                        </button>

                        <a href="{{ url('/dashboard/data-kelas') }}" class="btn btn-secondary btn-rounded">
                            <i class="mdi mdi-close"></i> Batal
                        </a>
                    </form>
                </div>
            </div>     
        </div>     
    </div>

@endsection

@section('sweet')
function deleteData(id){
    Swal.fire({
        title: 'PERINGATAN!',
        text: "Yakin ingin menghapus data kelas?",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yakin',
        cancelButtonText: 'Batal',
    }).then((result) => {
        if (result.value) {
            $('#delete'+id).submit();
        }
    });
}
@endsection