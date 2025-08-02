<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>KP4 - {{ $pegawai->name }}</title>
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

    {{-- Kop Surat --}}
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

    <h4 class="center">DAFTAR SUSUNAN KELUARGA (KP4)</h4>

    {{-- Bagian I --}}
    <div class="section-title">I. KETERANGAN PERORANGAN</div>

    <table style="width: 100%; border-collapse: collapse; table-layout: fixed;">
        @php
            $rows = [
                ['a.', 'Nama', $pegawai->name],
                ['b.', 'NIP', $pegawai->nip],
                ['c.', 'Pangkat / Golongan', $pegawai->pangkat],
                ['d.', 'Jabatan', $pegawai->jabatan],
                ['e.', 'Satuan Organisasi', 'Dinas Kesehatan Kab. Bulungan'],
                ['f.', 'Unit Kerja / Instansi', 'UPTD RSD. Dr. H. Soemarno Sosroatmodjo Kabupaten Bulungan'],
                ['g.', 'Tempat / Tgl Lahir', $pegawai->tempat_lahir . ', ' . \Carbon\Carbon::parse($pegawai->tanggal_lahir)->translatedFormat('d F Y')],
                ['h.', 'Jenis Kelamin', $pegawai->jenis_kelamin],
                ['i.', 'Agama', $pegawai->agama],
                ['j.', 'Alamat', $pegawai->alamat],
                ['k.', 'Nomor Telpon', $pegawai->no_hp],
            ];
        @endphp

        @foreach ($rows as [$label, $field, $value])
            <tr>
                <td style="width: 3%; vertical-align: top;"><strong>{{ $label }}</strong></td>
                <td style="width: 30%; vertical-align: top;">{{ $field }}</td>
                <td style="width: 2%; vertical-align: top;">:</td>
                <td style="width: 65%; vertical-align: top;">{{ $value }}</td>
            </tr>
        @endforeach
    </table>

    {{-- Bagian II --}}
    <div class="section-title">II. SUSUNAN KELUARGA</div>

    <strong>a. SUAMI / ISTRI</strong>
    <table class="bordered" style="margin-top: 5px;">
        <thead>
            <tr class="center">
                <th>Nama</th>
                <th>Tempat & Tanggal Lahir</th>
                <th>Tanggal Perkawinan</th>
                <th>Alamat</th>
                <th>Tanda Tangan</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>{{ $pegawai->nama_pasangan }}</td>
                <td>
                    {{ $pegawai->tempat_lahir_pasangan }},
                    {{ \Carbon\Carbon::parse($pegawai->tanggal_lahir_pasangan)->translatedFormat('d F Y') }}
                </td>
                <td>
                    {{ \Carbon\Carbon::parse($pegawai->tanggal_perkawinan)->translatedFormat('d F Y') }}
                </td>
                <td>{{ $pegawai->alamat_pasangan }}</td>
                <td class="signature"></td>
                <td>{{ $pegawai->status_tanggungan }}</td>
            </tr>
        </tbody>
    </table>
    <p class="text-[8px] mt-1 italic">* Kabupaten Kelahiran</p>   
    <strong>b. ANAK</strong>
    <table class="bordered" style="margin-top: 5px;">
        <thead>
            <tr class="center">
                <th>No</th>
                <th>Nama</th>
                <th>Tempat & Tanggal Lahir</th>
                <th>Nama Ayah/Ibu</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($pegawai->anak as $index => $anak)
                <tr>
                    <td class="center">{{ $index + 1 }}</td>
                    <td>{{ $anak->nama }}</td>
                    <td>
                        {{ $anak->tempat_lahir }},
                        {{ $anak->tanggal_lahir ? \Carbon\Carbon::parse($anak->tanggal_lahir)->translatedFormat('d F Y') : '-' }}
                    </td>
                    <td>{{ $pegawai->name }}{{ $pegawai->nama_pasangan ? ' / ' . $pegawai->nama_pasangan : '' }}</td>
                    <td>AK</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="center"><em>Tidak ada data anak</em></td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- Tanda Tangan --}}
    <table style="margin-top: 50px;">
        <tr>
            <td style="width: 50%;">
                Mengetahui,<br>
                Direktur<br><br><br>
                <u>dr. H. Widodo Darmo Sentono, Sp.JP.</u><br>
                NIP. 19760327 200502 1 003
            </td>
            <td style="width: 25%; text-align: left;">
                Tanjung Selor, {{ now()->translatedFormat('d F Y') }}<br>
                Yang Membuat,<br><br><br>
                <u>{{ $pegawai->name }}</u><br>
                NIP. {{ $pegawai->nip }}
            </td>
        </tr>
    </table>

    {{-- Keterangan --}}
    <div style="margin-top: 30px; font-size: 10pt;">
        <strong>* Keterangan:</strong><br>
        <strong>AK</strong>: Anak Kandung<br>
        <strong>AA</strong>: Anak Angkat<br>
        <strong>AT</strong>: Anak Tiri
    </div>

</body>
</html>
