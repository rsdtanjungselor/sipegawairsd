@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <h4 class="mb-4">📝 Daftar Pengajuan Surat Keterangan SIP</h4>

    {{-- =============  SEARCH & FILTER BAR  ============= --}}
    <form method="GET" action="{{ route('pengajuan-sip.index') }}"
        class="row gy-2 gx-3 align-items-end mb-4 bg-light p-3 border rounded shadow-sm">

        <div class="col-md-4">
            <label class="form-label fw-semibold">🔍 Cari Nama</label>
            <input name="q" value="{{ request('q') }}" class="form-control shadow-sm"
                placeholder="Cari nama, STR, tempat praktik…">
        </div>

        <div class="col-md-3">
            <label class="form-label fw-semibold">📌 Status Pengajuan</label>
            <select name="status" class="form-select shadow-sm">
                <option value="">‒ Semua Status ‒</option>
                @foreach(['menunggu','disetujui','selesai','ditolak'] as $s)
                    <option value="{{ $s }}" @selected(request('status')==$s)>
                        {{ ucfirst($s) }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-3">
            <label class="form-label fw-semibold">📆 Rentang Bulan</label>
            <input type="month" name="tanggal_sampai" value="{{ request('tanggal_sampai') }}"
                class="form-control shadow-sm">
        </div>

        <div class="col-md-2 d-flex gap-2">
            <button class="btn btn-primary shadow-sm w-100">
                <i class="fas fa-search"></i> Filter
            </button>
            <a href="{{ route('pengajuan-sip.index') }}"
            class="btn btn-outline-secondary shadow-sm w-100">
            Reset
            </a>
        </div>
    </form>
    {{-- ===========  END SEARCH & FILTER BAR  ============ --}}

    @php
    $blocked = $pengajuan
        ->where('user_id', auth()->id())
        ->contains(fn ($row) => $row->status == 'menunggu' || ($row->status == 'disetujui' && !$row->file_sip));
    @endphp

    <div class="d-flex flex-wrap gap-2 mb-4">
        @if($blocked)
            <button class="btn btn-secondary" disabled>
                <i class="fas fa-plus-circle"></i> Ajukan Surat Keterangan SIP Baru
            </button>
        @else
            <a href="{{ route('pengajuan-sip.create') }}" class="btn btn-primary shadow-sm">
                <i class="fas fa-plus-circle"></i> Ajukan Surat Keterangan SIP Baru
            </a>
        @endif

        <a href="{{ route('str-sip.index') }}" class="btn btn-outline-secondary shadow-sm">
            <i class="fas fa-arrow-left"></i> Kembali ke Data STR/SIP
        </a>
    </div>

    <div class="card shadow">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">
                @role('Admin')
                    📋 Daftar Pengajuan
                @else
                    📋 Pengajuan Anda
                @endrole
            </h5>

        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>STR</th>
                            <th>Tempat Praktik</th>
                            <th>Status</th>
                            <th>Tgl Pengajuan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pengajuan as $index => $p)
                        @php
                            $displayStatus = ($p->status === 'disetujui' && $p->file_sip) ? 'selesai' : $p->status;
                        @endphp
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $p->user->name ?? '-' }}</td>
                            <td>{{ $p->nomor_str }}</td>
                            <td>{{ $p->tempat_praktik }}</td>

                            <td>
                                <span class="badge bg-{{ 
                                    $displayStatus == 'selesai'      ? 'success text-white' :
                                    ($displayStatus == 'disetujui'   ? 'info text-white'    :
                                    ($displayStatus == 'ditolak'     ? 'danger text-white'  : 'warning text-white'))
                                }}">
                                    {{ ucfirst($displayStatus) }}
                                </span>
                                @if($p->catatan_admin)
                                    <br><small class="text-muted">{{ $p->catatan_admin }}</small>
                                @endif
                            </td>

                            <td>{{ \Carbon\Carbon::parse($p->tanggal_pengajuan)->format('d-m-Y') }}</td>
                            <td>
                                {{-- ADMIN --}}
                                @role('Admin')
                                    @if($p->status == 'menunggu')
                                        <form action="{{ route('pengajuan-sip.approve', $p->id) }}" method="POST" class="d-inline">
                                            @csrf @method('PATCH')
                                            <button class="btn btn-success btn-sm" data-toggle="tooltip" data-placement="top" title="Setujui pengajuan">
                                                <i class="fas fa-check"></i> Setujui
                                            </button>
                                        </form>
                                        <form action="{{ route('pengajuan-sip.reject', $p->id) }}" method="POST" class="d-inline">
                                            @csrf @method('PATCH')
                                            <input name="catatan_admin" placeholder="Alasan" required class="form-control form-control-sm d-inline" style="width: auto;">
                                            <button class="btn btn-danger btn-sm" data-toggle="tooltip" data-placement="top" title="Tolak pengajuan">
                                                <i class="fas fa-times"></i> Tolak
                                            </button>
                                        </form>
                                    @elseif($p->status == 'disetujui' && !$p->file_sip)
                                    {{-- =====================  DOWNLOAD TEMPLATE + INPUT NO  ===================== --}}
                                    @php
                                        $last = \App\Models\PengajuanSIP::whereMonth('tanggal_pengajuan', now())
                                            ->whereYear('tanggal_pengajuan', now())
                                            ->whereNotNull('nomor_surat')
                                            ->orderByDesc('nomor_surat')
                                            ->value('nomor_surat');

                                        $autoNo = str_pad(((int) $last) + 1, 3, '0', STR_PAD_LEFT);
                                    @endphp

                                    <form action="{{ route('pengajuan-sip.template.download', $p->id) }}"
                                        method="POST" target="_blank" class="d-inline align-items-center">
                                        @csrf
                                        <input type="hidden" name="auto_nomor" value="{{ $autoNo }}">

                                        <input name="nomor_surat"
                                            class="form-control form-control-sm d-inline me-1"
                                            style="width:75px;"
                                            placeholder="{{ $autoNo }}"
                                            value="{{ $p->nomor_surat }}"
                                            title="Nomor urut (opsional)">

                                        <button class="btn btn-info btn-sm mb-1" formtarget="_blank" title="Download template SIP">
                                            <i class="fas fa-download text-white"></i> Template
                                        </button>
                                    </form>

                                    {{-- ⌫  TOMBOL HAPUS – SELALU ADA UNTUK ADMIN  --}}
                                    <form  action="{{ route('pengajuan-sip.destroy', $p->id) }}"   {{-- ← pastikan route destroy sudah ada --}}
                                        method="POST"
                                        class="d-inline"
                                        onsubmit="return confirm('Yakin ingin menghapus pengajuan ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-outline-danger btn-sm" data-bs-toggle="tooltip"
                                                data-bs-placement="top" title="Hapus pengajuan">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </form>

                                    {{-- ===== form upload TTE muncul hanya jika template sudah di‑download ===== --}}
                                    @if($p->template_downloaded_at && !$p->file_sip)
                                        <form action="{{ route('pengajuan-sip.terbit', $p->id) }}"
                                            method="POST" enctype="multipart/form-data" class="d-inline ms-2">
                                            @csrf
                                            <input type="file" name="file_sip" accept="application/pdf" required
                                                class="form-control form-control-sm d-inline" style="width:180px;">
                                            <button class="btn btn-primary btn-sm" title="Terbitkan SIP">
                                                <i class="fas fa-paper-plane"></i> Terbitkan
                                            </button>
                                        </form>
                                    @endif


                                    @endif
                                @endrole

                                {{-- Pegawai & Admin --}}
                                @if($p->file_sip)
                                    <a href="{{ asset('storage/'.$p->file_sip) }}" target="_blank"
                                       class="btn btn-outline-primary btn-sm" data-toggle="tooltip" data-placement="top" title="Download SIP">
                                       <i class="fas fa-file-download"></i> Download SIP
                                    </a>
                                @elseif($p->status == 'disetujui')
                                    <span class="text-muted">Menunggu surat terbit</span>
                                @elseif($p->status == 'selesai')
                                    <span class="text-muted">Silakan ambil di TU</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    $(function () {
        $('[data-toggle="tooltip"]').tooltip();
    });
</script>
@endpush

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