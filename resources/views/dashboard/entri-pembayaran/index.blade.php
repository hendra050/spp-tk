@extends('layouts.dashboard')

@section('breadcrumb')
    <li class="breadcrumb-item">Dashboard</li>
    <li class="breadcrumb-item active">Pembayaran</li>
@endsection

@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    <div class="card-title">Entri Pembayaran</div>

                    <form method="GET" action="{{ route('pembayaran.cari-siswa') }}">
                        <div class="form-group">
                            <label for="nisn">Cari Berdasarkan NISN</label>
                            <div class="input-group">
                                <input type="text" name="nisn" class="form-control" placeholder="Masukkan NISN"
                                    value="{{ old('nisn', $siswa_data->nisn ?? '') }}" required>
                                <div class="input-group-append">
                                    <button class="btn btn-primary" type="submit">Cari</button>
                                </div>
                            </div>
                        </div>
                    </form>

                    @if (isset($siswa))
                        <form method="post" action="{{ route('entry-pembayaran.store') }}">
                            @csrf
                            <input type="hidden" name="nisn" value="{{ $siswa->nisn }}">
                            <input type="hidden" name="id_siswa" value="{{ $siswa->id }}">
                            <input type="hidden" name="id_spp" value="{{ $siswa->id_spp }}">
                            <input type="hidden" name="nominal_spp" value="{{ $siswa->spp->nominal_spp }}">

                            <div class="form-group">
                                <label>Nama</label>
                                <input type="text" class="form-control" value="{{ $siswa->nama ?? '' }}" disabled>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Nominal SPP</label>
                                        <input type="text" class="form-control"
                                            value="{{ isset($siswa) ? 'Rp ' . number_format($siswa->spp->nominal_spp, 0, ',', '.') : '' }}"
                                            disabled>
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Nominal Konsumsi</label>
                                        <input type="number" name="nominal_konsumsi" id="nominal-konsumsi"
                                            class="form-control @error('nominal_konsumsi') is-invalid @enderror"
                                            value="{{ old('nominal_konsumsi', $siswa->spp->nominal_konsumsi ?? 0) }}"
                                            min="0" onkeyup="hitungTotal()" onchange="hitungTotal()">
                                        <small class="text-muted">Bisa disesuaikan jika ada</small>
                                        <span class="text-danger">
                                            @error('nominal_konsumsi')
                                                {{ $message }}
                                            @enderror
                                        </span>
                                    </div>
                                </div>
                            </div>

                            @if ($siswa)
                                @php
                                    $totalNominal = $siswa->spp->nominal_spp;
                                    $nominalKonsumsiAwal = $siswa->spp->nominal_konsumsi ?? 0;
                                    $currentYear = date('Y');
                                @endphp

                                <div class="form-group">
                                    <label>Total Tagihan</label>
                                    <input type="text" class="form-control" id="total-tagihan"
                                        value="{{ 'Rp ' . number_format($totalNominal + $nominalKonsumsiAwal, 0, ',', '.') }}" readonly>
                                    <input type="hidden" name="jumlah_tagihan" id="jumlah-tagihan-hidden" value="{{ $totalNominal + $nominalKonsumsiAwal }}">
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Bulan</label>
                                            <select class="form-control @error('bulan') is-invalid @enderror" name="bulan"
                                                required>
                                                <option value="">Pilih Bulan</option>
                                                @foreach ([
                                                            'januari' => 'Januari',
                                                            'februari' => 'Februari',
                                                            'maret' => 'Maret',
                                                            'april' => 'April',
                                                            'mei' => 'Mei',
                                                            'juni' => 'Juni',
                                                            'juli' => 'Juli',
                                                            'agustus' => 'Agustus',
                                                            'september' => 'September',
                                                            'oktober' => 'Oktober',
                                                            'november' => 'November',
                                                            'desember' => 'Desember',
                                                        ] as $bulan)
                                                    <option value="{{ $bulan }}"
                                                        {{ old('bulan') == $bulan ? 'selected' : '' }}>
                                                        {{ ucfirst($bulan) }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <span class="text-danger">
                                                @error('bulan')
                                                    {{ $message }}
                                                @enderror
                                            </span>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Tahun</label>
                                            <input type="number" name="tahun" 
                                                class="form-control @error('tahun') is-invalid @enderror"
                                                value="{{ old('tahun', $currentYear) }}"
                                                min="2020" max="{{ $currentYear + 1 }}" 
                                                required>
                                            <span class="text-danger">
                                                @error('tahun')
                                                    {{ $message }}
                                                @enderror
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label>Jumlah Uang Dibayarkan</label>
                                    <input type="number" id="nominal-pembayaran"
                                        class="form-control @error('nominal_pembayaran') is-invalid @enderror"
                                        name="nominal_pembayaran" value="{{ old('nominal_pembayaran', $totalNominal + $nominalKonsumsiAwal) }}" 
                                        min="{{ $totalNominal + $nominalKonsumsiAwal }}" required>
                                    <small class="text-muted">Pembayaran harus sesuai dengan nominal atau lebih dari nominal</small>
                                    <span class="text-danger">
                                        @error('nominal_pembayaran')
                                            {{ $message }}
                                        @enderror
                                    </span>
                                </div>
                            @endif

                            <button type="submit" class="btn btn-success btn-rounded float-right">
                                <i class="mdi mdi-check"></i> Simpan
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <!-- Form Pencarian dan Filter -->
            <div class="card mb-3">
                <div class="card-body">
                    <form method="GET" action="{{ route('entry-pembayaran.index') }}" class="form-inline">
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="search">Cari NISN / Nama</label>
                                    <input type="text" name="search" class="form-control"
                                        placeholder="Cari NISN / Nama Siswa" value="{{ request('search') }}">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="kelas">Kelas</label>
                                    <select name="kelas" class="form-control">
                                        <option value="">Semua Kelas</option>
                                        @foreach($kelas as $item)
                                            <option value="{{ $item->id }}" 
                                                {{ request('kelas') == $item->id ? 'selected' : '' }}>
                                                {{ $item->nama_kelas }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="tahun">Tahun</label>
                                    <select name="tahun" class="form-control">
                                        <option value="">Semua Tahun</option>
                                        @foreach($tahunList as $tahun)
                                            <option value="{{ $tahun }}" 
                                                {{ request('tahun') == $tahun ? 'selected' : '' }}>
                                                {{ $tahun }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="status">Status</label>
                                    <select name="status" class="form-control">
                                        <option value="">Semua Status</option>
                                        <option value="lunas" {{ request('status') == 'lunas' ? 'selected' : '' }}>Lunas</option>
                                        <option value="belum_lunas" {{ request('status') == 'belum_lunas' ? 'selected' : '' }}>Belum Lunas</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group" style="margin-top: 25px;">
                                    <button type="submit" class="btn btn-primary mr-2">
                                        <i class="mdi mdi-filter"></i> Filter
                                    </button>
                                    @if (request()->hasAny(['search', 'kelas', 'tahun', 'status']))
                                        <a href="{{ route('entry-pembayaran.index') }}" class="btn btn-secondary">
                                            <i class="mdi mdi-refresh"></i> Reset
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <div class="card-title">Data Pembayaran</div>

                    <!-- Info Filter Aktif -->
                    @if(request()->hasAny(['search', 'kelas', 'tahun', 'status']))
                        <div class="alert alert-info mb-3">
                            <strong>Filter Aktif:</strong>
                            @if(request('search'))
                                <span class="badge badge-primary">Pencarian: {{ request('search') }}</span>
                            @endif
                            @if(request('kelas'))
                                @php
                                    $kelasSelected = $kelas->where('id', request('kelas'))->first();
                                @endphp
                                <span class="badge badge-primary">Kelas: {{ $kelasSelected->nama_kelas ?? '' }}</span>
                            @endif
                            @if(request('tahun'))
                                <span class="badge badge-primary">Tahun: {{ request('tahun') }}</span>
                            @endif
                            @if(request('status'))
                                <span class="badge badge-primary">Status: {{ request('status') == 'lunas' ? 'Lunas' : 'Belum Lunas' }}</span>
                            @endif
                        </div>
                    @endif

                    <div class="table-responsive mb-3">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th scope="col">#</th>
                                    <th scope="col">PETUGAS</th>
                                    <th scope="col">NISN SISWA</th>
                                    <th scope="col">NAMA SISWA</th>
                                    <th scope="col">KELAS</th>
                                    <th scope="col">
                                        <a href="{{ route('entry-pembayaran.index', [
                                            'search' => request('search'),
                                            'kelas' => request('kelas'),
                                            'tahun' => request('tahun'),
                                            'status' => request('status'),
                                            'sort_by' => 'jumlah_bayar',
                                            'order' => request('sort_by') == 'jumlah_bayar' && request('order') == 'asc' ? 'desc' : 'asc',
                                        ]) }}"
                                            class="text-dark">
                                            TOTAL TAGIHAN
                                            @if (request('sort_by') == 'jumlah_bayar')
                                                <i
                                                    class="mdi mdi-chevron-{{ request('order') == 'asc' ? 'up' : 'down' }}"></i>
                                            @endif
                                        </a>
                                    </th>
                                    <th scope="col">JUMLAH BAYAR</th>
                                    <th scope="col">SISA/KEMBALIAN</th>
                                    <th scope="col">BULAN</th>
                                    <th scope="col">TAHUN</th>
                                    <th scope="col">STATUS</th>
                                    <th scope="col">
                                        <a href="{{ route('entry-pembayaran.index', [
                                            'search' => request('search'),
                                            'kelas' => request('kelas'),
                                            'tahun' => request('tahun'),
                                            'status' => request('status'),
                                            'sort_by' => 'created_at',
                                            'order' => request('sort_by') == 'created_at' && request('order') == 'asc' ? 'desc' : 'asc',
                                        ]) }}"
                                            class="text-dark">
                                            TANGGAL BAYAR
                                            @if (request('sort_by') == 'created_at')
                                                <i
                                                    class="mdi mdi-chevron-{{ request('order') == 'asc' ? 'up' : 'down' }}"></i>
                                            @endif
                                        </a>
                                    </th>
                                    <th scope="col">AKSI</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $i = ($pembayaran->currentPage() - 1) * $pembayaran->perPage() + 1;
                                @endphp
                                @foreach ($pembayaran as $value)
                                    @php
                                        // Hitung total tagihan sesuai dengan komponen yang tersisa
                                        $total_tagihan = $value->nominal_spp + ($value->nominal_konsumsi ?? 0);
                                        
                                        $kekurangan = max(0, $total_tagihan - $value->jumlah_bayar);
                                        $kelebihan = max(0, $value->jumlah_bayar - $total_tagihan);
                                        $is_lunas = $value->jumlah_bayar >= $total_tagihan;
                                    @endphp
                                    <tr>
                                        <th scope="row">{{ $i }}</th>
                                        <td>{{ $value->petugas->name ?? 'N/A' }}</td>
                                        <td>{{ $value->siswa->nisn }}</td>
                                        <td>{{ $value->siswa->nama }}</td>
                                        <td>{{ $value->siswa->kelas->nama_kelas ?? 'N/A' }}</td>
                                        <td>Rp {{ number_format($total_tagihan, 0, ',', '.') }}</td>
                                        <td>Rp {{ number_format($value->jumlah_bayar, 0, ',', '.') }}</td>
                                        <td>
                                            @if($is_lunas && $kelebihan > 0)
                                                Rp {{ number_format($kelebihan, 0, ',', '.') }}
                                            @else
                                                Rp 0
                                            @endif
                                        </td>
                                        <td>{{ ucfirst($value->bulan) }}</td>
                                        <td>{{ $value->tahun }}</td>
                                        <td>
                                            @if ($is_lunas)
                                                @if ($kelebihan > 0)
                                                    <span class="badge badge-info">Lunas (+Rp {{ number_format($kelebihan, 0, ',', '.') }})</span>
                                                @else
                                                    <span class="badge badge-success">Lunas</span>
                                                @endif
                                            @else
                                                <span class="badge badge-warning">Belum Lunas</span>
                                                <br>
                                                <small class="text-danger">Kurang: Rp {{ number_format($kekurangan, 0, ',', '.') }}</small>
                                            @endif
                                        </td>
                                        <td>{{ $value->created_at->format('d M, Y') }}</td>
                                        <td>
                                            <div class="hide-menu">
                                                <a href="javascript:void(0)" class="text-dark" id="actiondd"
                                                    role="button" data-toggle="dropdown">
                                                    <i class="mdi mdi-dots-vertical"></i>
                                                </a>
                                                <div class="dropdown-menu dropdown-menu-right" aria-labelledby="actiondd">

                                                    <a class="dropdown-item"
                                                        href="{{ url('dashboard/pembayaran/' . $value->id . '/edit') }}">
                                                        <i class="ti-pencil"></i> Edit
                                                    </a>

                                                    @if (auth()->user()->level == 'admin')
                                                        <form method="post"
                                                            action="{{ url('dashboard/pembayaran', $value->id) }}"
                                                            id="delete{{ $value->id }}">
                                                            @csrf
                                                            @method('delete')

                                                            <button type="button" class="dropdown-item"
                                                                onclick="deleteData({{ $value->id }})">
                                                                <i class="ti-trash"></i> Hapus
                                                            </button>
                                                        </form>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    @php
                                        $i++;
                                    @endphp
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    @if ($pembayaran->lastPage() != 1)
                        <div class="btn-group float-right">
                            <a href="{{ $pembayaran->appends(request()->query())->previousPageUrl() }}"
                                class="btn btn-success">
                                <i class="mdi mdi-chevron-left"></i>
                            </a>
                            @for ($i = 1; $i <= $pembayaran->lastPage(); $i++)
                                <a class="btn btn-success {{ $i == $pembayaran->currentPage() ? 'active' : '' }}"
                                    href="{{ $pembayaran->appends(request()->query())->url($i) }}">
                                    {{ $i }}
                                </a>
                            @endfor
                            <a href="{{ $pembayaran->appends(request()->query())->nextPageUrl() }}"
                                class="btn btn-success">
                                <i class="mdi mdi-chevron-right"></i>
                            </a>
                        </div>
                    @endif
                    <!-- End Pagination -->

                    @if (count($pembayaran) == 0)
                        <div class="text-center">Tidak ada data pembayaran!</div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection

@section('sweet')
    function deleteData(id) {
    Swal.fire({
    title: 'PERINGATAN!',
    text: "Yakin ingin menghapus data pembayaran?",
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

@section('scripts')
<script>
function hitungTotal() {
    // Komponen dasar dari SPP (hanya yang tersisa)
    const nominalSpp = {{ $siswa->spp->nominal_spp ?? 0 }};
    
    // Input konsumsi dari user
    const nominalKonsumsi = document.getElementById('nominal-konsumsi').value || 0;
    
    // Hitung total
    const total = nominalSpp + parseInt(nominalKonsumsi);
    
    // Format ke Rupiah
    const formattedTotal = new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        minimumFractionDigits: 0
    }).format(total);
    
    // Update tampilan total tagihan
    document.getElementById('total-tagihan').value = formattedTotal;
    document.getElementById('jumlah-tagihan-hidden').value = total;
    
    // Update minimum payment dan value pembayaran
    const nominalPembayaran = document.getElementById('nominal-pembayaran');
    nominalPembayaran.min = total;
    
    // Jika nilai pembayaran saat ini kurang dari total baru, update ke total baru
    if (parseInt(nominalPembayaran.value) < total) {
        nominalPembayaran.value = total;
    }
}

// Panggil fungsi sekali saat halaman dimuat untuk memastikan total awal benar
document.addEventListener('DOMContentLoaded', function() {
    hitungTotal();
});</script>
@endsection