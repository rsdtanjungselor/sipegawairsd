    @extends('layouts.app')

    @section('content')
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        @php
            $tahun = now()->year;
            $sisa = $pegawai->sisaCuti()->where('tahun', $tahun)->first();
        @endphp
        <h5 class="fw-bold fs-4 mb-0 d-flex flex-column flex-md-row align-items-md-center gap-2">
            <span>Detail Pengajuan Cuti: {{ $pegawai->name }}</span>
            <br>
            <span class="badge bg-light text-primary border border-primary fw-semibold">
            <strong>Sisa Cuti Tahun {{ $tahun }}:</strong> {{ $sisa->jumlah ?? 12 }} hari
            </span>
        </h5>
    
            <div class="d-flex flex-wrap gap-2">
            @role('Pegawai|Staf Direksi|Kepala|Plh|Plt')
                @php
                    $lamaKerjaTahun = (int) auth()->user()->lama_kerja;
                @endphp

                @if($lamaKerjaTahun >= 1)
                    <a href="{{ route('cuti.create') }}" class="btn btn-success shadow-sm me-0">
                            <i class="fas fa-plus-circle me-1"></i> Ajukan Cuti
                    </a>
                @else
                    <button class="btn btn-sm btn-secondary" disabled>
                        <i class="fas fa-lock me-1"></i> Belum Bisa Ajukan Cuti
                    </button>
                    <small class="text-muted d-block mt-1">
                        Masa kerja Anda {{ $lamaKerjaTahun }} tahun. Minimal 1 tahun untuk mengajukan cuti.
                    </small>
                @endif
            @endrole
            @hasanyrole('Staf Direksi|Kepala|Direktur|Plh|Plt')
                <div class="pd-flex flex-wrap gap-2 position-relative">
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
                    <a href="{{ route('cuti.index') }}" class="btn btn-sm btn-outline-secondary">
                        <i class="fas fa-arrow-left me-1"></i> Kembali
                    </a>
                @endrole

            </div>
        </div>

        @if ($cutis->count())
            @foreach ($cutis as $cuti)
                <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-primary text-white fw-semibold d-flex justify-content-between align-items-center">
                    <span>{{ $cuti->jenis_cuti }}</span>

                    {{-- Tombol Batalkan Cuti --}}
                    @if(
                        $cuti->final_status === 'menunggu' &&
                        (
                            auth()->user()->id === $cuti->user_id ||
                            auth()->user()->hasRole('Admin') ||
                            auth()->user()->hasRole('Operator Cuti')
                        )
                    )
                        <form action="{{ route('cuti.destroy', $cuti->id) }}" method="POST" onsubmit="return confirm('Yakin ingin membatalkan cuti ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">
                                <i class="fas fa-times-circle me-1"></i> Batalkan
                            </button>
                        </form>
                    @endif


                </div>

                    <div class="card-body">
                        <div class="row mb-2">
                            <div class="col-md-6">
                                <strong>Periode Cuti:</strong><br>
                                {{ \Carbon\Carbon::parse($cuti->tanggal_mulai)->translatedFormat('d F Y') }}
                                s/d
                                {{ \Carbon\Carbon::parse($cuti->tanggal_selesai)->translatedFormat('d F Y') }},
                                selama <span class="badge bg-primary text-white" id="lama_cuti">{{ $cuti->lama_hari ?? '-' }} hari kerja</span> 
                            </div>
                            <div class="col-md-6">
                                <strong>Status Final:</strong><br>
                                @php
                                    $status = $cuti->final_status ?? 'menunggu';
                                    $badgeClass = match($status) {
                                        'disetujui' => 'success',
                                        'ditolak' => 'danger',
                                        'menunggu' => 'warning',
                                        default => 'secondary',
                                    };
                                @endphp

                                <span class="badge bg-{{ $badgeClass }} text-white">
                                    {{ ucfirst($status) }}
                                </span>
                                @if ($cuti->final_status === 'disetujui')
                                    <img src="{{ asset('images/disetujui.png') }}" alt="Disetujui"
                                        class="position-absolute top-60 start-50 translate-middle-x"
                                        style="z-index: 10; width: 350px; opacity: 0.9;">
                                @endif
                                @if ($cuti->final_status === 'ditolak')
                                    <img src="{{ asset('images/rejected.png') }}" alt="Disetujui"
                                        class="position-absolute top-0 start-50 translate-middle-x"
                                        style="z-index: 10; width: 350px; opacity: 0.9;">
                                @endif
                            </div>
                            
                        </div>

                        <div class="mb-2"><strong>Alasan:</strong><br>{{ $cuti->alasan }}</div>
                        <div class="mb-2"><strong>Alamat:</strong><br>{{ $cuti->alamat }}</div>
                        <div class="mb-2"><strong>No Hp:</strong><br>{{ $cuti->user->no_hp ?? '-' }}</div>

                        @if($cuti->file_pendukung)
                            <div class="mb-2">
                                <strong>Bukti Dukung:</strong><br>
                                <a href="{{ asset('storage/' . $cuti->file_pendukung) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                    Lihat File
                                </a>
                            </div>
                        @endif

                        <div class="mb-2">
                            <strong>Status Operator:</strong>
                            @php
                                $operatorStatus = $cuti->status_operator ?? 'menunggu';
                                $operatorBadge = match($operatorStatus) {
                                    'disetujui' => 'success text-white',
                                    'ditolak' => 'danger text-white',
                                    'menunggu' => 'warning text-white',
                                    default => 'secondary text-white',
                                };
                                $operator = \App\Models\User::find($cuti->operator_id ?? null);
                            @endphp
                            <span class="badge bg-{{ $operatorBadge }}">{{ ucfirst($operatorStatus) }}</span>
                            @if ($operator)
                                <span class="text-muted ms-2">oleh {{ $operator->name }}</span>
                            
                            @endif
                        </div>

                        <div class="mb-3">
                                <strong>Pejabat Mengetahui:</strong><br>
                                @if ($cuti->cutiMengetahuis && $cuti->cutiMengetahuis->count())
                                    <ul class="mb-0 ps-3">
                                    @foreach ($cuti->cutiMengetahuis as $cutiMengetahuis)
                                @php
                                    $status = $cutiMengetahuis->pivot->status;
                                    $badgeClass = match($status) {
                                        'disetujui' => 'success text-white',
                                        'menunggu' => 'warning text-white',
                                        'ditolak' => 'danger text-white',
                                        'pending' => 'secondary text-white',
                                        default => 'light text-white',
                                    };

                                    $jabatan = \App\Models\PejabatMengetahui::where('user_id', $cutiMengetahuis->id)->value('jabatan');
                                @endphp
                                <li>
                                    {{ $cutiMengetahuis->name ?? '-' }}
                                    ({{ $jabatan ?? '-' }})
                                    <span class="badge bg-{{ $badgeClass }}">{{ ucfirst($status) }}</span>
                                    @if ($status === 'disetujui' && $cutiMengetahuis->disetujui_pada)
                                        <small class="text-muted"> pada {{ \Carbon\Carbon::parse($cutiMengetahuis->disetujui_pada)->translatedFormat('d M Y H:i') }}</small>
                                    @endif
                                </li>
                            @endforeach

                                </ul>
                            @else
                                <span class="text-muted">Belum ada yang ditambahkan</span>
                            @endif
                        </div>

                        @if ($cuti->final_status === 'disetujui')
                            <div class="d-flex gap-2 flex-wrap">
                                <a href="{{ route('cuti.cetak.permohonan', $cuti->id) }}" target="_blank" class="btn btn-sm btn-primary">
                                    <i class="fas fa-file-pdf me-1"></i> Cetak Permohonan
                                </a>
                                <form action="{{ route('cuti.cetak.blanko', $cuti->id) }}" method="GET" target="_blank" class="d-flex align-items-center gap-2">
                                <button type="submit" class="btn btn-sm btn-secondary">
                                        <i class="fas fa-file-alt me-1"></i> Cetak Blanko
                                    </button>
                                    <select name="atasan_langsung_id" class="form-select form-select-sm" required style="max-width: 200px;">
                                        <option value="">Pilih Atasan Langsung</option>
                                        @foreach ($penandatangans as $pen)
                                            @if ($pen->user) {{-- pastikan user tidak null --}}
                                                <option value="{{ $pen->user->id }}">
                                                    {{ $pen->user->name }} - {{ $pen->jabatan }}
                                                </option>
                                            @endif
                                        @endforeach

                                    </select>

                                    <select name="pejabat_berwenang_id" class="form-select form-select-sm" required style="max-width: 200px;">
                                        <option value="">Pilih Pejabat yang Berwenang</option>
                                        @foreach ($penandatangans as $pen)
                                            @if ($pen->user) {{-- pastikan user tidak null --}}
                                                <option value="{{ $pen->user->id }}">
                                                    {{ $pen->user->name }} - {{ $pen->jabatan }}
                                                </option>
                                            @endif
                                        @endforeach

                                    </select>
                                </form>

                            
                            </div>
                            
                        @endif
                    </div>
                </div>
            @endforeach
        @else
            <div class="alert alert-info">Belum ada pengajuan cuti oleh pegawai ini.</div>
        @endif
    </div>

    <style>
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

        .table-daftar-pegawai td,
        .table-daftar-pegawai th {
            font-size: .80rem;
        }
    </style>
    @endsection
