@extends('layouts.app')

@section('content')
<div class="container-fluid">

    <h1 class="h4 mb-3">
        <i class="fas fa-eye me-1"></i> Pratinjau Update Massal
    </h1>

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <form action="{{ route('pegawai.update-massal.commit') }}" method="POST">
        @csrf

        <div class="table-responsive">
            <table class="table table-bordered table-hover small align-middle">
                <thead class="table-light text-center">
                    <tr>
                        <th>ID</th>
                        <th>Nama</th>
                        <th>NIP</th>
                        <th>Pangkat</th>
                        <th>Jabatan</th>
                        <th>Jenis Jabatan</th>
                        <th>TMT</th>
                        <th>Lama Kerja</th>
                        <th>Tempat Lahir</th>
                        <th>Tanggal Lahir</th>
                        <th>Umur</th>
                        <th>Agama</th>
                        <th>JK</th>
                        <th>NIK</th>
                        <th>Status Pegawai</th>
                        <th>Pendidikan</th>
                        <th>Ruangan</th>
                        <th>Pensiun</th>
                        <th>Alamat</th>
                        <th>HP</th>
                        <th>RT</th>
                        <th>RW</th>
                        <th>Kel</th>
                        <th>Kec</th>
                        <th>Kab</th>
                        <th>Prov</th>
                        <th>Perkawinan</th>
                        <th>Nama Pasangan</th>
                        <th>Jml Anak</th>
                        <th>Jml Tanggungan</th>
                        <th>Status Tanggungan</th>
                        <th>Tmp Lahir Pasangan</th>
                        <th>Tgl Lahir Pasangan</th>
                        <th>Tgl Nikah</th>
                        <th>Alamat Pasangan</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($rows as $row)
                        <tr>
                            <td class="text-center">{{ $row['id'] }}</td>
                            <td>{{ $row['name'] }}</td>
                            <td>{{ $row['nip'] }}</td>
                            <td>{{ $row['pangkat'] }}</td>
                            <td>{{ $row['jabatan'] }}</td>
                            <td>{{ $row['jenis_jabatan'] }}</td>
                            <td>{{ $row['tmt'] }}</td>
                            <td>{{ $row['lama_kerja'] }}</td>
                            <td>{{ $row['tempat_lahir'] }}</td>
                            <td>{{ $row['tanggal_lahir'] }}</td>
                            <td>{{ $row['umur'] }}</td>
                            <td>{{ $row['agama'] }}</td>
                            <td>{{ $row['jenis_kelamin'] }}</td>
                            <td>{{ $row['nik'] }}</td>
                            <td>{{ $row['status_pegawai'] }}</td>
                            <td>{{ $row['pendidikan_terakhir'] }}</td>
                            <td>{{ $row['ruangan'] }}</td>
                            <td>{{ $row['keterangan_pensiun'] }}</td>
                            <td>{{ $row['alamat'] }}</td>
                            <td>{{ $row['no_hp'] }}</td>
                            <td>{{ $row['alamat_rt'] }}</td>
                            <td>{{ $row['alamat_rw'] }}</td>
                            <td>{{ $row['alamat_kel'] }}</td>
                            <td>{{ $row['alamat_kec'] }}</td>
                            <td>{{ $row['alamat_kab'] }}</td>
                            <td>{{ $row['alamat_prov'] }}</td>
                            <td>{{ $row['status_perkawinan'] }}</td>
                            <td>{{ $row['nama_pasangan'] }}</td>
                            <td>{{ $row['jumlah_anak'] }}</td>
                            <td>{{ $row['jumlah_tanggungan'] }}</td>
                            <td>{{ $row['status_tanggungan'] }}</td>
                            <td>{{ $row['tempat_lahir_pasangan'] }}</td>
                            <td>{{ $row['tanggal_lahir_pasangan'] }}</td>
                            <td>{{ $row['tanggal_perkawinan'] }}</td>
                            <td>{{ $row['alamat_pasangan'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-between mt-4">
            <a href="{{ route('pegawai.update-massal.form') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i> Batal
            </a>

            <button class="btn btn-success">
                <i class="fas fa-check me-1"></i> Commit Update
            </button>
        </div>
    </form>

</div>
@endsection
