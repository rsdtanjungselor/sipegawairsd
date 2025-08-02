<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Surat Keterangan SIP</title>
    <style>
        body {
            font-family: 'Times New Roman', serif;
            font-size: 11pt;
            margin: 20px;
        }
        table {
            border-collapse: collapse;
            width: 100%;
            font-size: 11pt;
        }
        td, th {
            padding: 4px;
            vertical-align: top;
        }
        .bordered th, .bordered td {
            border: 1px solid black;
            text-align: left;
        }
        .center { text-align: center; }
        .signature { height: 60px; }
        .section-title { font-weight: bold; margin-top: 20px; }
    </style>
</head>
<body>

    {{-- KOP SURAT --}}
    <table style="width: 100%; border-bottom: 3px solid black; margin-bottom: 10px;">
        <tr>
            <td style="width: 15%; text-align: center;">
                <img src="{{ public_path('images/bulungan.png') }}" alt="Logo Bulungan" style="height: 80px;">
            </td>
            <td style="width: 70%; text-align: center; line-height: 1.3;">
                <h4 style="margin: 0; font-weight: normal;">PEMERINTAH KABUPATEN BULUNGAN</h4>
                <h3 style="margin: 0; font-weight: bold; text-transform: uppercase;">
                    DINAS KESEHATAN
                </h3>
                <h3 style="margin: 0; font-weight: bold; text-transform: uppercase;">
                    UPTD RSD dr. H. SOEMARNO SOSROATMODJO
                </h3>
                <p style="margin: 0;">
                    Jl. Cendrawasih, Tanjung Selor — Telp. (0552) 21118, Fax. (0552) 22667
                </p>
            </td>
            <td style="width: 15%; text-align: center;">
                <img src="{{ public_path('images/rsd.png') }}" alt="Logo RSD" style="height: 80px;">
            </td>
        </tr>
    </table>

    {{-- JUDUL --}}
    <p class="center bold underline" style="font-size: 13pt; font-weight: bold; text-decoration: underline; margin-bottom: 2px;">
        SURAT KETERANGAN
    </p>
    @php
        $bulanRomawi = [
            '01' => 'I', '02' => 'II', '03' => 'III', '04' => 'IV',
            '05' => 'V', '06' => 'VI', '07' => 'VII', '08' => 'VIII',
            '09' => 'IX', '10' => 'X', '11' => 'XI', '12' => 'XII'
        ];
        $bulan = $bulanRomawi[now()->format('m')];
    @endphp

    <p class="center" style="font-size: 11pt; margin-top: 0px; margin-bottom: 10px;">
        NOMOR : {{ $noSIP ?? 'DRAFT' }}
    </p>




    {{-- DATA PEJABAT --}}
    <p style="font-size:11pt;">Yang Bertanda Tangan di Bawah Ini :</p>
    <table style="font-size:11pt; margin-bottom:20px;">
        <tr><td width="150px">Nama</td><td>: {{ $penandatangan['nama'] ?? 'Sri Wardani, SKM.,M.P.H' }}</td></tr>
        <tr><td>NIP</td><td>: {{ $penandatangan['nip'] ?? '19830720 200604 2 021' }}</td></tr>
        <tr><td>Pangkat/Gol. Ruang</td><td>: {{ $penandatangan['pangkat'] ?? 'Pembina, IV/a' }}</td></tr>
        <tr><td>Jabatan</td><td>: {{ $penandatangan['jabatan'] ?? 'Kepala Bagian Tata Usaha' }}</td></tr>
        <tr><td>Alamat</td><td>: Jl. Cendrawasih Tanjung Selor Kab.Bulungan</td></tr>
    </table>

    {{-- DATA PEGAWAI --}}
    <p style="font-size:11pt;">Dengan Ini Menerangkan :</p>
    <table style="font-size:11pt; margin-bottom:20px;">
        <tr><td width="150px">Nama</td><td>: {{ $pengajuan->user->name }}</td></tr>
        @php
            $jenisPegawai = strtolower(trim($pengajuan->user->status_pegawai ?? ''));
            $isASN        = in_array($jenisPegawai, ['pns', 'pppk']);  // cek PNS / PPPK
        @endphp

        <tr>
            <td>{{ $isASN ? 'NIP' : 'NRTK' }}</td>
            <td>: {{ $pengajuan->user->nip ?? '-' }}</td>
        </tr>



        <tr><td>Jabatan</td><td>: {{ $pengajuan->user->jabatan ?? '-' }}</td></tr>
        <tr><td>Jenis Kelamin</td><td>: {{ $pengajuan->user->jenis_kelamin ?? '-' }}</td></tr>
        <tr><td>No. STR</td><td>: {{ $pengajuan->nomor_str }}</td></tr>
    </table>

    {{-- ISI --}}
    @php
        // Ambil status_pegawai, jadikan huruf besar
        $sts = strtoupper(trim($pengajuan->user->status_pegawai ?? ''));

        // Jika bukan PNS atau PPPK, dianggap Tenaga Kontrak
        $statusPegawai = in_array($sts, ['PNS','PPPK']) ? $sts : 'Tenaga Kontrak';
    @endphp

    <p style="font-size:11pt; text-align:justify; margin-bottom:20px;">
        Bahwa yang namanya tersebut di atas bekerja sebagai {{ $statusPegawai }}
        di UPTD RSD dr. H. Soemarno Sosroatmodjo Tanjung Selor
        terhitung sejak {{ \Carbon\Carbon::parse($pengajuan->user->tmt ?? '2019-03-01')->translatedFormat('d F Y') }}
        sampai dengan sekarang. Surat keterangan ini untuk Membuat SIP (Surat Izin Praktek).
    </p>


    <p style="font-size:11pt; margin-bottom:40px;">
        Demikian surat ini dibuat untuk diketahui dan dapat dipergunakan sebagaimana mestinya.
    </p>

    {{-- ====== BLOK TTD – format TTE Bulungan ====== --}}
    <style>
        /* tinggi area bebas boleh disesuaikan; 180 px cukup untuk 4 baris spasi  */
        .tte-block      { position: relative; height: 10px; margin-top: 60px; }
        .tte-tanggal    { position: absolute; top: -60; left: 0; right:60; text-align: right; font-size: 11pt; }
        .tte-barcode    { position: absolute; bottom: 0; left: 230;  font-size: 11pt; }
        .tte-pejabat    { position: absolute; bottom: -15; right: 110; font-size: 11pt; text-align: right; }
    </style>

    <div class="tte-block">
        {{-- Tanggal (tengah) --}}
        <div class="tte-tanggal">
            Tanjung Selor,&nbsp;{{ \Carbon\Carbon::parse($pengajuan->tanggal_pengajuan)->translatedFormat('d F Y') }}
        </div>

        {{-- Simbol # (barcode) – kiri bawah --}}
        <div class="tte-barcode">#</div>

        {{-- Nama pejabat ($) – kanan bawah --}}
        <div class="tte-pejabat"><u>$</u></div>
    </div>



    {{-- ================= FOOTER LEGAL (GAMBAR SAJA) ================= --}}
    <style>
        .footer-legal {
            position: fixed;
            bottom: -1.2cm;          /* sesuaikan jarak dari bawah kertas */
            left: 2cm;              /* sesuai margin @page */
            right: 2cm;
            text-align: center;
        }
        .footer-legal img {
            width: 700%;
            max-width: 700px;
            height: auto;
        }
    </style>

    <div class="footer-legal">
        <img src="{{ public_path('images/footer.png') }}"
            alt="Footer BSrE">
    </div>


</body>
</html>
