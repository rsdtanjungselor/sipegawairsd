@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
     <h5 class="mb-4 fw-semibold fs-4">Verifikasi Pengajuan Cuti</h5>
            <a href="{{ route('cuti.index') }}" class="btn btn-sm btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i> Kembali
            </a>
    </div>
    
    @if ($cutis->count())
        <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Nama Pegawai</th>
                        <th>Jenis Cuti</th>
                        <th>Periode</th>
                        <th>Alasan</th>
                        <th>Bukti Dukung</th>
                        <th>Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    
                    @foreach ($cutis as $index => $cuti)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>
                                <strong>{{ $cuti->user->name }}</strong><br>
                                <small class="text-muted">{{ $cuti->user->nip }}</small>
                            </td>
                            <td>{{ $cuti->jenis_cuti }}</td>
                            <td>
                                {{ \Carbon\Carbon::parse($cuti->tanggal_mulai)->translatedFormat('d F Y') }} -
                                {{ \Carbon\Carbon::parse($cuti->tanggal_selesai)->translatedFormat('d F Y') }}
                            </td>
                            <td>{{ $cuti->alasan }}</td>
                            {{-- Kolom Bukti Dukung --}}
                            <td class="text-center">
                                @if(in_array($cuti->jenis_cuti, ['Cuti Sakit', 'Cuti Karena Alasan Penting', 'Cuti Melahirkan']))
                                    @if ($cuti->file_pendukung)
                                        <a href="{{ asset('storage/' . $cuti->file_pendukung) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-file-alt me-1"></i> Lihat Bukti
                                        </a>
                                    @else
                                        <span class="badge bg-warning text-white">Belum Ada</span>
                                    @endif
                                @else
                                    <span class="text-muted">Tidak Diperlukan</span>
                                @endif
                            </td>

                            <td>
                                <span class="badge bg-{{ $cuti->final_status === 'disetujui' ? 'success text-white' : 'info' }}">
                                    {{ ucfirst($cuti->final_status ?? $cuti->status) }}
                                </span>
                            </td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-2 flex-wrap">
                                    {{-- ✅ Jika role operator dan status awal --}}
                                    @if ($user->hasRole('Operator Cuti') && $cuti->status === 'menunggu-operator')
                                        <form method="POST" action="{{ route('cuti.approve.operator', $cuti->id) }}">
                                            @csrf @method('PATCH')
                                            <button type="submit" class="btn btn-sm btn-primary text-white">
                                                <i class="fas fa-check"></i> Setujui
                                            </button>
                                        </form>
                                    @endif

                                    @foreach ($cuti->cutiMengetahuis ?? [] as $cutiMengetahuis)
                                    @if ($cutiMengetahuis->id == auth()->id() && $cutiMengetahuis->pivot->status === 'menunggu')
                                            <form method="POST" action="{{ route('cuti.approve.atasan', [$cuti->id, $cutiMengetahuis->pivot->id]) }}">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="btn btn-sm btn-primary text-white">
                                                    <i class="fas fa-user-check"></i> Setujui
                                                </button>
                                            </form>
                                        @endif
                                    @endforeach

                                    {{-- ❌ Tolak oleh Operator Cuti --}}
                                    @if ($user->hasRole('Operator Cuti') && $cuti->status === 'menunggu-operator')
                                        <form action="{{ route('cuti.tolak', $cuti->id) }}" method="POST" onsubmit="return confirm('Yakin tolak pengajuan ini?')">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-sm btn-danger">
                                                <i class="fas fa-times"></i> Tolak
                                            </button>
                                        </form>
                                    @endif

                                    {{-- ❌ Tolak oleh Pejabat Mengetahui --}}
                                    @foreach ($cuti->cutiMengetahuis ?? [] as $cutiMengetahuis)
                                        @if ($cutiMengetahuis->id == auth()->id() && $cutiMengetahuis->pivot->status === 'menunggu')
                                            <form method="POST" action="{{ route('cuti.tolak.mengetahui', [$cuti->id, $cutiMengetahuis->pivot->id]) }}" onsubmit="return confirm('Yakin menolak pengajuan ini?')">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="btn btn-sm btn-danger">
                                                    <i class="fas fa-user-times"></i> Tolak
                                                </button>
                                            </form>
                                        @endif
                                    @endforeach

                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="alert alert-info">Tidak ada pengajuan cuti untuk diverifikasi saat ini.</div>
    @endif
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
