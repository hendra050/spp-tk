@extends('layouts.dashboard')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
    <li class="breadcrumb-item active" aria-current="page">Laporan Tunggakan</li>
@endsection

{{-- GUNAKAN @section('plugin') YANG SUDAH ADA --}}
@section('plugin')
<script src="https://cdn.jsdelivr.net/npm/chart.js@3.7.1/dist/chart.min.js"></script>
@endsection

@section('styles')
<style>
    .chart-container {
        position: relative;
        height: 400px;
        width: 100%;
    }
    
    #tunggakanChart, #pieChart {
        display: block;
        width: 100%;
        height: 100%;
    }
</style>
@endsection

@section('content')
    <div class="alert alert-info text-center">
        <b>Laporan Tunggakan Pembayaran SPP</b> - Menampilkan data siswa yang belum melunasi pembayaran
    </div>

    <!-- Filter Section -->
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Filter Laporan Tunggakan</h5>
                    <form method="GET" action="{{ route('tunggakan.index') }}" class="row">
                        <!-- Filter Bulan & Tahun & Kelas & Jenjang -->
                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="jenjang">Jenjang</label>
                                <select name="jenjang" id="jenjang" class="form-control">
                                    <option value="all" {{ $selectedJenjang == 'all' ? 'selected' : '' }}>Semua Jenjang</option>
                                    @foreach($jenjangList as $jenjang)
                                        <option value="{{ $jenjang }}" {{ $selectedJenjang == $jenjang ? 'selected' : '' }}>
                                            {{ $jenjang }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="month">Bulan</label>
                                <select name="month" id="month" class="form-control">
                                    @foreach($months as $key => $monthName)
                                        <option value="{{ $key }}" {{ $selectedMonth == $key ? 'selected' : '' }}>
                                            {{ $monthName }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="year">Tahun</label>
                                <select name="year" id="year" class="form-control">
                                    @foreach($years as $yearValue)
                                        <option value="{{ $yearValue }}" {{ $selectedYear == $yearValue ? 'selected' : '' }}>
                                            {{ $yearValue }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="kelas">Kelas</label>
                                <select name="kelas" id="kelas" class="form-control">
                                    <option value="all" {{ $selectedKelas == 'all' ? 'selected' : '' }}>Semua Kelas</option>
                                    @foreach($kelasList as $kelas)
                                        <option value="{{ $kelas->id }}" {{ $selectedKelas == $kelas->id ? 'selected' : '' }}>
                                            Kelas {{ $kelas->nama_kelas }} ({{ $kelas->jenjang ?? '-' }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>&nbsp;</label>
                                <div class="d-flex gap-2">
                                    <button type="submit" class="btn btn-primary btn-block">Terapkan Filter</button>
                                    <button type="button" class="btn btn-success" onclick="exportTunggakan()">
                                        <i class="mdi mdi-file-export"></i> Export
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

<!-- Grafik Tunggakan -->
<div class="row mb-4">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Trend Tunggakan 6 Bulan Terakhir</h4>
                <div class="chart-container">
                    <canvas id="tunggakanChart"></canvas>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Distribusi Tunggakan per Jenjang</h4>
                <div class="chart-container">
                    <canvas id="pieChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

        <!-- Summary Card -->
    @if(!empty($tunggakanPerKelas))
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Ringkasan Total Tunggakan</h4>
                    <div class="row text-center">
                        <div class="col-md-3">
                            <div class="border rounded p-3">
                                <h3 class="text-danger">{{ collect($tunggakanPerKelas)->sum('jumlah_siswa_menunggak') }}</h3>
                                <small class="text-muted">Total Siswa Menunggak</small>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="border rounded p-3">
                                <h3 class="text-danger">Rp {{ number_format(collect($tunggakanPerKelas)->sum('total_tunggakan'), 0, ',', '.') }}</h3>
                                <small class="text-muted">Total Nominal Tunggakan</small>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="border rounded p-3">
                                <h3 class="text-info">{{ count($tunggakanPerKelas) }}</h3>
                                <small class="text-muted">Kelas dengan Tunggakan</small>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="border rounded p-3">
                                <h3 class="text-success">{{ $currentMonthName }} {{ $selectedYear }}</h3>
                                <small class="text-muted">Periode Laporan</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Tunggakan Statistics -->
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Data Tunggakan SPP Bulan {{ $currentMonthName }} {{ $selectedYear }}</h4>
                    
                    @if(empty($tunggakanPerKelas))
                        <div class="alert alert-success text-center">
                            <i class="mdi mdi-check-circle-outline"></i>
                            Tidak ada tunggakan pembayaran SPP untuk periode yang dipilih.
                        </div>
                    @else
                        <div class="row">
                            @foreach ($tunggakanPerKelas as $data)
                                <div class="col-md-4 mb-4">
                                    <div class="card border-danger">
                                        <div class="card-header bg-danger text-white">
                                            <h5 class="card-title mb-0">
                                                Kelas {{ $data['kelas'] }}
                                                <span class="badge badge-light float-right">{{ $data['jenjang'] ?? 'Umum' }}</span>
                                            </h5>
                                        </div>
                                        <div class="card-body">
                                            <div class="d-flex justify-content-between align-items-center mb-3">
                                                <div>
                                                    <h6 class="text-danger">{{ $data['jumlah_siswa_menunggak'] }} Siswa Menunggak</h6>
                                                    <small class="text-muted">dari {{ $data['total_siswa'] }} total siswa</small>
                                                </div>
                                                <div class="bg-danger rounded p-3">
                                                    <i class="mdi mdi-alert-circle text-white"></i>
                                                </div>
                                            </div>
                                            
                                            <div class="progress mb-3">
                                                <div class="progress-bar bg-danger" 
                                                     role="progressbar" 
                                                     style="width: {{ $data['persentase_tunggakan'] }}%"
                                                     aria-valuenow="{{ $data['persentase_tunggakan'] }}" 
                                                     aria-valuemin="0" 
                                                     aria-valuemax="100">
                                                    {{ $data['persentase_tunggakan'] }}%
                                                </div>
                                            </div>

                                            <div class="mb-3">
                                                <h4 class="text-danger">Rp {{ number_format($data['total_tunggakan'], 0, ',', '.') }}</h4>
                                                <small class="text-muted">Total Tunggakan</small>
                                            </div>

                                            <button type="button" class="btn btn-outline-danger btn-block" 
                                                    data-toggle="modal" 
                                                    data-target="#detailTunggakanModal-{{ \Illuminate\Support\Str::slug($data['kelas']) }}">
                                                <i class="mdi mdi-format-list-bulleted"></i> Lihat Detail Siswa
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

@endsection

@section('modals')
    <!-- Detail Tunggakan Modals -->
    @foreach ($tunggakanPerKelas as $data)
        <div class="modal fade" id="detailTunggakanModal-{{ \Illuminate\Support\Str::slug($data['kelas']) }}" tabindex="-1"
            role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">
                            Detail Tunggakan - Kelas {{ $data['kelas'] }} ({{ $data['jenjang'] ?? 'Umum' }})
                        </h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="alert alert-warning">
                            <i class="mdi mdi-information-outline"></i>
                            Menampilkan {{ $data['jumlah_siswa_menunggak'] }} siswa yang belum membayar SPP bulan {{ $currentMonthName }}
                        </div>
                        
                        <div class="table-responsive">
                            <table class="table table-striped table-bordered">
                                <thead class="thead-dark">
                                    <tr>
                                        <th>#</th>
                                        <th>Nama Siswa</th>
                                        <th>NISN</th>
                                        <th>SPP</th>
                                        <th>Konsumsi</th>
                                        <th>Fullday</th>
                                        <th>Inklusi</th>
                                        <th>Total</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($data['detail_siswa'] as $index => $siswa)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>{{ $siswa['nama'] }}</td>
                                            <td>{{ $siswa['nisn'] }}</td>
                                            <td>Rp {{ number_format($siswa['nominal_spp'], 0, ',', '.') }}</td>
                                            <td>Rp {{ number_format($siswa['nominal_konsumsi'], 0, ',', '.') }}</td>
                                            <td>Rp {{ number_format($siswa['nominal_fullday'], 0, ',', '.') }}</td>
                                            <td>Rp {{ number_format($siswa['nominal_inklusi'], 0, ',', '.') }}</td>
                                            <td class="font-weight-bold text-danger">
                                                Rp {{ number_format($siswa['total_tunggakan'], 0, ',', '.') }}
                                            </td>
                                            <td>
                                                <a href="{{ route('pembayaran.cari-siswa', ['nisn' => $siswa['nisn']]) }}"
                                                   class="btn btn-sm btn-primary" title="Entri Pembayaran">
                                                    <i class="mdi mdi-cash"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot class="bg-light">
                                    <tr>
                                        <td colspan="3" class="text-right font-weight-bold">Total:</td>
                                        <td class="font-weight-bold">Rp {{ number_format(collect($data['detail_siswa'])->sum('nominal_spp'), 0, ',', '.') }}</td>
                                        <td class="font-weight-bold">Rp {{ number_format(collect($data['detail_siswa'])->sum('nominal_konsumsi'), 0, ',', '.') }}</td>
                                        <td class="font-weight-bold">Rp {{ number_format(collect($data['detail_siswa'])->sum('nominal_fullday'), 0, ',', '.') }}</td>
                                        <td class="font-weight-bold">Rp {{ number_format(collect($data['detail_siswa'])->sum('nominal_inklusi'), 0, ',', '.') }}</td>
                                        <td class="font-weight-bold text-danger">Rp {{ number_format($data['total_tunggakan'], 0, ',', '.') }}</td>
                                        <td></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        console.log('=== TUNGGAKAN CHART - SIMPLE VERSION ===');
        
        // Chart 1: Trend Tunggakan
        const tunggakanCanvas = document.getElementById('tunggakanChart');
        if (tunggakanCanvas && typeof Chart !== 'undefined') {
            console.log('Creating trend chart...');
            
            // Set physical dimensions
            tunggakanCanvas.width = tunggakanCanvas.offsetWidth;
            tunggakanCanvas.height = tunggakanCanvas.offsetHeight;
            
            try {
                new Chart(tunggakanCanvas.getContext('2d'), {
                    type: 'bar',
                    data: {
                        labels: {!! json_encode($chartData['labels'] ?? ['Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov']) !!},
                        datasets: [{
                            label: 'Nominal Tunggakan',
                            data: {!! json_encode($chartData['tunggakan'] ?? [1000000, 1500000, 1200000, 1800000, 2000000, 1600000]) !!},
                            backgroundColor: 'rgba(255, 99, 132, 0.7)',
                            borderColor: 'rgba(255, 99, 132, 1)',
                            borderWidth: 1
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    callback: function(value) {
                                        return 'Rp ' + value.toLocaleString('id-ID');
                                    }
                                }
                            }
                        }
                    }
                });
                console.log('Trend chart created!');
            } catch (e) {
                console.error('Trend chart error:', e);
            }
        }

        // Chart 2: Pie Chart
        const pieCanvas = document.getElementById('pieChart');
        if (pieCanvas && typeof Chart !== 'undefined') {
            console.log('Creating pie chart...');
            
            // Set physical dimensions
            pieCanvas.width = pieCanvas.offsetWidth;
            pieCanvas.height = pieCanvas.offsetHeight;
            
            try {
                // Data untuk pie chart
                const kelasData = {!! json_encode($tunggakanPerKelas) !!};
                const jenjangData = {};
                
                if (kelasData && kelasData.length > 0) {
                    kelasData.forEach(kelas => {
                        const jenjang = kelas.jenjang || 'Umum';
                        jenjangData[jenjang] = (jenjangData[jenjang] || 0) + kelas.total_tunggakan;
                    });
                } else {
                    // Fallback data
                    jenjangData['TK'] = 3000000;
                    jenjangData['SD'] = 5000000;
                    jenjangData['SMP'] = 4000000;
                }

                const pieLabels = Object.keys(jenjangData);
                const pieValues = Object.values(jenjangData);
                
                new Chart(pieCanvas.getContext('2d'), {
                    type: 'pie',
                    data: {
                        labels: pieLabels,
                        datasets: [{
                            data: pieValues,
                            backgroundColor: ['#FF6384', '#36A2EB', '#FFCE56', '#4BC0C0', '#9966FF']
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false
                    }
                });
                console.log('Pie chart created!');
            } catch (e) {
                console.error('Pie chart error:', e);
            }
        }
    });
</script>
@endpush


{{-- TAMBAHKAN INI DI AKHIR FILE --}}
<script>
    // Force chart creation after page fully loaded
    setTimeout(function() {
        console.log('Force creating charts...');
        
        const canvases = document.querySelectorAll('canvas');
        canvases.forEach(canvas => {
            if (!canvas.chart) {
                console.log('Creating chart for:', canvas.id);
                const ctx = canvas.getContext('2d');
                const testChart = new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: ['A', 'B', 'C'],
                        datasets: [{
                            label: 'Test',
                            data: [1, 2, 3],
                            backgroundColor: 'red'
                        }]
                    }
                });
                canvas.chart = testChart;
            }
        });
    }, 1000);
</script>