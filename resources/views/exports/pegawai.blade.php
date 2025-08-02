<table>
    <thead>
        <tr>
            <th>Nama</th>
            <th>NIP</th>
            <th>Pangkat / Gol. Ruang</th>
            <th>Jabatan</th>
            <th>TMT</th>
            <th>Lama Kerja</th>
            <th>Tempat Lahir</th>
            <th>Tanggal Lahir</th>
            <th>Umur</th>
            <th>Agama</th>
            <th>Jenis Kelamin</th>
            <th>NIK</th>
            <th>Status Pegawai</th>
            <th>Pendidikan Terakhir</th>
            <th>Ruangan</th>
            <th>Keterangan Pensiun</th>
            <th>Alamat Lengkap</th>
            <th>Status Perkawinan</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($pegawais as $pegawai)
            <tr>
                <td>{{ $pegawai->name }}</td>
                <td>{{ $pegawai->nip }}</td>
                <td>{{ $pegawai->pangkat }}</td>
                <td>{{ $pegawai->jabatan }}</td>
                <td>{{ $pegawai->tmt }}</td>
                <td>{{ $pegawai->lama_kerja }}</td>
                <td>{{ $pegawai->tempat_lahir }}</td>
                <td>{{ $pegawai->tanggal_lahir }}</td>
                <td>{{ $pegawai->umur }}</td>
                <td>{{ $pegawai->agama }}</td>
                <td>{{ $pegawai->jenis_kelamin }}</td>
                <td>'{{ $pegawai->nik }}</td>
                <td>{{ $pegawai->status_pegawai }}</td>
                <td>{{ $pegawai->pendidikan_terakhir }}</td>
                <td>{{ $pegawai->ruangan }}</td>
                <td>{{ $pegawai->keterangan_pensiun }}</td>
                <td>
                    {{ $pegawai->alamat }},
                    RT {{ $pegawai->alamat_rt }}/RW {{ $pegawai->alamat_rw }},
                    Kel. {{ $pegawai->alamat_kel }},
                    Kec. {{ $pegawai->alamat_kec }},
                    {{ $pegawai->alamat_kab }},
                    {{ $pegawai->alamat_prov }}
                </td>
                <td>{{ $pegawai->status_perkawinan }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
