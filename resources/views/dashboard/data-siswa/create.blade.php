@extends('layouts.dashboard')

@section('breadcrumb')
    <li class="breadcrumb-item">Dashboard</li>
    <li class="breadcrumb-item">Siswa</li>
    <li class="breadcrumb-item active">Tambah</li>
@endsection

@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    <div class="card-title">{{ __('Tambah Siswa') }}</div>

                    <form method="post" action="{{ url('dashboard/data-siswa') }}">
                        @csrf

                        <div class="form-group">
                            <label>NISN</label>
                            <input type="number" class="form-control @error('nisn') is-invalid @enderror" name="nisn"
                                value="{{ old('nisn') }}">
                            <span class="text-danger">
                                @error('nisn')
                                    {{ $message }}
                                @enderror
                            </span>
                        </div>

                        <div class="form-group">
                            <label>Nama</label>
                            <input type="text" class="form-control @error('nama') is-invalid @enderror" name="nama"
                                value="{{ old('nama') }}">
                            <span class="text-danger">
                                @error('nama')
                                    {{ $message }}
                                @enderror
                            </span>
                        </div>

                        <div class="input-group mb-3">
                            <div class="input-group-prepend">
                                <label class="input-group-text">Kelas</label>
                            </div>
                            <select name="id_kelas" class="custom-select @error('id_kelas') is-invalid @enderror"
                                {{ count($kelas) == 0 ? 'disabled' : '' }}>
                                @if (count($kelas) == 0)
                                    <option>Pilihan tidak ada</option>
                                @else
                                    <option value="">Silahkan Pilih</option>
                                    @foreach ($kelas as $value)
                                        <option value="{{ $value->id }}"
                                            {{ old('id_kelas') == $value->id ? 'selected' : '' }}>
                                            {{ $value->nama_kelas }}
                                        </option>
                                    @endforeach
                                @endif
                            </select>
                        </div>
                        <span class="text-danger">
                            @error('id_kelas')
                                {{ $message }}
                            @enderror
                        </span>

                        <div class="form-group">
                            <label>Nomor Telepon</label>
                            <input type="text" class="form-control @error('nomor_telp') is-invalid @enderror"
                                name="nomor_telp" value="{{ old('nomor_telp') }}">
                            <span class="text-danger">
                                @error('nomor_telp')
                                    {{ $message }}
                                @enderror
                            </span>
                        </div>

                        <div class="form-group">
                            <label>Alamat</label>
                            <textarea class="form-control @error('alamat') is-invalid @enderror" rows="5" name="alamat">{{ old('alamat') }}</textarea>
                            <span class="text-danger">
                                @error('alamat')
                                    {{ $message }}
                                @enderror
                            </span>
                        </div>

                        <div class="input-group mb-3">
                            <div class="input-group-prepend">
                                <label class="input-group-text">SPP</label>
                            </div>
                            <select name="id_spp" class="custom-select @error('id_spp') is-invalid @enderror"
                                id="id_spp" required>
                                <option value="">Pilih SPP</option>
                                @foreach ($spp as $item)
                                    <option value="{{ $item->id }}" @if (old('id_spp') == $item->id) selected @endif>
                                        Rp {{ number_format($item->nominal_spp, 0, ',', '.') }} -
                                        Tahun {{ $item->tahun }}
                                        (Kelas: {{ $item->kelas->nama_kelas ?? '-' }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <span class="text-danger">
                            @error('id_spp')
                                {{ $message }}
                            @enderror
                        </span>

                        <div class="input-group mb-3">
                            <div class="input-group-prepend">
                                <label class="input-group-text">Paket Daftar Ulang</label>
                            </div>
                            <select name="id_infaq_gedung" class="custom-select">
                                <option value="">Pilih Paket (Opsional)</option>
                                @foreach ($infaq as $item)
                                    <option value="{{ $item->id }}"
                                        {{ old('id_infaq_gedung') == $item->id ? 'selected' : '' }}>
                                        Paket {{ $item->paket }} -
                                        Rp {{ number_format($item->nominal_total, 0, ',', '.') }}
                                        ({{ $item->jumlah_angsuran }}x @ Rp
                                        {{ number_format($item->nominal_per_angsuran, 0, ',', '.') }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Input Checkbox Ekstrakulikuler -->
                        <div class="form-group">
                            <label>Ekstrakulikuler</label>
                            <div class="border p-3 rounded">
                                @if(count($kegiatan_tahunan) > 0)
                                    @foreach($kegiatan_tahunan as $kegiatan)
                                        <div class="custom-control custom-checkbox mb-2">
                                            <input type="checkbox" 
                                                id="kegiatan_{{ $kegiatan->id }}" 
                                                name="kegiatan_tahunan[]" 
                                                value="{{ $kegiatan->id }}"
                                                class="custom-control-input @error('kegiatan_tahunan') is-invalid @enderror"
                                                {{ is_array(old('kegiatan_tahunan')) && in_array($kegiatan->id, old('kegiatan_tahunan')) ? 'checked' : '' }}>
                                            <label class="custom-control-label" for="kegiatan_{{ $kegiatan->id }}">
                                                <strong>{{ $kegiatan->nama_kegiatan }}</strong> - 
                                                Rp {{ number_format($kegiatan->nominal, 0, ',', '.') }}
                                                @if($kegiatan->keterangan)
                                                    <br><small class="text-muted">{{ $kegiatan->keterangan }}</small>
                                                @endif
                                            </label>
                                        </div>
                                    @endforeach
                                @else
                                    <div class="text-muted">
                                        Tidak ada data ekstrakulikuler tersedia
                                    </div>
                                @endif
                            </div>
                            <span class="text-danger">
                                @error('kegiatan_tahunan')
                                    {{ $message }}
                                @enderror
                                @error('kegiatan_tahunan.*')
                                    <br>{{ $message }}
                                @enderror
                            </span>
                            <small class="form-text text-muted">
                                Pilih salah satu ekstrakulikuler (hanya yang pertama dicentang yang akan tersimpan)
                            </small>
                        </div>

                        <!-- Toggle Button Potongan SPP 50% -->
                        <div class="form-group">
                            <label>Status Potongan SPP</label>
                            <div class="border p-3 rounded bg-light">
                                <div class="custom-control custom-switch">
                                    <input type="checkbox" 
                                        class="custom-control-input" 
                                        id="potongan_spp" 
                                        name="potongan_spp"
                                        value="1"
                                        {{ old('potongan_spp') ? 'checked' : '' }}>
                                    <label class="custom-control-label font-weight-bold text-success" for="potongan_spp">
                                        <i class="mdi mdi-tag"></i> Potongan SPP 50%
                                    </label>
                                </div>
                                <small class="form-text text-muted mt-2">
                                    <i class="mdi mdi-information-outline"></i> 
                                    Centang jika siswa memiliki saudara/kakak yang juga sekolah di sini dan berhak mendapatkan potongan SPP 50%
                                </small>
                            </div>
                        </div>

                        <div class="border-top">
                            <button type="submit" class="btn btn-success btn-rounded float-right mt-3">
                                <i class="mdi mdi-check"></i> {{ __('Simpan') }}
                            </button>

                            <a href="{{ url('dashboard/data-siswa') }}" class="btn btn-primary btn-rounded mt-3">
                                <i class="mdi mdi-chevron-left"></i> {{ __('Kembali') }}
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        // Script tambahan jika diperlukan
        document.addEventListener('DOMContentLoaded', function() {
            // Script untuk ekstrakulikuler atau fungsi lainnya
        });
    </script>
@endsection