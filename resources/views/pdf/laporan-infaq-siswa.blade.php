<!doctype html>
<html>

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Laporan Infaq {{ $siswa->nama }}</title>
</head>

<body>

    <style>
        .page-break {
            page-break-after: always;
        }

        .text-center {
            text-align: center;
        }

        .text-header {
            font-size: 1.1rem;
        }

        .size2 {
            font-size: 1.4rem;
        }

        .border-bottom {
            border-bottom: 1px black solid;
        }

        .border {
            border: 2px block solid;
        }

        .border-top {
            border-top: 1px black solid;
        }

        .float-right {
            float: right;
        }

        .mt-4 {
            margin-top: 4px;
        }

        .mx-1 {
            margin: 1rem 0 1rem 0;
        }

        .mr-1 {
            margin-right: 1rem;
        }

        .mt-1 {
            margin-top: 1rem;
        }

        .ml-2 {
            margin-left: 2rem;
        }

        .ml-min-5 {
            margin-left: -5px;
        }

        .text-uppercase {
            text-transform: uppercase;
        }

        .d1 {
            font-size: 2rem;
        }

        .img {
            position: absolute;
        }

        .link {
            font-style: underline;
        }

        .text-desc {
            font-size: 14px;
        }

        .text-bold {
            font-weight: bold;
        }

        .underline {
            text-decoration: underline;
        }

        .table-center {
            margin-left: auto;
            margin-right: auto;
        }

        .mb-1 {
            margin-bottom: 1rem;
        }

        .detail-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            font-size: 12px;
        }

        .detail-table th,
        .detail-table td {
            border: 1px solid #000;
            padding: 6px;
            text-align: center;
        }

        .detail-table th {
            background-color: #f2f2f2;
            font-weight: bold;
        }

        .bukti-header {
            background-color: #e0e0e0;
            font-weight: bold;
            font-size: 16px;
            padding: 10px;
            text-align: center;
            margin-bottom: 20px;
        }

        .info-siswa {
            margin-bottom: 20px;
            padding: 15px;
            background-color: #f9f9f9;
            border-radius: 5px;
        }

        .info-siswa table {
            width: 100%;
        }

        .info-siswa td {
            padding: 3px 0;
        }

        .info-siswa .label {
            font-weight: bold;
            width: 120px;
        }

        .summary {
            margin-top: 20px;
            padding: 15px;
            background-color: #f5f5f5;
            border-radius: 5px;
        }

        .summary-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 5px;
            font-weight: bold;
        }

        .status-lunas {
            color: #28a745;
        }

        .status-belum-lunas {
            color: #dc3545;
        }

        .text-right {
            text-align: right;
        }

        .text-left {
            text-align: left;
        }
    </style>

    <!-- header -->
    <div class="text-center">
        <img src="{{ public_path('img/logo.png') }}" class="img" alt="logo.png" width="90">
        <div style="margin-left:6rem;">
            <span class="text-header text-bold text-danger">
                <br>
                <span class="size2">Yayasan Daarul Qur'an Sragen</span> <br>
            </span>
            <span class="text-desc">Jl. Bener Wotan RT.27 / RW.01 Benersari, Area Sawah,<br>
                Bener, Kec. Ngrampal, Kabupaten Sragen, Jawa Tengah 57252<br>
                <img src="{{ public_path('img/icons/website.png') }}" width="16"
                    style="vertical-align: middle; margin-top: 10px"> <span>https://pesantrentahfizhdqs.id/ </span>
                <img src="{{ public_path('img/icons/instagram.png') }}" width="16"
                    style="vertical-align: middle; margin-top: 10px"> <span>DQS </span>
                <img src="{{ public_path('img/icons/facebook.png') }}" width="16"
                    style="vertical-align: middle; margin-top: 10px"> <span>DQS </span>
                <img src="{{ public_path('img/icons/youtube.png') }}" width="16"
                    style="vertical-align: middle; margin-top: 10px"> <span>DQS</span>
                <img src="{{ public_path('img/icons/whatsapp.png') }}" width="16"
                    style="vertical-align: middle; margin-top: 10px"> <span>+62 8123456789</span>
            </span>
            <br>
        </div>
    </div>
    <!-- /header -->

    <hr class="border">

    <!-- content -->
    <div class="size2 text-center mb-1">LAPORAN PEMBAYARAN INFAQ GEDUNG</div>
    <div class="text-center text-bold">TAHUN AJARAN {{ $tahunAjaran }}</div>

    <!-- Informasi Siswa -->
    <div class="info-siswa">
        <table>
            <tr>
                <td class="label">Nama Siswa</td>
                <td>: {{ strtoupper($siswa->nama) }}</td>
            </tr>
            <tr>
                <td class="label">Kelas</td>
                <td>: {{ $siswa->kelas->nama_kelas ?? '-' }}</td>
            </tr>
            <tr>
                <td class="label">NISN</td>
                <td>: {{ $siswa->nisn ?? '-' }}</td>
            </tr>
            <tr>
                <td class="label">Paket Infaq</td>
                <td>: {{ strtoupper($siswa->infaqGedung->paket ?? '-') }}</td>
            </tr>
            <tr>
                <td class="label">Total Infaq</td>
                <td>: Rp. {{ number_format($siswa->infaqGedung->nominal ?? 0, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td class="label">Tahun Ajaran</td>
                <td>: {{ $tahunAjaran }}</td>
            </tr>
        </table>
    </div>

    <!-- Tabel Angsuran -->
    <table class="detail-table">
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal Bayar</th>
                <th>Angsuran Ke</th>
                <th>Jumlah Bayar</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($angsuranInfaq as $index => $angsuran)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $angsuran->created_at->format('d/m/Y H:i') }}</td>
                    <td>{{ $angsuran->angsuran_ke }}</td>
                    <td class="text-right">Rp. {{ number_format($angsuran->jumlah_bayar, 0, ',', '.') }}</td>
                    <td class="text-left">Pembayaran angsuran infaq gedung - {{ $tahunAjaran }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center">Belum ada pembayaran untuk tahun ajaran {{ $tahunAjaran }}</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Summary -->
    <div class="summary">
        <div class="summary-item">
            <span>Total Infaq {{ $tahunAjaran }}:</span>
            <span>Rp. {{ number_format($siswa->infaqGedung->nominal_total ?? 0, 0, ',', '.') }}</span>
        </div>
        <div class="summary-item">
            <span>Total Dibayar {{ $tahunAjaran }}:</span>
            <span>Rp. {{ number_format($totalDibayar, 0, ',', '.') }}</span>
        </div>
        <div class="summary-item">
            <span>Sisa Pembayaran:</span>
            <span>
                @if($sisaPembayaran <= 0)
                    <span class="status-lunas">Rp. 0</span>
                @else
                    <span class="status-belum-lunas">Rp. {{ number_format($sisaPembayaran, 0, ',', '.') }}</span>
                @endif
            </span>
        </div>
        <div class="summary-item">
            <span>Status:</span>
            <span class="{{ $status == 'LUNAS' ? 'status-lunas' : 'status-belum-lunas' }}">
                {{ $status }}
            </span>
        </div>
    </div>

    <!-- /content -->

    <!-- footer -->
    <div style="margin-top: 30px;">
        <div style="float: right; text-align: center;">
            <div>Sragen, {{ date('d F Y') }}</div>
            <div style="margin-top: 60px;">{{ $user->name }}</div>
        </div>
        <div style="clear: both;"></div>
    </div>
    <!-- /footer -->
</body>

</html>