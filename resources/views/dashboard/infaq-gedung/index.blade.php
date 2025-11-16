@extends('layouts.dashboard')

@section('breadcrumb')
    <li class="breadcrumb-item">Dashboard</li>
    <li class="breadcrumb-item active">Infaq Gedung</li>
@endsection

@section('content')
    <div class="row">
        <div class="col-md-12">
            <!-- Form Tambah -->
            <div class="card">
                <div class="card-body">
                    <div class="card-title">Tambah Daftar Ulang</div>

                    <form method="post" action="{{ route('infaq-gedung.store') }}">
                        @csrf

                        <div class="form-group">
                            <label for="paket_input">Paket</label>
                            <input type="text" id="paket_input" name="paket" maxlength="50"
                                class="form-control @error('paket') is-invalid @enderror" value="{{ old('paket') }}">
                            @error('paket')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- <div class="form-group">
                            <label for="tahun_input">Tahun</label>
                            <input type="number" id="tahun_input" name="tahun" min="2020" max="2030"
                                class="form-control @error('tahun') is-invalid @enderror" value="{{ old('tahun', date('Y')) }}">
                            @error('tahun')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div> --}}

                        <!-- Biaya Tambahan -->
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Biaya Pendaftaran (Rp)</label>
                                    <input type="number" class="form-control @error('pendaftaran') is-invalid @enderror" 
                                        id="pendaftaran" name="pendaftaran" value="{{ old('pendaftaran') }}" min="0" placeholder="Masukan nominal tanpa titik. contoh = 1000000">
                                    @error('pendaftaran')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Biaya Pangkal (Rp)</label>
                                    <input type="number" class="form-control @error('pangkal') is-invalid @enderror" 
                                        id="pangkal" name="pangkal" value="{{ old('pangkal') }}" min="0" >
                                    @error('pangkal')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Nominal Buku (Rp)</label>
                                    <input type="number" class="form-control @error('nominal_buku') is-invalid @enderror" 
                                        id="nominal_buku" name="nominal_buku" value="{{ old('nominal_buku') }}" min="0"  >
                                    @error('nominal_buku')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Nominal Evaluasi KBM (Rp)</label>
                                    <input type="number" class="form-control @error('nominal_kbm') is-invalid @enderror" 
                                        id="nominal_kbm" name="nominal_kbm" value="{{ old('nominal_kbm') }}" min="0" >
                                    @error('nominal_kbm')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Nominal Kegiatan (Rp)</label>
                                    <input type="number" class="form-control @error('nominal_kegiatan') is-invalid @enderror" 
                                        id="nominal_kegiatan" name="nominal_kegiatan" value="{{ old('nominal_kegiatan') }}" min="0" >
                                    @error('nominal_kegiatan')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Biaya Seragam (Rp)</label>
                                    <input type="number" class="form-control @error('seragam') is-invalid @enderror" 
                                        id="seragam" name="seragam" value="{{ old('seragam') }}" min="0" >
                                    @error('seragam')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Infaq Pembangunan (Rp)</label>
                                    <input type="number" class="form-control @error('infaq') is-invalid @enderror" 
                                        id="infaq" name="infaq" value="{{ old('infaq') }}" min="0" >
                                    @error('infaq')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        {{-- <div class="form-group">
                            <label for="nominal_input">Nominal Total Infaq Gedung</label>
                            <input type="number" id="nominal_input" name="nominal"
                                class="form-control @error('nominal') is-invalid @enderror" value="{{ old('nominal') }}">
                            @error('nominal')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div> --}}

                        <div class="form-group">
                            <label for="jumlah_angsuran_input">Jumlah Angsuran</label>
                            {{-- <small>( Maximal Angsuran : 3x )</small> --}}
                            <input type="number" id="jumlah_angsuran_input" name="jumlah_angsuran"
                                class="form-control @error('jumlah_angsuran') is-invalid @enderror"
                                value="{{ old('jumlah_angsuran') }}" placeholder="Maximal Angsuran = 3x">
                            @error('jumlah_angsuran')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

{{-- <div class="form-group">
    <label for="nominal_per_angsuran_input">Nominal per Angsuran</label>
    <input type="number" id="nominal_per_angsuran_input" name="nominal_per_angsuran" readonly
        class="form-control bg-light"
        value="{{ old('nominal_per_angsuran') }}">
    <small class="text-muted">* Terhitung otomatis</small>
</div> --}}

                        <button type="submit" class="btn btn-success btn-rounded float-right">
                            <i class="mdi mdi-check"></i> Simpan
                        </button>
                    </form>
                </div>
            </div>

            <!-- Tabel -->
            <div class="card">
                <div class="card-body">
                    <div class="card-title">Data Infaq Gedung & Biaya Lainnya</div>
                    <div class="table-responsive mb-3">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Paket</th>
                                    {{-- <th>Infaq Gedung</th> --}}
                                    <th>Angsuran</th>
                                    <th>Biaya Lainnya</th>
                                    <th>Total</th>
                                    <th>Dibuat</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($infaq as $index => $item)
                                    @php
                                        // Hitung total biaya lainnya
                                        $totalBiayaLain = $item->nominal_buku 
                                            + ($item->nominal_kbm ?? 0) 
                                            + ($item->nominal_kegiatan ?? 0)
                                            + ($item->pendaftaran ?? 0)
                                            + ($item->seragam ?? 0)
                                            + ($item->pangkal ?? 0)
                                            + ($item->infaq ?? 0);
                                        
                                        // Total all sudah ada di nominal_total
                                        $totalAll = $item->nominal_total;
                                    @endphp
                                    <tr>
                                        <td>{{ $index + $infaq->firstItem() }}</td>
                                        <td>{{ $item->paket }}</td>
                                        {{-- <td>Rp {{ number_format($item->nominal, 0, ',', '.') }}</td> --}}
                                        <td>{{ $item->jumlah_angsuran }}x @ Rp {{ number_format($item->nominal_per_angsuran, 0, ',', '.') }}</td>
                                        <td>
                                            <small>
                                                @if(!empty($item->pangkal))
                                                    <strong>Pangkal:</strong> Rp {{ number_format($item->pangkal, 0, ',', '.') }}<br>
                                                @endif

                                                @if(!empty($item->pendaftaran))
                                                    <strong>Pendaftaran:</strong> Rp {{ number_format($item->pendaftaran, 0, ',', '.') }}<br>
                                                @endif

                                                @if(!empty($item->nominal_buku))
                                                    <strong>Buku:</strong> Rp {{ number_format($item->nominal_buku, 0, ',', '.') }}<br>
                                                @endif

                                                @if(!empty($item->nominal_kbm))
                                                    <strong>KBM:</strong> Rp {{ number_format($item->nominal_kbm, 0, ',', '.') }}<br>
                                                @endif

                                                @if(!empty($item->nominal_kegiatan))
                                                    <strong>Kegiatan:</strong> Rp {{ number_format($item->nominal_kegiatan, 0, ',', '.') }}<br>
                                                @endif

                                                @if(!empty($item->seragam))
                                                    <strong>Seragam:</strong> Rp {{ number_format($item->seragam, 0, ',', '.') }}<br>
                                                @endif

                                                @if(!empty($item->infaq))
                                                    <strong>Infaq:</strong> Rp {{ number_format($item->infaq, 0, ',', '.') }}
                                                @endif
                                            </small>
                                        </td>
                                        <td>Rp {{ number_format($totalAll, 0, ',', '.') }}</td>
                                        <td>{{ $item->created_at->format('d M Y') }}</td>
                                        <td>
                                            <div class="hide-menu">
                                                <a href="javascript:void(0)" class="text-dark dropdown-toggle"
                                                    data-toggle="dropdown" aria-expanded="false">
                                                    <i class="mdi mdi-dots-vertical"></i>
                                                </a>
                                                <div class="dropdown-menu dropdown-menu-right">
                                                    <a class="dropdown-item"
                                                        href="{{ route('infaq-gedung.edit', $item->id) }}">
                                                        <i class="ti-pencil"></i> Edit
                                                    </a>

                                                    @if (auth()->user()->level == 'admin')
                                                        <form method="POST"
                                                            action="{{ route('infaq-gedung.destroy', $item->id) }}"
                                                            id="delete{{ $item->id }}">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="button" class="dropdown-item"
                                                                onclick="deleteInfaq({{ $item->id }})">
                                                                <i class="ti-trash"></i> Hapus
                                                            </button>
                                                        </form>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center">Tidak ada data!</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    {{ $infaq->links('pagination::bootstrap-4') }}
                </div>
            </div>
        </div>
    </div>
@endsection

@section('sweet')
    function deleteInfaq(id) {
        Swal.fire({
            title: 'PERINGATAN!',
            text: "Yakin ingin menghapus data Infaq Gedung?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yakin',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.value) {
                document.getElementById('delete' + id).submit();
            }
        })
    }
@endsection

@section('scripts')
<script>
function calculateTotal() {
    const nominalBuku = parseInt(document.getElementById('nominal_buku').value) || 0;
    const nominalKbm = parseInt(document.getElementById('nominal_kbm').value) || 0;
    const nominalKegiatan = parseInt(document.getElementById('nominal_kegiatan').value) || 0;
    const pendaftaran = parseInt(document.getElementById('pendaftaran').value) || 0;
    const seragam = parseInt(document.getElementById('seragam').value) || 0;
    const pangkal = parseInt(document.getElementById('pangkal').value) || 0;
    const infaq = parseInt(document.getElementById('infaq').value) || 0;
    const jumlahAngsuran = parseInt(document.getElementById('jumlah_angsuran_input').value) || 1;
    
    const total = nominalBuku + nominalKbm + nominalKegiatan + pendaftaran + seragam +pangkal + infaq;
    const perAngsuran = Math.ceil(total / jumlahAngsuran);
    
    document.getElementById('nominal_per_angsuran_input').value = perAngsuran;
    document.getElementById('nominal_total').value = total;
    document.getElementById('total_biaya_display').textContent = 'Rp ' + total.toLocaleString('id-ID');
}

// Event listeners untuk semua input
document.getElementById('nominal_buku').addEventListener('input', calculateTotal);
document.getElementById('nominal_kbm').addEventListener('input', calculateTotal);
document.getElementById('nominal_kegiatan').addEventListener('input', calculateTotal);
document.getElementById('pendaftaran').addEventListener('input', calculateTotal);
document.getElementById('seragam').addEventListener('input', calculateTotal);
document.getElementById('pangkal').addEventListener('input', calculateTotal);
document.getElementById('infaq').addEventListener('input', calculateTotal);
document.getElementById('jumlah_angsuran_input').addEventListener('input', calculateTotal);

// Hitung saat pertama kali load
calculateTotal();
</script>
@endsection