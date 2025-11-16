@extends('layouts.dashboard')

@section('breadcrumb')
    <li class="breadcrumb-item">Dashboard</li>
    <li class="breadcrumb-item">SPP</li>
    <li class="breadcrumb-item active">Edit</li>
@endsection

@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    <div class="card-title">{{ __('Edit SPP') }}</div>
                    
                    <form method="post" action="{{ url('/dashboard/data-spp', $edit->id) }}">
                        @csrf
                        @method('put')
                        
                        <div class="form-group">
                            <label>Tahun</label>
                            <input type="number" class="form-control @error('tahun') is-invalid @enderror" 
                                   name="tahun" value="{{ old('tahun', $edit->tahun) }}" min="2020" max="2030" required>
                            <span class="text-danger">@error('tahun') {{ $message }} @enderror</span>
                        </div>
                        
                        <div class="form-group">
                            <label>Kelas</label>
                            <select class="form-control @error('id_kelas') is-invalid @enderror" name="id_kelas" required>
                                <option value="">-- Pilih Kelas --</option>
                                @foreach($kelas as $k)
                                    <option value="{{ $k->id }}" {{ old('id_kelas', $edit->id_kelas) == $k->id ? 'selected' : '' }}>
                                        {{ $k->nama_kelas }}
                                    </option>
                                @endforeach
                            </select>
                            <span class="text-danger">@error('id_kelas') {{ $message }} @enderror</span>
                        </div>
                        
                        <div class="form-group">
                            <label>Nominal SPP (Rp)</label>
                            <input type="number" class="form-control @error('nominal_spp') is-invalid @enderror" 
                                   name="nominal_spp" value="{{ old('nominal_spp', $edit->nominal_spp) }}" 
                                   min="0" required>
                            <span class="text-danger">@error('nominal_spp') {{ $message }} @enderror</span>
                        </div>

                        <a href="{{ url('dashboard/data-spp') }}" class="btn btn-primary btn-rounded">
                            <i class="mdi mdi-chevron-left"></i> Kembali
                        </a>
                        
                        <button type="submit" class="btn btn-success btn-rounded float-right">
                            <i class="mdi mdi-check"></i> Simpan
                        </button>
                    </form>
                </div>
            </div>     
        </div>
    </div>
@endsection