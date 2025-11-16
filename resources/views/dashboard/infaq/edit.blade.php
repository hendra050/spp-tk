@extends('layouts.dashboard')

@section('breadcrumb')
   <li class="breadcrumb-item">Dashboard</li>
   <li class="breadcrumb-item">Infaq Gedung</li>
   <li class="breadcrumb-item active">Edit</li>
@endsection

@section('content')
<div class="row">
   <div class="col-md-12">
      <div class="card">
         <div class="card-body">
            <div class="card-title">Edit Pembayaran Infaq Gedung</div>
            
            <form method="post" action="{{ route('infaq.update', $edit->id) }}">
               @csrf
               @method('put')
               
               <div class="form-group">
                  <label>NISN Siswa</label>
                  <input type="text" class="form-control" 
                         value="{{ $edit->siswa->nisn }}" readonly>
               </div>
               
               <div class="form-group">
                  <label>Nama Siswa</label>
                  <input type="text" class="form-control" value="{{ $edit->siswa->nama }}" readonly>
               </div>

               <div class="row">
                  <div class="col-md-6">
                     <div class="form-group">
                        <label>Paket Infaq</label>
                        <input type="text" class="form-control" 
                               value="{{ $edit->infaqGedung->paket ?? '-' }}" readonly>
                     </div>
                  </div>
                  <div class="col-md-6">
                     <div class="form-group">
                        <label>Total Infaq Gedung</label>
                        <input type="text" class="form-control" 
                               value="Rp {{ number_format($edit->infaqGedung->nominal_total ?? 0, 0, ',', '.') }}" readonly>
                     </div>
                  </div>
               </div>

               <!-- Informasi Pembayaran -->
               <div class="row">
                  <div class="col-md-4">
                     <div class="form-group">
                        <label>Total Sudah Dibayar</label>
                        @php
                            $totalDibayar = $edit->siswa->angsuranInfaq->sum('jumlah_bayar');
                        @endphp
                        <input type="text" class="form-control" 
                               value="Rp {{ number_format($totalDibayar, 0, ',', '.') }}" readonly>
                     </div>
                  </div>
                  <div class="col-md-4">
                     <div class="form-group">
                        <label>Sisa Pembayaran</label>
                        @php
                            $totalTagihan = $edit->infaqGedung->nominal_total ?? 0;
                            $sisaPembayaran = $totalTagihan - $totalDibayar;
                        @endphp
                        <input type="text" class="form-control" 
                               value="Rp {{ number_format($sisaPembayaran, 0, ',', '.') }}" readonly>
                     </div>
                  </div>
                  <div class="col-md-4">
                     <div class="form-group">
                        <label>Status</label>
                        <input type="text" class="form-control {{ $sisaPembayaran <= 0 ? 'text-success' : 'text-warning' }}" 
                               value="{{ $sisaPembayaran <= 0 ? 'LUNAS' : 'BELUM LUNAS' }}" readonly>
                     </div>
                  </div>
               </div>

               <div class="form-group">
                  <label>Angsuran Ke</label>
                  <input type="number" class="form-control @error('angsuran_ke') is-invalid @enderror" 
                         name="angsuran_ke" value="{{ old('angsuran_ke', $edit->angsuran_ke) }}" 
                         min="1" max="12" required>
                  <span class="text-danger">@error('angsuran_ke') {{ $message }} @enderror</span>
               </div>

               <div class="form-group">
                  <label>Jumlah Bayar</label>
                  <input type="number" class="form-control @error('jumlah_bayar') is-invalid @enderror" 
                         name="jumlah_bayar" value="{{ old('jumlah_bayar', $edit->jumlah_bayar) }}" 
                         min="1" required>
                  <span class="text-danger">@error('jumlah_bayar') {{ $message }} @enderror</span>
                  <small class="form-text text-muted">
                      Maksimal yang dapat dibayar: Rp {{ number_format($sisaPembayaran + $edit->jumlah_bayar, 0, ',', '.') }}
                  </small>
               </div>

               <div class="form-group">
                  <label>Tanggal Bayar</label>
                  <input type="date" class="form-control @error('tgl_bayar') is-invalid @enderror" 
                         name="tgl_bayar" value="{{ old('tgl_bayar', $edit->tgl_bayar->format('Y-m-d')) }}" required>
                  <span class="text-danger">@error('tgl_bayar') {{ $message }} @enderror</span>
               </div>

               <div class="form-group">
                  <div class="form-check">
                     <input class="form-check-input" type="checkbox" name="is_lunas" id="is_lunas" 
                            value="1" {{ $edit->is_lunas ? 'checked' : '' }}>
                     <label class="form-check-label" for="is_lunas">
                        Tandai sebagai Lunas
                     </label>
                  </div>
                  <small class="form-text text-muted">
                     Centang jika pembayaran ini menandakan lunasnya seluruh angsuran
                  </small>
               </div>

               <div class="alert alert-info">
                  <i class="mdi mdi-information"></i>    
                  <strong>Perhatian:</strong> Mengedit pembayaran ini akan mempengaruhi status kelunasan seluruh angsuran siswa.
               </div>

               <a href="{{ route('infaq.index') }}" class="btn btn-primary btn-rounded">
                  <i class="mdi mdi-chevron-left"></i> Kembali
               </a>
               <button type="submit" class="btn btn-success btn-rounded float-right">
                  <i class="mdi mdi-check"></i> Simpan Perubahan
               </button>
            </form>
         </div>
      </div>
   </div>
</div>
@endsection