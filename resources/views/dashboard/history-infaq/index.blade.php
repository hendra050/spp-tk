@extends('layouts.dashboard')

@section('breadcrumb')
    <li class="breadcrumb-item">Dashboard</li>
    <li class="breadcrumb-item active">Histori Infaq Gedung</li>
@endsection

@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    <div class="card-title">Histori Pembayaran Infaq Gedung</div>

                    <!-- Filter Section -->
                    <form method="GET" action="{{ route('histori.infaq') }}">
                        <div class="row mb-4">
                            <div class="col-md-3">
                                <label for="kelas">Filter Kelas</label>
                                <select class="form-control" id="kelas" name="kelas">
                                    <option value="">Semua Kelas</option>
                                    @foreach($kelasList as $kelas)
                                        <option value="{{ $kelas->id }}" {{ $selectedKelas == $kelas->id ? 'selected' : '' }}>
                                            {{ $kelas->nama_kelas }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="tahun_ajaran">Tahun Ajaran</label>
                                <select class="form-control" id="tahun_ajaran" name="tahun_ajaran">
                                    <option value="">Semua Tahun Ajaran</option>
                                    @foreach($tahunAjaranList as $tahunAjaran)
                                        <option value="{{ $tahunAjaran }}" {{ $selectedTahunAjaran == $tahunAjaran ? 'selected' : '' }}>
                                            {{ $tahunAjaran }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-2">
                                <label for="semester">Semester</label>
                                <select class="form-control" id="semester" name="semester">
                                    <option value="">Semua Semester</option>
                                    @foreach($semesterList as $key => $value)
                                        <option value="{{ $key }}" {{ $selectedSemester == $key ? 'selected' : '' }}>
                                            {{ $value }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-2">
                                <label for="status">Filter Status</label>
                                <select class="form-control" id="status" name="status">
                                    <option value="">Semua Status</option>
                                    <option value="lunas" {{ $selectedStatus == 'lunas' ? 'selected' : '' }}>Lunas</option>
                                    <option value="belum_lunas" {{ $selectedStatus == 'belum_lunas' ? 'selected' : '' }}>Belum Lunas</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label>&nbsp;</label>
                                <div class="d-flex">
                                    <button type="submit" class="btn btn-primary mr-2">
                                        <i class="mdi mdi-filter"></i> Terapkan Filter
                                    </button>
                                    <a href="{{ route('histori.infaq') }}" class="btn btn-secondary">
                                        <i class="mdi mdi-refresh"></i> Reset
                                    </a>
                                </div>
                            </div>
                        </div>
                    </form>

                    <!-- Table Section -->
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead class="thead-light">
                                <tr>
                                    <th width="50">No</th>
                                    <th>Tanggal</th>
                                    <th>Siswa</th>
                                    <th>Kelas</th>
                                    <th>Paket Infaq</th>
                                    <th>Angsuran Ke</th>
                                    <th>Jumlah Bayar</th>
                                    <th>Total Dibayar</th>
                                    <th>Sisa Pembayaran</th>
                                    <th>Status</th>
                                    <th></th>
                                </tr>
                            </thead>
<tbody>
    @forelse ($infaqHistori as $index => $value)
@php
    // ambil semua angsuran siswa
    $totalDibayar = $value->siswa->angsuranInfaq->sum('jumlah_bayar');

    // pakai field nominal_total jika ada
    $totalInfaq = $value->infaqGedung->nominal_total ?? $value->infaqGedung->nominal ?? 0;

    $sisaPembayaran = $totalInfaq - $totalDibayar;

    // status otomatis
    $status = $sisaPembayaran <= 0 ? 'Lunas' : 'Belum Lunas';
    $statusClass = $sisaPembayaran <= 0 ? 'success' : 'warning';
@endphp

        <tr>
            <td>{{ $infaqHistori->firstItem() + $index }}</td>
            <td>
                <i class="mdi mdi-check text-success"></i>
                {{ $value->created_at->format('d M, Y') }}
            </td>
            <td class="text-uppercase">{{ $value->siswa->nama }}</td>
            <td>{{ $value->siswa->kelas->nama_kelas }}</td>
            <td>
                <b class="text-uppercase">{{ $value->infaqGedung->paket ?? '-' }}</b>
                <br>
                <small>Total: Rp. {{ number_format($value->infaqGedung->nominal ?? 0, 0, ',', '.') }}</small>
            </td>
            <td class="text-center">
                <span class="badge badge-info">{{ $value->angsuran_ke }}</span>
            </td>
            <td class="text-right">Rp. {{ number_format($value->jumlah_bayar, 0, ',', '.') }}</td>
            <td class="text-right">Rp. {{ number_format($totalDibayar, 0, ',', '.') }}</td>
            <td class="text-right">
                @if($sisaPembayaran <= 0)
                    <span class="text-success">Rp. 0</span>
                @else
                    <span class="text-danger">Rp. {{ number_format($sisaPembayaran, 0, ',', '.') }}</span>
                @endif
            </td>
            <td>
                <span class="badge badge-{{ $statusClass }}">
                    {{ $status }}
                </span>
            </td>
            <td class="text-center">
                <a href="{{ route('histori.infaq.print', $value->id_siswa) }}" 
                   class="btn btn-sm btn-outline-primary"
                   title="Print Laporan Infaq">
                    <i class="mdi mdi-printer"></i>
                </a>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="11" class="text-center py-4">
                <i class="mdi mdi-information-outline mr-2"></i>
                Tidak ada histori pembayaran infaq gedung
            </td>
        </tr>
    @endforelse
</tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    @if ($infaqHistori->lastPage() != 1)
                        <div class="d-flex justify-content-between align-items-center mt-4">
                            <div class="text-muted">
                                Menampilkan {{ $infaqHistori->firstItem() }} sampai {{ $infaqHistori->lastItem() }} 
                                dari {{ $infaqHistori->total() }} data
                            </div>
                            <div class="btn-group">
                                <a href="{{ $infaqHistori->previousPageUrl() }}" class="btn btn-success {{ $infaqHistori->onFirstPage() ? 'disabled' : '' }}">
                                    <i class="mdi mdi-chevron-left"></i>
                                </a>
                                @for ($i = 1; $i <= $infaqHistori->lastPage(); $i++)
                                    <a class="btn btn-success {{ $i == $infaqHistori->currentPage() ? 'active' : '' }}"
                                        href="{{ $infaqHistori->url($i) }}">{{ $i }}</a>
                                @endfor
                                <a href="{{ $infaqHistori->nextPageUrl() }}" class="btn btn-success {{ !$infaqHistori->hasMorePages() ? 'disabled' : '' }}">
                                    <i class="mdi mdi-chevron-right"></i>
                                </a>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <style>
        .table th {
            font-weight: 600;
            font-size: 0.875rem;
        }
        .table td {
            vertical-align: middle;
        }
        .badge {
            font-size: 0.75rem;
        }
        .btn {
            margin-top: 28px;
        }
    </style>
@endsection