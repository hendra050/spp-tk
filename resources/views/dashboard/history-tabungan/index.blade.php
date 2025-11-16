@extends('layouts.dashboard')

@section('breadcrumb')
    <li class="breadcrumb-item">Dashboard</li>
    <li class="breadcrumb-item active">Histori Tabungan</li>
@endsection

@section('content')
    <div class="row">
        <div class="col-md-12">
            <!-- Form Filter -->
            <div class="card mb-3">
                <div class="card-body">
                    <form method="GET" action="{{ route('histori.tabungan') }}" class="row g-3">
                        <!-- Search Input -->
                        <div class="col-md-3">
                            <input type="text" name="search" class="form-control" placeholder="Cari NISN/Nama Siswa"
                                value="{{ request('search') }}">
                        </div>
                        
                        <!-- Kelas Filter -->
                        <div class="col-md-2">
                            <select name="kelas" class="form-control">
                                <option value="">Semua Kelas</option>
                                @foreach($kelasList as $kelasItem)
                                    <option value="{{ $kelasItem->id }}" 
                                        {{ request('kelas') == $kelasItem->id ? 'selected' : '' }}>
                                        {{ $kelasItem->nama_kelas }}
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
                        
                        <div class="col-md-3">
                            <button type="submit" class="btn btn-primary mr-2">
                                <i class="fas fa-filter"></i> Filter
                            </button>
                            
                            @if (request()->hasAny(['search', 'kelas', 'bulan', 'tahun']))
                                <a href="{{ route('histori.tabungan') }}" class="btn btn-secondary">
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
                        <span>Histori Transaksi Tabungan</span>
                        @if (request()->hasAny(['search', 'kelas', 'bulan', 'tahun']))
                            <small class="text-muted">
                                Data difilter: 
                                @php
                                    $filterInfo = [];
                                    if (request('search')) {
                                        $filterInfo[] = 'Pencarian: ' . request('search');
                                    }
                                    if (request('kelas')) {
                                        $kelasNama = $kelasList->where('id', request('kelas'))->first();
                                        $filterInfo[] = 'Kelas: ' . ($kelasNama ? $kelasNama->nama_kelas : '');
                                    }
                                    if (request('bulan')) {
                                        $bulanNama = [
                                            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
                                            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
                                            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
                                        ];
                                        $filterInfo[] = 'Bulan: ' . ($bulanNama[request('bulan')] ?? '');
                                    }
                                    if (request('tahun')) {
                                        $filterInfo[] = 'Tahun: ' . request('tahun');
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
                                    <th>Tanggal</th>
                                    <th>Siswa</th>
                                    <th>Kelas</th>
                                    <th>Jenis</th>
                                    <th>Nominal</th>
                                    <th>Saldo</th>
                                    <th>Petugas</th>
                                    <th>Keterangan</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($tabunganHistori as $index => $transaksi)
                                    <tr>
                                        <td>{{ $loop->iteration + ($tabunganHistori->currentPage() - 1) * $tabunganHistori->perPage() }}</td>
                                        <td>
                                            <div>{{ $transaksi->created_at->format('d M Y') }}</div>
                                            <small class="text-muted">{{ $transaksi->created_at->format('H:i') }}</small>
                                        </td>
                                        <td>
                                            <div><strong>{{ $transaksi->siswa->nama }}</strong></div>
                                            <small class="text-muted">NISN: {{ $transaksi->siswa->nisn }}</small>
                                        </td>
                                        <td>{{ $transaksi->siswa->kelas->nama_kelas }}</td>
                                        <td>
                                            @if($transaksi->debit > 0)
                                                <span class="badge badge-success">Setoran</span>
                                            @else
                                                <span class="badge badge-danger">Penarikan</span>
                                            @endif
                                        </td>
                                        <td class="text-right">
                                            @if($transaksi->debit > 0)
                                                <span class="text-success">+ Rp {{ number_format($transaksi->debit, 0, ',', '.') }}</span>
                                            @else
                                                <span class="text-danger">- Rp {{ number_format($transaksi->kredit, 0, ',', '.') }}</span>
                                            @endif
                                        </td>
                                        <td class="text-right">
                                            <strong>Rp {{ number_format($transaksi->saldo, 0, ',', '.') }}</strong>
                                        </td>
                                        <td>{{ $transaksi->petugas->name ?? 'Administrator' }}</td>
                                        <td>{{ $transaksi->keterangan }}</td>
                                        <td>
                                            <a href="{{ route('histori.tabungan.print', $transaksi->id) }}" 
                                            class="btn btn-sm btn-outline-primary" 
                                            target="_blank"
                                            title="Print Transaksi">
                                                <i class="fas fa-print"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="9" class="text-center py-4">
                                            <div class="text-muted">
                                                <i class="fas fa-inbox fa-2x mb-3"></i>
                                                <br>
                                                Tidak ada histori transaksi tabungan
                                                @if (request()->hasAny(['search', 'kelas', 'bulan', 'tahun']))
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
                    @if ($tabunganHistori->hasPages())
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <div class="text-muted">
                                Menampilkan {{ $tabunganHistori->firstItem() ?? 0 }} - {{ $tabunganHistori->lastItem() ?? 0 }} 
                                dari {{ $tabunganHistori->total() }} transaksi
                            </div>
                            <nav>
                                {{ $tabunganHistori->appends(request()->query())->links() }}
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
    </style>
@endpush