@extends('layouts.dashboard-siswa')

@section('breadcrumb')
    <li class="breadcrumb-item">Dashboard</li>
    <li class="breadcrumb-item active">Upload Bukti Pembayaran</li>
@endsection

@section('content')
    <div class="row">
        <div class="col-md-12">
            <!-- Form Upload Bukti Pembayaran -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title">Upload Bukti Pembayaran</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('siswa.bukti.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="jenis">Jenis Pembayaran <span class="text-danger">*</span></label>
                                    <select name="jenis" id="jenis" class="form-control @error('jenis') is-invalid @enderror" required>
                                        <option value="">Pilih Jenis Pembayaran</option>
                                        <option value="spp" {{ old('jenis') == 'spp' ? 'selected' : '' }}>SPP</option>
                                        <option value="daftar_ulang" {{ old('jenis') == 'daftar_ulang' ? 'selected' : '' }}>Daftar Ulang</option>
                                    </select>
                                    @error('jenis')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="bulan">Bulan <span class="text-danger">*</span></label>
                                    <select name="bulan" id="bulan" class="form-control @error('bulan') is-invalid @enderror" required>
                                        <option value="">Pilih Bulan</option>
                                        @foreach([
                                            'Januari' => 'Januari', 'Februari' => 'Februari', 'Maret' => 'Maret', 
                                            'April' => 'April', 'Mei' => 'Mei', 'Juni' => 'Juni', 
                                            'Juli' => 'Juli', 'Agustus' => 'Agustus', 'September' => 'September', 
                                            'Oktober' => 'Oktober', 'November' => 'November', 'Desember' => 'Desember'
                                        ] as $value => $name)
                                            <option value="{{ $value }}" {{ old('bulan') == $value ? 'selected' : '' }}>
                                                {{ $name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('bulan')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="tahun">Tahun <span class="text-danger">*</span></label>
                                    <select name="tahun" id="tahun" class="form-control @error('tahun') is-invalid @enderror" required>
                                        <option value="">Pilih Tahun</option>
                                        @for($year = date('Y'); $year >= date('Y') - 5; $year--)
                                            <option value="{{ $year }}" {{ old('tahun') == $year ? 'selected' : '' }}>
                                                {{ $year }}
                                            </option>
                                        @endfor
                                    </select>
                                    @error('tahun')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="keterangan">Keterangan (Opsional)</label>
                            <textarea name="keterangan" id="keterangan" class="form-control @error('keterangan') is-invalid @enderror" 
                                      rows="3" placeholder="Contoh: Pembayaran SPP bulan Januari 2024">{{ old('keterangan') }}</textarea>
                            @error('keterangan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="form-group">
                            <label for="bukti_pembayaran">Bukti Pembayaran <span class="text-danger">*</span></label>
                            <div class="custom-file">
                                <input type="file" class="custom-file-input @error('bukti_pembayaran') is-invalid @enderror" 
                                       id="bukti_pembayaran" name="bukti_pembayaran" required>
                                <label class="custom-file-label" for="bukti_pembayaran">Pilih file bukti pembayaran</label>
                                @error('bukti_pembayaran')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <small class="form-text text-muted">
                                Format yang didukung: JPEG, PNG, JPG, GIF. Maksimal ukuran file: 2MB
                            </small>
                        </div>
                        
                        <div class="form-group">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-upload"></i> Upload Bukti Pembayaran
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Riwayat Upload Bukti Pembayaran -->
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Riwayat Upload Bukti Pembayaran</h5>
                </div>
                <div class="card-body">
                    @if($buktiPembayaran->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover">
                                <thead class="thead-light">
                                    <tr>
                                        <th width="50">No</th>
                                        <th>Jenis</th>
                                        <th>Periode</th>
                                        <th>Keterangan</th>
                                        <th>Status</th>
                                        <th>Tanggal Upload</th>
                                        <th width="120">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($buktiPembayaran as $item)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>
                                                @if($item->jenis == 'spp')
                                                    <span class="badge badge-primary">SPP</span>
                                                @else
                                                    <span class="badge badge-info">Daftar Ulang</span>
                                                @endif
                                            </td>
                                            <td>
                                                <div>{{ $item->bulan }}</div>
                                                <small class="text-muted">{{ $item->tahun }}</small>
                                            </td>
                                            <td>{{ $item->keterangan ?? '-' }}</td>
                                            <td class="text-center">
                                                @if($item->status == 'disetujui')
                                                    <span class="badge badge-success">Disetujui</span>
                                                @elseif($item->status == 'ditolak')
                                                    <span class="badge badge-danger">Ditolak</span>
                                                @else
                                                    <span class="badge badge-warning">Pending</span>
                                                @endif
                                            </td>
                                            <td>
                                                <div>{{ $item->created_at->format('d M Y') }}</div>
                                                <small class="text-muted">{{ $item->created_at->format('H:i') }}</small>
                                            </td>
                                            <td class="text-center">
                                                <div class="btn-group" role="group">
                                                    <!-- Tombol Lihat Bukti -->
                                                    <button type="button" class="btn btn-sm btn-info" data-toggle="modal" 
                                                            data-target="#buktiModal{{ $item->id }}" title="Lihat Bukti">
                                                        <i class="fas fa-eye"></i>
                                                    </button>
                                                    
                                                    <!-- Tombol Hapus -->
                                                    @if($item->status == 'pending')
                                                    <form action="{{ route('siswa.bukti.destroy', $item->id) }}" method="POST" class="d-inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-danger" 
                                                                onclick="return confirm('Apakah Anda yakin ingin menghapus bukti pembayaran ini?')" 
                                                                title="Hapus">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </form>
                                                    @else
                                                    <button type="button" class="btn btn-sm btn-secondary" disabled title="Tidak dapat dihapus">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>

                                        <!-- Modal Bukti Pembayaran -->
                                        <div class="modal fade" id="buktiModal{{ $item->id }}" tabindex="-1" role="dialog" aria-labelledby="buktiModalLabel{{ $item->id }}" aria-hidden="true">
                                            <div class="modal-dialog modal-lg" role="document">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title" id="buktiModalLabel{{ $item->id }}">
                                                            Bukti Pembayaran - {{ $item->jenis == 'spp' ? 'SPP' : 'Daftar Ulang' }} - {{ $item->bulan }} {{ $item->tahun }}
                                                        </h5>
                                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                            <span aria-hidden="true">&times;</span>
                                                        </button>
                                                    </div>
                                                    <div class="modal-body text-center">
                                                        @if(file_exists(public_path('storage/' . $item->bukti_pembayaran)))
                                                            <img src="{{ asset('storage/' . $item->bukti_pembayaran) }}" 
                                                                 alt="Bukti Pembayaran" 
                                                                 class="img-fluid"
                                                                 style="max-height: 70vh;">
                                                        @else
                                                            <div class="alert alert-warning">
                                                                <i class="fas fa-exclamation-triangle"></i>
                                                                Gambar tidak ditemukan.
                                                            </div>
                                                        @endif
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                                                        @if(file_exists(public_path('storage/' . $item->bukti_pembayaran)))
                                                        <a href="{{ asset('storage/' . $item->bukti_pembayaran) }}" 
                                                           class="btn btn-primary" 
                                                           download="bukti-{{ $item->jenis }}-{{ $siswa->nisn }}-{{ $item->id }}.jpg">
                                                            <i class="fas fa-download"></i> Unduh
                                                        </a>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        @if ($buktiPembayaran->hasPages())
                            <div class="d-flex justify-content-between align-items-center mt-3">
                                <div class="text-muted">
                                    Menampilkan {{ $buktiPembayaran->firstItem() ?? 0 }} - {{ $buktiPembayaran->lastItem() ?? 0 }} 
                                    dari {{ $buktiPembayaran->total() }} data
                                </div>
                                <nav>
                                    {{ $buktiPembayaran->links() }}
                                </nav>
                            </div>
                        @endif
                    @else
                        <div class="text-center py-4">
                            <div class="text-muted">
                                <i class="fas fa-inbox fa-2x mb-3"></i>
                                <br>
                                Belum ada bukti pembayaran yang diupload
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <style>
        .table th {
            border-top: none;
            font-weight: 600;
            background-color: #f8f9fa;
        }
        .badge {
            font-size: 0.75em;
        }
        .btn-group .btn {
            margin: 0 1px;
            padding: 0.25rem 0.5rem;
        }
        .modal-body img {
            border-radius: 0.25rem;
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
        }
        .custom-file-label::after {
            content: "Browse";
        }
    </style>
@endpush

@push('scripts')
<script>
    // Untuk menampilkan nama file di input file
    document.querySelector('.custom-file-input').addEventListener('change', function(e) {
        var fileName = document.getElementById("bukti_pembayaran").files[0].name;
        var nextSibling = e.target.nextElementSibling;
        nextSibling.innerText = fileName;
    });

    // Auto close alerts
    setTimeout(function() {
        $('.alert').alert('close');
    }, 5000);
</script>
@endpush