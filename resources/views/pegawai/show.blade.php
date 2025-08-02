@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">
        <i class="fas fa-id-card-alt me-2"></i> Detail Pegawai
    </h1>

    <div class="card shadow-lg">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="fas fa-user me-2"></i> Informasi Lengkap Pegawai</h5>
            @if (auth()->id() === $pegawai->id || auth()->user()->hasRole('Admin'))
                <a href="{{ route('pegawai.edit', $pegawai->id) }}" class="btn btn-warning text-white btn-sm">
                    <i class="fas fa-edit text-white"></i> Edit Profil
                </a>              
            @endif
        </div>
        <a href="{{ route('pegawai.cetakPdf', $pegawai->id) }}" class="btn btn-danger btn-sm shadow float-end mb-3" target="_blank">
                    <i class="fas fa-file-pdf"></i> Cetak Profil PDF
                </a>

        <div class="card-body row">
            <div class="col-md-3 text-center">
                <img src="{{ $pegawai->foto ? asset('storage/' . $pegawai->foto) : asset('images/default.png') }}"
                     alt="Foto Pegawai"
                     class="img-thumbnail mb-3 shadow"
                     style="width: 100%; max-width: 240px;">
            </div>

            <div class="col-md-9">
                <table class="table table-sm table-bordered">
                    <tr class="table-light"><th colspan="2">🧾 Informasi Umum</th></tr>
                    <tr><th>Nama</th><td>{{ $pegawai->name }}</td></tr>
                    @php
                        $isSelf  = auth()->id() === $pegawai->id;
                        $isAdmin = auth()->user()->hasRole('Admin');
                    @endphp

                    @if($isSelf || $isAdmin)
                        <tr>
                            <th>Email</th>
                            <td>{{ $pegawai->email }}</td>
                        </tr>
                    

                    <tr>
                        <th>Role</th>
                        <td>
                            @foreach ($pegawai->getRoleNames() as $role)
                                <span class="badge bg-primary text-white">{{ $role }}</span>
                            @endforeach
                        </td>
                    </tr>
                    @endif

                    <!-- <tr class="table-light"><th colspan="2">🏢 Kepegawaian</th></tr> -->
                    <tr><th>NIP / NRTK</th><td>{{ $pegawai->nip ?? '-' }}</td></tr>
                    <tr>
                        <th>Pangkat / Gol. Ruang</th>
                        <td>
                            @if ($pegawai->status_pegawai === 'PPPK')
                                @if($pegawai->riwayatTerakhir)
                                    {{ $pegawai->riwayatTerakhir->golongan_baru ?? '-' }}
                                @else
                                    {{ $pegawai->pangkat ?? '-' }}
                                @endif
                            @else
                                @if($pegawai->riwayatTerakhir)
                                    {{ $pegawai->riwayatTerakhir->pangkat_baru ?? '-' }},
                                    {{ $pegawai->riwayatTerakhir->golongan_baru ?? '-' }}
                                @else
                                    {{ $pegawai->pangkat ?? '-' }}
                                @endif
                            @endif
                        </td>
                    </tr>

                    <tr>
                        <th>Jenis Jabatan</th>
                        <td>
                            {{-- urutan pengecekan: mutasi terakhir ▶︎ kolom users ▶︎ tanda minus --}}
                            {{ $pegawai->mutasiTerakhir->jenis_jabatan
                                ?? ($pegawai->jenis_jabatan ?? '-') }}
                        </td>
                    </tr>

                    <tr>
                        <th>Nama Jabatan</th>
                        <td>
                            {{ $pegawai->riwayatTerakhir->jabatan_baru ?? ($pegawai->jabatan ?? '-') }}
                        </td>
                    </tr>
                    <tr><th>TMT</th><td>{{ $pegawai->tmt ? \Carbon\Carbon::parse($pegawai->tmt)->translatedFormat('d F Y') : '-' }}</td></tr>
                    <tr><th>Lama Kerja</th><td>{{ $pegawai->lama_kerja ?? '-' }}</td></tr>
                    <!-- <td>
                        @if($pegawai->riwayatTerakhir)
                            {{ $pegawai->riwayatTerakhir->pangkat_baru }}
                        @else
                            {{ $pegawai->pangkat ?? '-' }}
                        @endif
                    </td> -->

                    <tr><th>Ruangan</th><td>{{ $pegawai->ruangan ?? '-' }}</td></tr>
                    <tr><th>Bidang</th><td>{{ $pegawai->bidang ?? '-' }}</td></tr>
                    <tr><th>Sub Bidang</th><td>{{ $pegawai->sub_bidang ?? '-' }}</td></tr>
                    <tr>
                        <th>Atasan Langsung</th>
                        <td>{{ $pegawai->atasan ? $pegawai->atasan->name : '-' }}</td>
                    </tr>
                    <tr>
                        <th>Kepala Ruangan</th>
                        <td>
                            @if ($pegawai->kepala_ruangan_id === null)
                                <span class="text-muted">Tidak Ada Kepala Ruangan</span>
                            @elseif ($pegawai->kepala_ruangan_id === $pegawai->id)
                                {{ $pegawai->name }} <span class="badge bg-success text-white">Kepala Ruangan (Sendiri)</span>
                            @elseif ($pegawai->kepalaRuangan)
                                {{ $pegawai->kepalaRuangan->name }}
                            @else
                                -
                            @endif
                        </td>
                    </tr>



                    <tr><th>Status Pegawai</th><td>
                        <span class="badge bg-primary text-white">
                            {{ $pegawai->status_pegawai ?? '-' }}
                        </span>
                        </td></tr>
                    <tr><th>Keterangan Pensiun / Keluar</th><td>{{ $pegawai->keterangan_pensiun ?? '-' }}</td></tr>

                    <tr class="table-light"><th colspan="2">🧍‍♂️ Data Pribadi</th></tr>
                    <tr>
                        <th>Tempat, Tanggal Lahir</th>
                        <td>
                            {{ $pegawai->tempat_lahir ?? '-' }},
                            {{ $pegawai->tanggal_lahir ? \Carbon\Carbon::parse($pegawai->tanggal_lahir)->translatedFormat('d F Y') : '-' }}
                        </td>
                    </tr>
                    <tr><th>Umur</th><td>{{ $pegawai->umur ?? '-' }} Tahun</td></tr>
                    <tr><th>Agama</th><td>{{ $pegawai->agama ?? '-' }}</td></tr>
                    <tr><th>Jenis Kelamin</th><td>{{ $pegawai->jenis_kelamin ?? '-' }}</td></tr>
                    <tr><th>NIK</th><td>{{ $pegawai->nik ?? '-' }}</td></tr>
                    <tr><th>Status Perkawinan</th><td>{{ $pegawai->status_perkawinan ?? '-' }}</td></tr>
                    <tr><th>Pendidikan Terakhir</th><td>{{ $pegawai->pendidikan_terakhir ?? '-' }}</td></tr>

                    @if(auth()->id() === $pegawai->id || auth()->user()->hasRole('Admin'))
                    <tr class="table-light">
                        <th colspan="2">
                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                                <span class="fw-semibold">👨‍👩‍👧 Data Keluarga</span>
                                @if(in_array($pegawai->status_pegawai, ['PNS', 'PPPK']))
                                    <a href="{{ route('pegawai.cetakKp4', $pegawai->id) }}" target="_blank" class="btn btn-sm btn-primary">
                                        <i class="fas fa-print me-1"></i> Cetak KP4
                                    </a>
                                @endif

                            </div>
                        </th>
                    </tr>
                    <tr><th>Nama Pasangan</th><td>{{ $pegawai->nama_pasangan ?? '-' }}</td></tr>
                    <tr><th>Tempat, Tgl Lahir Pasangan</th>
                        <td>
                            {{ $pegawai->tempat_lahir_pasangan ?? '-' }},
                            {{ $pegawai->tanggal_lahir_pasangan ? \Carbon\Carbon::parse($pegawai->tanggal_lahir_pasangan)->translatedFormat('d F Y') : '-' }}
                        </td>
                    </tr>
                    <tr><th>Tanggal Perkawinan</th><td>{{ $pegawai->tanggal_perkawinan ? \Carbon\Carbon::parse($pegawai->tanggal_perkawinan)->translatedFormat('d F Y') : '-' }}</td></tr>
                    <tr><th>Alamat Pasangan</th><td>{{ $pegawai->alamat_pasangan ?? '-' }}</td></tr>
                    <tr><th>Jumlah Anak</th><td>{{ $pegawai->jumlah_anak ?? '-' }}</td></tr>
                    <tr><th>Tanggungan</th><td>{{ $pegawai->status_tanggungan ?? '-' }}</td></tr>

                    <tr class="table-light"><th colspan="2">👶 Data Anak</th></tr>
                    @if ($pegawai->anak->isNotEmpty())
                        @foreach ($pegawai->anak as $index => $anak)
                            <tr>
                                <th>Anak ke-{{ $index + 1 }}</th>
                                <td>
                                    <strong>Nama:</strong> {{ $anak->nama }}<br>
                                    <strong>Tempat Lahir:</strong> {{ $anak->tempat_lahir ?? '-' }}<br>
                                    <strong>Tanggal Lahir:</strong>
                                    {{ $anak->tanggal_lahir ? \Carbon\Carbon::parse($anak->tanggal_lahir)->translatedFormat('d F Y') : '-' }}
                                </td>
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="2"><em>Belum ada data anak.</em></td>
                        </tr>
                    @endif
                    @endif


                    <tr class="table-light"><th colspan="2">📍 Alamat</th></tr>
                    <tr>
                        <th>Alamat Lengkap</th>
                        <td>
                            {{ $pegawai->alamat }},
                            RT {{ $pegawai->alamat_rt }}/RW {{ $pegawai->alamat_rw }},
                            Kel. {{ $pegawai->alamat_kel }},
                            Kec. {{ $pegawai->alamat_kec }},
                            Kab. {{ $pegawai->alamat_kab }},
                            Prov. {{ $pegawai->alamat_prov }}
                        </td>
                    </tr>
                    <tr><th>No Hp</th><td>{{ $pegawai->no_hp ?? '-' }}</td></tr>
                    <tr>
                        <th>Nomor STR / SIP</th>
                        <td class="d-flex justify-content-between align-items-center">
                            @php
                                $str = $pegawai->strSip->where('jenis', 'STR')->sortBy(function ($item) {
                                    return $item->tanggal_berlaku ?? now()->addYears(100); // STR seumur hidup tetap muncul
                                })->last();
                                $sip = $pegawai->strSip->where('jenis', 'SIP')->sortByDesc('tanggal_berlaku')->first();
                            @endphp

                            <div>
                                {{-- STR --}}
                                <strong>STR:</strong> {{ $str?->nomor ?? '-' }}
                                @if ($str)
                                    <br>
                                    <small class="text-muted">
                                        Berlaku sampai
                                        {{ $str->tanggal_berlaku
                                            ? \Carbon\Carbon::parse($str->tanggal_berlaku)->translatedFormat('d F Y')
                                            : 'Seumur Hidup' }}
                                    </small>
                                @endif

                                <br>

                                {{-- SIP --}}
                                <strong>SIP:</strong> {{ $sip?->nomor ?? '-' }}
                                @if ($sip)
                                    <br>
                                    <small class="text-muted">
                                        Berlaku sampai
                                        {{ $sip->tanggal_berlaku
                                            ? \Carbon\Carbon::parse($sip->tanggal_berlaku)->translatedFormat('d F Y')
                                            : '-' }}
                                    </small>
                                @endif
                                {{-- Tambahkan pesan jika tidak punya STR dan SIP --}}
                                @if (!$str && !$sip)
                                    <br>
                                    <span class="text-danger"><em>Jika anda bukan tenaga kesehatan – jangan tambahkan STR/SIP</em></span>
                                @endif
                            </div>

                            @if (auth()->id() === $pegawai->id || auth()->user()->hasRole('Admin'))
                                <a href="{{ route('str-sip.index') }}" class="btn btn-sm btn-outline-primary ms-3">
                                    <i class="fas fa-file-medical-alt me-1"></i> Detail STR/SIP
                                </a>
                            @endif

                        </td>
                    </tr>


                


                </table>
                {{-- ✅ Riwayat Karier - Hanya untuk PNS dan PPPK --}}
                @if (in_array($pegawai->status_pegawai, ['PNS', 'PPPK']))
                    <div class="card mt-4 border">
                        <div class="card-header bg-secondary text-white d-flex justify-content-between align-items-center">
                            <div><i class="fas fa-briefcase me-2"></i> Riwayat Kenaikan Pangkat / Jabatan</div>
                            @if (auth()->id() === $pegawai->id || auth()->user()->hasRole('Admin'))
                                <a href="{{ route('riwayat-karier.create', $pegawai->id) }}" class="btn btn-sm btn-success">
                                    <i class="fas fa-plus-circle me-1"></i> Tambah
                                </a>
                            @endif
                        </div>
                        <div class="card-body p-0">
                            @if ($pegawai->riwayatKarier->isNotEmpty())
                                <table class="table table-bordered mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th class="text-center" style="width: 5%">No</th>
                                            <th>Pangkat / Jabatan</th>
                                            <th>Tanggal</th>
                                            <th>Dasar SK</th>
                                            <th>File SK</th>
                                            <th class="text-center">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($pegawai->riwayatKarier as $index => $riwayat)
                                            <tr>
                                                <td class="text-center">{{ $index + 1 }}</td>
                                                <td>
                                                    @if ($pegawai->status_pegawai === 'PPPK')
                                                        {{ $riwayat->golongan_sebelumnya ?? '-' }} → {{ $riwayat->golongan_baru ?? '-' }}
                                                    @else
                                                        {{ $riwayat->pangkat_sebelumnya ?? '-' }}, {{ $riwayat->golongan_sebelumnya ?? '-' }} 
                                                        → 
                                                        {{ $riwayat->pangkat_baru ?? '-' }}, {{ $riwayat->golongan_baru ?? '-' }}
                                                    @endif
                                                    <br>
                                                    <small><i>{{ $riwayat->jabatan_sebelumnya }} → {{ $riwayat->jabatan_baru }}</i></small>
                                                </td>


                                                <td>{{ \Carbon\Carbon::parse($riwayat->tanggal_perubahan)->translatedFormat('d F Y') }}</td>
                                                <td>{{ $riwayat->sk_dasar }}</td>
                                                <td>
                                                    @if ($riwayat->file_sk)
                                                        <a href="{{ asset('storage/' . $riwayat->file_sk) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                                            <i class="fas fa-file-pdf"></i> Lihat
                                                        </a>
                                                    @else
                                                        <span class="text-muted">-</span>
                                                    @endif
                                                </td>
                                                <td class="text-center">
                                                    <div>
                                                        <span class="badge bg-{{ $cuti->final_status === 'disetujui' ? 'success text-white' : 'info' }}">
                                                            {{ ucfirst($cuti->final_status ?? $cuti->status) }}
                                                        </span>
                                                        
                                                    </div>

                                                    @if($cuti->final_status === 'disetujui')
                                                        <div class="mt-2">
                                                            <img src="{{ asset('images/centang.png') }}" alt="Terverifikasi" style="width: 45px; height: 45px;">
                                                        </div>
                                                    @endif
                                                </td>

                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            @else
                                <div class="p-3 text-center text-muted">Belum ada data riwayat karier.</div>
                            @endif
                        </div>
                    </div>
                @endif

                {{-- ✅ Riwayat Pendidikan --}}
                <div class="card mt-4 border">
                    <div class="card-header bg-secondary text-white d-flex justify-content-between align-items-center">
                        <div><i class="fas fa-university me-2"></i> Riwayat Pendidikan</div>
                        @if (auth()->id() === $pegawai->id || auth()->user()->hasRole('Admin'))
                            <a href="{{ route('riwayat-pendidikan.create', $pegawai->id) }}" class="btn btn-sm btn-success">
                                <i class="fas fa-plus-circle me-1"></i> Tambah
                            </a>
                        @endif
                    </div>
                    <div class="card-body p-0">
                        @if ($pegawai->riwayatPendidikan->isNotEmpty())
                            <table class="table table-bordered mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="text-center" style="width: 5%">No</th>
                                        <th>Tingkat</th>
                                        <th>Institusi</th>
                                        <th>Jurusan</th>
                                        <th>Periode</th>
                                        <th>File Ijazah</th>
                                        <th class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($pegawai->riwayatPendidikan as $index => $pendidikan)
                                        <tr>
                                            <td class="text-center">{{ $index + 1 }}</td>
                                            <td>{{ $pendidikan->jenjang }}</td>
                                            <td>{{ $pendidikan->nama_instansi }}</td>
                                            <td>{{ $pendidikan->jurusan }}</td>
                                            <td>{{ $pendidikan->tahun_mulai }} - {{ $pendidikan->tahun_selesai }}</td>
                                            <td>
                                                @if ($pendidikan->file_ijazah)
                                                    <a href="{{ asset('storage/' . $pendidikan->file_ijazah) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                                        <i class="fas fa-file-pdf"></i> Lihat
                                                    </a>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                @if (auth()->id() === $pegawai->id || auth()->user()->hasRole('Admin'))
                                                    <a href="{{ route('riwayat-pendidikan.edit', $pendidikan->id) }}" class="btn btn-sm btn-warning text-white">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <form action="{{ route('riwayat-pendidikan.destroy', $pendidikan->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data ini?')">
                                                        @csrf @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-danger text-white">
                                                            <i class="fas fa-trash-alt"></i>
                                                        </button>
                                                    </form>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        @else
                            <div class="p-3 text-center text-muted">Belum ada data pendidikan.</div>
                        @endif
                    </div>
                </div>

                {{-- ✅ Riwayat Pelatihan --}}
                <div class="card mt-4 border">
                    <div class="card-header bg-secondary text-white d-flex justify-content-between align-items-center">
                        <div><i class="fas fa-chalkboard-teacher me-2"></i> Riwayat Pelatihan / Sertifikasi</div>
                        @if (auth()->id() === $pegawai->id || auth()->user()->hasRole('Admin'))
                            <a href="{{ route('riwayat-pelatihan.create', $pegawai->id) }}" class="btn btn-sm btn-success">
                                <i class="fas fa-plus-circle me-1"></i> Tambah
                            </a>
                        @endif
                    </div>
                    <div class="card-body p-0">
                        @if ($pegawai->riwayatPelatihan->isNotEmpty())
                            <table class="table table-bordered mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="text-center" style="width: 5%">No</th>
                                        <th>Nama Pelatihan / Sertifikasi</th>
                                        <th>Penyelenggara / Institusi</th>
                                        <th>Periode</th>
                                        <th>File Sertifikat</th>
                                        <th class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($pegawai->riwayatPelatihan as $index => $pelatihan)
                                        <tr>
                                            <td class="text-center">{{ $index + 1 }}</td>
                                            <td>{{ $pelatihan->nama }}</td>
                                            <td>{{ $pelatihan->institusi }}</td>
                                            <td>
                                                {{ \Carbon\Carbon::parse($pelatihan->tanggal_mulai)->translatedFormat('d F Y') }} -
                                                {{ \Carbon\Carbon::parse($pelatihan->tanggal_selesai)->translatedFormat('d F Y') }}
                                            </td>
                                            <td>
                                                @if ($pelatihan->file_sertifikat)
                                                    <a href="{{ asset('storage/' . $pelatihan->file_sertifikat) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                                        <i class="fas fa-file-pdf"></i> Lihat
                                                    </a>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                @if (auth()->id() === $pegawai->id || auth()->user()->hasRole('Admin'))
                                                    <a href="{{ route('riwayat-pelatihan.edit', $pelatihan->id) }}" class="btn btn-sm btn-warning  text-white">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <form action="{{ route('riwayat-pelatihan.destroy', $pelatihan->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data ini?')">
                                                        @csrf @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-danger">
                                                            <i class="fas fa-trash-alt"></i>
                                                        </button>
                                                    </form>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        @else
                            <div class="p-3 text-center text-muted">Belum ada data pelatihan.</div>
                        @endif
                    </div>
                </div>

                {{-- ✅ Riwayat Mutasi / Promosi / Rotasi --}}
                <div class="card mt-4 border">
                    <div class="card-header bg-secondary text-white d-flex justify-content-between align-items-center">
                        <div><i class="fas fa-random me-2"></i> Riwayat Mutasi / Promosi / Rotasi</div>
                        <div>
                            <button class="btn btn-sm btn-light me-1" onclick="toggleMutasiView('table')">
                                <i class="fas fa-table me-1"></i> Tabel
                            </button>
                            <button class="btn btn-sm btn-light me-2" onclick="toggleMutasiView('timeline')">
                                <i class="fas fa-stream me-1"></i> Timeline
                            </button>

                            @if (auth()->id() === $pegawai->id || auth()->user()->hasRole('Admin'))
                                <a href="{{ route('riwayat-mutasi.create', $pegawai->id) }}" class="btn btn-sm btn-success">
                                    <i class="fas fa-plus-circle me-1"></i> Tambah
                                </a>
                            @endif
                        </div>
                    </div>

                    <div class="card-body p-0">
                        @if ($pegawai->riwayatMutasi->isNotEmpty())

                            {{-- 🔁 Tampilan Tabel --}}
                            <div id="mutasi-table-view">
                                <table class="table table-bordered mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th class="text-center" style="width: 5%">No</th>
                                            <th>Dari Ruangan</th>
                                            <th>Ke Ruangan</th>
                                            <th>Dari Jabatan</th>
                                            <th>Ke Jabatan</th>
                                            <th>Jenis Jabatan Sebelumnya</th> 
                                            <th>Jenis Jabatan Sekarang</th> 
                                            <th>Tanggal Mutasi</th>
                                            <th class="text-center">Aksi</th>
                                        </tr>
                                    </thead>
                                    @php
                                        // Urutkan mutasi paling lama → terbaru dulu (agar indeks “next” jelas)
                                        $mutasiList = $pegawai->riwayatMutasi->sortBy('tanggal_mutasi')->values();
                                    @endphp

                                    <tbody>
                                    @foreach ($mutasiList as $i => $mutasi)
                                        @php
                                            // mutasi sesudah baris ini (jika ada)
                                            $next = $mutasiList->get($i + 1);
                                        @endphp

                                        <tr>
                                            <td class="text-center">{{ $i + 1 }}</td>
                                            <td>{{ $mutasi->dari_ruangan }}</td>
                                            <td>{{ $mutasi->ke_ruangan }}</td>
                                            <td>{{ $mutasi->dari_jabatan }}</td>
                                            <td>{{ $mutasi->ke_jabatan }}</td>

                                            {{-- Jenis jabatan sebelum dan sesudah --}}
                                            <td>{{ $mutasi->jenis_jabatan_sebelumnya ?? '-' }}</td>
                                            <td>{{ $mutasi->jenis_jabatan ?? '-' }}</td>

                                            <td>{{ \Carbon\Carbon::parse($mutasi->tanggal_mutasi)->translatedFormat('d F Y') }}</td>
                                            <td class="text-center">
                                                @if (auth()->id() === $pegawai->id || auth()->user()->hasRole('Admin'))
                                                    <a href="{{ route('riwayat-mutasi.edit', $mutasi->id) }}" class="btn btn-sm btn-warning">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <form action="{{ route('riwayat-mutasi.destroy', $mutasi->id) }}" method="POST"
                                                        class="d-inline" onsubmit="return confirm('Hapus data ini?')">
                                                        @csrf @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-danger  text-white">
                                                            <i class="fas fa-trash-alt"></i>
                                                        </button>
                                                    </form>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>

                                </table>
                            </div>

                            {{-- 📅 Tampilan Timeline --}}
                            <div id="mutasi-timeline-view" class="p-3 d-none">
                                <ul class="timeline">
                                    @foreach ($pegawai->riwayatMutasi->sortByDesc('tanggal_mutasi') as $mutasi)
                                        <li class="timeline-item">
                                            <strong>{{ \Carbon\Carbon::parse($mutasi->tanggal_mutasi)->translatedFormat('d F Y') }}</strong>
                                            <div class="ms-3 mt-1">
                                                <span class="badge bg-info text-white">Ruangan</span>
                                                <span class="ms-1">{{ $mutasi->dari_ruangan }} → <strong>{{ $mutasi->ke_ruangan }}</strong></span><br>
                                                <span class="badge bg-primary text-white">Jabatan</span>
                                                <span class="ms-1">{{ $mutasi->dari_jabatan }} → <strong>{{ $mutasi->ke_jabatan }}</strong></span><br>
                                                <span class="badge bg-warning text-dark">Jenis</span>    {{-- ⬅️ baru --}}
                                                <span class="ms-1">{{ $mutasi->jenis_jabatan_sebelumnya }} → <strong>{{ $mutasi->jenis_jabatan }}</strong></span>
                                            </div>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>

                        @else
                            <div class="p-3 text-center text-muted">Belum ada data mutasi.</div>
                        @endif
                    </div>
                </div>

                {{-- CSS Timeline --}}
                <style>
                    .timeline {
                        list-style: none;
                        padding-left: 0;
                        position: relative;
                    }
                    .timeline::before {
                        content: '';
                        position: absolute;
                        left: 12px;
                        top: 0;
                        bottom: 0;
                        width: 2px;
                        background: #dee2e6;
                    }
                    .timeline-item {
                        position: relative;
                        padding-left: 30px;
                        margin-bottom: 20px;
                    }
                    .timeline-item::before {
                        content: '';
                        position: absolute;
                        top: 3px;
                        left: 6px;
                        width: 10px;
                        height: 10px;
                        background: #0d6efd;
                        border-radius: 50%;
                    }
                </style>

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

                {{-- JS Toggle View --}}
                <script>
                    function toggleMutasiView(view) {
                        const tableView = document.getElementById('mutasi-table-view');
                        const timelineView = document.getElementById('mutasi-timeline-view');

                        if (view === 'table') {
                            tableView.classList.remove('d-none');
                            timelineView.classList.add('d-none');
                        } else {
                            timelineView.classList.remove('d-none');
                            tableView.classList.add('d-none');
                        }
                    }
                </script>



                @if(auth()->id() !== $pegawai->id)
                    <a href="{{ route('pegawai.index') }}" class="btn btn-secondary mt-4">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
