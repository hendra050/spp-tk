@extends('layouts.dashboard')

@section('breadcrumb')
    <li class="breadcrumb-item">Dashboard</li>
    <li class="breadcrumb-item active">Bukti Pembayaran</li>
@endsection

@section('content')
    <div class="row">
        <div class="col-md-12">
            {{-- Di bagian form filter --}}
            <div class="card mb-3">
                <div class="card-body">
                    <form method="GET" action="{{ route('bukti-pembayaran.index') }}" class="row g-3">
                        <!-- Search Input -->
                        <div class="col-md-2">
                            <input type="text" name="search" class="form-control" placeholder="Cari NISN/Nama Siswa"
                                value="{{ request('search') }}">
                        </div>
                        
                        <!-- Tahun Filter -->
                        <div class="col-md-2">
                            <select name="tahun" class="form-control">
                                <option value="">Semua Tahun</option>
                                @foreach($availableYears as $year)
                                    <option value="{{ $year }}" 
                                        {{ request('tahun') == $year ? 'selected' : '' }}>
                                        {{ $year }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        
                        <!-- Bulan Filter -->
                        <div class="col-md-2">
                            <select name="bulan" class="form-control">
                                <option value="">Semua Bulan</option>
                                @foreach([
                                    'Januari' => 'Januari', 'Februari' => 'Februari', 'Maret' => 'Maret', 
                                    'April' => 'April', 'Mei' => 'Mei', 'Juni' => 'Juni', 
                                    'Juli' => 'Juli', 'Agustus' => 'Agustus', 'September' => 'September', 
                                    'Oktober' => 'Oktober', 'November' => 'November', 'Desember' => 'Desember'
                                ] as $value => $name)
                                    <option value="{{ $value }}" 
                                        {{ request('bulan') == $value ? 'selected' : '' }}>
                                        {{ $name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        
                        <!-- Jenis Filter -->
                        <div class="col-md-2">
                            <select name="jenis" class="form-control">
                                <option value="">Semua Jenis</option>
                                <option value="spp" {{ request('jenis') == 'spp' ? 'selected' : '' }}>SPP</option>
                                <option value="daftar_ulang" {{ request('jenis') == 'daftar_ulang' ? 'selected' : '' }}>Daftar Ulang</option>
                            </select>
                        </div>
                        
                        <!-- Status Filter -->
                        <div class="col-md-2">
                            <select name="status" class="form-control">
                                <option value="">Semua Status</option>
                                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="disetujui" {{ request('status') == 'disetujui' ? 'selected' : '' }}>Disetujui</option>
                                <option value="ditolak" {{ request('status') == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                            </select>
                        </div>
                        
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-primary mr-2">
                                <i class="fas fa-filter"></i> Filter
                            </button>
                            
                            @if (request()->hasAny(['search', 'tahun', 'bulan', 'jenis', 'status']))
                                <a href="{{ route('bukti-pembayaran.index') }}" class="btn btn-secondary">
                                    <i class="fas fa-refresh"></i> Reset
                                </a>
                            @endif
                        </div>
                    </form>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <div class="card-title d-flex justify-content-between align-items-center">
                        <span>Verifikasi Bukti Pembayaran</span>
                        @if (request()->hasAny(['search', 'tahun', 'bulan', 'status']))
                            <small class="text-muted">
                                Data difilter: 
                                @php
                                    $filterInfo = [];
                                    if (request('search')) {
                                        $filterInfo[] = 'Pencarian: ' . request('search');
                                    }
                                    if (request('tahun')) {
                                        $filterInfo[] = 'Tahun: ' . request('tahun');
                                    }
                                    if (request('bulan')) {
                                        $filterInfo[] = 'Bulan: ' . request('bulan');
                                    }
                                    if (request('status')) {
                                        $statusNama = [
                                            'pending' => 'Pending',
                                            'disetujui' => 'Disetujui',
                                            'ditolak' => 'Ditolak'
                                        ];
                                        $filterInfo[] = 'Status: ' . ($statusNama[request('status')] ?? '');
                                    }
                                @endphp
                                {{ implode('; ', $filterInfo) }}
                            </small>
                        @endif
                    </div>

                    <div class="table-responsive">
                            <table class="table table-bordered table-hover">
                            <thead class="thead-light">
                                <tr>
                                    <th width="50">No</th>
                                    <th>Siswa</th>
                                    <th>Jenis</th>
                                    <th>Kelas</th>
                                    <th>Periode</th>
                                    <th>Keterangan</th>
                                    <th>Status</th>
                                    <th>Tanggal Upload</th>
                                    <th width="150">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($buktiPembayaran as $item)
                                    <tr>
                                        <td>{{ $loop->iteration + ($buktiPembayaran->currentPage() - 1) * $buktiPembayaran->perPage() }}</td>
                                        <td>
                                            <div><strong>{{ $item->siswa->nama }}</strong></div>
                                            <small class="text-muted">NISN: {{ $item->siswa->nisn }}</small>
                                        </td>
                                        <td>
                                            @if($item->jenis == 'spp')
                                                <span class="badge badge-primary">SPP</span>
                                            @else
                                                <span class="badge badge-info">Daftar Ulang</span>
                                            @endif
                                        </td>
                                        <td>{{ $item->kelas }}</td>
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
                                                
                                                <!-- Tombol Setujui -->
                                                <form action="{{ route('bukti-pembayaran.update-status', $item->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="status" value="disetujui">
                                                    <button type="submit" class="btn btn-sm btn-success" 
                                                            onclick="return confirm('Setujui bukti pembayaran ini?')" 
                                                            title="Setujui">
                                                        <i class="fas fa-check"></i>
                                                    </button>
                                                </form>
                                                
                                                <!-- Tombol Tolak -->
                                                <form action="{{ route('bukti-pembayaran.update-status', $item->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="status" value="ditolak">
                                                    <button type="submit" class="btn btn-sm btn-danger" 
                                                            onclick="return confirm('Tolak bukti pembayaran ini?')" 
                                                            title="Tolak">
                                                        <i class="fas fa-times"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>

                                    <!-- Modal Bukti Pembayaran -->
                                    <div class="modal fade" id="buktiModal{{ $item->id }}" tabindex="-1" role="dialog" aria-labelledby="buktiModalLabel{{ $item->id }}" aria-hidden="true">
                                        <div class="modal-dialog modal-lg" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="buktiModalLabel{{ $item->id }}">
                                                        Bukti Pembayaran - {{ $item->siswa->nama }}
                                                    </h5>
                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                        <span aria-hidden="true">&times;</span>
                                                    </button>
                                                </div>
                                                <div class="modal-body text-center">
                                                    <img src="{{ asset('storage/' . $item->bukti_pembayaran) }}" 
                                                         alt="Bukti Pembayaran" 
                                                         class="img-fluid"
                                                         style="max-height: 70vh;">
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                                                    <a href="{{ asset('storage/' . $item->bukti_pembayaran) }}" 
                                                       class="btn btn-primary" 
                                                       download="bukti-pembayaran-{{ $item->siswa->nisn }}-{{ $item->id }}.jpg">
                                                        <i class="fas fa-download"></i> Unduh
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center py-4">
                                            <div class="text-muted">
                                                <i class="fas fa-inbox fa-2x mb-3"></i>
                                                <br>
                                                Tidak ada bukti pembayaran
                                                @if (request()->hasAny(['search', 'tahun', 'bulan', 'status']))
                                                    <br>
                                                    <small>Silakan coba dengan filter yang berbeda</small>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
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
                                {{ $buktiPembayaran->appends(request()->query())->links() }}
                            </nav>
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
    </style>
@endpush