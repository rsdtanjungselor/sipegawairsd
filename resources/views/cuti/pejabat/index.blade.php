@extends('layouts.app')

@section('content')
<div class="container">
    <h4 class="mb-3">Daftar Pejabat Mengetahui</h4>


    <div class="d-flex justify-content-between mb-3">
        <a href="{{ route('cuti.pejabat.create') }}" class="btn btn-primary">Tambah Pejabat</a>
        
        <a href="{{ route('cuti.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left me-1"></i> Kembali</a>
    </div>


    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Jabatan</th>
                <th>Pangkat</th>
                <th>NIP</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($data as $item)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td>{{ $item->user->name ?? '-' }}</td>
                    <td>{{ $item->jabatan }}</td>
                    <td>{{ $item->pangkat }}</td>
                    <td>{{ $item->nip }}</td>
                    <td>{{ $item->aktif ? 'Aktif' : 'Tidak Aktif' }}</td>
                    <td>
                        <a href="{{ route('cuti.pejabat.edit', $item->id) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('cuti.pejabat.destroy', $item->id) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
        <style>
            /* Custom styles for a more modern look */
            .form-label {
                font-size: 1.1rem;
            }

            .form-control, .form-select {
                border-radius: 0.5rem;
                transition: border-color 0.3s, box-shadow 0.3s;
            }

            .form-control:focus, .form-select:focus {
                border-color: #007bff;
                box-shadow: 0 0 0.2rem rgba(0, 123, 255, 0.25);
            }

            .btn {
                transition: background-color 0.3s, transform 0.3s;
            }

            .btn:hover {
                transform: translateY(-2px);
            }

            .btn-primary:hover {
                background-color: #0056b3;
            }

            .btn-outline-secondary:hover {
                background-color: #DC2525;
            }

            .btn-success:hover {
                background-color: #218838;
            }

            @media (max-width: 768px) {
                .form-label {
                    font-size: 1rem;
                }

                .btn {
                    width: 100%;
                    margin-bottom: 0.5rem;
                }
            }

            /* ▼ ukuran semua sel tabel daftar pegawai */
            .table-daftar-pegawai td,
            .table-daftar-pegawai th {
                font-size: .80rem;   /* ≈ 13 px ‑ ubah sesuka Anda */
            }

        </style>
@endsection
