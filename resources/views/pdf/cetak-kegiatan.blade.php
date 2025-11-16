<!doctype html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Bukti Pembayaran Kegiatan</title>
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
            font: uppercase;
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
            font-style: bold;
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
        background-color: #f2f2f2 !important;
        -webkit-print-color-adjust: exact;
    }

        .info-table {
            width: 100%;
            border-collapse: collapse;
            margin: 10px 0;
        }

        .info-table td {
            padding: 6px;
            vertical-align: top;
        }

        .info-table .label {
            font-weight: bold;
            width: 30%;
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
            color: #212529;
        }

    .signature-section {
        display: table;
        width: 100%;
        margin-top: 20px !important;
        page-break-inside: avoid;
        text-align: center;
    }
    .signature {
        display: table-cell;
        width: 50%;
        vertical-align: bottom;
        text-align: center;
        padding: 0 10px;
    }

    .signature-line {
        border-top: 1px solid #000;
        width: 70%;            /* Batasi panjang garis */
        margin: 100px auto 5px; /* Posisikan di tengah */
    }

        .watermark {
            position: absolute;
            opacity: 0.1;
            font-size: 80px;
            transform: rotate(-45deg);
            top: 40%;
            left: 15%;
            color: #333;
            z-index: -1;
        }
    </style>

    <!-- Watermark -->
    {{-- <div class="watermark">BUKTI BAYAR</div> --}}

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
    <div class="size2 text-center mb-1">BUKTI PEMBAYARAN KEGIATAN</div>

    <!-- Informasi Transaksi -->
    <table class="info-table">
        <tr>
            <td class="label">No. Transaksi</td>
            <td>:{{ str_pad($pembayaran->id, 6, '0', STR_PAD_LEFT) }}</td>
            <td class="label">Status</td>
            <td>: 
                @if($pembayaran->is_lunas)
                    <span class="badge badge-success">LUNAS</span>
                @else
                    <span class="badge badge-warning">BELUM LUNAS</span>
                @endif
            </td>
        </tr>
        <tr>
            <td class="label">Tanggal Bayar</td>
            <td>: {{ \Carbon\Carbon::parse($pembayaran->tgl_bayar)->format('d F Y') }}</td>
            <td class="label">Waktu Bayar</td>
            <td>: {{ \Carbon\Carbon::parse($pembayaran->created_at)->format('H:i:s') }}</td>
        </tr>
        <tr>
            <td class="label">Bulan</td>
            <td>: {{ \Carbon\Carbon::parse($pembayaran->bulan . '-01')->format('F Y') }}</td>
            <td class="label">Angsuran Ke</td>
            <td>: {{ $pembayaran->angsuran_ke }}</td>
        </tr>
    </table>

    <!-- Informasi Siswa -->
    <div style="margin-top: 20px;">
        <table class="info-table">
            <tr>
                <td class="label" colspan="4" style="background-color: #f8f9fa; padding: 8px; font-size: 14px;">
                    <strong>INFORMASI SISWA</strong>
                </td>
            </tr>
            <tr>
                <td class="label">Nama Siswa</td>
                <td>: {{ $pembayaran->siswa->nama }}</td>
            </tr>
            <tr>
                <td class="label">NISN</td>
                <td>: {{ $pembayaran->siswa->nisn }}</td>
                <td class="label">Kelas</td>
                <td>: {{ $pembayaran->siswa->kelas->nama_kelas ?? '-' }}</td>
            </tr>
        </table>
    </div>

    <!-- Detail Pembayaran -->
    <div style="margin-top: 20px;">
        <table class="detail-table">
            <thead>
                <tr>
                    <th width="5%">No</th>
                    <th>Nama Kegiatan</th>
                    <th width="20%">Nominal/Bulan</th>
                    <th width="20%">Jumlah Bayar</th>
                    <th width="25%">Keterangan</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td style="text-align: center;">1</td>
                    <td>{{ $pembayaran->kegiatan->nama_kegiatan }}</td>
                    <td style="text-align: right;">Rp {{ number_format($pembayaran->kegiatan->nominal, 0, ',', '.') }}</td>
                    <td style="text-align: right;">Rp {{ number_format($pembayaran->jumlah_bayar, 0, ',', '.') }}</td>
                    <td>{{ $pembayaran->keterangan ?? 'Pembayaran kegiatan' }}</td>
                </tr>
                <tr>
                    <td colspan="2" style="text-align: right; font-weight: bold;">TOTAL PEMBAYARAN:</td>
                    <td colspan="3" style="text-align: left; font-weight: bold; font-size: 14px;">
                        Rp {{ number_format($pembayaran->jumlah_bayar, 0, ',', '.') }}
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- Informasi Tambahan -->
    <div style="margin-top: 20px; font-size: 11px; color: #666;">
        <table class="info-table">
            <tr>
                <td class="label">Keterangan Status:</td>
                <td>
                    @if($pembayaran->is_lunas)
                        ✓ Pembayaran untuk bulan {{ \Carbon\Carbon::parse($pembayaran->bulan . '-01')->format('F Y') }} sudah LUNAS
                    @else
                        ⚠ Pembayaran untuk bulan {{ \Carbon\Carbon::parse($pembayaran->bulan . '-01')->format('F Y') }} belum LUNAS (angsuran ke-{{ $pembayaran->angsuran_ke }})
                    @endif
                </td>
            </tr>
        </table>
    </div>

    <!-- Tanda Tangan -->
    <div class="signature-section">
        <div class="signature">
            <div>Penyetor</div>
            <div class="signature-line"></div>
            <div style="margin-top: 10px;">( Orang Tua / Wali )</div>
        </div>
        <div class="signature">
            <div>Bendahara</div>
            <div class="signature-line"></div>
            <div style="margin-top: 10px;">( {{ $user->name }} )</div>
        </div>
    </div>

    <!-- Footer -->
    <div style="margin-top: 30px; font-size: 10px; color: #666; text-align: center;">
        <hr style="border-top: 1px solid #ddd; margin: 10px 0;">
        <p><em>Bukti pembayaran ini sah dan diterbitkan secara sistem pada {{ \Carbon\Carbon::now()->format('d F Y H:i:s') }}</em></p>
        <p><em>Simpan bukti ini sebagai tanda pembayaran yang valid</em></p>
    </div>

</body>
</html>