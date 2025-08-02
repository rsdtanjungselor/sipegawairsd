@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <h5 class="fw-bold fs-4 text-dark mb-0">
            Daftar Pegawai Mengajukan Cuti
        </h5>
        <div class="d-flex flex-wrap gap-1">
        @role('Admin|Operator Cuti')
            <form action="{{ route('sync.harilibur') }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin sinkronkan hari libur nasional tahun {{ now()->year }}?')">
                @csrf
                <button type="submit" class="btn btn-outline-dark shadow-sm me-0">
                    <i class="fas fa-calendar-day me-1"></i> Sync Hari Libur {{ now()->year }}
                </button>
            </form>
        @endrole

            <a href="{{ route('cuti.create') }}" class="btn btn-success shadow-sm me-0">
                <i class="fas fa-plus-circle me-1"></i> Ajukan Cuti
            </a>

            @hasanyrole('Operator Cuti|Staf Direksi|Kepala|Direktur|Plh|Plt')
                <div class="position-relative">
                    <a href="{{ route('cuti.verifikasi') }}" class="btn btn-primary shadow-sm me-0">
                        <i class="fas fa-check-circle me-1"></i> Verifikasi Pengajuan
                    </a>
                    @if ($jumlahNotifCuti > 0)
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                            {{ $jumlahNotifCuti }}
                            <span class="visually-hidden">pengajuan menunggu</span>
                        </span>
                    @endif
                </div>
            @endhasanyrole


            @role('Admin|Operator Cuti')
                <a href="{{ route('cuti.sisa.index') }}" class="btn btn-warning text-white shadow-sm me-0">
                    <i class="fas fa-user-clock me-1"></i> Sisa Cuti Pegawai
                </a>
            @endrole
            @role('Admin|Operator Cuti')
                <a href="{{ route('cuti.pejabat.index') }}" class="btn btn-secondary text-white shadow-sm me-0">
                <i class="fas fa-briefcase me-1"></i> Pejabat Mengetahui
                </a>
            @endrole
        </div>
        
    </div>
    <form method="GET" action="{{ route('cuti.index') }}" class="row gy-2 gx-3 align-items-end mb-4 shadow-sm p-3 bg-white rounded border">
        <div class="col-md-4">
            <label class="form-label fw-semibold">Cari Nama Pegawai</label>
            <input type="text" name="cari" value="{{ request('cari') }}" class="form-control shadow-sm" placeholder="Contoh: Siti Nurhaliza">
        </div>

        <div class="col-md-2">
            <label class="form-label fw-semibold">Filter Tahun</label>
            <select name="tahun" class="form-select shadow-sm">
                <option value="">-- Semua Tahun --</option>
                @foreach (range(now()->year, now()->year - 3) as $th)
                    <option value="{{ $th }}" {{ request('tahun') == $th ? 'selected' : '' }}>{{ $th }}</option>
                @endforeach
            </select>
        </div>

        <div class="col-md-2">
            <label class="form-label fw-semibold">Filter Bulan</label>
            <select name="bulan" class="form-select shadow-sm">
                <option value="">-- Semua Bulan --</option>
                @foreach(range(1, 12) as $bln)
                    <option value="{{ $bln }}" {{ request('bulan') == $bln ? 'selected' : '' }}>
                        {{ \Carbon\Carbon::create()->month($bln)->translatedFormat('F') }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label fw-semibold">Status Pegawai</label>
            <select name="status_pegawai" class="form-select shadow-sm">
                <option value="">-- Semua Status --</option>
                <option value="PNS" {{ request('status_pegawai') == 'PNS' ? 'selected' : '' }}>PNS</option>
                <option value="PPPK" {{ request('status_pegawai') == 'PPPK' ? 'selected' : '' }}>PPPK</option>
                <option value="PTT" {{ request('status_pegawai') == 'PTT' ? 'selected' : '' }}>PTT</option>
            </select>
        </div>


        <div class="col-md-2 d-grid gap-2">
            <button class="btn btn-primary shadow-sm">
                <i class="fas fa-filter me-1"></i> Filter
            </button>
            <a href="{{ route('cuti.index') }}" class="btn btn-outline-secondary shadow-sm">
                <i class="fas fa-sync-alt me-1"></i> Reset
            </a>
            <a href="{{ route('cuti.cetak', request()->query()) }}" target="_blank" class="btn btn-outline-primary shadow-sm">
                <i class="fas fa-print me-1"></i> Cetak
            </a>
        </div>

    </form>


    @php 
        $uniqueCutis = $cutis->unique('user_id'); 
        $no = 1;
    @endphp

    @if ($uniqueCutis->count())
        <div class="table-responsive rounded shadow-sm">
            <table class="table table-hover table-striped align-middle shadow-sm rounded table-daftar-pegawai">
                <thead class="table-light text-center align-middle">
                    <tr class="text-muted small fw-semibold">
                        <th style="width: 50px;">No</th>
                        <th>Nama Pegawai</th>
                        <th>Jumlah Pengajuan</th>
                        <th>Tanggal Terakhir Cuti</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($uniqueCutis as $cuti)
                        @php
                            $riwayat = $cutis->where('user_id', $cuti->user_id);
                            $terakhir = $riwayat->sortByDesc('tanggal_mulai')->first();
                        @endphp
                        <tr>
                            <td class="text-center">{{ $no++ }}</td>
                            <td>
                                <a href="{{ route('cuti.show.byuser', $cuti->user->id) }}" class="fw-semibold text-decoration-none text-primary">
                                    {{ $cuti->user->name }}
                                    <div class="small text-muted">{{ $cuti->user->nip }}</div>
                                </a>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-primary-subtle text-primary fw-normal shadow-sm">
                                    {{ $riwayat->count() }} pengajuan
                                </span>
                            </td>
                            <td class="text-nowrap text-center">
                                <span class="badge bg-light border text-dark shadow-sm">
                                    {{ \Carbon\Carbon::parse($terakhir->tanggal_mulai)->translatedFormat('d M Y') }}
                                </span>
                                <span class="mx-1 text-muted">s/d</span>
                                <span class="badge bg-light border text-dark shadow-sm">
                                    {{ \Carbon\Carbon::parse($terakhir->tanggal_selesai)->translatedFormat('d M Y') }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="alert alert-info shadow-sm">Belum ada pegawai yang mengajukan cuti.</div>
    @endif
</div>

<style>
     .btn-notif-container {
        position: relative;
        display: inline-block;
    }

    .btn-notif-container .badge {
        font-size: 0.65rem;
        padding: 0.4em 0.5em;
    }
    
    .btn {
        transition: all 0.2s ease-in-out;
    }

    .btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    }

    .table tbody tr:hover {
        background-color: #f9f9f9;
    }

    .table td, .table th {
        vertical-align: middle;
        font-size: 0.9rem;
    }

    .badge {
        font-size: 0.75rem;
        border-radius: 0.5rem;
    }

    @media (max-width: 768px) {
        .btn {
            width: 100%;
            margin-bottom: 0.5rem;
        }

        .table td, .table th {
            font-size: 0.8rem;
        }
    }
</style>
@endsection
