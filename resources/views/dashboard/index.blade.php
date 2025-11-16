<!-- dashboard/index.blade.php -->
@extends('layouts.dashboard')

@section('breadcrumb')
    <li class="breadcrumb-item active" aria-current="page">Home</li>
@endsection

@section('content')
    <div class="alert alert-success text-center"><b>Selamat Datang</b> di aplikasi pembayaran SPP Sekolah</div>

    <!-- Filter Section -->
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Filter Dashboard</h5>
                    <form method="GET" action="{{ route('dashboard') }}" class="row">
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
                                <button type="submit" class="btn btn-primary btn-block">Terapkan Filter</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Monthly Statistics -->
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Statistik Pembayaran SPP Bulan {{ $currentMonthName }}</h4>
                    
                    @if(empty($pemasukanSPPPerKelas))
                        <div class="alert alert-info text-center">
                            <i class="mdi mdi-information-outline"></i>
                            Tidak ada kelas yang memiliki siswa saat ini.
                        </div>
                    @else
                        <div class="row">
                           @foreach ($pemasukanSPPPerKelas as $kelas => $data)
                                <div class="col-md-3">
                                    <div class="card">
                                        <div class="card-body">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <div>
                                                    <h6 class="card-title">Kelas {{ $data['kelas'] }}</h6>
                                                    <small class="text-muted">{{ $data['jenjang'] ?? 'Umum' }}</small>
                                                    <h4 class="mb-0">{{ $data['payment_rate'] }}%</h4>
                                                    <small>{{ $data['total_students'] - $data['unpaid_count'] }} dari
                                                        {{ $data['total_students'] }} siswa</small>
                                                </div>
                                                <div
                                                    class="bg-{{ $data['payment_rate'] >= 80 ? 'success' : ($data['payment_rate'] >= 50 ? 'warning' : 'danger') }} rounded p-3">
                                                    <i class="mdi mdi-account-multiple text-white"></i>
                                                </div>
                                            </div>
                                            <div class="progress mt-3">
                                                <div class="progress-bar bg-{{ $data['payment_rate'] >= 80 ? 'success' : ($data['payment_rate'] >= 50 ? 'warning' : 'danger') }}"
                                                    role="progressbar" style="width: {{ $data['payment_rate'] }}%"
                                                    aria-valuenow="{{ $data['payment_rate'] }}" aria-valuemin="0"
                                                    aria-valuemax="100"></div>
                                            </div>
                                            <div class="mt-2">
                                                <a href="#" data-toggle="modal"
                                                    data-target="#unpaidModal-{{ Str::slug($data['kelas']) }}" class="text-danger">
                                                    <small>{{ $data['unpaid_count'] }} siswa belum bayar</small>
                                                </a>
                                            </div>
                                            <div class="mt-2">
                                                <div class="row">
                                                    <div class="col-6">
                                                        <small class="text-muted">Penerimaan Bersih:</small>
                                                        <h5>Rp {{ number_format($data['current'], 0, ',', '.') }}</h5>
                                                    </div>
                                                    <div class="col-6">
                                                        <small class="text-muted">Target Penerimaan:</small>
                                                        <h5>Rp {{ number_format($data['target_penerimaan'], 0, ',', '.') }}
                                                        </h5>
                                                    </div>
                                                </div>
                                                <div class="mt-2">
                                                    <div class="dropdown">
                                                        <button class="btn btn-sm btn-outline-info dropdown-toggle"
                                                            type="button" id="dropdownRincian{{ $loop->index }}"
                                                            data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                            Lihat Rincian Target
                                                        </button>
                                                        <div class="dropdown-menu"
                                                            aria-labelledby="dropdownRincian{{ $loop->index }}">
                                                            <div class="px-3 py-2">
                                                                <small class="text-muted d-block">Rincian Target Kelas
                                                                    {{ $data['kelas'] }}:</small>
                                                                <ul class="list-unstyled mb-0">
                                                                    <li>
                                                                        <small>SPP: Rp
                                                                            {{ number_format($data['target_spp'], 0, ',', '.') }}</small>
                                                                    </li>
                                                                    {{-- <li>
                                                                        <small>Konsumsi: Rp
                                                                            {{ number_format($data['target_konsumsi'], 0, ',', '.') }}</small>
                                                                    </li>
                                                                    <li>
                                                                        <small>Fullday: Rp
                                                                            {{ number_format($data['target_fullday'], 0, ',', '.') }}</small>
                                                                    </li>
                                                                    <li>
                                                                        <small>Inklusi: Rp
                                                                            {{ number_format($data['target_inklusi'], 0, ',', '.') }}</small>
                                                                    </li> --}}
                                                                </ul>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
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

    <style>
        #paymentChart {
            display: block !important;
            width: 100% !important;
            height: 100% !important;
        }

        .chart-container {
            position: relative;
            width: 100%;
            height: 400px;
        }
    </style>

    <!-- Payment Comparison -->
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Perbandingan Pembayaran Tahun Ajaran {{ $chartData['tahun_ajaran'] ?? $selectedYear . '/' . ($selectedYear + 1) }}</h4>
                    <div class="chart-container" style="border:2px;height:400px;">
                        <canvas id="paymentChart" width="400" height="400"></canvas>
                    </div>
                    <div class="mt-3 text-center">
                        <span class="badge badge-primary mr-2"><i class="mdi mdi-circle"></i> Semester 1 (Juli-Desember {{ $selectedYear }})</span>
                        <span class="badge badge-success"><i class="mdi mdi-circle"></i> Semester 2 (Januari-Juni {{ $selectedYear + 1 }})</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const canvas = document.getElementById('paymentChart');
            if (!canvas) return;

            // Set ukuran fisik canvas
            canvas.width = canvas.offsetWidth;
            canvas.height = canvas.offsetHeight;

            // Coba render chart jika data ada
            @if (!empty($chartData))
                try {
                    new Chart(canvas.getContext('2d'), {
                        type: 'bar',
                        data: {
                            labels: {!! json_encode($chartData['labels']) !!},
                            datasets: [
                                {
                                    label: 'Semester 1',
                                    data: {!! json_encode($chartData['semester1']) !!},
                                    backgroundColor: 'rgba(54, 162, 235, 0.7)',
                                    borderColor: 'rgba(54, 162, 235, 1)',
                                    borderWidth: 1
                                },
                                {
                                    label: 'Semester 2',
                                    data: {!! json_encode($chartData['semester2']) !!},
                                    backgroundColor: 'rgba(75, 192, 192, 0.7)',
                                    borderColor: 'rgba(75, 192, 192, 1)',
                                    borderWidth: 1
                                }
                            ]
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
                            },
                            plugins: {
                                tooltip: {
                                    callbacks: {
                                        label: function(context) {
                                            let label = context.dataset.label || '';
                                            if (label) {
                                                label += ': ';
                                            }
                                            label += 'Rp ' + context.raw.toLocaleString('id-ID');
                                            return label;
                                        }
                                    }
                                }
                            }
                        }
                    });
                } catch (e) {
                    console.error('Chart error:', e);
                    canvas.parentElement.innerHTML = `
                <div class="alert alert-danger">
                    Error rendering chart: ${e.message}
                </div>
            `;
                }
            @endif
        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@3.7.1/dist/chart.min.js"></script>

    <!-- Payment History Sections -->
    <div class="row">
        <!-- Histori Pembayaran SPP -->
        <div class="col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="card-title">Histori Pembayaran SPP {{ $currentMonthName }}</div>
                    <div class="comment-widgets scrollable" style="max-height: 600px; overflow-y: auto;">

                        @foreach ($pembayaran as $history)
                            <div class="d-flex flex-row comment-row">
                                <i class="mdi mdi-account display-3"></i>
                                <div class="comment-text active w-100">
                                    <hr>
                                    <span
                                        class="badge badge-success badge-rounded float-right">{{ $history->created_at->diffforHumans() }}</span>
                                    <h6 class="font-medium">{{ $history->siswa->nama }}</h6>
                                    <span class="m-b-15 d-block">
                                        <ul class="list-group list-group-flush">
                                            <li class="list-group-item">Kelas {{ $history->siswa->kelas->nama_kelas }} ~
                                                SPP
                                                Bulan <b class="text-capitalize text-bold">{{ $history->bulan }}</b></li>
                                            <li class="list-group-item">Nominal SPP Rp.
                                                {{ $history->siswa->spp->nominal_spp ?? '-' }}</li>
                                            <li class="list-group-item">Nominal Konsumsi
                                                Rp. {{ $history->siswa->spp->nominal_konsumsi ?? '-' }}</li>
                                            <li class="list-group-item">Nominal Fullday Rp.
                                                {{ $history->siswa->spp->nominal_fullday ?? '-' }}</li>
                                            <li class="list-group-item">Nominal Inklusi Rp.
                                                {{ $history->siswa->spp->nominal_inklusi ?? '-' }}</li>
                                            <li class="list-group-item">Jumlah Bayar: Rp
                                                {{ number_format($history->jumlah_bayar, 0, ',', '.') }}</li>
                                            <li class="list-group-item">Kembalian: Rp
                                                {{ number_format($history->kembalian, 0, ',', '.') }}</li>
                                            <li class="list-group-item font-weight-bold">
                                                Penerimaan Bersih: Rp
                                                {{ number_format($history->jumlah_bayar - $history->kembalian, 0, ',', '.') }}
                                            </li>
                                        </ul>
                                    </span>
                                    <div class="comment-footer">
                                        <span
                                            class="text-muted float-right">{{ $history->created_at->format('M d, Y') }}</span>
                                        <span class="action-icons active">
                                            <a href="{{ route('pembayaran.generate', $history->id) }}" class="mr-2"
                                                title="Cetak Bukti">
                                                <i class="mdi mdi-printer"></i>
                                            </a>
                                            <a href="{{ url('dashboard/pembayaran/' . $history->id . '/edit') }}"
                                                title="Edit">
                                                <i class="ti-pencil-alt"></i>
                                            </a>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        @endforeach

                        @if (count($pembayaran) == 0)
                            <div class="text-center"> Tidak ada histori pembayaran SPP!</div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Histori Pembayaran Infaq Gedung -->
        <div class="col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="card-title">Histori Pembayaran Infaq Gedung</div>
                    <div class="comment-widgets scrollable" style="max-height: 600px; overflow-y: auto;">

                        @foreach ($infaqHistori as $history)
                            <div class="d-flex flex-row comment-row">
                                <i class="mdi mdi-home display-3"></i>
                                <div class="comment-text active w-100">
                                    <hr>
                                    <span
                                        class="badge badge-primary badge-rounded float-right">{{ $history->created_at->diffforHumans() }}</span>
                                    <h6 class="font-medium">{{ $history->siswa->nama }}</h6>
                                    <span class="m-b-15 d-block">
                                        <ul class="list-group list-group-flush">
                                            <li class="list-group-item">Kelas {{ $history->siswa->kelas->nama_kelas }} ~
                                                Paket
                                                <b
                                                    class="text-uppercase text-bold">{{ $history->infaqGedung->paket ?? '-' }}</b>
                                            </li>
                                            <li class="list-group-item">Total Infaq Rp.
                                                {{ number_format($history->infaqGedung->nominal ?? 0, 0, ',', '.') }}</li>
                                            <li class="list-group-item">Angsuran Ke-{{ $history->angsuran_ke }}</li>
                                            <li class="list-group-item">Jumlah Bayar: Rp
                                                {{ number_format($history->jumlah_bayar, 0, ',', '.') }}</li>
                                            <li class="list-group-item">Kembalian: Rp
                                                {{ number_format($history->kembalian, 0, ',', '.') }}</li>
                                            <li class="list-group-item font-weight-bold">
                                                Penerimaan Bersih: Rp
                                                {{ number_format($history->jumlah_bayar - $history->kembalian, 0, ',', '.') }}
                                            </li>
                                        </ul>
                                    </span>
                                    <div class="comment-footer">
                                        <span
                                            class="text-muted float-right">{{ $history->created_at->format('M d, Y') }}</span>
                                        <span class="action-icons active">
                                            <a href="{{ route('infaq.generate', $history->id) }}" class="mr-2"
                                                title="Cetak Bukti">
                                                <i class="mdi mdi-printer"></i>
                                            </a>
                                            <a href="{{ route('infaq.edit', $history->id) }}" title="Edit">
                                                <i class="ti-pencil-alt"></i>
                                            </a>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        @endforeach

                        @if (count($infaqHistori) == 0)
                            <div class="text-center"> Tidak ada histori pembayaran infaq gedung!</div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

<!-- Unpaid Students Modals -->
    @foreach ($pemasukanSPPPerKelas as $data)
        <div class="modal fade" id="unpaidModal-{{ \Illuminate\Support\Str::slug($data['kelas']) }}" tabindex="-1"
            role="dialog" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Siswa Belum Membayar - Kelas {{ $data['kelas'] }}</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        @if ($data['unpaid_students']->count() > 0)
                            <ul class="list-group">
                                @foreach ($data['unpaid_students'] as $siswa)
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        {{ $siswa->nama }} ({{ $siswa->nisn }})
                                        <a href="{{ route('pembayaran.cari-siswa', ['nisn' => $siswa->nisn]) }}"
                                            class="badge badge-primary">Entri Pembayaran</a>
                                    </li>
                                @endforeach
                            </ul>
                        @else
                            <div class="alert alert-success">Semua siswa sudah membayar!</div>
                        @endif
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
@endsection