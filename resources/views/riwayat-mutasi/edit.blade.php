@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="card shadow-lg border-0">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">
                <i class="fas fa-random me-2"></i> Edit Riwayat Mutasi Pegawai
            </h5>
            <span class="badge bg-light text-dark">{{ $mutasi->user->name }}</span>
        </div>

        <div class="card-body">
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0 small">
                        @foreach ($errors->all() as $e) <li>{{ $e }}</li> @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('riwayat-mutasi.update', $mutasi->id) }}" method="POST">
                @csrf @method('PUT')

                <div class="row g-3">
                    {{-- ========== RUANGAN ========== --}}
                    <div class="col-md-6">
                        <label>Dari Ruangan</label>
                        <input  class="form-control bg-light"
                                name="dari_ruangan"
                                value="{{ old('dari_ruangan', $mutasi->dari_ruangan) }}"
                                readonly>
                    </div>

                    <div class="col-md-6">
                        <label>Ke Ruangan</label>
                        @php
                            $daftarRuangan = [
                                'VK','HD','Anggrek','VIP','Anyelir','IGD','Laboratorium',
                                'Bougenville','Daisy','Perinatologi','Flamboyan B','Radiologi',
                                'Gizi','Ponek','Mawar','Kamar Operasi','Supir','ICU','CSSD',
                                'Pendaftaran','Kasir','IPRS','Laundry','Casemix','Prencanaan',
                                'Keuangan','Umum & Kepegawaian','Bidang Pelayanan','Komite Medik',
                                'Komite Mutu','Bidang Penunjang','Bidang Pengembangan dan Humas',
                                'K3RS','PPI','Satpam','Apotek Rawat Jalan','Apotek Rawat Inap',
                                'Gudang Farmasi'
                            ];
                        @endphp
                        <select name="ke_ruangan" class="form-control" required>
                            <option value="">-- Pilih --</option>
                            @foreach ($daftarRuangan as $r)
                                <option value="{{ $r }}"
                                    {{ old('ke_ruangan', $mutasi->ke_ruangan) == $r ? 'selected' : '' }}>
                                    {{ $r }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- ========== JABATAN ========== --}}
                    <div class="col-md-6">
                        <label>Dari Jabatan</label>
                        <input class="form-control bg-light"
                               name="dari_jabatan"
                               value="{{ old('dari_jabatan', $mutasi->dari_jabatan) }}"
                               readonly>
                    </div>

                    <div class="col-md-6">
                        <label>Ke Jabatan</label>
                        <input type="text"
                               name="ke_jabatan"
                               class="form-control"
                               value="{{ old('ke_jabatan', $mutasi->ke_jabatan) }}"
                               required>
                    </div>

                    {{-- ========== JENIS JABATAN ========== --}}
                    @php
                        $currentJenis = old('jenis_jabatan', $mutasi->jenis_jabatan ?? $mutasi->user->jenis_jabatan ?? '-');
                        $allowJenis   = auth()->user()->hasRole('Admin') ||
                                        in_array($mutasi->user->status_pegawai, ['PNS','PPPK']);
                    @endphp

                    @if ($allowJenis)
                        <div class="col-md-6 mb-3">
                            <label>Jenis Jabatan</label>
                            <select name="jenis_jabatan" class="form-select" required>
                                <option value="">-- Pilih Jenis --</option>
                                @foreach (['Struktural','Fungsional Umum','Fungsional Tertentu'] as $jj)
                                    <option value="{{ $jj }}"
                                        {{ $currentJenis == $jj ? 'selected' : '' }}>
                                        {{ $jj }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    @else
                        <input type="hidden" name="jenis_jabatan" value="{{ $currentJenis }}">
                    @endif

                    {{-- ========== TANGGAL ========== --}}
                    <div class="col-md-6">
                        <label>Tanggal Mutasi</label>
                        <input  type="date"
                                name="tanggal_mutasi"
                                class="form-control"
                                value="{{ old('tanggal_mutasi', \Carbon\Carbon::parse($mutasi->tanggal_mutasi)->format('Y-m-d')) }}"
                                required>
                    </div>
                </div>

                {{-- Tombol --}}
                <div class="d-flex justify-content-between mt-4">
                    <a href="{{ route('pegawai.show', $mutasi->user_id) }}" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left"></i> Batal
                    </a>
                    <button class="btn btn-success">
                        <i class="fas fa-save me-1"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .form-control:disabled,
    .form-select:disabled{
        background-color:#f0f2f5!important;
        border-color:#ced4da!important;
        color:#6c757d!important;
        cursor:not-allowed;
    }
    .card{border-radius:.8rem}
    .card-header{border-bottom:none}
    @media(max-width:768px){
        .card-header h5{font-size:1rem}
    }
</style>
@endpush
