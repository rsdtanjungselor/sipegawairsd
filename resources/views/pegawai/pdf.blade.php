<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Profil Pegawai - {{ $pegawai->name }}</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            margin: 30px;
        }
        .header {
            text-align: center;
            margin-bottom: 25px;
        }
        .header h2 {
            margin: 0;
            font-size: 18px;
            font-weight: bold;
        }
        .section-title {
            background-color: #f0f0f0;
            font-weight: bold;
            padding: 6px;
            margin-top: 25px;
            margin-bottom: 8px;
            border-left: 4px solid #007bff;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }
        th, td {
            border: 1px solid #000;
            padding: 6px 8px;
            text-align: left;
        }
        th {
            background-color: #f9f9f9;
        }
        .no-border td {
            border: none !important;
            padding: 2px 4px;
        }
    </style>
</head>
<body>

    <!-- Header Instansi -->
    <div class="header">
        {{-- Bisa tambahkan logo pakai <img> di sini jika mau --}}
        <h2>PROFIL PEGAWAI</h2>
        <p>RSD dr. H. Soemarno Sosroatmodjo Tanjung Selor</p>
        <hr>
    </div>

    <!-- Data Diri -->
    <div class="section-title">📌 Data Diri Pegawai</div>
    <table>
        <tr><th>Nama Lengkap</th><td>{{ $pegawai->name }}</td></tr>
        <tr><th>NIP / NRTK</th><td>{{ $pegawai->nip }}</td></tr>
        <tr><th>Tempat, Tanggal Lahir</th><td>{{ $pegawai->tempat_lahir }}, {{ \Carbon\Carbon::parse($pegawai->tanggal_lahir)->translatedFormat('d F Y') }}</td></tr>
        <tr><th>Jenis Kelamin</th><td>{{ $pegawai->jenis_kelamin }}</td></tr>
        <tr><th>Agama</th><td>{{ $pegawai->agama }}</td></tr>
        <tr><th>Status Perkawinan</th><td>{{ $pegawai->status_perkawinan }}</td></tr>
        <tr><th>Status Pegawai</th><td>{{ $pegawai->status_pegawai }}</td></tr>
        <tr><th>Pangkat / Gol. Ruang</th><td>{{ $pegawai->pangkat }}</td></tr>
        <tr><th>Jabatan</th><td>{{ $pegawai->jabatan }}</td></tr>
        <tr><th>TMT</th><td>{{ $pegawai->tmt ? \Carbon\Carbon::parse($pegawai->tmt)->translatedFormat('d F Y') : '-' }}</td></tr>
        <tr><th>Umur</th><td>{{ $pegawai->umur }} tahun</td></tr>
        <tr><th>Lama Kerja</th><td>{{ $pegawai->lama_kerja }}</td></tr>
        <tr><th>Ruangan</th><td>{{ $pegawai->ruangan }}</td></tr>
        <tr><th>NIK</th><td>{{ $pegawai->nik }}</td></tr>
        <tr>
            <th>Alamat Lengkap</th>
            <td>
                {{ $pegawai->alamat }},
                RT {{ $pegawai->alamat_rt }}/RW {{ $pegawai->alamat_rw }},
                Kel. {{ $pegawai->alamat_kel }}, Kec. {{ $pegawai->alamat_kec }},
                Kab. {{ $pegawai->alamat_kab }}, Prov. {{ $pegawai->alamat_prov }}
            </td>
        </tr>
        <tr><th>No Hp</th><td>{{ $pegawai->no_hp }}</td></tr>
        @if($pegawai->keterangan_pensiun)
        <tr><th>Keterangan Pensiun</th><td>{{ $pegawai->keterangan_pensiun }}</td></tr>
        @endif
    </table>

    <!-- Riwayat Jabatan -->
    @if ($pegawai->riwayatKarier->count())
    <div class="section-title">📁 Riwayat Jabatan</div>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Jabatan</th>
                <th>No. SK</th>
                <th>Tanggal SK</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pegawai->riwayatKarier as $karier)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $karier->jabatan }}</td>
                <td>{{ $karier->no_sk }}</td>
                <td>{{ \Carbon\Carbon::parse($karier->tanggal_sk)->translatedFormat('d F Y') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @endif

    <!-- Riwayat Pendidikan -->
    @if ($pegawai->riwayatPendidikan->count())
    <div class="section-title">🎓 Riwayat Pendidikan</div>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tingkat</th>
                <th>Institusi</th>
                <th>Tahun Lulus</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pegawai->riwayatPendidikan as $pendidikan)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $pendidikan->jenjang }}</td>
                <td>{{ $pendidikan->nama_instansi }}</td>
                <td>{{ $pendidikan->tahun_selesai }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @endif

    <!-- Riwayat Pelatihan -->
    @if ($pegawai->riwayatPelatihan->count())
    <div class="section-title">📝 Riwayat Pelatihan</div>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Pelatihan</th>
                <th>Penyelenggara</th>
                <th>Tahun</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pegawai->riwayatPelatihan as $pelatihan)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $pelatihan->nama }}</td>
                <td>{{ $pelatihan->institusi }}</td>
                <td>{{ $pelatihan->tanggal_selesai }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @endif

</body>
</html>
