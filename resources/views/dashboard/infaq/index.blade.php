@extends('layouts.dashboard')

@section('breadcrumb')
    <li class="breadcrumb-item">Dashboard</li>
    <li class="breadcrumb-item active">Infaq Gedung</li>
@endsection

@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    <div class="card-title">
                        Entri Pembayaran Infaq Gedung 
                        <span class="badge badge-info">Tahun Ajaran: {{ $tahun_ajaran_aktif }}</span>
                    </div>

                    <!-- Form Pencarian Siswa dengan Pilihan Tahun Ajaran -->
                    <form method="GET" action="{{ route('infaq.cari-siswa') }}">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="nisn">Cari Berdasarkan NISN</label>
                                    <div class="input-group">
                                        <input type="text" name="nisn" class="form-control" placeholder="Masukkan NISN"
                                            value="{{ old('nisn', $siswa->nisn ?? '') }}" required>
                                        <div class="input-group-append">
                                            <button class="btn btn-primary" type="submit">Cari</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="tahun_ajaran">Tahun Ajaran</label>
                                    <select name="tahun_ajaran" class="form-control" required>
                                        <option value="">Pilih Tahun Ajaran</option>
                                        @foreach($list_tahun_ajaran as $tahun)
                                            <option value="{{ $tahun }}" 
                                                {{ ($tahun == $tahun_ajaran_selected) ? 'selected' : '' }}>
                                                {{ $tahun }}
                                            </option>
                                        @endforeach
                                        <!-- Opsi untuk tahun ajaran baru jika belum ada di database -->
                                        @if(!$list_tahun_ajaran->contains($tahun_ajaran_aktif))
                                            <option value="{{ $tahun_ajaran_aktif }}" 
                                                {{ ($tahun_ajaran_aktif == $tahun_ajaran_selected) ? 'selected' : '' }}>
                                                {{ $tahun_ajaran_aktif }} (Tahun Aktif)
                                            </option>
                                        @endif
                                    </select>
                                </div>
                            </div>
                            {{-- <div class="col-md-4">
                                <div class="form-group">
                                    <label for="kelas">Filter Kelas</label>
                                    <select name="kelas" class="form-control">
                                        <option value="">Semua Kelas</option>
                                        @foreach($kelas as $k)
                                            <option value="{{ $k->id }}" 
                                                {{ ($k->id == $kelas_selected) ? 'selected' : '' }}>
                                                {{ $k->nama_kelas }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div> --}}
                        </div>
                    </form>

                    @if (isset($siswa))
                        @php
                            $totalDibayar = $total_dibayar ?? 0;
                            $totalTagihan = $siswa->infaqGedung->nominal_total ?? 0;
                            $sisaPembayaran = $sisa_pembayaran ?? ($totalTagihan - $totalDibayar);
                            $isLunas = $sisaPembayaran <= 0;
                        @endphp

                        <form method="post" action="{{ route('infaq.store') }}">
                            @csrf
                            <input type="hidden" name="nisn" value="{{ $siswa->nisn }}">
                            <input type="hidden" name="id_siswa" value="{{ $siswa->id }}">
                            <input type="hidden" name="tahun_ajaran" value="{{ $tahun_ajaran_selected }}">

                            <!-- Informasi Siswa dan Paket -->
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Nama</label>
                                        <input type="text" class="form-control" value="{{ $siswa->nama }}" readonly>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Kelas</label>
                                        <input type="text" class="form-control" value="{{ $siswa->kelas->nama_kelas ?? '-' }}" readonly>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Paket Infaq Gedung</label>
                                        <input type="text" class="form-control"
                                            value="{{ $siswa->infaqGedung->paket ?? 'Tidak ada paket' }}" readonly>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Tahun Ajaran</label>
                                        <input type="text" class="form-control" value="{{ $tahun_ajaran_selected }}" readonly>
                                    </div>
                                </div>
                            </div>

                            <!-- Informasi Pembayaran -->
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Total Infaq Gedung</label>
                                        <input type="text" class="form-control"
                                            value="Rp {{ number_format($totalTagihan, 0, ',', '.') }}" readonly>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Total Sudah Dibayar</label>
                                        <input type="text" class="form-control"
                                            value="Rp {{ number_format($totalDibayar, 0, ',', '.') }}" readonly>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Sisa Pembayaran</label>
                                        <input type="text" class="form-control"
                                            value="Rp {{ number_format($sisaPembayaran, 0, ',', '.') }}" readonly>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Status</label>
                                        <input type="text" class="form-control {{ $isLunas ? 'text-success' : 'text-warning' }}"
                                            value="{{ $isLunas ? 'LUNAS' : 'BELUM LUNAS' }}" readonly>
                                    </div>
                                </div>
                            </div>

                            @if (!$isLunas)
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Jumlah Bayar</label>
                                            <input type="number" class="form-control @error('jumlah_bayar') is-invalid @enderror"
                                                name="jumlah_bayar" value="{{ old('jumlah_bayar') }}" required min="1"
                                                max="{{ $sisaPembayaran }}">
                                            <span class="text-danger">
                                                @error('jumlah_bayar')
                                                    {{ $message }}
                                                @enderror
                                            </span>
                                            <small class="form-text text-muted">
                                                Maksimal: Rp {{ number_format($sisaPembayaran, 0, ',', '.') }}
                                            </small>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Tanggal Bayar</label>
                                            <input type="date" class="form-control @error('tgl_bayar') is-invalid @enderror"
                                                name="tgl_bayar" value="{{ old('tgl_bayar', date('Y-m-d')) }}" required>
                                            <span class="text-danger">
                                                @error('tgl_bayar')
                                                    {{ $message }}
                                                @enderror
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                <button type="submit" class="btn btn-success btn-rounded float-right">
                                    <i class="mdi mdi-check"></i> Simpan Pembayaran
                                </button>
                            @else
                                <div class="alert alert-success">
                                    <i class="mdi mdi-check-circle"></i> Pembayaran infaq untuk tahun ajaran {{ $tahun_ajaran_selected }} sudah lunas!
                                </div>
                            @endif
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
                    <form method="GET" action="{{ route('infaq.index') }}" class="form-inline">
                        <div class="form-group mr-2">
                            <input type="text" name="search" class="form-control" placeholder="Cari NISN / Nama Siswa"
                                value="{{ request('search') }}">
                        </div>
                        
                        <div class="form-group mr-2">
                            <select name="tahun_ajaran" class="form-control">
                                <option value="">Semua Tahun Ajaran</option>
                                @foreach($list_tahun_ajaran as $tahun)
                                    <option value="{{ $tahun }}" 
                                        {{ ($tahun == request('tahun_ajaran')) ? 'selected' : '' }}>
                                        {{ $tahun }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group mr-2">
                            <select name="kelas" class="form-control">
                                <option value="">Semua Kelas</option>
                                @foreach($kelas as $k)
                                    <option value="{{ $k->id }}" 
                                        {{ ($k->id == request('kelas')) ? 'selected' : '' }}>
                                        {{ $k->nama_kelas }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group mr-2">
                            <select name="status" class="form-control">
                                <option value="">Semua Status</option>
                                <option value="lunas" {{ request('status') == 'lunas' ? 'selected' : '' }}>Lunas</option>
                                <option value="belum_lunas" {{ request('status') == 'belum_lunas' ? 'selected' : '' }}>Belum Lunas</option>
                            </select>
                        </div>
                        
                        <button type="submit" class="btn btn-primary mr-2">Cari</button>

                        @if (request()->has('search') || request()->has('tahun_ajaran') || request()->has('kelas') || request()->has('status'))
                            <a href="{{ route('infaq.index') }}" class="btn btn-secondary">Reset</a>
                        @endif
                    </form>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <div class="card-title">
                        Data Pembayaran Infaq 
                        <span class="badge badge-info">Tahun Ajaran: {{ $tahun_ajaran_aktif }}</span>
                        
                        <!-- Summary Info -->
                        <div class="float-right">
                            <span class="badge badge-success mr-2">
                                Lunas: {{ $angsuran->where('is_lunas', true)->count() }}
                            </span>
                            <span class="badge badge-warning mr-2">
                                Belum Lunas: {{ $angsuran->where('is_lunas', false)->count() }}
                            </span>
                            <span class="badge badge-primary">
                                Total: {{ $angsuran->total() }}
                            </span>
                        </div>
                    </div>

                    <div class="table-responsive mb-3">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th scope="col">#</th>
                                    <th scope="col">NISN</th>
                                    <th scope="col">NAMA SISWA</th>
                                    <th scope="col">KELAS</th>
                                    <th scope="col">PAKET</th>
                                    <th scope="col">TAHUN AJARAN</th>
                                    <th scope="col">ANGSURAN KE</th>
                                    <th scope="col">JUMLAH BAYAR</th>
                                    <th scope="col">STATUS</th>
                                    <th scope="col">TANGGAL BAYAR</th>
                                    <th scope="col">AKSI</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $i = ($angsuran->currentPage() - 1) * $angsuran->perPage() + 1;
                                @endphp
                                @foreach ($angsuran as $value)
                                    <tr>
                                        <th scope="row">{{ $i }}</th>
                                        <td>{{ $value->siswa->nisn }}</td>
                                        <td>{{ $value->siswa->nama }}</td>
                                        <td>
                                            <span class="badge badge-info">{{ $value->siswa->kelas->nama_kelas ?? '-' }}</span>
                                        </td>
                                        <td>{{ $value->infaqGedung->paket ?? '-' }}</td>
                                        <td>{{ $value->tahun_ajaran }}</td>
                                        <td>{{ $value->angsuran_ke }}</td>
                                        <td>Rp {{ number_format($value->jumlah_bayar, 0, ',', '.') }}</td>
                                        <td>
                                            @if ($value->is_lunas)
                                                <span class="badge bg-success">Lunas</span>
                                            @else
                                                <span class="badge bg-warning text-dark">Belum Lunas</span>
                                            @endif
                                        </td>
                                        <td>{{ $value->tgl_bayar->format('d M, Y') }}</td>
                                        <td>
                                            <div class="hide-menu">
                                                <a href="javascript:void(0)" class="text-dark" id="actiondd"
                                                    role="button" data-toggle="dropdown">
                                                    <i class="mdi mdi-dots-vertical"></i>
                                                </a>
                                                <div class="dropdown-menu dropdown-menu-right" aria-labelledby="actiondd">
                                                    <a class="dropdown-item"
                                                        href="{{ route('infaq.generate', $value->id) }}">
                                                        <i class="ti-printer"></i> Cetak
                                                    </a>
                                                    <a class="dropdown-item"
                                                        href="{{ url('dashboard/infaq/' . $value->id . '/edit') }}"><i
                                                            class="ti-pencil"></i> Edit
                                                    </a>

                                                    @if (auth()->user()->level == 'admin')
                                                        <form method="post"
                                                            action="{{ route('infaq.destroy', $value->id) }}"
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
                    @if ($angsuran->lastPage() != 1)
                        <div class="btn-group float-right">
                            <a href="{{ $angsuran->appends(request()->query())->previousPageUrl() }}"
                                class="btn btn-success">
                                <i class="mdi mdi-chevron-left"></i>
                            </a>
                            @for ($i = 1; $i <= $angsuran->lastPage(); $i++)
                                <a class="btn btn-success {{ $i == $angsuran->currentPage() ? 'active' : '' }}"
                                    href="{{ $angsuran->appends(request()->query())->url($i) }}">
                                    {{ $i }}
                                </a>
                            @endfor
                            <a href="{{ $angsuran->appends(request()->query())->nextPageUrl() }}"
                                class="btn btn-success">
                                <i class="mdi mdi-chevron-right"></i>
                            </a>
                        </div>
                    @endif

                    @if (count($angsuran) == 0)
                        <div class="text-center">Tidak ada data pembayaran infaq!</div>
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
    text: "Yakin ingin menghapus data pembayaran infaq?",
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