@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="card shadow-lg border-0">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">
                <i class="fas fa-random me-2"></i> Tambah Riwayat Mutasi Pegawai
            </h5>
            <span class="badge bg-light text-dark">{{ $pegawai->name }}</span>
        </div>

        <div class="card-body">
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0 small">
                    @foreach ($errors->all() as $e) <li>{{ $e }}</li> @endforeach
                </ul>
            </div>
        @endif

            <form action="{{ route('riwayat-mutasi.store', $pegawai->id) }}" method="POST">
                @csrf
                <div class="row g-3">
                    {{-- OTOMATIS MENGAMBIL DATA TERAKHIR --}}
                    <div class="col-md-6">
                        <label>Dari Ruangan</label>
                        <input type="text" name="dari_ruangan" class="form-control bg-light" value="{{ old('dari_ruangan', $pegawai->ruangan) }}" readonly>
                    </div>

                    <div class="col-md-6">
                        <label>Ke Ruangan</label>
                        <select name="ke_ruangan" class="form-control" required>
                            <option value="">-- Pilih --</option>
                            <option value="VK" {{ old('ke_ruangan', $pegawai->ruangan ?? '') == 'VK' ? 'selected' : '' }}>VK</option>
                            <option value="HD" {{ old('ke_ruangan', $pegawai->ruangan ?? '') == 'HD' ? 'selected' : '' }}>HD</option>
                            <option value="Anggrek" {{ old('ke_ruangan', $pegawai->ruangan ?? '') == 'Anggrek' ? 'selected' : '' }}>Anggrek</option>
                            <option value="VIP" {{ old('ke_ruangan', $pegawai->ruangan ?? '') == 'VIP' ? 'selected' : '' }}>VIP</option>
                            <option value="Anyelir" {{ old('ke_ruangan', $pegawai->ruangan ?? '') == 'Anyelir' ? 'selected' : '' }}>Anyelir</option>
                            <option value="IGD" {{ old('ke_ruangan', $pegawai->ruangan ?? '') == 'IGD' ? 'selected' : '' }}>IGD</option>
                            <option value="Laboratorium" {{ old('ke_ruangan', $pegawai->ruangan ?? '') == 'Laboratorium' ? 'selected' : '' }}>Laboratorium</option>
                            <option value="Bougenville" {{ old('ke_ruangan', $pegawai->ruangan ?? '') == 'Bougenville' ? 'selected' : '' }}>Bougenville</option>
                            <option value="Daisy" {{ old('ke_ruangan', $pegawai->ruangan ?? '') == 'Daisy' ? 'selected' : '' }}>Daisy</option>
                            <option value="Perinatologi" {{ old('ke_ruangan', $pegawai->ruangan ?? '') == 'Perinatologi' ? 'selected' : '' }}>Perinatologi</option>
                            <option value="Flamboyan B" {{ old('ke_ruangan', $pegawai->ruangan ?? '') == 'Flamboyan B' ? 'selected' : '' }}>Flamboyan B</option>
                            <option value="Radiologi" {{ old('ke_ruangan', $pegawai->ruangan ?? '') == 'Radiologi' ? 'selected' : '' }}>Radiologi</option>
                            <option value="Gizi" {{ old('ke_ruangan', $pegawai->ruangan ?? '') == 'Gizi' ? 'selected' : '' }}>Gizi</option>
                            <option value="Ponek" {{ old('ke_ruangan', $pegawai->ruangan ?? '') == 'Ponek' ? 'selected' : '' }}>Ponek</option>
                            <option value="Mawar" {{ old('ke_ruangan', $pegawai->ruangan ?? '') == 'Mawar' ? 'selected' : '' }}>Mawar</option>
                            <option value="Kamar Operasi" {{ old('ke_ruangan', $pegawai->ruangan ?? '') == 'Kamar Operasi' ? 'selected' : '' }}>Kamar Operasi</option>
                            <option value="Supir" {{ old('ke_ruangan', $pegawai->ruangan ?? '') == 'Supir' ? 'selected' : '' }}>Supir</option>
                            <option value="ICU" {{ old('ke_ruangan', $pegawai->ruangan ?? '') == 'ICU' ? 'selected' : '' }}>ICU</option>
                            <option value="CSSD" {{ old('ke_ruangan', $pegawai->ruangan ?? '') == 'CSSD' ? 'selected' : '' }}>CSSD</option>
                            <option value="Pendaftaran" {{ old('ke_ruangan', $pegawai->ruangan ?? '') == 'Pendaftaran' ? 'selected' : '' }}>Pendaftaran</option>
                            <option value="Kasir" {{ old('ke_ruangan', $pegawai->ruangan ?? '') == 'Kasir' ? 'selected' : '' }}>Kasir</option>
                            <option value="IPRS" {{ old('ke_ruangan', $pegawai->ruangan ?? '') == 'IPRS' ? 'selected' : '' }}>IPRS</option>
                            <option value="Laundry" {{ old('ke_ruangan', $pegawai->ruangan ?? '') == 'Laundry' ? 'selected' : '' }}>Laundry</option>
                            <option value="Casemix" {{ old('ke_ruangan', $pegawai->ruangan ?? '') == 'Casemix' ? 'selected' : '' }}>Casemix</option>
                            <option value="Prencanaan" {{ old('ke_ruangan', $pegawai->ruangan ?? '') == 'Prencanaan' ? 'selected' : '' }}>Prencanaan</option>
                            <option value="Keuangan" {{ old('ke_ruangan', $pegawai->ruangan ?? '') == 'Keuangan' ? 'selected' : '' }}>Keuangan</option>
                            <option value="Umum & Kepegawaian" {{ old('ke_ruangan', $pegawai->ruangan ?? '') == 'Umum & Kepegawaian' ? 'selected' : '' }}>Umum & Kepegawaian</option>
                            <option value="Bidang Pelayanan" {{ old('ke_ruangan', $pegawai->ruangan ?? '') == 'Bidang Pelayanan' ? 'selected' : '' }}>Bidang Pelayanan</option>
                            <option value="Komite Medik" {{ old('ke_ruangan', $pegawai->ruangan ?? '') == 'Komite Medik' ? 'selected' : '' }}>Komite Medik</option>
                            <option value="Komite Mutu" {{ old('ke_ruangan', $pegawai->ruangan ?? '') == 'Komite Mutu' ? 'selected' : '' }}>Komite Mutu</option>
                            <option value="Bidang Penunjang" {{ old('ke_ruangan', $pegawai->ruangan ?? '') == 'Bidang Penunjang' ? 'selected' : '' }}>Bidang Penunjang</option>
                            <option value="Bidang Pengembangan dan Humas" {{ old('ke_ruangan', $pegawai->ruangan ?? '') == 'Bidang Pengembangan dan Humas' ? 'selected' : '' }}>Bidang Pengembangan dan Humas</option>
                            <option value="K3RS" {{ old('ke_ruangan', $pegawai->ruangan ?? '') == 'K3RS' ? 'selected' : '' }}>K3RS</option>
                            <option value="PPI" {{ old('ke_ruangan', $pegawai->ruangan ?? '') == 'PPI' ? 'selected' : '' }}>PPI</option>
                            <option value="Satpam" {{ old('ke_ruangan', $pegawai->ruangan ?? '') == 'Satpam' ? 'selected' : '' }}>Satpam</option>
                            <option value="Apotek Rawat Jalan" {{ old('ke_ruangan', $pegawai->ruangan ?? '') == 'Apotek Rawat Jalan' ? 'selected' : '' }}>Apotek Rawat Jalan</option>
                            <option value="Apotek Rawat Inap" {{ old('ke_ruangan', $pegawai->ruangan ?? '') == 'Apotek Rawat Inap' ? 'selected' : '' }}>Apotek Rawat Inap</option>
                            <option value="Gudang Farmasi" {{ old('ke_ruangan', $pegawai->ruangan ?? '') == 'Gudang Farmasi' ? 'selected' : '' }}>Gudang Farmasi</option>
                        </select>
                    </div>


                    

                    <div class="col-md-6">
                        <label>Dari Jabatan</label>
                        <input type="text" name="dari_jabatan" class="form-control bg-light" value="{{ old('dari_jabatan', $pegawai->jabatan) }}" readonly>
                    </div>

                    <div class="col-md-6">
                        <label>Ke Jabatan</label>
                        <input type="text" name="ke_jabatan" class="form-control" value="{{ old('ke_jabatan') }}" required>
                    </div>

                    @php
                        // nilai default yang akan dipilih kalau old() kosong
                        $currentJenis = $jenisJabatanDefault ?? $pegawai->jenis_jabatan ?? '-';
                    @endphp

                    {{-- JENIS JABATAN --}}
                    @if (auth()->user()->hasRole('Admin') || in_array($pegawai->status_pegawai, ['PNS','PPPK']))
                        <div class="col-md-6 mb-3">
                            <label>Jenis Jabatan</label>
                            <select name="jenis_jabatan" class="form-select" required>
                                <option value="">-- Pilih Jenis --</option>
                                @foreach (['Struktural','Fungsional Umum','Fungsional Tertentu'] as $jj)
                                    <option value="{{ $jj }}"
                                        {{ old('jenis_jabatan', $currentJenis) == $jj ? 'selected' : '' }}>
                                        {{ $jj }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    @else
                        {{-- user non‑PNS/PPPK --}}
                        <input type="hidden"
                            name="jenis_jabatan"
                            value="{{ old('jenis_jabatan', $currentJenis ?? '-') }}">
                    @endif

                    <div class="col-md-6">
                        <label>Tanggal Mutasi</label>
                        <input type="date" name="tanggal_mutasi" class="form-control" value="{{ old('tanggal_mutasi', now()->format('Y-m-d')) }}" required>
                    </div>
                </div>

                <div class="d-flex justify-content-between mt-4">
                    <a href="{{ route('pegawai.show', $pegawai->id) }}" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left"></i> Batal
                    </a>
                    <button class="btn btn-success">
                        <i class="fas fa-save me-1"></i> Simpan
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
    .form-select:disabled {
        background-color: #f0f2f5 !important;
        border-color: #ced4da !important;
        color: #6c757d !important;
        cursor: not-allowed;
    }

    .card {
        border-radius: 0.8rem;
    }

    .card-header {
        border-bottom: none;
    }

    @media (max-width: 768px) {
        .card-header h5 {
            font-size: 1rem;
        }
    }
</style>
@endpush
