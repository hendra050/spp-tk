<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Laporan Multi Jenis Pembayaran</title>
    <style>
        @page {
            size: landscape;
            margin: 20px;
        }
        
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 10px;
            line-height: 1.3;
            margin: 0;
            padding: 0;
        }
        
        .text-center {
            text-align: center;
        }
        
        .text-left {
            text-align: left;
        }
        
        .text-right {
            text-align: right;
        }
        
        .text-bold {
            font-weight: bold;
        }
        
        .size2 {
            font-size: 1.2rem;
        }
        
        .border {
            border: 2px solid #000;
        }
        
        .mt-1 {
            margin-top: 0.5rem;
        }
        
        .mb-1 {
            margin-bottom: 0.5rem;
        }
        
        .detail-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            font-size: 8px;
        }
        
        .detail-table th,
        .detail-table td {
            border: 1px solid #000;
            padding: 4px;
            text-align: center;
        }
        
        .detail-table th {
            background-color: #f2f2f2;
            font-weight: bold;
        }

        .info-box {
            margin-bottom: 10px;
            padding: 8px;
            border: 1px solid #ddd;
            background-color: #f9f9f9;
            font-size: 9px;
        }
        
        .header {
            border-bottom: 2px solid #000;
            padding-bottom: 8px;
            margin-bottom: 15px;
        }
        
        .footer {
            margin-top: 20px;
            padding-top: 8px;
            border-top: 1px solid #000;
            font-size: 8px;
        }

        .logo {
            float: left;
            margin-right: 15px;
        }

        .header-content {
            overflow: hidden;
        }

        .text-desc {
            font-size: 9px;
            line-height: 1.2;
        }

        .social-icons {
            margin-top: 3px;
        }

        .social-icons span {
            margin-right: 10px;
        }
        
        .kelas-header {
            background-color: #e0e0e0;
            font-weight: bold;
            font-size: 12px;
            padding: 6px;
            text-align: left;
            margin-top: 15px;
        }
        
        .page-break {
            page-break-after: always;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <div>
            @if(file_exists(public_path('img/logo.png')))
            <img src="{{ public_path('img/logo.png') }}" class="logo" alt="logo.png" width="60">
            @endif
            <div class="header-content">
                <div class="text-center text-bold size2">YAYASAN DAARUL QUR'AN SRAGEN</div>
                <div class="text-center text-desc">
                    Jl. Bener Wotan RT.27 / RW.01 Benersari, Area Sawah, Bener, Kec. Ngrampal, Kabupaten Sragen, Jawa Tengah 57252<br>
                    <div class="social-icons">
                        <span>📱 https://pesantrentahfizhdqs.id/</span>
                        <span>📷 DQS</span>
                        <span>📘 DQS</span>
                        <span>📺 DQS</span>
                        <span>📞 +62 8123456789</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Judul Laporan -->
    <div class="text-center text-bold size2 mb-1">LAPORAN MULTI JENIS PEMBAYARAN</div>

    <!-- Info -->
    <div class="info-box">
        <table width="100%">
            <tr>
                <td width="25%"><strong>Kelas:</strong> {{ $kelas->nama_kelas }}</td>
                <td width="25%"><strong>Bulan:</strong> {{ $bulan }}</td>
                <td width="25%"><strong>Tahun:</strong> {{ $tahun }}</td>
                <td width="25%"><strong>Jumlah Siswa:</strong> {{ $siswa->count() }}</td>
            </tr>
        </table>
    </div>

    <!-- Kelompokkan data berdasarkan kelas -->
    @php
        // Kelompokkan pembayaran berdasarkan kelas
        $pembayaranPerKelas = $allData->groupBy('siswa.kelas.nama_kelas');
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
                    <td class="text-right">
                        @if(!empty($val->siswa->spp->nominal_spp))
                            Rp {{ number_format($val->siswa->spp->nominal_spp, 0, ',', '.') }}
                        @endif
                    </td>
                    @endif
                    
                    @if($showBuku)
                    <td class="text-right">
                        @if(!empty($val->siswa->spp->nominal_buku))
                            Rp {{ number_format($val->siswa->spp->nominal_buku, 0, ',', '.') }}
                        @endif
                    </td>
                    @endif
                    
                    @if($showKbm)
                    <td class="text-right">
                        @if(!empty($val->siswa->spp->nominal_kbm))
                            Rp {{ number_format($val->siswa->spp->nominal_kbm, 0, ',', '.') }}
                        @endif
                    </td>
                    @endif
                    
                    @if($showKegiatan)
                    <td class="text-right">
                        @if(!empty($val->siswa->spp->nominal_kegiatan))
                            Rp {{ number_format($val->siswa->spp->nominal_kegiatan, 0, ',', '.') }}
                        @endif
                    </td>
                    @endif
                    
                    @if($showPendaftaran)
                    <td class="text-right">
                        @if(!empty($val->siswa->spp->pendaftaran))
                            Rp {{ number_format($val->siswa->spp->pendaftaran, 0, ',', '.') }}
                        @endif
                    </td>
                    @endif
                    
                    @if($showInfaq)
                    <td class="text-right">
                        @if(!empty($val->siswa->spp->infaq))
                            Rp {{ number_format($val->siswa->spp->infaq, 0, ',', '.') }}
                        @endif
                    </td>
                    @endif
                    
                    @if($showSeragam)
                    <td class="text-right">
                        @if(!empty($val->siswa->spp->seragam))
                            Rp {{ number_format($val->siswa->spp->seragam, 0, ',', '.') }}
                        @endif
                    </td>
                    @endif
                    
                    <td class="text-right">
                        @if(!empty($val->jumlah_bayar))
                            Rp {{ number_format($val->jumlah_bayar, 0, ',', '.') }}
                        @endif
                    </td>
                    
                    <td>{{ $val->created_at->format('d/m/Y') ?? '-' }}</td>
                </tr>
            @endforeach
            
            <!-- Total per Kelas -->
            <tr class="text-bold">
                <td colspan="3" class="text-right">TOTAL KELAS {{ $namaKelas }}:</td>
                
                @if($showSpp)
                <td class="text-right">
                    @php
                        $totalSpp = $pembayaranKelas->sum(function($item) {
                            return $item->siswa->spp->nominal_spp ?? 0;
                        });
                    @endphp
                    Rp {{ number_format($totalSpp, 0, ',', '.') }}
                </td>
                @endif
                
                @if($showBuku)
                <td class="text-right">
                    @php
                        $totalBuku = $pembayaranKelas->sum(function($item) {
                            return $item->siswa->spp->nominal_buku ?? 0;
                        });
                    @endphp
                    Rp {{ number_format($totalBuku, 0, ',', '.') }}
                </td>
                @endif
                
                @if($showKbm)
                <td class="text-right">
                    @php
                        $totalKbm = $pembayaranKelas->sum(function($item) {
                            return $item->siswa->spp->nominal_kbm ?? 0;
                        });
                    @endphp
                    Rp {{ number_format($totalKbm, 0, ',', '.') }}
                </td>
                @endif
                
                @if($showKegiatan)
                <td class="text-right">
                    @php
                        $totalKegiatan = $pembayaranKelas->sum(function($item) {
                            return $item->siswa->spp->nominal_kegiatan ?? 0;
                        });
                    @endphp
                    Rp {{ number_format($totalKegiatan, 0, ',', '.') }}
                </td>
                @endif
                
                @if($showPendaftaran)
                <td class="text-right">
                    @php
                        $totalPendaftaran = $pembayaranKelas->sum(function($item) {
                            return $item->siswa->spp->pendaftaran ?? 0;
                        });
                    @endphp
                    Rp {{ number_format($totalPendaftaran, 0, ',', '.') }}
                </td>
                @endif
                
                @if($showInfaq)
                <td class="text-right">
                    @php
                        $totalInfaq = $pembayaranKelas->sum(function($item) {
                            return $item->siswa->spp->infaq ?? 0;
                        });
                    @endphp
                    Rp {{ number_format($totalInfaq, 0, ',', '.') }}
                </td>
                @endif
                
                @if($showSeragam)
                <td class="text-right">
                    @php
                        $totalSeragam = $pembayaranKelas->sum(function($item) {
                            return $item->siswa->spp->seragam ?? 0;
                        });
                    @endphp
                    Rp {{ number_format($totalSeragam, 0, ',', '.') }}
                </td>
                @endif
                
                <td class="text-right">
                    @php
                        $totalBayar = $pembayaranKelas->sum('jumlah_bayar');
                    @endphp
                    Rp {{ number_format($totalBayar, 0, ',', '.') }}
                </td>
                <td></td>
            </tr>
        </tbody>
    </table>
    
    @if(!$loop->last)
        <div class="page-break"></div>
    @endif
    
    @endforeach

    <!-- Footer -->
    <div class="footer">
        <table width="100%">
            <tr>
                <td width="50%">Pembuat: {{ $user->name }}</td>
                <td width="50%" class="text-right">Dicetak: {{ \Carbon\Carbon::now()->format('d/m/Y H:i:s') }}</td>
            </tr>
        </table>
    </div>
</body>
</html>