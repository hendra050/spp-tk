@extends('layouts.dashboard')

@section('breadcrumb')
   <li class="breadcrumb-item">Dashboard</li>
   <li class="breadcrumb-item active">Laporan</li>
@endsection

@section('content')

   <div class="row">
      <div class="col-md-12">
      
         <div class="card">
            <div class="card-body">
               <div class="card-title">Buat Laporan</div>
               
               <!-- Alert untuk error -->
               @if(session('error'))
               <div class="alert alert-danger alert-dismissible fade show" role="alert">
                   <strong>Error!</strong> {{ session('error') }}
                   <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                       <span aria-hidden="true">&times;</span>
                   </button>
               </div>
               @endif
               
               <div class="alert alert-info">
                   <strong>Informasi!</strong> Sistem akan menampilkan semua data pembayaran SPP berdasarkan kelas, bulan, dan tahun yang dipilih.
                   Kolom akan otomatis disesuaikan - hanya menampilkan jenis pembayaran yang memiliki data.
               </div>
                       
               <a href="{{ url('dashboard/laporan/create') }}" class="btn btn-primary btn-rounded">
                   <i class="fas fa-file-pdf"></i> Buat Laporan Semua Data
               </a>
               
               <button type="button" class="btn btn-success btn-rounded" data-toggle="modal" data-target="#laporanModal">
                   <i class="fas fa-filter"></i> Buat Laporan Filter
               </button>
                                
            </div>
         </div>
      
      </div>
   </div>

   <!-- Modal untuk laporan filter -->
   <div class="modal fade" id="laporanModal" tabindex="-1" role="dialog" aria-labelledby="laporanModalLabel" aria-hidden="true">
      <div class="modal-dialog" role="document">
         <div class="modal-content">
            <div class="modal-header">
               <h5 class="modal-title" id="laporanModalLabel">Buat Laporan dengan Filter</h5>
               <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
               </button>
            </div>
            <form action="{{ route('laporan.generate-multi') }}" method="POST" target="_blank">
               @csrf
               <div class="modal-body">
                  <div class="form-group">
                     <label for="kelas_id">Pilih Kelas *</label>
                     <select class="form-control" id="kelas_id" name="kelas_id" required>
                        <option value="">-- Pilih Kelas --</option>
                        @foreach($kelas as $item)
                           <option value="{{ $item->id }}">{{ $item->nama_kelas }}</option>
                        @endforeach
                     </select>
                  </div>
                  
                  <div class="form-group">
                     <label for="bulan">Pilih Bulan *</label>
                     <select class="form-control" id="bulan" name="bulan" required>
                        <option value="">-- Pilih Bulan --</option>
                        <option value="Januari">Januari</option>
                        <option value="Februari">Februari</option>
                        <option value="Maret">Maret</option>
                        <option value="April">April</option>
                        <option value="Mei">Mei</option>
                        <option value="Juni">Juni</option>
                        <option value="Juli">Juli</option>
                        <option value="Agustus">Agustus</option>
                        <option value="September">September</option>
                        <option value="Oktober">Oktober</option>
                        <option value="November">November</option>
                        <option value="Desember">Desember</option>
                     </select>
                  </div>
                  
                  <div class="form-group">
                     <label for="tahun">Pilih Tahun *</label>
                     <select class="form-control" id="tahun" name="tahun" required>
                        <option value="">-- Pilih Tahun --</option>
                        @php
                           $currentYear = date('Y');
                           $startYear = $currentYear - 2;
                           $endYear = $currentYear + 1;
                        @endphp
                        @for($year = $startYear; $year <= $endYear; $year++)
                           <option value="{{ $year }}" {{ $year == $currentYear ? 'selected' : '' }}>
                              {{ $year }}
                           </option>
                        @endfor
                     </select>
                  </div>
                  
                  <div class="alert alert-warning">
                     <small>
                         <i class="fas fa-info-circle"></i> 
                         Laporan akan menampilkan semua data pembayaran SPP berdasarkan filter di atas.
                         Sistem otomatis akan menyembunyikan kolom yang tidak memiliki data.
                     </small>
                  </div>
               </div>
               <div class="modal-footer">
                  <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                  <button type="submit" class="btn btn-primary">
                     <i class="fas fa-download"></i> Generate Laporan
                  </button>
               </div>
            </form>
         </div>
      </div>
   </div>

@endsection

@push('scripts')
<script>
   document.addEventListener('DOMContentLoaded', function() {
      // Set tahun default ke tahun sekarang
      const currentYear = new Date().getFullYear();
      document.getElementById('tahun').value = currentYear;
      
      // Set bulan default ke bulan sekarang
      const months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 
                     'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
      const currentMonth = new Date().getMonth();
      document.getElementById('bulan').value = months[currentMonth];
   });
</script>
@endpush