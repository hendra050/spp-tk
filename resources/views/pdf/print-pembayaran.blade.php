<!doctype html>
<html>

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Bukti Pembayaran SPP - {{ $pembayaran->siswa->nama }}</title>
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
            padding: 8px;
            text-align: left;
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

        .info-table {
            width: 100%;
            border-collapse: collapse;
            margin: 15px 0;
        }

        .info-table td {
            padding: 6px;
            vertical-align: top;
        }

        .info-table .label {
            font-weight: bold;
            width: 30%;
        }

        .total-section {
            margin-top: 20px;
            padding: 15px;
            border: 2px solid #000;
            background-color: #f9f9f9;
        }

        .total-table {
            width: 100%;
            border-collapse: collapse;
        }

        .total-table td {
            padding: 5px;
        }

        .total-table .total-label {
            font-weight: bold;
            text-align: right;
            width: 70%;
        }

        .total-table .total-value {
            font-weight: bold;
            text-align: right;
            width: 30%;
        }

        .footer {
            margin-top: 50px;
        }

        .signature {
            float: right;
            text-align: center;
        }

        .signature-space {
            height: 60px;
            border-bottom: 1px solid #000;
            margin-bottom: 5px;
            width: 200px;
        }

        .badge {
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 11px;
            font-weight: bold;
        }

        .badge-success {
            background-color: #28a745;
            color: white;
        }

        .badge-warning {
            background-color: #ffc107;
            color: black;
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
            <br>
        </div>
    </div>
    <!-- /header -->

    <hr class="border">

    <!-- content -->
    <div class="bukti-header">
        BUKTI PEMBAYARAN SPP
    </div>

    <!-- Informasi Pembayaran -->
    <table class="info-table">
        <tr>
            <td class="label">Nama Siswa</td>
            <td>: {{ $pembayaran->siswa->nama }}</td>
            <td class="label">Tanggal Bayar</td>
            <td>: {{ $pembayaran->created_at->format('d/m/Y H:i') }}</td>
        </tr>
        <tr>
            <td class="label">Kelas</td>
            <td>: {{ $pembayaran->siswa->kelas->nama_kelas }}</td>
            <td class="label">Bulan</td>
            <td>: {{ ucfirst($pembayaran->bulan) }}</td>
        </tr>
        <tr>
            <td class="label">Status Pembayaran</td>
            <td>: 
                @if ($pembayaran->is_lunas)
                    <span class="badge badge-success">LUNAS</span>
                @else
                    <span class="badge badge-warning">BELUM LUNAS</span>
                @endif
            </td>
            <td class="label">Petugas</td>
            <td>: {{ $pembayaran->petugas->name }}</td>
        </tr>
    </table>

    <!-- Detail Pembayaran -->
    <table class="detail-table">
        <thead>
            <tr>
                <th>Jenis Pembayaran</th>
                <th width="30%" style="text-align: right;">Nominal</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>SPP</td>
                <td style="text-align: right;">Rp {{ number_format($pembayaran->nominal_spp, 0, ',', '.') }}</td>
            </tr>
            @if($pembayaran->nominal_konsumsi > 0)
            <tr>
                <td>Konsumsi</td>
                <td style="text-align: right;">Rp {{ number_format($pembayaran->nominal_konsumsi, 0, ',', '.') }}</td>
            </tr>
            @endif
            @if($pembayaran->nominal_fullday > 0)
            <tr>
                <td>Fullday</td>
                <td style="text-align: right;">Rp {{ number_format($pembayaran->nominal_fullday, 0, ',', '.') }}</td>
            </tr>
            @endif
            <tr style="border-top: 2px solid #000;">
                <td><strong>Total Bayar</strong></td>
                <td style="text-align: right;"><strong>Rp {{ number_format($pembayaran->jumlah_bayar, 0, ',', '.') }}</strong></td>
            </tr>
            <tr>
                <td>Kembalian</td>
                <td style="text-align: right;">Rp {{ number_format($pembayaran->kembalian, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>

    <!-- Catatan -->
    <div style="margin-top: 20px; font-size: 11px; color: #666;">
        <strong>Catatan:</strong><br>
        - Bukti pembayaran ini sah dan diterbitkan secara sistem<br>
        - Simpan bukti ini sebagai tanda telah melakukan pembayaran<br>
        - Untuk informasi lebih lanjut hubungi administrasi sekolah
    </div>

    <!-- Footer & Tanda Tangan -->
    <div class="footer">
        <div class="signature">
            <div class="signature-space"></div>
            <strong>{{ $pembayaran->petugas->name }}</strong><br>
            <em>Petugas Administrasi</em>
        </div>
        <div style="clear: both;"></div>
    </div>

    <!-- /content -->

</body>

</html>