@extends('layouts.app')

@php
    use Carbon\Carbon;
    $hariLibur = \App\Models\HariLibur::pluck('tanggal')->map(function ($date) {
        return Carbon::parse($date)->format('Y-m-d');
    })->toArray();
@endphp

@section('content')
<div class="container-fluid">
    @php
        $sisaCutiPerTahun = $pegawai->sisaCuti->pluck('jumlah', 'tahun');
    @endphp
    @php
    $tahun = now()->year;
@endphp




    <!-- <div class="alert alert-info">
        <strong>Sisa Cuti Tahun {{ $tahun }}:</strong> {{ $sisa->jumlah ?? 12 }} hari
    </div> -->

    <div class="card">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0"><i class="fas fa-calendar-alt"></i> Form Pengajuan Cuti - UPTD RSD dr.H. Soemarno Sosroatmodjo</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('cuti.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <!-- Data Pemohon -->
                <div class="mb-4">
                    <h6 class="text-secondary border-bottom pb-2">Data Pemohon</h6>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Nama Lengkap</label>
                            <input type="text" class="form-control" value="{{ $pegawai->name }}" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">NRTK / NIP</label>
                            <input type="text" class="form-control" value="{{ $pegawai->nip }}" readonly>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Pangkat / Golongan</label>
                            <input type="text" class="form-control" value="{{ $pegawai->pangkat ?? '-' }}" readonly>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Jabatan</label>
                            <input type="text" class="form-control" value="{{ $pegawai->jabatan }}" readonly>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Unit Kerja</label>
                            <input type="text" class="form-control" value="UPTD RSD dr.H.Soemarno Sosroatmodjo Tanjung Selor" readonly>
                        </div>
                    </div>
                </div>

                <!-- Detail Cuti -->
                <div class="mb-4">
                    <h6 class="text-secondary border-bottom pb-2">Detail Permohonan Cuti</h6>
                    @php
                        $tahunSekarang = now()->year;
                    @endphp
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Cuti Diambil Dari Tahun <span class="text-danger">*</span></label>
                            <select name="tahun_cuti_diambil" class="form-select" required>
                                @foreach ([$tahunSekarang, $tahunSekarang - 1, $tahunSekarang - 2] as $th)
                                    @php
                                        $jumlah = optional($pegawai->sisaCuti->where('tahun', $th)->first())->jumlah ?? 0;
                                    @endphp
                                    <option value="{{ $th }}" {{ $th == $tahunSekarang ? 'selected' : '' }}>
                                        Tahun {{ $th }} (sisa {{ $jumlah }} hari)
                                    </option>
                                @endforeach

                            </select>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Jenis Cuti <span class="text-danger">*</span></label>
                            <select name="jenis_cuti" class="form-select" required id="jenis_cuti">
                                <option value="">-- Pilih Jenis Cuti --</option>
                                <option value="Cuti Tahunan">1. Cuti Tahunan</option>
                                <option value="Cuti Sakit">2. Cuti Sakit</option>
                                <option value="Cuti Karena Alasan Penting">3. Cuti Karena Alasan Penting</option>
                                <option value="Cuti Besar">4. Cuti Besar</option>
                                <option value="Cuti Melahirkan">5. Cuti Melahirkan</option>
                                <option value="Cuti di Luar Tanggungan Negara">6. Cuti di Luar Tanggungan Negara</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Tanggal Mulai <span class="text-danger">*</span></label>
                            <input type="date" name="tanggal_mulai" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Tanggal Selesai <span class="text-danger">*</span></label>
                            <input type="date" name="tanggal_selesai" class="form-control" required>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Lama Cuti (Hari Kerja)</label>
                            <input type="text" id="lama_hari" class="form-control bg-light" readonly>
                            <input type="hidden" name="jumlah_hari" id="jumlah_hari_hidden">
                        </div>
                        <div class="col-md-6" id="sisa_cuti_section" style="display: none;">
                            <label class="form-label fw-bold">Sisa Cuti Tahunan Setelah Ini</label>
                            <input type="text" id="sisa_cuti_display" class="form-control bg-light text-danger" readonly>
                        </div>
                    </div>
                </div>

                <!-- Alamat dan Kontak -->
                <div class="mb-4">
                    <h6 class="text-secondary border-bottom pb-2">Alamat dan Kontak Selama Cuti</h6>
                    <div class="row mb-3">
                        <div class="col-md-8">
                            <label class="form-label fw-bold">Alamat Selama Menjalankan Cuti <span class="text-danger">*</span></label>
                            <textarea name="alamat" class="form-control" rows="2" required placeholder="Masukkan alamat lengkap selama cuti..."></textarea>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Nomor HP Aktif <span class="text-danger">*</span></label>
                            <input type="text" name="no_hp" class="form-control" value="{{ $pegawai->no_hp }}" required placeholder="08xxxxxxxxxx">
                        </div>
                    </div>
                </div>

                <!-- Alasan Cuti -->
                <div class="mb-4">
                    <label class="form-label fw-bold">Alasan / Keperluan Cuti <span class="text-danger">*</span></label>
                    <textarea name="alasan" class="form-control" rows="3" required placeholder="Jelaskan alasan atau keperluan cuti..."></textarea>
                </div>

                <!-- Upload Bukti -->
                <div class="mb-4" id="bukti_section" style="display: none;">
                <label for="file_pendukung" class="form-label">Upload Bukti Pendukung</label>
                    <input class="form-control" type="file" id="file_pendukung" name="file_pendukung" accept=".pdf,.jpg,.jpeg,.png">
                    <small class="text-muted">Format: PDF, JPG, PNG. Max 2MB</small>
                </div>

                <!-- Pejabat Yang Mengetahui -->
                <div class="mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="text-secondary border-bottom pb-2 mb-0">Pejabat Yang Mengetahui</h6>
                        <button type="button" id="tambah_pejabat" class="btn btn-outline-primary btn-sm">
                            <i class="fas fa-plus"></i> Tambah Pejabat
                        </button>
                    </div>
                    
                    <div id="pejabat_container">
                        <!-- Default dropdown pertama -->
                        <div class="row mb-3 pejabat-row" data-index="1">
                            <div class="col-md-10">
                                <label class="form-label fw-bold">
                                    Atasan Langsung / Kepala Ruangan <span class="text-danger">*</span>
                                </label>
                                <select name="atasan_id[]" class="form-select select-atasan" required>
                                    <option value="">-- Pilih Atasan --</option>
                                    @foreach ($daftarPejabat as $pejabat)
                                        @if ($pejabat->user)
                                            <option value="{{ $pejabat->user->id }}">
                                                {{ $pejabat->user->name }} - {{ $pejabat->jabatan }}
                                            </option>
                                        @endif
                                    @endforeach

                                </select>
                            </div>
                            <div class="col-md-2 d-flex align-items-end">
                                <!-- Tombol hapus tidak ditampilkan untuk dropdown pertama -->
                            </div>
                        </div>
                    </div>

                </div>

                <!-- Buttons -->
                <div class="d-flex justify-content-between">
                    <a href="{{ route('cuti.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                    <button type="submit" class="btn btn-success btn-lg">
                        <i class="fas fa-paper-plane"></i> Ajukan Permohonan Cuti
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
      const tanggalMerah = @json($hariLibur);
document.addEventListener('DOMContentLoaded', function () {
    const mulai = document.querySelector('input[name="tanggal_mulai"]');
    const selesai = document.querySelector('input[name="tanggal_selesai"]');
    const output = document.getElementById('lama_hari');
    const hiddenInput = document.getElementById('jumlah_hari_hidden');
    const jenisCuti = document.getElementById('jenis_cuti');
    const sisaCutiSection = document.getElementById('sisa_cuti_section');
    const sisaCutiDisplay = document.getElementById('sisa_cuti_display');
    const buktiSection = document.getElementById('bukti_section');
    const tahunCutiSelect = document.querySelector('select[name="tahun_cuti_diambil"]');

    const sisaCutiPerTahun = @json($sisaCutiPerTahun); // <-- gunakan data dari server
    // let tanggalMerah = [];

    // // async function fetchTanggalMerah() {
    // //     try {
    // //         const response = await fetch('https://api-harilibur.vercel.app/api');
    // //         if (response.ok) {
    // //             const data = await response.json();
    // //             tanggalMerah = data.map(item => item.holiday_date);
    // //         }
    // //     } catch (error) {
    // //         console.error('Error fetching holiday data:', error);
    // //     }
    // // }

    // fetchTanggalMerah();

    function hitungHariKerja(tglMulai, tglSelesai) {
        let start = new Date(tglMulai);
        let end = new Date(tglSelesai);
        let count = 0;

        while (start <= end) {
            const day = start.getDay();
            const tanggalFormat = start.toISOString().split('T')[0];
            if (day >= 1 && day <= 6 && !tanggalMerah.includes(tanggalFormat)) {
                count++;
            }
            start.setDate(start.getDate() + 1);
        }

        return count === 0 ? 1 : count;
    }

    function updateLamaHari() {
        const tglMulai = mulai.value;
        const tglSelesai = selesai.value;
        const tahunDipilih = tahunCutiSelect?.value;
        const sisaTahunIni = sisaCutiPerTahun[tahunDipilih] ?? 12;

        if (tglMulai && tglSelesai) {
            if (tglMulai > tglSelesai) {
                output.value = 'Tanggal tidak valid';
                hiddenInput.value = '';
                return;
            }

            const hari = hitungHariKerja(tglMulai, tglSelesai);
            output.value = hari + ' hari kerja';
            hiddenInput.value = hari;

            if (jenisCuti.value === 'Cuti Tahunan') {
                const sisaSetelah = sisaTahunIni - hari;
                sisaCutiDisplay.value = sisaSetelah + ' hari';

                if (sisaSetelah < 0) {
                    sisaCutiDisplay.classList.add('is-invalid');
                    sisaCutiDisplay.value += ' (Melebihi sisa cuti!)';
                } else {
                    sisaCutiDisplay.classList.remove('is-invalid');
                }
            }
        } else {
            output.value = '';
            hiddenInput.value = '';
        }
    }

    // === Pejabat Dinamis ===
    const tambahPejabatBtn = document.getElementById('tambah_pejabat');
    const pejabatContainer = document.getElementById('pejabat_container');
    let pejabatCount = 1;
    const maxPejabat = 4;

    function updateTambahButton() {
        tambahPejabatBtn.style.display = (pejabatCount >= maxPejabat) ? 'none' : 'inline-block';
    }

    function tambahPejabat() {
        if (pejabatCount >= maxPejabat) return;

        pejabatCount++;
        const newRow = document.createElement('div');
        newRow.className = 'row mb-3 pejabat-row';
        newRow.setAttribute('data-index', pejabatCount);

        newRow.innerHTML = `
            <div class="col-md-10">
                <label class="form-label fw-bold">Pejabat yang Mengetahui ${pejabatCount}</label>
                <select name="atasan_id[]" class="form-select">
                    <option value="">-- Pilih Pejabat --</option>
                    @foreach ($daftarPejabat as $pejabat)
                        @if ($pejabat->user)
                            <option value="{{ $pejabat->user->id }}">
                                {{ $pejabat->user->name }} - {{ $pejabat->jabatan }}
                            </option>
                        @endif
                    @endforeach

                </select>
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <button type="button" class="btn btn-outline-danger btn-sm hapus-pejabat" title="Hapus Pejabat">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
        `;

        pejabatContainer.appendChild(newRow);
        updateTambahButton();

        newRow.querySelector('.hapus-pejabat').addEventListener('click', function () {
            hapusPejabat(newRow);
        });
    }

    function hapusPejabat(row) {
        row.remove();
        pejabatCount--;
        updateTambahButton();

        const allRows = document.querySelectorAll('.pejabat-row');
        allRows.forEach((row, index) => {
            const label = row.querySelector('label');
            label.textContent = (index === 0)
                ? 'Atasan Langsung / Kepala Ruangan *'
                : `Pejabat yang Mengetahui ${index + 1}`;
            row.setAttribute('data-index', index + 1);
        });
    }

    tambahPejabatBtn.addEventListener('click', tambahPejabat);
    updateTambahButton();

    mulai.addEventListener('change', updateLamaHari);
    selesai.addEventListener('change', updateLamaHari);

    const today = new Date().toISOString().split('T')[0];
    mulai.setAttribute('min', today);
    selesai.setAttribute('min', today);
    mulai.addEventListener('change', function () {
        selesai.setAttribute('min', this.value);
    });

    jenisCuti.addEventListener('change', function () {
        const isTahunan = this.value === 'Cuti Tahunan';
        sisaCutiSection.style.display = isTahunan ? 'block' : 'none';
        buktiSection.style.display = ['Cuti Karena Alasan Penting', 'Cuti Sakit', 'Cuti Melahirkan'].includes(this.value) ? 'block' : 'none';
        updateLamaHari();
    });

    tahunCutiSelect?.addEventListener('change', updateLamaHari);
});
</script>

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