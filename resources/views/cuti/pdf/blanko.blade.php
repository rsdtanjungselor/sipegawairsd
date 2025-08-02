<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Formulir Permintaan dan Pemberian Cuti</title>
  <style>
    /* Reset & Page Setup */
    body {
      font-family: "Times New Roman", serif;
      font-size: 10px; /* Ukuran font dasar */
      line-height: 1.25; /* leading-tight */
      color: black;
      width: 20cm;
      min-height: 29.7cm;
      margin: 0 auto;
      margin-left: -2cm;
      margin-top: -1.8cm;
      margin-bottom: -1.5cm;
      padding: 1.3cm;
      box-sizing: border-box;
    }

    /* Table Styling */
    table, th, td {
      border: 1px solid black;
      border-collapse: collapse;
    }
    table {
      width: 100%;
      table-layout: fixed;
      margin: 0;
    }
    td, th {
      text-align: left;
      vertical-align: top;
      word-wrap: break-word;
      overflow-wrap: break-word;
      padding: 2px 4px; /* Disesuaikan agar mirip dengan padding Tailwind */
      font-size: inherit;
    }
    th.normal-weight {
      font-weight: normal;
    }
    
    /* Utility Classes */
    .text-center { text-align: center !important; }
    .text-right { text-align: right !important; }
    .font-bold { font-weight: bold; }
    .underline { text-decoration: underline; }
    .align-top { vertical-align: top; }
    .align-bottom { vertical-align: bottom; }
    
    /* --- PERUBAHAN DI SINI --- */
    /* Spacing (nilai diperkecil) */
    .spacer-div { height: 1px; } /* Diubah dari 4px */
    .mb-1 { margin-bottom: 3px; } /* Diubah dari 0.25rem */
    .mb-2 { margin-bottom: 4px; } /* Diubah dari 0.5rem */
    .mb-3 { margin-bottom: 5px; } /* Diubah dari 0.75rem */
    .mb-4 { margin-bottom: 12px; } /* Diubah dari 1rem */
    
    /* Custom Element Styles */
    .form-title {
      text-align: center;
      font-weight: bold;
      text-decoration: underline;
      font-size: 14px;
      margin-bottom: 1rem;
    }
    .table-header {
      font-weight: bold;
      text-align: left;
      padding: 4px 8px; /* py-1 px-2 */
    }
    .checkbox-cell {
      width: 30px;
      text-align: center !important;
      vertical-align: middle;
    }
    .signature-area {
      text-align: center;
      vertical-align: bottom;
      padding-bottom: 0.5rem;
    }
    .signature-space {
      height: 40px; /* Ruang untuk tanda tangan */
      margin-bottom: 0.25rem;
    }
    .notes {
      font-size: 10px;
      line-height: 1.25;
    }
    
    /* Print specific styles */
    @media print {
      body {
        width: 19cm;
        height: 29.7cm;
        margin: 0;
        padding: 0.5cm;
        font-size: 10px;
      }
      @page {
        size: A4;
        margin: 1cm;
      }
    }
  </style>
</head>
<body>

  <div>

  <div style="text-align: right;">
    <div style="display: inline-block; text-align: left;">
    Tanjung Selor, <span>{{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}</span>
      <div style="margin-top: 6px;">
        Kepada<br />
        Yth. Direktur UPTD RSD dr.H. Soemarno Sosroatmodjo Tanjung Selor<br />
        di-<br />
        <strong>Tanjung Selor</strong>
      </div>
    </div>
  </div>
  <div class="mb-4"></div>

    

    <div class="form-title">FORMULIR PERMINTAAN DAN PEMBERIAN CUTI</div>

    <table class="mb-1">
      <colgroup>
        <col style="width: 10%">
        <col style="width: 40%">
        <col style="width: 10%">
        <col style="width: 40%">
      </colgroup>
      <thead>
        <tr>
          <th colspan="4" class="table-header">I. DATA PEGAWAI</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td style="width: 10%">Nama</td>
          <td class="font-bold">{{ $cuti->user->name ?? '' }}</td>
          <td style="width: 10%">{{ in_array($cuti->user->status_pegawai, ['PNS', 'PPPK']) ? 'NIP' : 'NRTK' }}</td>
          <td class="font-bold">{{ in_array($cuti->user->status_pegawai, ['PNS', 'PPPK']) 
                    ? ($cuti->user->nip ?? '') 
                    : ($cuti->user->nip ?? '') }}</td>
        </tr>
        <tr>
          <td>Jabatan</td>
          <td class="font-bold">{{ $cuti->user->jabatan ?? '' }}</td>
          <td>Masa Kerja</td>
          <td class="font-bold">{{ $cuti->user->lama_kerja ?? '-' }}</td>
        </tr>
        <tr>
          <td>Unit Kerja</td>
          <td colspan="3" class="font-bold">UPTD RSD dr.H. Soemarno Sosroatmodjo</td>
        </tr>
      </tbody>
    </table>
    <div class="spacer-div"></div>

    @php
      $jenis = strtolower($cuti->jenis_cuti ?? '');
    @endphp
    <table class="mb-2">
      <colgroup>
        <col style="width: 40%">
        <col style="width: 10%">
        <col style="width: 40%">
        <col style="width: 10%">
      </colgroup>
      <thead>
        <tr>
          <th colspan="4" class="table-header">II. JENIS CUTI YANG DI AMBIL**</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td>
            {!! $jenis == 'cuti tahunan' ? '<strong>1. Cuti Tahunan</strong>' : '1. Cuti Tahunan' !!}
          </td>
          <td class="checkbox-cell">
            @if ($jenis == 'cuti tahunan')
              <img src="{{ public_path('images/centang.png') }}" width="12" height="12" alt="✔">
            @endif
          </td>
          <td>
            {!! $jenis == 'cuti besar' ? '<strong>4. Cuti Besar</strong>' : '4. Cuti Besar' !!}
          </td>
          <td class="checkbox-cell">
            @if ($jenis == 'cuti besar')
              <img src="{{ public_path('images/centang.png') }}" width="12" height="12" alt="✔">
            @endif
          </td>
        </tr>
        <tr>
          <td>
            {!! $jenis == 'cuti sakit' ? '<strong>2. Cuti Sakit</strong>' : '2. Cuti Sakit' !!}
          </td>
          <td class="checkbox-cell">
            @if ($jenis == 'cuti sakit')
              <img src="{{ public_path('images/centang.png') }}" width="12" height="12" alt="✔">
            @endif
          </td>
          <td>
            {!! $jenis == 'cuti melahirkan' ? '<strong>5. Cuti Melahirkan</strong>' : '5. Cuti Melahirkan' !!}
          </td>
          <td class="checkbox-cell">
            @if ($jenis == 'cuti melahirkan')
              <img src="{{ public_path('images/centang.png') }}" width="12" height="12" alt="✔">
            @endif
          </td>
        </tr>
        <tr>
          <td>
            {!! $jenis == 'cuti karena alasan penting' ? '<strong>3. Cuti Karena Alasan Penting</strong>' : '3. Cuti Karena Alasan Penting' !!}
          </td>
          <td class="checkbox-cell">
            @if ($jenis == 'cuti karena alasan penting')
              <img src="{{ public_path('images/centang.png') }}" width="12" height="12" alt="✔">
            @endif
          </td>
          <td>
            {!! $jenis == 'cuti di luar tanggungan negara' ? '<strong>6. Cuti di Luar Tanggungan Negara</strong>' : '6. Cuti diLuar Tanggungan Negara' !!}
          </td>
          <td class="checkbox-cell">
            @if ($jenis == 'cuti diluar tanggungan negara')
              <img src="{{ public_path('images/centang.png') }}" width="12" height="12" alt="✔">
            @endif
          </td>
        </tr>
      </tbody>

    </table>
    <div class="spacer-div"></div>

    <table class="mb-2">
      <thead>
        <tr>
          <th class="table-header">III. ALASAN CUTI</th>
        </tr>
      </thead>
      <tbody>
      @php
          $status = $cuti->user->status_pegawai;
      @endphp

      @if ($status === 'PNS')
          <tr>
              <td style="text-align: center; padding: 4px 6px;">
                  Hak Setiap PNS Sesuai Dengan PP No.24 Tahun 2017 dan Perka BKN
              </td>
          </tr>
      @elseif ($status === 'PPPK')
          <tr>
              <td style="text-align: center; padding: 4px 6px;">
                  Hak Setiap PPPK PP No. 49 Tahun 2018 tentang Manajemen PPPK serta peraturan pelaksana lainnya
              </td>
          </tr>
      @elseif (in_array($status, ['TK BLUD', 'TK APBD']))
          <tr>
              <td style="text-align: center; padding: 4px 6px;">
                  Hak Setiap PTT Sesuai Dengan Peraturan Direktur No.93 Tahun 2023
              </td>
          </tr>
      @endif

      </tbody>
    </table>
    <div class="spacer-div"></div>

    <table class="mb-3">
      <thead>
        <tr>
          <th colspan="6" class="table-header">IV. LAMANYA CUTI</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td style="width:15%;" class="text-center">Selama ( <strong>{{ $cuti->lama_hari ?? '-' }}</strong> )</td>
          <td style="width:20%; text-align:center">
            Hari/<del>Bulan</del>/<del>Tahun</del>
          </td>

          <td style="width:20%;" class="text-center">Mulai Tanggal</td>
          <td style="width:25%;" class="text-center"> <strong>{{ $cuti->tanggal_mulai ? \Carbon\Carbon::parse($cuti->tanggal_mulai)->translatedFormat('d F Y') : '-' }}</strong></td>
          <td style="width:5%;" class="text-center">s/d</td>
          <td style="width:25%;" class="text-center"><strong>{{ $cuti->tanggal_selesai ? \Carbon\Carbon::parse($cuti->tanggal_selesai)->translatedFormat('d F Y') : '-' }}</strong></td>
        </tr>
      </tbody>
    </table>
    <div class="spacer-div"></div>
    
    <table class="mb-3">
      <colgroup>
        <col style="width: 25%">
        <col style="width: 10%">
        <col style="width: 15%">
        <col style="width: 40%">
        <col style="width: 10%">
      </colgroup>
      <thead>
        <tr>
          <th colspan="5" class="table-header">V. CATATAN CUTI</th>
        </tr>
        <tr>
          <th colspan="2" class="normal-weight">1. Cuti Tahunan</th>
          <th class="normal-weight"></th>
          <th class="normal-weight">2. Cuti Sakit</th>
          <th></th>
        </tr>
        <tr>
          <th class="font-bold" style="width: 10%">Tahun</th>
          <th class="font-bold" style="width: 10%">Sisa</th>
          <th class="font-bold" style="width: 20%">Keterangan</th>
          <th class="normal-weight">3. Cuti Karena Alasan Penting</th>
          <th></th>
        </tr>
      </thead>
      <tbody>
      @php
          $tahunSekarang = \Carbon\Carbon::now()->year;
          $sisaN = $sisaCuti->where('tahun', $tahunSekarang)->first();
          $sisaN1 = $sisaCuti->where('tahun', $tahunSekarang - 1)->first();
          $sisaN2 = $sisaCuti->where('tahun', $tahunSekarang - 2)->first();
      @endphp

      <tr>
          <td>N-2</td>
          <td><strong>{{ $sisaN2->jumlah ?? '-' }} hari</strong></td>
          <td></td>
          <td>4. Cuti Besar</td>
          <td></td>
      </tr>
      <tr>
          <td>N-1</td>
          <td><strong>{{ $sisaN1->jumlah ?? '-' }} hari</strong></td>
          <td></td>
          <td>5. Cuti Melahirkan</td>
          <td></td>
      </tr>
      <tr>
          <td>N</td>
          <td><strong>{{ $sisaN->jumlah ?? '-' }} hari</strong></td>
          <td></td>
          <td>6. Cuti di Luar Tanggungan Negara</td>
          <td></td>
      </tr>

      </tbody>
    </table>
    <div class="spacer-div"></div>

    <table class="mb-3">
      <colgroup>
        <col style="width: 25%">
        <col style="width: 25%">
        <col style="width: 25%">
        <col style="width: 25%">
      </colgroup>
      <thead>
        <tr>
          <th colspan="2" class="text-left" >VI. ALAMAT SELAMA MENJALANKAN CUTI</th>
          <th class="text-center">TELP/HANDPHONE (HP)</th>
          <th class="text-left" style="font-size: 12px"></th>
        </tr>
      </thead>
      <tbody>
        <tr style="height: 100px;">
          <td colspan="2" style="font-size: 14px"><strong>{{ $cuti->alamat }}</strong></td>
          <td style="font-size: 12px; text-align: center; vertical-align: middle;"><strong>{{ $cuti->user->no_hp ?? '-' }}</strong></td>
          <td class="signature-area">
            <div>Hormat Saya,</div>
            <div class="signature-space"></div>
            <div class="font-bold underline">{{ $cuti->user->name ?? '' }}</div>
            <div>{{ in_array($cuti->user->status_pegawai, ['PNS', 'PPPK']) ? 'NIP' : 'NRTK' }}. {{ in_array($cuti->user->status_pegawai, ['PNS', 'PPPK']) 
                    ? ($cuti->user->nip ?? '') 
                    : ($cuti->user->nip ?? '') }}</div>
          </td>
        </tr>
      </tbody>
    </table>
    <div class="spacer-div"></div>

    <table class="mb-3">
      <colgroup>
        <col style="width: 25%">
        <col style="width: 25%">
        <col style="width: 25%">
        <col style="width: 25%">
      </colgroup>
      <thead>
        <tr>
          <th colspan="4" class="table-header">VII. PERTIMBANGAN ATASAN LANGSUNG****</th>
        </tr>
        <tr>
          <th class="text-center">DISETUJUI****</th>
          <th class="text-center">PERUBAHAN****</th>
          <th class="text-center">DITANGGUHKAN****</th>
          <th class="text-center">TIDAK DISETUJUI****</th>
        </tr>
        <tr>
          <th class="text-center" style="height: 12px;"></th>
          <th class="text-center"></th>
          <th class="text-center"></th>
          <th class="text-center"> </th>
        </tr>
      </thead>
      <tbody>
        <tr style="height: 100px;">
          <td></td>
          <td></td>
          <td></td>
          <div class="text-center">
              <div>{{ $atasanLangsungJabatan ?? '-' }}</div>
              <div style="height: 60px;"></div>
              <div class="font-bold underline">{{ $atasanLangsungUser->name ?? '-' }}</div>
              <div>NIP. {{ $atasanLangsungUser->nip ?? '-' }}</div>
          </div>

        </tr>
      </tbody>
    </table>
    <div class="spacer-div"></div>

    <table class="mb-4">
      <colgroup>
        <col style="width: 25%">
        <col style="width: 25%">
        <col style="width: 25%">
        <col style="width: 25%">
      </colgroup>
      <thead>
        <tr>
          <th colspan="4" class="table-header">VIII. KEPUTUSAN PEJABAT YANG BERWENANG MEMBERIKAN CUTI****</th>
        </tr>
        <tr>
          <th class="text-center">DISETUJUI****</th>
          <th class="text-center">PERUBAHAN****</th>
          <th class="text-center">DITANGGUHKAN****</th>
          <th class="text-center">TIDAK DISETUJUI****</th>
        </tr>
        <tr>
          <th class="text-center" style="height: 12px;"></th>
          <th class="text-center"></th>
          <th class="text-center"></th>
          <th class="text-center"> </th>
        </tr>
      </thead>
      <tbody>
        <tr style="height: 110px;">
          <td></td>
          <td></td>
          <td></td>
          <div class="text-center">
              <div>{{ $pejabatBerwenangJabatan ?? '-' }}</div>
              <div style="height: 60px;"></div>
              <div class="font-bold underline">{{ $pejabatBerwenangUser->name ?? '-' }}</div>
              <div>{{ $pejabatBerwenangUser->pangkat ?? '-' }}</div>
              <div>NIP. {{ $pejabatBerwenangUser->nip ?? '-' }}</div>
          </div>

        </tr>
      </tbody>
    </table>
    
    <div class="notes">
      Catatan:<br>
      * Pilih salah satu cuti yang diperlukan<br>
      ** Pilih salah satu dengan memberikan centang<br>
      *** Diisi oleh pejabat yang menangani bidang kepegawaian sebelum PNS mengajukan cuti<br>
      **** Diberi tanda centang dan alasannya  
      <img src="{{ public_path('images/centang.png') }}" width="8" height="8" alt="✔">
      <br><br>

      N = Cuti tahunan berjalan<br>
      N-1 = Sisa cuti 1 tahun sebelumnya<br>
      N-2 = sisa cuti 2 tahun sebelumnya
    </div>

  </div>

</body>
</html>