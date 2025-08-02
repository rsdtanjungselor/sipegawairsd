<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Permohonan Cuti</title>
    <style>
        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 13px;
            line-height: 1.3;
            margin: 15px 25px;
        }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .underline {
            display: inline-block;
            border-bottom: 1px dotted #000;
            min-width: 80px;
        }
        .long-underline {
            display: inline-block;
            border-bottom: 1px dotted #000;
            min-width: 150px;
        }
        .table-container { margin: 20px 0; }
        table { width: 100%; border-collapse: collapse; }
        .main-table {
            border: 1px solid #000;
            margin: 20px 0;
        }
        .main-table td, .main-table th {
            border: 1px solid #000;
            padding: 4px 6px;
            font-size: 10px;
            vertical-align: middle;
        }
        .rotate-text {
            writing-mode: vertical-lr;
            text-orientation: mixed;
            width: 120px;
            text-align: center;
        }
        .signature-section, .approval-section {
            margin-top: 30px;
        }
    </style>
</head>
<body>

    <div class="text-right" style="margin-bottom: 30px;">
        Tanjung Selor, <span class="">{{ date('d-m-Y') }}</span>
    </div>

    <table style="margin-bottom: 20px; border: none;">
        <tr>
            <td style="width: 60px;">Perihal</td>
            <td>: {{ ucwords($cuti->jenis_cuti ?? ' ') }}</td>
            <td></td>
            <td style="width: 150px;">Kepada Yth.</td>
        </tr>
        <tr><td></td><td></td><td></td><td><strong>Direktur UPTD RSD dr.H. Soemarno Sosroatmodjo</strong></td></tr>
        <tr><td></td><td></td><td></td><td>di-</td></tr>
        <tr><td></td><td></td><td></td><td><u>Tanjung Selor</u></td></tr>
    </table>

    <p>Yang bertanda tangan di bawah ini:</p>

    <table style="margin: 15px 0;">
        <tr><td width="150px">Nama</td><td>:</td><td>{{ $cuti->user->name ?? '' }}</td></tr>
        <tr>
            <td>{{ in_array($cuti->user->status_pegawai, ['PNS', 'PPPK']) ? 'NIP' : 'NRTK' }}</td>
            <td>:</td>
            <td>
                {{ in_array($cuti->user->status_pegawai, ['PNS', 'PPPK']) 
                    ? ($cuti->user->nip ?? '') 
                    : ($cuti->user->nip ?? '') }}
            </td>
        </tr>
        <tr><td>Pangkat/Golongan</td><td>:</td><td>{{ $cuti->user->pangkat ?? '' }}</td></tr>
        <tr><td>Jabatan</td><td>:</td><td>{{ $cuti->user->jabatan ?? '' }}</td></tr>
        <tr><td>Unit Kerja</td><td>:</td><td>UPTD RSD dr.H. Soemarno Sosroatmodjo Tanjung Selor</td></tr>
    </table>

    <p style="margin: 20px 0; text-align: justify;">
        Dengan ini mengajukan <strong>{{ ucwords($cuti->jenis_cuti ?? 'Cuti Tahunan') }}</strong> 
        selama <strong id="lama_cuti">{{ $cuti->lama_hari ?? '-' }} hari kerja </strong>, 
        terhitung mulai tanggal 
        <strong>{{ $cuti->tanggal_mulai ? \Carbon\Carbon::parse($cuti->tanggal_mulai)->translatedFormat('d F Y') : '-' }}</strong> 
        sampai dengan 
        <strong>{{ $cuti->tanggal_selesai ? \Carbon\Carbon::parse($cuti->tanggal_selesai)->translatedFormat('d F Y') : '-' }}</strong>.
    </p>

    @if(stripos($cuti->jenis_cuti ?? '', 'tahunan') !== false)
        <p>Sisa Cuti Tahunan : 
            <strong><span class="">
                {{ $cuti->sisaCuti->jumlah ?? '' }}
            </span> hari kerja</strong>.
        </p>
    @endif



    <p>Selama menjalankan cuti alamat saya di <strong><span class=""> {{ $cuti->alamat }}</span></strong></p>
    <p>Nomor HP : <strong><span class="">{{ $cuti->user->no_hp ?? $cuti->no_hp ?? '' }}</span></strong></p>
    
    <div style="margin-top: 10px; text-align: right;">
        <div style="display: inline-block; width: 250px; text-align: center;">
            <p style="margin-bottom: 60px;">Hormat Saya,</p>

            
                <strong>{{ $cuti->user->name ?? '' }}</strong><br>
                <div style="border-top: 2px solid black; padding-top: 5px;">
                <span style="font-weight: bold;">
                    {{ in_array($cuti->user->status_pegawai, ['PNS', 'PPPK']) ? 'NIP' : 'NRTK' }}.
                    {{ $cuti->user->nrtk ?? $cuti->user->nip ?? '' }}
                </span>
            </div>
        </div>
    </div>


    <style>
    .approval-row {
        display: flex;
        gap: 10px;
        margin-bottom: 15px;
        align-items: center;
        font-size: 0.80rem;
    }

    .approval-row span {
        display: inline-block;
    }

    .approval-no {
        width: 20px;
    }

    .approval-jabatan {
        min-width: 250px;
    }

    .approval-nama {
        min-width: 200px;
    }

    .approval-ttd {
        min-width: 150px;
        border-bottom: 1px solid #000;
        text-align: left;
    }
    </style>

<div class="approval-section mt-4">
    <p><strong>Mengetahui :</strong></p>

    @foreach ($cuti->cutiMengetahuis as $index => $pejabat)
        <div class="approval-row">
            <span class="approval-no">{{ $index + 1 }}.</span>
            <span class="approval-jabatan">{{ $pejabat->pejabatMengetahui->jabatan ?? '-' }}</span>
            <span>:</span>
            <span class="approval-nama">{{ $pejabat->name ?? '-' }}</span>
            <span>:</span>
            <span class="approval-ttd">&nbsp;</span>
        </div>
    @endforeach

</div>



    <style>
    .cuti-tabel {
        width: 100%;
        border-collapse: collapse;
        margin-top: 30px;
        font-size: 0.75rem;
    }

    .cuti-tabel, .cuti-tabel td, .cuti-tabel th {
        border: 1px solid black;
    }

    .cuti-tabel th {
        text-align: center;
        font-weight: bold;
        padding: 8px;
    }

    .cuti-tabel td {
        padding: 6px 10px;
        vertical-align: top;
    }

    .cuti-left li {
        margin-left: 15px;
        margin-bottom: 5px;
    }
    </style>

    <table class="cuti-tabel">
        <thead>
            <tr>
                <th width="50%">CATATAN PEJABAT KEPEGAWAIAN</th>
                <th width="50%">CATATAN / PERTIMBANGAN ATASAN LANGSUNG</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td class="cuti-left">
                    <div>
                        Cuti yang telah diambil dalam tahun yang bersangkutan:<p>
                        <ol>
                            <li>Cuti Tahunan</li>
                            <li>Cuti Sakit</li>
                            <li>Cuti Karena Alasan Penting</li>
                            <li>Cuti Besar</li>
                            <li>Cuti Melahirkan</li>
                            <li>Cuti di Luar Tanggungan Negara</li>
                        </ol>
                    </div>
                </td>
                <td>
                    Keputusan pejabat yang berwenang memberi Cuti
                </td>
            </tr>
        </tbody>
    </table>


   

    <script>
        // Fungsi untuk menghitung hari kerja
        function hitungHariKerja(tglMulai, tglSelesai, tanggalMerah) {
            let start = new Date(tglMulai);
            let end = new Date(tglSelesai);
            let count = 0;

            while (start <= end) {
                const day = start.getDay(); // 0 = Minggu, 6 = Sabtu
                const tanggalFormat = start.toISOString().split('T')[0];

                // Hitung Senin–Sabtu, dan bukan tanggal merah
                if (day >= 1 && day <= 6 && !tanggalMerah.includes(tanggalFormat)) {
                    count++;
                }

                start.setDate(start.getDate() + 1);
            }

            return count; // Kembalikan jumlah hari kerja
        }

        // Ambil tanggal merah dari API
        async function fetchTanggalMerah() {
            let tanggalMerah = [];
            try {
                const response = await fetch('https://api-harilibur.vercel.app/api');
                if (response.ok) {
                    const data = await response.json();
                    tanggalMerah = data.map(item => item.holiday_date);
                }
            } catch (error) {
                console.error('Error fetching holiday data:', error);
            }
            return tanggalMerah;
        }

        // Hitung lama cuti saat halaman dimuat
        document.addEventListener('DOMContentLoaded', async function () {
            const tglMulai = '{{ $cuti->tanggal_mulai }}';
            const tglSelesai = '{{ $cuti->tanggal_selesai }}';
            const tanggalMerah = await fetchTanggalMerah();
            const lamaCuti = hitungHariKerja(tglMulai, tglSelesai, tanggalMerah);
            // Update jumlah hari cuti
            document.getElementById('lama_cuti').textContent = lamaCuti; // Update di bagian lama cuti
        });
    </script>

</body>
</html>
