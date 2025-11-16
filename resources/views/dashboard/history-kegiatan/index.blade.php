@extends('layouts.dashboard')

@section('breadcrumb')
    <li class="breadcrumb-item">Dashboard</li>
    <li class="breadcrumb-item active">Histori Kegiatan</li>
@endsection

@section('content')
    <div class="row">
        <div class="col-md-12">
            <!-- Form Filter -->
            <div class="card mb-3">
                <div class="card-body">
                    <form method="GET" action="{{ route('history-kegiatan.index') }}" class="row g-3">
                        <!-- Search Input -->
                        <div class="col-md-3">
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
                                    1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
                                    5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
                                    9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
                                ] as $num => $name)
                                    <option value="{{ $num }}" 
                                        {{ request('bulan') == $num ? 'selected' : '' }}>
                                        {{ $name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        
                        <!-- Status Filter -->
                        <div class="col-md-2">
                            <select name="status" class="form-control">
                                <option value="">Semua Status</option>
                                <option value="lunas" {{ request('status') == 'lunas' ? 'selected' : '' }}>Lunas</option>
                                <option value="belum_lunas" {{ request('status') == 'belum_lunas' ? 'selected' : '' }}>Belum Lunas</option>
                            </select>
                        </div>
                        
                        <div class="col-md-3">
                            <button type="submit" class="btn btn-primary mr-2">
                                <i class="fas fa-filter"></i> Filter
                            </button>
                            
                            @if (request()->hasAny(['search', 'tahun', 'bulan', 'status']))
                                <a href="{{ route('history-kegiatan.index') }}" class="btn btn-secondary">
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
                        <span>Histori Pembayaran Kegiatan</span>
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
                                        $bulanNama = [
                                            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
                                            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
                                            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
                                        ];
                                        $filterInfo[] = 'Bulan: ' . ($bulanNama[request('bulan')] ?? '');
                                    }
                                    if (request('status')) {
                                        $statusNama = [
                                            'lunas' => 'Lunas',
                                            'belum_lunas' => 'Belum Lunas'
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
                                    <th>Tanggal Bayar</th>
                                    <th>Siswa</th>
                                    <th>Kegiatan</th>
                                    <th>Bulan</th>
                                    <th>Nominal</th>
                                    <th>Angsuran Ke</th>
                                    <th>Status</th>
                                    <th>Keterangan</th>
                                    <th width="100">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($pembayaran as $index => $item)
                                    <tr>
                                        <td>{{ $loop->iteration + ($pembayaran->currentPage() - 1) * $pembayaran->perPage() }}</td>
                                        <td>
                                            <div>{{ \Carbon\Carbon::parse($item->created_at)->format('d M Y') }}</div>
                                            <small class="text-muted">{{ \Carbon\Carbon::parse($item->created_at)->format('H:i') }}</small>
                                        </td>
                                        <td>
                                            <div><strong>{{ $item->siswa->nama }}</strong></div>
                                            <small class="text-muted">NISN: {{ $item->siswa->nisn }}</small>
                                        </td>
                                        <td>{{ $item->kegiatan->nama_kegiatan }}</td>
                                        <td>{{ \Carbon\Carbon::parse($item->bulan . '-01')->format('M Y') }}</td>
                                        <td class="text-right">
                                            <strong>Rp {{ number_format($item->jumlah_bayar, 0, ',', '.') }}</strong>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge badge-info">{{ $item->angsuran_ke }}</span>
                                        </td>
                                        <td class="text-center">
                                            @if($item->is_lunas)
                                                <span class="badge badge-success">Lunas</span>
                                            @else
                                                <span class="badge badge-warning">Belum Lunas</span>
                                            @endif
                                        </td>
                                        <td>{{ $item->keterangan ?? '-' }}</td>
                                        <td class="text-center">
                                            <div class="btn-group" role="group">
                                                <!-- Tombol Detail -->
                                                <button type="button" class="btn btn-sm btn-info" data-toggle="modal" 
                                                        data-target="#detailModal{{ $item->id }}" title="Detail">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                                
                                                <!-- Tombol Cetak -->
                                                <a href="{{ route('history-kegiatan.cetak', $item->id) }}" 
                                                class="btn btn-sm btn-success" 
                                                title="Cetak Bukti" target="_blank">
                                                    <i class="fas fa-print"></i>
                                                </a>
                                                
                                                <!-- Tombol Hapus -->
                                                <form action="{{ route('history-kegiatan.destroy', $item->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger" 
                                                            onclick="return confirm('Apakah Anda yakin ingin menghapus pembayaran ini?')" 
                                                            title="Hapus">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>

                                    <!-- Modal Detail -->
                                    <div class="modal fade" id="detailModal{{ $item->id }}" tabindex="-1" role="dialog" aria-labelledby="detailModalLabel{{ $item->id }}" aria-hidden="true">
                                        <div class="modal-dialog" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="detailModalLabel{{ $item->id }}">Detail Pembayaran Kegiatan</h5>
                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                        <span aria-hidden="true">&times;</span>
                                                    </button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="row mb-3">
                                                        <div class="col-md-6">
                                                            <strong>NISN:</strong><br>
                                                            {{ $item->siswa->nisn }}
                                                        </div>
                                                        <div class="col-md-6">
                                                            <strong>Nama Siswa:</strong><br>
                                                            {{ $item->siswa->nama }}
                                                        </div>
                                                    </div>
                                                    <div class="row mb-3">
                                                        <div class="col-md-6">
                                                            <strong>Kegiatan:</strong><br>
                                                            {{ $item->kegiatan->nama_kegiatan }}
                                                        </div>
                                                        <div class="col-md-6">
                                                            <strong>Nominal Kegiatan:</strong><br>
                                                            Rp {{ number_format($item->kegiatan->nominal, 0, ',', '.') }}/bulan
                                                        </div>
                                                    </div>
                                                    <div class="row mb-3">
                                                        <div class="col-md-6">
                                                            <strong>Tanggal Bayar:</strong><br>
                                                            {{ \Carbon\Carbon::parse($item->tgl_bayar)->format('d/m/Y H:i') }}
                                                        </div>
                                                        <div class="col-md-6">
                                                            <strong>Bulan:</strong><br>
                                                            {{ \Carbon\Carbon::parse($item->bulan . '-01')->format('F Y') }}
                                                        </div>
                                                    </div>
                                                    <div class="row mb-3">
                                                        <div class="col-md-6">
                                                            <strong>Jumlah Bayar:</strong><br>
                                                            Rp {{ number_format($item->jumlah_bayar, 0, ',', '.') }}
                                                        </div>
                                                        <div class="col-md-6">
                                                            <strong>Angsuran Ke:</strong><br>
                                                            {{ $item->angsuran_ke }}
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <strong>Status:</strong><br>
                                                            @if($item->is_lunas)
                                                                <span class="badge badge-success">Lunas</span>
                                                            @else
                                                                <span class="badge badge-warning">Belum Lunas</span>
                                                            @endif
                                                        </div>
                                                        <div class="col-md-6">
                                                            <strong>Keterangan:</strong><br>
                                                            {{ $item->keterangan ?? '-' }}
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <tr>
                                        <td colspan="10" class="text-center py-4">
                                            <div class="text-muted">
                                                <i class="fas fa-inbox fa-2x mb-3"></i>
                                                <br>
                                                Tidak ada histori pembayaran kegiatan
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
                    @if ($pembayaran->hasPages())
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <div class="text-muted">
                                Menampilkan {{ $pembayaran->firstItem() ?? 0 }} - {{ $pembayaran->lastItem() ?? 0 }} 
                                dari {{ $pembayaran->total() }} pembayaran
                            </div>
                            <nav>
                                {{ $pembayaran->appends(request()->query())->links() }}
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
        .table-responsive {
            border-radius: 0.25rem;
        }
        .form-control {
            border: 1px solid #ddd;
        }
        .btn-group .btn {
            margin: 0 2px;
        }
    </style>
@endpush

@push('scripts')
<script>
    $(document).ready(function() {
        // Auto close alerts after 5 seconds
        setTimeout(function() {
            $('.alert').alert('close');
        }, 5000);
    });
</script>
@endpush