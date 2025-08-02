@extends('layouts.app')
@section('content')

    @push('styles')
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
    <style>
        /* Filter form style */
        form .form-select, form .btn {
            border-radius: 0.5rem;
            font-size: 0.9rem;
            box-shadow: 0 1px 2px rgba(0,0,0,0.05);
        }

        form label {
            font-weight: 600;
            color: #495057;
            font-size: 0.9rem;
        }

        form .btn i {
            margin-right: 4px;
        }

        /* Table enhancements */
        .table thead th {
            background-color: #f8f9fc;
            font-weight: 600;
            font-size: 0.85rem;
            text-transform: uppercase;
            color: #495057;
        }

        .table td, .table th {
            font-size: 0.85rem;
            vertical-align: middle;
        }

        .table tfoot td {
            background-color: #e9ecef;
            font-weight: bold;
        }

        /* Responsive tweaks */
        @media (max-width: 768px) {
            .table-responsive {
                font-size: 0.8rem;
            }
            form .btn {
                width: 100%;
                margin-bottom: 0.5rem;
            }
        }
    </style>
    @endpush

<div class="container-fluid">

<h1 class="h4 text-gray-800 mb-3"><i class="fas fa-file-alt me-1"></i> Laporan Rekap Pegawai</h1>

{{-- ── Filter Form ───────────────────────────────────────── --}}
<form class="row gx-2 gy-2 mb-4" method="GET">
    <div class="col-md-2">
        <label>Bulan</label>
        <select name="bulan" class="form-select">
            @foreach(range(1,12) as $b)
                <option value="{{ $b }}" {{ $b == $bulan ? 'selected' : '' }}>
                    {{ now()->setMonth($b)->translatedFormat('F') }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="col-md-2">
        <label>Tahun</label>
        <select name="tahun" class="form-select">
            @foreach(range(date('Y')-5, date('Y')+1) as $y)
                <option value="{{ $y }}" {{ $y == $tahun? 'selected':'' }}>{{ $y }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-4">
        <label>Ruangan</label>
        <select name="ruangan" class="form-select">
            <option value="">-- Semua Ruangan --</option>
            @foreach($daftarRuangan as $r)
                <option value="{{ $r }}" {{ $r == $ruang ? 'selected':'' }}>{{ $r }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-4 d-flex align-items-end gap-2">
        <button class="btn btn-primary"><i class="fas fa-search me-1"></i> Tampilkan</button>
        <a href="{{ route('laporan.rekap.excel', request()->query()) }}" class="btn btn-success">
            <i class="fas fa-file-excel me-1"></i> Excel
        </a>
        <a href="{{ route('laporan.rekap.pdf', request()->query()) }}" target="_blank" class="btn btn-danger">
            <i class="fas fa-file-pdf me-1"></i> PDF
        </a>
        {{-- 🔄 RESET FILTER --}}
        <a href="{{ route('laporan.rekap') }}" class="btn btn-outline-secondary">
            <i class="fas fa-sync-alt me-1"></i> Reset
        </a>
    </div>
</form>

{{-- ── Tabel Rekap ─────────────────────────────────────────── --}}
<div class="table-responsive">
<table class="table table-bordered align-middle small">
    <thead class="table-light">
        <tr class="text-center">
            <th rowspan="2">No</th>
            <th rowspan="2">Ruangan</th>
            <th colspan="4">Jumlah</th>
        </tr>
        <tr class="text-center">
            <th>Aktif</th><th>Pensiun</th><th>Keluar</th><th>Masuk</th>
        </tr>
    </thead>
    <tbody>
        @forelse($rekap as $ruangan => $row)
            <tr class="text-center">
                <td>{{ $loop->iteration }}</td>
                <td class="text-start">{{ $ruangan ?? 'Tidak diisi' }}</td>
                <td>{{ $row['aktif'] }}</td>
                <td>{{ $row['pensiun'] }}</td>
                <td>{{ $row['keluar'] }}</td>
                <td>{{ $row['masuk'] }}</td>
            </tr>
        @empty
            <tr><td colspan="6" class="text-center py-3 text-muted">Tidak ada data.</td></tr>
        @endforelse
    </tbody>
    <tfoot class="table-light fw-semibold text-center">
        <tr>
            <td colspan="2">TOTAL</td>
            <td>{{ $total['aktif'] }}</td>
            <td>{{ $total['pensiun'] }}</td>
            <td>{{ $total['keluar'] }}</td>
            <td>{{ $total['masuk'] }}</td>
        </tr>
    </tfoot>
</table>
</div>

</div>
@endsection
