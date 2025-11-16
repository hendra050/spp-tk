@extends('layouts.dashboard')

@section('breadcrumb')
    <li class="breadcrumb-item">Dashboard</li>
    <li class="breadcrumb-item active">Histori</li>
@endsection

@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    <div class="card-title">Histori Pembayaran SPP</div>

                    <!-- Filter Section -->
                    <div class="row mb-3">
                        <div class="col-md-12">
                            <form method="GET" action="{{ route('histori.spp') }}">
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="kelas">Filter Kelas</label>
                                            <select name="kelas" id="kelas" class="form-control">
                                                <option value="">Semua Kelas</option>
                                                @foreach($kelasList as $kelas)
                                                    <option value="{{ $kelas->id }}" {{ (isset($selectedKelas) && $selectedKelas == $kelas->id) ? 'selected' : '' }}>
                                                        {{ $kelas->nama_kelas }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="bulan">Filter Bulan</label>
                                            <select name="bulan" id="bulan" class="form-control">
                                                <option value="">Semua Bulan</option>
                                                @foreach($bulanList as $bulan)
                                                    <option value="{{ $bulan }}" {{ (isset($selectedBulan) && $selectedBulan == $bulan) ? 'selected' : '' }}>
                                                        {{ ucfirst($bulan) }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="tahun">Filter Tahun</label>
                                            <select name="tahun" id="tahun" class="form-control">
                                                <option value="">Semua Tahun</option>
                                                @foreach($tahunList as $tahun)
                                                    <option value="{{ $tahun }}" {{ (isset($selectedTahun) && $selectedTahun == $tahun) ? 'selected' : '' }}>
                                                        {{ $tahun }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="status">Filter Status</label>
                                            <select name="status" id="status" class="form-control">
                                                <option value="">Semua Status</option>
                                                <option value="lunas" {{ (isset($selectedStatus) && $selectedStatus == 'lunas') ? 'selected' : '' }}>Lunas</option>
                                                <option value="belum_lunas" {{ (isset($selectedStatus) && $selectedStatus == 'belum_lunas') ? 'selected' : '' }}>Belum Lunas</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group ">
                                            <br>
                                            <button type="submit" class="btn btn-primary mr-2">
                                                <i class="mdi mdi-filter"></i> Filter
                                            </button>
                                            <a href="{{ route('histori.spp') }}" class="btn btn-secondary">
                                                <i class="mdi mdi-refresh"></i> Reset
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Table Section -->
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead class="thead-light">
                                <tr>
                                    <th>No</th>
                                    <th>Tanggal</th>
                                    <th>Siswa</th>
                                    <th>Kelas</th>
                                    <th>Bulan</th>
                                    <th>Nominal SPP</th>
                                    <th>Konsumsi</th>
                                    <th>Total Bayar</th>
                                    <th>Kembalian</th>
                                    <th>Status</th>
                                    <th>Petugas</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($pembayaran as $index => $value)
                                    <tr>
                                        <td>{{ ($pembayaran->currentPage() - 1) * $pembayaran->perPage() + $index + 1 }}</td>
                                        <td>{{ $value->created_at->format('d/m/Y') }}</td>
                                        <td>{{ $value->siswa->nama }}</td>
                                        <td>{{ $value->siswa->kelas->nama_kelas }}</td>
                                        <td class="text-capitalize">{{ $value->bulan }}</td>
                                        <td>Rp {{ number_format($value->nominal_spp, 0, ',', '.') }}</td>
                                        <td>Rp {{ number_format($value->nominal_konsumsi, 0, ',', '.') }}</td>
                                        <td>Rp {{ number_format($value->jumlah_bayar, 0, ',', '.') }}</td>
                                        <td>Rp {{ number_format($value->kembalian, 0, ',', '.') }}</td>
                                        <td>
                                            @if ($value->is_lunas)
                                                <span class="badge badge-success">Lunas</span>
                                            @else
                                                <span class="badge badge-warning">Belum Lunas</span>
                                            @endif
                                        </td>
                                        <td>{{ $value->petugas->name }}</td>
                                        <td>
                                            <a href="{{ route('history.print', $value->id) }}" 
                                            target="_blank" 
                                            class="btn btn-sm btn-primary" 
                                            title="Print Bukti Pembayaran">
                                                <i class="mdi mdi-printer"></i> Print
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="12" class="text-center">Tidak ada histori pembayaran</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    @if ($pembayaran->lastPage() != 1)
                        <div class="d-flex justify-content-center mt-3">
                            <nav>
                                <ul class="pagination">
                                    <li class="page-item {{ $pembayaran->onFirstPage() ? 'disabled' : '' }}">
                                        <a class="page-link" href="{{ $pembayaran->previousPageUrl() }}">
                                            <i class="mdi mdi-chevron-left"></i>
                                        </a>
                                    </li>
                                    @for ($i = 1; $i <= $pembayaran->lastPage(); $i++)
                                        <li class="page-item {{ $i == $pembayaran->currentPage() ? 'active' : '' }}">
                                            <a class="page-link" href="{{ $pembayaran->url($i) }}">{{ $i }}</a>
                                        </li>
                                    @endfor
                                    <li class="page-item {{ !$pembayaran->hasMorePages() ? 'disabled' : '' }}">
                                        <a class="page-link" href="{{ $pembayaran->nextPageUrl() }}">
                                            <i class="mdi mdi-chevron-right"></i>
                                        </a>
                                    </li>
                                </ul>
                            </nav>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection