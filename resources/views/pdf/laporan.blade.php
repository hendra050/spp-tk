<!doctype html>
<html>

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Laporan pembayaran SPP</title>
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

        ml-2 {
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
            padding: 6px;
            text-align: center;
        }

        .detail-table th {
            background-color: #f2f2f2;
            font-weight: bold;
        }

        .kelas-header {
            background-color: #e0e0e0;
            font-weight: bold;
            font-size: 14px;
            padding: 8px;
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
    <div>
        <!-- /header -->

        <hr class="border">

        <!-- content -->

        <div class="size2 text-center mb-1">LAPORAN PEMBAYARAN SPP</div>

        <!-- Kelompokkan data berdasarkan kelas -->
        @php
            // Kelompokkan pembayaran berdasarkan kelas
            $pembayaranPerKelas = $pembayaran->groupBy('siswa.kelas.nama_kelas');
        @endphp

        @foreach($pembayaranPerKelas as $namaKelas => $pembayaranKelas)
        
        @php
            // Cek kolom mana yang memiliki data (tidak semua null)
            $showSpp = $pembayaranKelas->contains(function($item) {
                return !empty($item->siswa->spp->nominal_spp);
            });
            
            $showBuku = $pembayaranKelas->contains(function($item) {
                return !empty($item->siswa->spp->nominal_buku);
            });
            
            $showKbm = $pembayaranKelas->contains(function($item) {
                return !empty($item->siswa->spp->nominal_kbm);
            });
            
            $showKegiatan = $pembayaranKelas->contains(function($item) {
                return !empty($item->siswa->spp->nominal_kegiatan);
            });
            
            $showPendaftaran = $pembayaranKelas->contains(function($item) {
                return !empty($item->siswa->spp->pendaftaran);
            });
            
            $showInfaq = $pembayaranKelas->contains(function($item) {
                return !empty($item->siswa->spp->infaq);
            });
            
            $showSeragam = $pembayaranKelas->contains(function($item) {
                return !empty($item->siswa->spp->seragam);
            });
        @endphp

        <div class="kelas-header">Kelas: {{ $namaKelas }}</div>
        <table class="detail-table">
            <thead>
                <tr>
                    <th>Petugas</th>
                    <th>Siswa</th>
                    <th>SPP Bulan</th>
                    
                    @if($showSpp)
                    <th>SPP Nominal</th>
                    @endif
                    
                    @if($showBuku)
                    <th>Buku Nominal</th>
                    @endif
                    
                    @if($showKbm)
                    <th>KBM Nominal</th>
                    @endif
                    
                    @if($showKegiatan)
                    <th>Kegiatan Nominal</th>
                    @endif
                    
                    @if($showPendaftaran)
                    <th>Pendaftaran Nominal</th>
                    @endif
                    
                    @if($showInfaq)
                    <th>Infaq Nominal</th>
                    @endif
                    
                    @if($showSeragam)
                    <th>Seragam Nominal</th>
                    @endif
                    
                    <th>Total Bayar</th>
                    <th>Tanggal Bayar</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($pembayaranKelas as $val)
                    <tr>
                        <td>{{ $val->petugas->name ?? '-' }}</td>
                        <td>{{ $val->siswa->nama ?? '-' }}</td>
                        <td>{{ $val->bulan ?? '-' }}</td>
                        
                        @if($showSpp)
                        <td>
                            @if(!empty($val->siswa->spp->nominal_spp))
                                Rp. {{ number_format($val->siswa->spp->nominal_spp, 0, ',', '.') }}
                            @endif
                        </td>
                        @endif
                        
                        @if($showBuku)
                        <td>
                            @if(!empty($val->siswa->spp->nominal_buku))
                                Rp. {{ number_format($val->siswa->spp->nominal_buku, 0, ',', '.') }}
                            @endif
                        </td>
                        @endif
                        
                        @if($showKbm)
                        <td>
                            @if(!empty($val->siswa->spp->nominal_kbm))
                                Rp. {{ number_format($val->siswa->spp->nominal_kbm, 0, ',', '.') }}
                            @endif
                        </td>
                        @endif
                        
                        @if($showKegiatan)
                        <td>
                            @if(!empty($val->siswa->spp->nominal_kegiatan))
                                Rp. {{ number_format($val->siswa->spp->nominal_kegiatan, 0, ',', '.') }}
                            @endif
                        </td>
                        @endif
                        
                        @if($showPendaftaran)
                        <td>
                            @if(!empty($val->siswa->spp->pendaftaran))
                                Rp. {{ number_format($val->siswa->spp->pendaftaran, 0, ',', '.') }}
                            @endif
                        </td>
                        @endif
                        
                        @if($showInfaq)
                        <td>
                            @if(!empty($val->siswa->spp->infaq))
                                Rp. {{ number_format($val->siswa->spp->infaq, 0, ',', '.') }}
                            @endif
                        </td>
                        @endif
                        
                        @if($showSeragam)
                        <td>
                            @if(!empty($val->siswa->spp->seragam))
                                Rp. {{ number_format($val->siswa->spp->seragam, 0, ',', '.') }}
                            @endif
                        </td>
                        @endif
                        
                        <td>
                            @if(!empty($val->jumlah_bayar))
                                Rp. {{ number_format($val->jumlah_bayar, 0, ',', '.') }}
                            @endif
                        </td>
                        
                        <td>{{ $val->created_at->format('d M, Y') ?? '-' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        
        @if(!$loop->last)
            <div style="page-break-after: always;"></div>
        @endif
        
        @endforeach

        <!-- /content -->

        <!-- footer -->
        <div>Pembuat : {{ auth()->user()->name }}</div>
        <!-- /footer -->
</body>

</html>