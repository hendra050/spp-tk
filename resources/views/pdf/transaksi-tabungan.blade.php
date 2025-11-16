<!doctype html>
<html>

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Bukti Transaksi Tabungan - {{ $transaksi->siswa->nama }}</title>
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

        .amount-section {
            margin-top: 15px;
            padding: 15px;
            border: 2px solid #000;
            background-color: #f9f9f9;
            text-align: center;
        }

        .amount-section strong {
            font-size: 16px;
        }

        .footer-note {
            margin-top: 25px;
            font-size: 11px;
            color: #666;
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

        .badge-danger {
            background-color: #dc3545;
            color: white;
        }
    </style>

    <!-- header (disamakan persis dengan file pembayaran) -->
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
            <br><br>
        </div>
    </div>
    <!-- /header -->

    <hr class="border">

    <!-- content -->
    <div class="bukti-header">
        BUKTI TRANSAKSI TABUNGAN
    </div>

    <!-- Informasi Transaksi -->
    <table class="info-table">
        <tr>
            <td class="label">No. Transaksi</td>
            <td>: {{ $transaksi->id }}</td>
        </tr>
        <tr>
            <td class="label">Tanggal</td>
            <td>: {{ $transaksi->created_at->format('d/m/Y H:i') }}</td>
        </tr>
        <tr>
            <td class="label">Nama Siswa</td>
            <td>: {{ $transaksi->siswa->nama }}</td>
        </tr>
        <tr>
            <td class="label">Kelas</td>
            <td>: {{ $transaksi->siswa->kelas->nama_kelas }}</td>
        </tr>
        <tr>
            <td class="label">Petugas</td>
            <td>: {{ $transaksi->petugas->name ?? 'Administrator' }}</td>
        </tr>
        <tr>
            <td class="label">Status</td>
            <td>:
                @if($transaksi->debit > 0)
                    <span class="badge badge-success">SETORAN</span>
                @else
                    <span class="badge badge-danger">PENARIKAN</span>
                @endif
            </td>
        </tr>
    </table>

    <!-- Rincian Transaksi -->
    <table class="detail-table">
        <thead>
            <tr>
                <th>Keterangan</th>
                <th>Saldo Sebelumnya</th>
                <th>Nominal</th>
                <th>Saldo Akhir</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>{{ $transaksi->keterangan }}</td>
                <td class="text-right">
                    @php
                        $saldoSebelumnya = $transaksi->saldo - ($transaksi->debit > 0 ? $transaksi->debit : -$transaksi->kredit);
                    @endphp
                    Rp {{ number_format($saldoSebelumnya, 0, ',', '.') }}
                </td>
                <td class="text-right {{ $transaksi->debit > 0 ? 'text-success' : 'text-danger' }}">
                    @if($transaksi->debit > 0)
                        + Rp {{ number_format($transaksi->debit, 0, ',', '.') }}
                    @else
                        - Rp {{ number_format($transaksi->kredit, 0, ',', '.') }}
                    @endif
                </td>
                <td class="text-right text-bold">
                    Rp {{ number_format($transaksi->saldo, 0, ',', '.') }}
                </td>
            </tr>
        </tbody>
    </table>

    <!-- Jumlah Besar -->
    <div class="amount-section">
        @if($transaksi->debit > 0)
            <strong>SETORAN TABUNGAN:</strong><br>
            + Rp {{ number_format($transaksi->debit, 0, ',', '.') }}
        @else
            <strong>PENARIKAN TABUNGAN:</strong><br>
            - Rp {{ number_format($transaksi->kredit, 0, ',', '.') }}
        @endif
    </div>

    <!-- Catatan -->
    <div style="margin-top: 20px; font-size: 11px; color: #666;">
        <strong>Catatan:</strong><br>
        - Bukti transaksi ini sah dan diterbitkan secara sistem<br>
        - Simpan bukti ini sebagai arsip transaksi tabungan<br>
        - Dicetak pada: {{ \Carbon\Carbon::now()->format('d F Y H:i:s') }}
    </div>

    <!-- Footer & Tanda Tangan -->
    <div class="footer" style="margin-top: 50px;">
        <div class="signature">
            <div class="signature-space"></div>
            <strong>{{ $transaksi->petugas->name ?? 'Administrator' }}</strong><br>
            <em>Petugas Administrasi</em>
        </div>
        <div style="clear: both;"></div>
    </div>

</body>
</html>
