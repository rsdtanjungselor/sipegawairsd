@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <h4 class="mb-3">🧾 Monitoring STR / SIP Tenaga Kesehatan</h4>
    <a href="{{ route('pegawai.show', auth()->id()) }}" class="btn btn-outline-secondary mb-4">
        <i class="fas fa-arrow-left"></i> Kembali ke Profil
    </a>

    {{-- Form Filter --}}
    <form method="GET" action="{{ route('str-sip.index') }}" class="p-4 border rounded shadow-sm bg-light mb-4">
        <div class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label fw-semibold">🔍 Cari Nama / Nomor</label>
                <input type="text" name="search" class="form-control shadow-sm" placeholder="Cari Nama atau Nomor STR/SIP" value="{{ request('search') }}">
            </div>
            <div class="col-md-2">
                <label class="form-label fw-semibold">📄 Jenis Dokumen</label>
                <select name="jenis" class="form-select shadow-sm">
                    <option value="">Semua Jenis</option>
                    <option value="STR" {{ request('jenis') == 'STR' ? 'selected' : '' }}>STR</option>
                    <option value="SIP" {{ request('jenis') == 'SIP' ? 'selected' : '' }}>SIP</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold">📌 Status Masa Berlaku</label>
                <select name="status" class="form-select shadow-sm">
                    <option value="">Semua Status</option>
                    <option value="aktif" {{ request('status') == 'aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="kadaluarsa" {{ request('status') == 'kadaluarsa' ? 'selected' : '' }}>Kadaluarsa &lt; 3 Bulan</option>
                    <option value="seumur_hidup" {{ request('status') == 'seumur_hidup' ? 'selected' : '' }}>Seumur Hidup</option>
                </select>
            </div>
            <div class="col-md-3 d-flex flex-wrap gap-2 justify-content-end">
                <a href="{{ route('str-sip.export', request()->only(['search', 'jenis', 'status'])) }}" class="btn btn-success shadow-sm">
                    <i class="fas fa-file-excel"></i> Export Excel
                </a>
                <button type="submit" class="btn btn-primary shadow-sm">
                    <i class="fas fa-search"></i> Cari
                </button>
                <a href="{{ route('str-sip.index') }}" class="btn btn-outline-secondary shadow-sm">
                    <i class="fas fa-sync-alt"></i>
                </a>
            </div>
        </div>
    </form>

    {{-- ADMIN VIEW --}}
    @if (auth()->user()->hasRole('Admin'))
        <h5 class="mt-4">📄 Daftar STR</h5>
        <div class="table-responsive">
            <table class="table table-bordered table-striped text-center align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>Nama Pegawai</th>
                        <th>Nomor STR</th>
                        <th>Tanggal Terbit</th>
                        <th>Berlaku Sampai</th>
                        <th>File</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($data->where('jenis', 'STR') as $item)
                        <tr>
                            <td>{{ $item->user->name }}</td>
                            <td>{{ $item->nomor }}</td>
                            <td>{{ $item->tanggal_terbit ? \Carbon\Carbon::parse($item->tanggal_terbit)->translatedFormat('d F Y') : '-' }}</td>
                            <td>{{ $item->tanggal_berlaku ? \Carbon\Carbon::parse($item->tanggal_berlaku)->translatedFormat('d F Y') : 'Seumur Hidup' }}</td>
                            <td>
                                @if ($item->file_path)
                                    <a href="{{ asset('storage/' . $item->file_path) }}" target="_blank" class="btn btn-sm btn-outline-primary">Lihat</a>
                                @else
                                    <span class="text-muted">Tidak ada</span>
                                @endif
                            </td>
                            <td>
                                @if (is_null($item->tanggal_berlaku))
                                    <span class="badge bg-info text-white">Seumur Hidup</span>
                                @elseif (\Carbon\Carbon::parse($item->tanggal_berlaku)->lt(now()->addMonths(3)))
                                    <span class="badge bg-danger text-white">Kadaluarsa &lt; 3 Bulan</span>
                                @else
                                    <span class="badge bg-success text-white">Aktif</span>
                                @endif
                            </td>
                            <td class="text-nowrap">
                                <a href="{{ route('str-sip.edit', $item->id) }}" class="btn btn-sm btn-warning">Edit</a>
                                <form action="{{ route('str-sip.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data ini?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-muted text-center">Belum ada data STR</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <h5 class="mt-5">📄 Daftar SIP</h5>
        <div class="table-responsive">
            <table class="table table-bordered table-striped text-center align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>Nama Pegawai</th>
                        <th>Nomor SIP</th>
                        <th>Tanggal Terbit</th>
                        <th>Berlaku Sampai</th>
                        <th>File</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($data->where('jenis', 'SIP') as $item)
                        <tr>
                            <td>{{ $item->user->name }}</td>
                            <td>{{ $item->nomor }}</td>
                            <td>{{ $item->tanggal_terbit ? \Carbon\Carbon::parse($item->tanggal_terbit)->translatedFormat('d F Y') : '-' }}</td>
                            <td>{{ $item->tanggal_berlaku ? \Carbon\Carbon::parse($item->tanggal_berlaku)->translatedFormat('d F Y') : '-' }}</td>
                            <td>
                                @if ($item->file_path)
                                    <a href="{{ asset('storage/' . $item->file_path) }}" target="_blank" class="btn btn-sm btn-outline-primary">Lihat</a>
                                @else
                                    <span class="text-muted">Tidak ada</span>
                                @endif
                            </td>
                            <td>
                                @if (\Carbon\Carbon::parse($item->tanggal_berlaku)->lt(now()->addMonths(3)))
                                    <span class="badge bg-danger text-white">Kadaluarsa &lt; 3 Bulan</span>
                                @else
                                    <span class="badge bg-success text-white">Aktif</span>
                                @endif
                            </td>
                            <td class="text-nowrap">
                                <a href="{{ route('str-sip.edit', $item->id) }}" class="btn btn-sm btn-warning">Edit</a>
                                <form action="{{ route('str-sip.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data ini?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-muted text-center">Belum ada data SIP</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    {{-- PEGAWAI VIEW --}}
    @else
        @php
            $str = $data->firstWhere('jenis', 'STR');
            $sip = $data->firstWhere('jenis', 'SIP');
        @endphp

        {{-- STR Pegawai --}}
        <h5 class="mt-4">📄 Data STR Anda</h5>
        <div class="table-responsive">
            <table class="table table-bordered text-center align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Nomor STR</th>
                        <th>Tanggal Terbit</th>
                        <th>Berlaku Sampai</th>
                        <th>File</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @if ($str)
                        <tr>
                            <td>{{ $str->nomor }}</td>
                            <td>{{ $str->tanggal_terbit ? \Carbon\Carbon::parse($str->tanggal_terbit)->translatedFormat('d F Y') : '-' }}</td>
                            <td>{{ $str->tanggal_berlaku ? \Carbon\Carbon::parse($str->tanggal_berlaku)->translatedFormat('d F Y') : 'Seumur Hidup' }}</td>
                            <td>
                                @if ($str->file_path)
                                    <a href="{{ asset('storage/' . $str->file_path) }}" target="_blank" class="btn btn-sm btn-outline-primary">Lihat</a>
                                @else
                                    <span class="text-muted">Tidak ada</span>
                                @endif
                            </td>
                            <td>
                                @if (is_null($str->tanggal_berlaku))
                                    <span class="badge bg-info text-white">Seumur Hidup</span>
                                @elseif (\Carbon\Carbon::parse($str->tanggal_berlaku)->lt(now()->addMonths(3)))
                                    <span class="badge bg-danger text-white">Kadaluarsa &lt; 3 Bulan</span>
                                @else
                                    <span class="badge bg-success text-white">Aktif</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('str-sip.edit', $str->id) }}" class="btn btn-sm btn-warning">Edit</a>
                            </td>
                        </tr>
                    @else
                        <tr>
                            <td colspan="6" class="text-center text-muted">
                                Belum ada data STR<br>
                                <a href="{{ route('str-sip.create') }}" class="btn btn-sm btn-success mt-2">
                                    <i class="fas fa-plus-circle"></i> Tambah STR
                                </a>
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>

        {{-- SIP Pegawai --}}
        <div class="d-flex justify-content-between align-items-center mt-5 mb-2">
            <h5 class="mb-0">📄 Data SIP Anda</h5>
            <a href="{{ route('pengajuan-sip.index') }}" class="btn btn-sm btn-primary">
                + Ajukan Surat Keterangan SIP
            </a>
        </div>
        <div class="table-responsive">
            <table class="table table-bordered text-center align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Nomor SIP</th>
                        <th>Tanggal Terbit</th>
                        <th>Berlaku Sampai</th>
                        <th>File</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @if ($sip)
                        <tr>
                            <td>{{ $sip->nomor }}</td>
                            <td>{{ $sip->tanggal_terbit ? \Carbon\Carbon::parse($sip->tanggal_terbit)->translatedFormat('d F Y') : '-' }}</td>
                            <td>{{ $sip->tanggal_berlaku ? \Carbon\Carbon::parse($sip->tanggal_berlaku)->translatedFormat('d F Y') : '-' }}</td>
                            <td>
                                @if ($sip->file_path)
                                    <a href="{{ asset('storage/' . $sip->file_path) }}" target="_blank" class="btn btn-sm btn-outline-primary">Lihat</a>
                                @else
                                    <span class="text-muted">Tidak ada</span>
                                @endif
                            </td>
                            <td>
                                @if (\Carbon\Carbon::parse($sip->tanggal_berlaku)->lt(now()->addMonths(3)))
                                    <span class="badge bg-danger text-white">Kadaluarsa &lt; 3 Bulan</span>
                                @else
                                    <span class="badge bg-success text-white">Aktif</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('str-sip.edit', $sip->id) }}" class="btn btn-sm btn-warning">Edit</a>
                            </td>
                        </tr>
                    @else
                        <tr>
                            <td colspan="6" class="text-center text-muted">
                                Belum ada data SIP<br>
                                <a href="{{ route('str-sip.create') }}" class="btn btn-sm btn-success mt-2">
                                    <i class="fas fa-plus-circle"></i> Tambah SIP
                                </a>
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
