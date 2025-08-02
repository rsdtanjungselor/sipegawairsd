<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Daftar Cuti PTT</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 1.5cm;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10.5px;
            line-height: 1.2; /* Improved line height for better readability */
        }

        table {
            border-collapse: collapse;
            width: 100%;
            margin-top: 10px;
            table-layout: auto; /* Changed to auto for better responsiveness */
        }

        th, td {
            border: 1px solid black;
            padding: 4px;
            text-align: center;
            word-wrap: break-word;
        }

        th {
            font-size: 10px;
        }

        td {
            font-size: 9.5px;
        }

        .no-border {
            border: none;
        }

        .text-left {
            text-align: left;
        }

        .text-right {
            text-align: right;
        }

        .signature {
            margin-top: 30px;
            width: 100%;
        }

        .signature td {
            border: none;
        }

        /* Responsive adjustments */
        @media print {
            body {
                font-size: 10px; /* Slightly smaller font for print */
            }

            th, td {
                padding: 3px; /* Reduced padding for better fit */
            }
        }

        @media screen and (max-width: 768px) {
            th, td {
                font-size: 8px; /* Smaller font size for smaller screens */
            }
        }
    </style>
</head>
<body>
    @php
        $bulanInt = (int) $bulan;
        $namaBulan = \Carbon\Carbon::create()->month($bulanInt)->translatedFormat('F');
    @endphp

    @php
        switch (strtoupper($status)) {
            case 'PNS':
                $labelStatus = 'PNS';
                break;
            case 'PPPK':
                $labelStatus = 'PPPK';
                break;
            case 'PTT':
            case 'TK BLUD':
            case 'TK APBD':
                $labelStatus = 'PTT';
                break;
            default:
                $labelStatus = 'SEMUA PEGAWAI';
        }
    @endphp

    <h4 style="text-align:center;">
        LAPORAN CUTI {{ $labelStatus }} BULAN {{ strtoupper($namaBulan) }} TAHUN {{ $tahun }}
    </h4>

    <table>
        <thead>
            <tr>
                <th style="width: 3%;">NO</th>
                <th style="width: 15%;">NAMA</th>
                <th style="width: 5%;">CUTI<br>BERSALIN</th>
                <th style="width: 5%;">CUTI<br>BESAR</th>
                <th style="width: 5%;">CUTI<br>SAKIT</th>
                <th style="width: 5%;">CUTI<br>TAHUNAN</th>
                <th style="width: 6%;">CUTI<br>ALASAN<br>PENTING</th>
                <th style="width: 6%;">CUTI<br>DI LUAR TANGGUNGAN<br>NEGARA</th>
                <th style="width: 10%;">MULAI<br>CUTI</th>
                <th style="width: 10%;">SELESAI</th>
                <th style="width: 7%;">LAMA</th>
                <th style="width: 7%;">SISA</th>
                <th style="width: 10%;">TEMPAT</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($cutis as $index => $cuti)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td class="text-left">
                        {{ $cuti->user->name ?? '-' }}<br>
                        {{ $cuti->user->nip ?? '-' }}
                    </td>
                    <td>@if($cuti->jenis_cuti == 'Cuti Bersalin') ✓ @endif</td>
                    <td>@if($cuti->jenis_cuti == 'Cuti Besar') ✓ @endif</td>
                    <td>@if($cuti->jenis_cuti == 'Cuti Sakit') ✓ @endif</td>
                    <td>@if($cuti->jenis_cuti == 'Cuti Tahunan') ✓ @endif</td>
                    <td>@if($cuti->jenis_cuti == 'Cuti Alasan Penting') ✓ @endif</td>
                    <td>@if($cuti->jenis_cuti == 'Cuti di Luar Tanggungan Negara') ✓ @endif</td>
                    <td>{{ \Carbon\Carbon::parse($cuti->tanggal_mulai)->locale('id')->translatedFormat('d F Y') }}</td>
                    <td>{{ \Carbon\Carbon::parse($cuti->tanggal_selesai)->locale('id')->translatedFormat('d F Y') }}</td>
                    <td>{{ $cuti->lama_hari ?? '-' }} hari kerja</td>
                    <td>{{ $cuti->sisaCuti->jumlah ?? '0' }}</td>
                    <td>{{ $cuti->alamat ?? '-' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <br><br>

    <table class="signature">
        <tr>
        <td style="width: 50%; text-align: center;">
            Mengetahui,<br><br><br><br><br>
            @if($kepalaRuangan)
                <strong>{{ $kepalaRuangan->name }}</strong><br>
                {{ $kepalaRuangan->nip }}
            @else
                <strong>-</strong><br>
                -
            @endif
        </td>

            <td style="width: 50%; text-align: center;">
                Hormat Saya,<br><br><br><br><br>
                <strong>{{ $penandatangan->name }}</strong><br>
                {{ $penandatangan->nip }}
            </td>

        </tr>
    </table>

</body>
</html>
