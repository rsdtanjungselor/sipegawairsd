@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
     <h4 class="mb-4 fw-semibold fs-4">Manajemen Sisa Cuti Pegawai</h4>
            <a href="{{ route('cuti.index') }}" class="btn btn-sm btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i> Kembali
            </a>
    </div>

    <table class="table table-bordered table-sm align-middle">
        <thead class="table-light text-center">
            <tr>
                <th rowspan="2">Nama Pegawai</th>
                <th rowspan="2">Status</th>
                <th rowspan="2">Tahun</th>
                <th colspan="1">Hak Cuti</th>
                <th rowspan="2">Sisa Cuti</th>
                <th rowspan="2">Berlaku Sampai</th>
                <th rowspan="2">Aksi</th>
            </tr>
            <tr>
                <th>Jumlah</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $user)
                @php
                    $status = strtolower($user->status_pegawai);
                    $tahunList = $status === 'pns'
                        ? [now()->subYears(2)->year, now()->subYear()->year, now()->year]
                        : [now()->year];
                    $totalCuti = 0;
                @endphp

                <form action="{{ route('cuti.sisa.updateAll', $user->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    @foreach($tahunList as $index => $tahun)
                        @php
                            $cuti = $user->sisaCuti->firstWhere('tahun', $tahun);
                            $jumlah = $cuti->jumlah ?? 12;
                            $diambil = $cuti->diambil ?? 0;
                            $sisa = $jumlah - $diambil;
                            $berlaku = $tahun == now()->year ? 'Tahun berjalan' : 'Akhir ' . ($tahun + 2);
                            $totalCuti += $sisa;
                        @endphp

                        <tr>
                            @if ($index == 0)
                                <td rowspan="{{ count($tahunList) }}">
                                    {{ $user->name }}<br>
                                    <small class="text-muted">{{ $user->nip }}</small>
                                </td>
                                <td rowspan="{{ count($tahunList) }}">{{ strtoupper($user->status_pegawai) }}</td>
                            @endif

                            <td class="text-center">{{ $tahun }}</td>

                            <td class="text-center">
                                <input type="hidden" name="tahun[]" value="{{ $tahun }}">
                                <input type="number" name="jumlah[]" class="form-control form-control-sm text-center" value="{{ $jumlah }}" min="0" style="width: 70px;">
                            </td>

                            <td class="text-center">{{ $sisa }} hari</td>
                            <td class="text-center">{{ $berlaku }}</td>

                            @if ($index == 0)
                                <td rowspan="{{ count($tahunList) }}" class="text-center align-middle">
                                    <button type="submit" class="btn btn-sm btn-primary">Simpan</button>
                                </td>
                            @endif
                        </tr>
                    @endforeach

                    @if (strtolower($user->status_pegawai) === 'pns')
                        <tr class="table-secondary text-center fw-bold">
                            <td colspan="5">Total Sisa Cuti</td>
                            <td colspan="3">{{ $totalCuti }} hari</td>
                        </tr>
                    @endif
                </form>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
