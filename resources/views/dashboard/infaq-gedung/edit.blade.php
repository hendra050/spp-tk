@extends('layouts.dashboard')

@section('breadcrumb')
	<li class="breadcrumb-item">Dashboard</li>
	<li class="breadcrumb-item">Infaq Gedung</li>
    <li class="breadcrumb-item active">Edit</li>
@endsection

@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    <div class="card-title">{{ __('Edit Infaq Gedung & Biaya Lainnya') }}</div>
                    
                        <form method="post" action="{{ route('infaq-gedung.update', $infaq->id) }}">
                        @csrf
                        @method('PUT')
                        
                        <div class="form-group">
                            <label>Paket</label>
                            <input type="text" class="form-control @error('paket') is-invalid @enderror" 
                                    id="paket" name="paket" value="{{ old('paket', $infaq->paket) }}" maxlength="50">
                            <span class="text-danger">@error('paket') {{ $message }} @enderror</span>
                        </div>

                        <!-- Biaya Tambahan -->
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Biaya Pendaftaran (Rp)</label>
                                    <input type="number" class="form-control @error('pendaftaran') is-invalid @enderror" 
                                            id="pendaftaran" name="pendaftaran" value="{{ old('pendaftaran', $infaq->pendaftaran) }}" min="0">
                                    <span class="text-danger">@error('pendaftaran') {{ $message }} @enderror</span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Biaya Pangkal (Rp)</label>
                                    <input type="number" class="form-control @error('pangkal') is-invalid @enderror" 
                                        id="pangkal" name="pangkal" value="{{ old('pangkal', $infaq->pangkal) }}" min="0">
                                    <span class="text-danger">@error('pangkal') {{ $message }} @enderror</span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Nominal Buku (Rp)</label>
                                    <input type="number" class="form-control @error('nominal_buku') is-invalid @enderror" 
                                            id="nominal_buku" name="nominal_buku" value="{{ old('nominal_buku', $infaq->nominal_buku) }}" min="0" required>
                                    <span class="text-danger">@error('nominal_buku') {{ $message }} @enderror</span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Nominal Evaluasi KBM (Rp)</label>
                                    <input type="number" class="form-control @error('nominal_kbm') is-invalid @enderror" 
                                            id="nominal_kbm" name="nominal_kbm" value="{{ old('nominal_kbm', $infaq->nominal_kbm) }}" min="0">
                                    <span class="text-danger">@error('nominal_kbm') {{ $message }} @enderror</span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Nominal Kegiatan (Rp)</label>
                                    <input type="number" class="form-control @error('nominal_kegiatan') is-invalid @enderror" 
                                            id="nominal_kegiatan" name="nominal_kegiatan" value="{{ old('nominal_kegiatan', $infaq->nominal_kegiatan) }}" min="0">
                                    <span class="text-danger">@error('nominal_kegiatan') {{ $message }} @enderror</span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Biaya Seragam (Rp)</label>
                                    <input type="number" class="form-control @error('seragam') is-invalid @enderror" 
                                            id="seragam" name="seragam" value="{{ old('seragam', $infaq->seragam) }}" min="0">
                                    <span class="text-danger">@error('seragam') {{ $message }} @enderror</span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Infaq Pembangunan (Rp)</label>
                                    <input type="number" class="form-control @error('infaq') is-invalid @enderror" 
                                            id="infaq" name="infaq" value="{{ old('infaq', $infaq->infaq) }}" min="0">
                                    <span class="text-danger">@error('infaq') {{ $message }} @enderror</span>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Jumlah Angsuran</label>
                            <input type="number" class="form-control @error('jumlah_angsuran') is-invalid @enderror" 
                                    id="jumlah_angsuran" name="jumlah_angsuran" value="{{ old('jumlah_angsuran', $infaq->jumlah_angsuran) }}">
                            <span class="text-danger">@error('jumlah_angsuran') {{ $message }} @enderror</span>
                        </div>

                        <div class="form-group">
                            <label>Nominal per Angsuran</label>
                            <input type="number" class="form-control bg-light" 
                                    id="nominal_per_angsuran" name="nominal_per_angsuran" readonly
                                    value="{{ old('nominal_per_angsuran', $infaq->nominal_per_angsuran) }}">
                            <small class="text-muted">* Terhitung otomatis dari total biaya</small>
                        </div>
                        
                        <div class="form-group bg-light p-3 rounded">
                            <label>Total Biaya: </label>
                            <strong id="total_biaya_display">Rp {{ number_format($infaq->nominal_total, 0, ',', '.') }}</strong>
                            <input type="hidden" id="nominal_total" name="nominal_total" value="{{ $infaq->nominal_total }}">
                        </div>

                        
                        <a href="{{ route('infaq-gedung.index') }}" class="btn btn-primary btn-rounded">
                            <i class="mdi mdi-chevron-left"></i> Kembali
                        </a>
                        
                        <button type="submit" class="btn btn-success btn-rounded float-right">
                            <i class="mdi mdi-check"></i> Simpan
                        </button>
                        
                        </form>
                </div>
            </div>     
        </div>
	</div>
@endsection

@section('scripts')
<script>
function calculateTotal() {
    const nominalBuku = parseInt(document.getElementById('nominal_buku').value) || 0;
    const nominalKbm = parseInt(document.getElementById('nominal_kbm').value) || 0;
    const nominalKegiatan = parseInt(document.getElementById('nominal_kegiatan').value) || 0;
    const pendaftaran = parseInt(document.getElementById('pendaftaran').value) || 0;
    const seragam = parseInt(document.getElementById('seragam').value) || 0;
    const infaq = parseInt(document.getElementById('infaq').value) || 0;
    const jumlahAngsuran = parseInt(document.getElementById('jumlah_angsuran').value) || 1;
    
    // Hitung total
    const total = nominalBuku + nominalKbm + nominalKegiatan + pendaftaran + seragam + infaq;
    const perAngsuran = Math.ceil(total / jumlahAngsuran);
    
    // Update nilai
    document.getElementById('nominal_per_angsuran').value = perAngsuran;
    document.getElementById('nominal_total').value = total;
    document.getElementById('total_biaya_display').textContent = 'Rp ' + total.toLocaleString('id-ID');
}

// Event listeners untuk semua input
document.getElementById('nominal_buku').addEventListener('input', calculateTotal);
document.getElementById('nominal_kbm').addEventListener('input', calculateTotal);
document.getElementById('nominal_kegiatan').addEventListener('input', calculateTotal);
document.getElementById('pendaftaran').addEventListener('input', calculateTotal);
document.getElementById('seragam').addEventListener('input', calculateTotal);
document.getElementById('infaq').addEventListener('input', calculateTotal);
document.getElementById('jumlah_angsuran').addEventListener('input', calculateTotal);

// Hitung saat pertama kali load
calculateTotal();
</script>
@endsection