@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <!-- Heading -->

    <!-- Card -->
    <div class="card shadow mb-4">
        <div class="card-header py-3 bg-primary text-white d-flex justify-content-between align-items-center flex-wrap">
            <h6 class="m-0 font-weight-bold">Data Pegawai RSD</h6>
            @role('Admin')
            <div class="d-flex gap-2 flex-wrap">
                <a href="{{ route('pegawai.update-massal.form') }}" class="btn btn-sm btn-warning text-white shadow-sm">
                    <i class="fas fa-file-upload fa-sm text-white-50"></i> Update Massal
                </a>
                <a href="{{ route('pegawai.create') }}" class="btn btn-sm btn-light text-primary shadow-sm">
                    <i class="fas fa-user-plus fa-sm text-primary-50"></i> Tambah Pegawai
                </a>
            </div>
            @endrole
        </div>

        <div class="card-body">

            <!-- Keterangan -->
            <p class="mb-4 text-muted">
                Berikut adalah daftar seluruh pegawai terdaftar di sistem. Gunakan filter untuk menyaring data.
            </p>

           <!-- Filter Form -->
            <form action="{{ route('pegawai.index') }}" method="GET" class="row gx-3 gy-3 align-items-end mb-4">

            <!-- 🔍 Pencarian -->
            <div class="col-lg-5 col-md-12">
                <label class="form-label fw-semibold text-dark">🔍 Cari Nama / NIP / Jabatan / Ruangan</label>
                <input type="text" name="search" class="form-control shadow-sm" placeholder="Contoh: Ani / 1981 / Perawat" value="{{ request('search') }}">
            </div>

            <!-- 🏷️ Status Pegawai -->
            <div class="col-lg-3 col-md-6">
                <label class="form-label fw-semibold text-dark">🏷️ Status Pegawai</label>
                <select name="status" class="form-select shadow-sm">
                    <option value="">-- Semua Status --</option>
                    @foreach(['PNS', 'PPPK', 'TK APBD', 'TK BLUD', 'PENSIUN', 'KELUAR', 'MENINGGAL DUNIA'] as $stat)
                        <option value="{{ $stat }}" {{ request('status') == $stat ? 'selected' : '' }}>{{ $stat }}</option>
                    @endforeach
                </select>
            </div>

            <!-- ⏳ Lama Kerja -->
            <div class="col-lg-4 col-md-6">
                <label class="form-label fw-semibold text-dark">⏳ Lama Kerja</label>
                <select name="lama_kerja" class="form-select shadow-sm">
                    <option value="">-- Semua --</option>
                    @foreach ($lamaKerjaOptions as $lama)
                        <option value="{{ $lama }}" {{ request('lama_kerja') == $lama ? 'selected' : '' }}>
                            {{ $lama }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- 📆 TMT -->
            @php use Carbon\Carbon; @endphp
            <div class="col-6">
                <label class="form-label fw-semibold text-dark">📆 Filter TMT (Tahun/Bulan/Tanggal)</label>
                <select name="tmt" class="form-select shadow-sm">
                    <option value="">-- Semua TMT --</option>
                    @foreach ($tmtData as $tahun => $bulans)
                        <optgroup label="{{ $tahun }}">
                            @foreach ($bulans as $bulan => $tanggalList)
                                @foreach ($tanggalList as $tanggal)
                                    @php
                                        $fullDate = Carbon::createFromDate($tahun, $bulan, $tanggal)->format('Y-m-d');
                                        $label = Carbon::createFromDate($tahun, $bulan, $tanggal)->translatedFormat('d F Y');
                                    @endphp
                                    <option value="{{ $fullDate }}" {{ request('tmt') == $fullDate ? 'selected' : '' }}>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            @endforeach
                        </optgroup>
                    @endforeach
                </select>
            </div>

            <!-- Tombol -->
            
           


            <div class="col-6 d-flex justify-content-end mt-3 flex-wrap gap-2">
                <div>
                    <button type="submit" class="btn btn-primary shadow rounded-pill px-4">
                        <i class="fas fa-search me-1"></i> Filter
                    </button>
                </div>
                <div>
                    <a href="{{ route('pegawai.index') }}" class="btn btn-outline-secondary shadow rounded-pill px-4">
                        <i class="fas fa-times me-1"></i> Reset
                    </a>
                </div>
                <div>
                    <a href="{{ route('pegawai.export', request()->query()) }}" class="btn btn-success shadow rounded-pill px-4">
                        <i class="fas fa-file-excel me-1"></i> Export Excel
                    </a>
                </div>
            </div>


            </form>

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
            .btn {
                transition: all 0.2s ease-in-out;
            }
            .btn:hover {
                transform: translateY(-2px);
                box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            }


            /* ▼ ukuran semua sel tabel daftar pegawai */
            .table-daftar-pegawai td,
            .table-daftar-pegawai th {
                font-size: .80rem;   /* ≈ 13 px ‑ ubah sesuka Anda */
            }

            </style>

            <!-- Tabel -->
            <div class="table-responsive">
                <table class="table table-hover table-striped align-middle shadow-sm rounded table-daftar-pegawai">
                    <thead class="bg-light text-dark">
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>NIP / NRTK</th>
                            <th>Pangkat / Gol. Ruang</th>
                            <th>Jabatan</th>
                            <th>Ruangan</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($pegawais as $pegawai)
                        <tr>
                            <td>{{ ($pegawais->currentPage() - 1) * $pegawais->perPage() + $loop->iteration }}</td>
                            <td class="d-flex align-items-center">
                                <img src="{{ $pegawai->foto ? asset('storage/' . $pegawai->foto) : asset('images/default-user.png') }}" class="rounded-circle me-2" style="width: 40px; height: 40px; object-fit: cover;">
                                <span>{{ $pegawai->name }}</span>
                            </td>
                            <td>{{ $pegawai->nip ?? '-' }}</td>
                            <td>{{ $pegawai->pangkat ?? '-' }}</td>
                            <td>{{ $pegawai->jabatan ?? '-' }}</td>
                            <td>{{ $pegawai->ruangan ?? '-' }}</td>
                            <td>
                                @php
                                    $status = $pegawai->status_pegawai;
                                    $badgeClass = match($status) {
                                        'PNS' => 'badge bg-success-subtle text-success',
                                        'PPPK' => 'badge bg-primary-subtle text-primary',
                                        'TK APBD' => 'badge bg-info-subtle text-info',
                                        'TK BLUD' => 'badge bg-warning-subtle text-warning',
                                        'PENSIUN' => 'badge bg-secondary-subtle text-secondary',
                                        'KELUAR' => 'badge bg-dark-subtle text-dark',
                                        'MENINGGAL DUNIA' => 'badge bg-danger-subtle text-danger',
                                        default => 'badge bg-light text-dark'
                                    };

                                @endphp
                                <span class="badge {{ $badgeClass }}">{{ $status ?? '-' }}</span>
                            </td>
                            <td>
                                <a href="{{ route('pegawai.show', $pegawai->id) }}" class="btn btn-sm btn-info text-white mb-1"><i class="fas fa-eye"></i></a>
                                @role('Admin')
                                    <a href="{{ route('pegawai.edit', $pegawai->id) }}" class="btn btn-sm btn-warning text-white mb-1"><i class="fas fa-edit"></i></a>
                                    <form action="{{ route('pegawai.destroy', $pegawai->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus pegawai ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger text-white mb-1"><i class="fas fa-trash-alt"></i></button>
                                    </form>
                                @endrole
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

          <!-- Pagination -->
            <div class="mt-4 d-flex flex-wrap justify-content-between align-items-center">
                <div class="small text-muted mb-2">
                    Menampilkan {{ $pegawais->firstItem() }} – {{ $pegawais->lastItem() }} dari {{ $pegawais->total() }} pegawai
                </div>
                <div class="mb-2">
                    {{ $pegawais->links() }}
                </div>
            </div>


        </div>
    </div>
</div>
@endsection
