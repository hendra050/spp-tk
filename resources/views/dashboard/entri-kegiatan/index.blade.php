@extends('layouts.dashboard')

@section('breadcrumb')
    <li class="breadcrumb-item">Dashboard</li>
    <li class="breadcrumb-item active">Entri Kegiatan</li>
@endsection

@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    <div class="card-title">Entri Pembayaran Kegiatan Tahunan</div>

                    <form method="GET" action="{{ route('entri-kegiatan.cari-siswa') }}">
                        <div class="form-group">
                            <label for="nisn_search">Cari Berdasarkan NISN</label>
                            <div class="input-group">
                                <input type="text" name="nisn" id="nisn_search" class="form-control"
                                    placeholder="Masukkan NISN" value="{{ old('nisn', $siswa->nisn ?? '') }}" required>
                                <div class="input-group-append">
                                    <button class="btn btn-primary" type="submit">Cari</button>
                                </div>
                            </div>
                        </div>
                    </form>

                    @if (isset($siswa))
                        <!-- Form Pilih Bulan -->
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    <form method="GET" action="{{ route('entri-kegiatan.cari-siswa') }}" class="form-inline">
                        <input type="hidden" name="nisn" value="{{ $siswa->nisn }}">
                        
                        <div class="form-group mr-3">
                            <label for="bulan" class="mr-2"><strong>Pilih Bulan:</strong></label>
                            <select name="bulan" id="bulan" class="form-control" onchange="this.form.submit()">
                                @for ($i = 1; $i <= 12; $i++)
                                    @php
                                        $monthValue = date('Y') . '-' . str_pad($i, 2, '0', STR_PAD_LEFT);
                                        $monthName = date('F', mktime(0, 0, 0, $i, 1));
                                        $isSelected = (isset($bulan_aktif) && $bulan_aktif == $monthValue) ? 'selected' : '';
                                    @endphp
                                    <option value="{{ $monthValue }}" {{ $isSelected }}>
                                        {{ $monthName }} {{ date('Y') }}
                                    </option>
                                @endfor
                            </select>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
                        <!-- Info Siswa -->
                        <div class="row mb-4">
                            <div class="col-md-12">
                                <div class="card bg-light">
                                    <div class="card-body">
                                        <h5>Informasi Siswa</h5>
                                        <div class="row">
                                            <div class="col-md-4">
                                                <strong>NISN:</strong> {{ $siswa->nisn }}
                                            </div>
                                            <div class="col-md-4">
                                                <strong>Nama:</strong> {{ $siswa->nama }}
                                            </div>
                                            <div class="col-md-4">
                                                <strong>Kelas:</strong> {{ $siswa->kelas->nama_kelas ?? '-' }}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Ringkasan Total -->
                        <div class="row mb-4">
                            <div class="col-md-4">
                                <div class="card bg-info text-white">
                                    <div class="card-body text-center">
                                        <h6>Total Semua Kegiatan</h6>
                                        <h4>Rp {{ number_format($total_semua_kegiatan, 0, ',', '.') }}</h4>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="card bg-success text-white">
                                    <div class="card-body text-center">
                                        <h6>Total Dibayar</h6>
                                        <h4>Rp {{ number_format($total_dibayar_semua, 0, ',', '.') }}</h4>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="card {{ $sisa_semua > 0 ? 'bg-warning' : 'bg-secondary' }} text-white">
                                    <div class="card-body text-center">
                                        <h6>Sisa Pembayaran</h6>
                                        <h4>Rp {{ number_format($sisa_semua, 0, ',', '.') }}</h4>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Detail Kegiatan yang Diikuti -->
@if (isset($siswa) && count($detailKegiatan) > 0)
    @foreach ($detailKegiatan as $index => $detail)
        <div class="card mb-3">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="mb-0">{{ $detail['kegiatan']->nama_kegiatan }}</h6>
                <div>
                    <span class="badge {{ $detail['is_lunas'] ? 'badge-success' : 'badge-warning' }} mr-2">
                        {{ $detail['is_lunas'] ? 'LUNAS' : 'BELUM LUNAS' }}
                    </span>

                    <button type="button" class="btn btn-sm btn-outline-danger btn-tidak-ikut"
                        data-kegiatan-id="{{ $detail['kegiatan']->id }}"
                        data-kegiatan-name="{{ $detail['kegiatan']->nama_kegiatan }}"
                        data-siswa-id="{{ $siswa->id }}">
                        Berhenti Mengikuti
                    </button>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3">
                        <strong>Tagihan Bulan Ini:</strong><br>
                        Rp {{ number_format($detail['nominal_per_bulan'], 0, ',', '.') }}<br>
                        {{-- <small class="text-muted">(Total: Rp {{ number_format($detail['kegiatan']->nominal, 0, ',', '.') }})</small> --}}
                    </div>
                    <div class="col-md-2">
                        <strong>Dibayar:</strong><br>
                        Rp {{ number_format($detail['total_dibayar'], 0, ',', '.') }}
                    </div>
                    <div class="col-md-2">
                        <strong>Sisa:</strong><br>
                        Rp {{ number_format($detail['sisa_pembayaran'], 0, ',', '.') }}
                    </div>
                    <div class="col-md-5">
                        @if (!$detail['is_lunas'])
                            <form method="post" action="{{ route('entri-kegiatan.store') }}">
                                @csrf
                                <input type="hidden" name="nisn" value="{{ $siswa->nisn }}">
                                <input type="hidden" name="id_siswa" value="{{ $siswa->id }}">
                                <input type="hidden" name="id_kegiatan" value="{{ $detail['kegiatan']->id }}">
                                <input type="hidden" name="bulan" value="{{ $bulan_aktif ?? date('Y-m') }}">

                                <div class="form-row">
                                    <div class="form-group col-md-6">
                                        <label for="jumlah_bayar_{{ $detail['kegiatan']->id }}">Jumlah Bayar</label>
                                        <input type="number" class="form-control" name="jumlah_bayar"
                                            id="jumlah_bayar_{{ $detail['kegiatan']->id }}"
                                            value="{{ min($detail['sisa_pembayaran'], $detail['nominal_per_bulan']) }}"
                                            min="1" max="{{ $detail['sisa_pembayaran'] }}" required>
                                    </div>

                                    <div class="form-group col-md-6">
                                        <label for="tgl_bayar_{{ $detail['kegiatan']->id }}">Tanggal Bayar</label>
                                        <input type="date" class="form-control" name="tgl_bayar"
                                            id="tgl_bayar_{{ $detail['kegiatan']->id }}"
                                            value="{{ date('Y-m-d') }}" required>
                                    </div>
                                </div>

                                <button type="submit" class="btn btn-success btn-sm btn-block">
                                    <i class="mdi mdi-cash"></i> Bayar
                                </button>
                            </form>
                        @else
                            <div class="text-center text-success">
                                <i class="mdi mdi-check-circle" style="font-size: 2rem;"></i>
                                <br>Lunas Bulan Ini
                            </div>
                        @endif
                    </div>
                </div>
                
                <!-- Riwayat Pembayaran Bulan Ini -->
                @php
                    $riwayatPembayaran = \App\Models\PembayaranKegiatan::where('siswa_id', $siswa->id)
                        ->where('kegiatan_tahunan_id', $detail['kegiatan']->id)
                        ->where('bulan', $bulan_aktif ?? date('Y-m'))
                        ->orderBy('tgl_bayar', 'asc')
                        ->get();
                @endphp
                
                @if($riwayatPembayaran->count() > 0)
                    <hr>
                    <h6>Riwayat Pembayaran Bulan {{ isset($bulan_aktif) ? date('F Y', strtotime($bulan_aktif . '-01')) : date('F Y') }}:</h6>
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Tanggal</th>
                                    <th>Jumlah</th>
                                    <th>Angsuran</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($riwayatPembayaran as $riwayat)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $riwayat->tgl_bayar->format('d M Y') }}</td>
                                        <td>Rp {{ number_format($riwayat->jumlah_bayar, 0, ',', '.') }}</td>
                                        <td>Ke-{{ $riwayat->angsuran_ke }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    @endforeach
@elseif(isset($siswa))
    <div class="alert alert-info">
        <i class="mdi mdi-information"></i>
        Siswa ini belum mengikuti kegiatan ekstrakurikuler apapun.
    </div>
@endif

                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Modal untuk alasan tidak ikut -->
    <div class="modal fade" id="reasonModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Alasan Tidak Ikut Kegiatan</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="partisipasiForm" method="post">
                    @csrf
                    <input type="hidden" name="kegiatan_id" id="modalKegiatanId">
                    <input type="hidden" name="partisipasi" value="tidak_ikut">
                    <div class="modal-body">
                        <p>Kegiatan: <strong id="modalKegiatanName"></strong></p>
                        <div class="form-group">
                            <label for="alasan_tidak_ikut">Alasan tidak ikut:</label>
                            <textarea class="form-control" id="alasan_tidak_ikut" name="alasan_tidak_ikut" rows="3"
                                placeholder="Masukkan alasan siswa tidak mengikuti kegiatan"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-danger">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

<!-- Tabel Data Pembayaran -->
<div class="row mt-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body">
                <div class="card-title">Data Pembayaran Kegiatan</div>

                <!-- Form Pencarian -->
                <form method="GET" action="{{ route('entri-kegiatan.index') }}" class="form-inline mb-3">
                    <input type="text" name="search" class="form-control mr-2"
                        placeholder="Cari NISN / Nama Siswa" value="{{ request('search') }}">
                    <button type="submit" class="btn btn-primary mr-2">Cari</button>

                    @if (request()->has('search'))
                        <a href="{{ route('entri-kegiatan.index') }}" class="btn btn-secondary">Reset</a>
                    @endif
                </form>

                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>NISN</th>
                                <th>Nama Siswa</th>
                                <th>Kegiatan</th>
                                <th>Angsuran Ke</th>
                                <th>Jumlah Bayar</th>
                                <th>Status</th>
                                <th>Tanggal Bayar</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($pembayaran as $value)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $value->siswa->nisn ?? '-' }}</td>
                                    <td>{{ $value->siswa->nama ?? '-' }}</td>
                                    <td>{{ $value->kegiatan->nama_kegiatan ?? '-' }}</td>
                                    <td>{{ $value->angsuran_ke ?? '-' }}</td>
                                    <td>Rp {{ number_format($value->jumlah_bayar ?? 0, 0, ',', '.') }}</td>
                                    <td>
                                        @if ($value->is_lunas)
                                            <span class="badge badge-success">Lunas</span>
                                        @else
                                            <span class="badge badge-warning">Belum Lunas</span>
                                        @endif
                                    </td>
                                    <td>{{ $value->tgl_bayar ? $value->tgl_bayar->format('d M, Y') : '-' }}</td>
                                    <td>
                                        <a href="{{ route('entri-kegiatan.edit', $value->id) }}"
                                            class="btn btn-warning btn-sm">
                                            <i class="mdi mdi-pencil"></i>
                                        </a>
                                        <form action="{{ route('entri-kegiatan.destroy', $value->id) }}"
                                            method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm"
                                                onclick="return confirm('Hapus pembayaran ini?')">
                                                <i class="mdi mdi-delete"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="text-center">Tidak ada data pembayaran</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                @if ($pembayaran->lastPage() > 1)
                    <div class="btn-group float-right mt-3">
                        <a href="{{ $pembayaran->previousPageUrl() }}" class="btn btn-success">
                            <i class="mdi mdi-chevron-left"></i>
                        </a>
                        @for ($i = 1; $i <= $pembayaran->lastPage(); $i++)
                            <a class="btn btn-success {{ $i == $pembayaran->currentPage() ? 'active' : '' }}"
                                href="{{ $pembayaran->url($i) }}">{{ $i }}</a>
                        @endfor
                        <a href="{{ $pembayaran->nextPageUrl() }}" class="btn btn-success">
                            <i class="mdi mdi-chevron-right"></i>
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
    <script>
$(document).on('click', '.btn-tidak-ikut', function() {
    var form = $(this).closest('form');
    var kegiatanName = $(this).data('kegiatan');
    var kegiatanId = form.find('input[name="kegiatan_id"]').val();

    $('#modalKegiatanName').text(kegiatanName);
    $('#modalKegiatanId').val(kegiatanId);
    $('#partisipasiForm').attr('action', form.attr('action'));

    $('#partisipasiForm textarea[name="alasan_tidak_ikut"]').val('');

    // Bootstrap 5
    var modal = new bootstrap.Modal(document.getElementById('reasonModal'));
    modal.show();

    // Bootstrap 4 (kalau masih dipakai)
    // $('#reasonModal').modal('show');
});

    </script>
@endpush

@section('sweet')
    function deleteData(id) {
    Swal.fire({
    title: 'PERINGATAN!',
    text: "Yakin ingin menghapus data pembayaran kegiatan?",
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#3085d6',
    cancelButtonColor: '#d33',
    confirmButtonText: 'Yakin',
    cancelButtonText: 'Batal',
    }).then((result) => {
    if (result.value) {
    $('#delete' + id).submit();
    }
    })
    }
@endsection
