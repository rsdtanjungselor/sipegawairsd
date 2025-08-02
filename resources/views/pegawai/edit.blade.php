@extends('layouts.app')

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
                </style>

@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">
        {{ auth()->user()->hasRole('Admin') ? 'Edit Data Pegawai' : 'Edit Profil Saya' }}
    </h1>

    <div class="card shadow mb-4">
        <div class="card-header bg-primary text-white">
            <strong>{{ auth()->user()->hasRole('Admin') ? 'Formulir Perubahan Data Pegawai' : 'Formulir Edit Profil' }}</strong>
        </div>

        <div class="card-body">
            @if ($errors->any())
                <div class="alert alert-danger">
                    <strong>Terjadi Kesalahan:</strong>
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @php $riwayat = $pegawai->riwayatTerakhir; @endphp

            <form action="{{ auth()->user()->hasRole('Admin') ? route('pegawai.update', $pegawai->id) : route('pegawai.updateProfil') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row">
                    <!-- Kolom Kiri -->
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label>Nama Lengkap</label>
                            <input type="text" name="name" class="form-control" value="{{ old('name', $pegawai->name) }}">
                        </div>

                        <div class="mb-3"> 
                            <label for="nip">NIP / NRTK</label>
                            <input type="text" id="nip" name="nip" class="form-control" value="{{ old('nip', $pegawai->nip) }}">
                        </div>

                        <script>
                        document.addEventListener('DOMContentLoaded', function () {
                            const nipInput = document.getElementById('nip');

                            function formatNip(value) {
                            const raw = value.replace(/\s+/g, '');
                            if (/^\d{18}$/.test(raw)) {
                                return `${raw.slice(0, 8)} ${raw.slice(8, 14)} ${raw.slice(14, 15)} ${raw.slice(15)}`;
                            }
                            return value;
                            }

                            // Format saat halaman pertama kali dimuat
                            nipInput.value = formatNip(nipInput.value);

                            // Format saat user mengetik
                            nipInput.addEventListener('input', function (e) {
                            const cursor = nipInput.selectionStart;
                            const raw = nipInput.value.replace(/\s+/g, '');
                            if (/^\d{0,18}$/.test(raw)) {
                                nipInput.value = formatNip(raw);
                                nipInput.setSelectionRange(cursor, cursor); // menjaga posisi kursor
                            }
                            });
                        });
                        </script>



                        @php
                            // pecah pangkat lama, contoh "Penata Muda, III/a"
                            $oldPangkat   = trim(explode(',', $pegawai->pangkat ?? '-')[0] ?? '');
                            $oldGolongan  = trim(explode(',', $pegawai->pangkat ?? '-')[1] ?? '');
                        @endphp

                        {{-- 🔔 Keterangan khusus Admin + PNS/PPPK --}}
                        @if (auth()->user()->hasRole('Admin') || in_array($pegawai->status_pegawai, ['PNS', 'PPPK']))
                            <div class="col-12">
                                <div class="alert alert-info py-2 small mb-3">
                                    <i class="fas fa-info-circle me-1"></i>
                                    Ingin mengubah Pangkat / Golongan? 
                                    Silakan buka <strong>Profil Pegawai</strong> &nbsp;➜&nbsp; 
                                    <em>Tambah Riwayat Kenaikan Pangkat&nbsp;/&nbsp;Golongan</em>.
                                </div>
                            </div>
                        @endif


                        <div class="row">
                            {{-- ========== dropdown PANGKAT ========== --}}
                            <div class="col-md-6 mb-3" id="pangkat_wrapper">
                                <label>Pangkat</label>
                                @if(auth()->user()->hasRole('Admin'))
                                    <select id="pangkat_select" class="form-select shadow-sm">
                                        <option value="">-- Pilih Pangkat --</option>
                                        @foreach ([
                                            'Juru Muda','Juru Muda TK I','Juru','Juru Tk.I','Pengatur Muda','Pengatur Muda Tk.I',
                                            'Pengatur','Pengatur Tk.I','Penata Muda','Penata Muda Tk.I','Penata','Penata Tk.I',
                                            'Pembina','Pembina Tk.I','Pembina Utama Muda','Pembina Utama Madya','Pembina Utama'
                                        ] as $p)
                                            <option value="{{ $p }}" {{ old('pangkat_select', $oldPangkat) === $p ? 'selected' : '' }}>
                                                {{ $p }}
                                            </option>
                                        @endforeach
                                    </select>
                                @else
                                    <input type="text" class="form-control bg-light" value="{{ $oldPangkat }}" readonly>
                                @endif
                            </div>

                            {{-- ========== dropdown GOLONGAN ========== --}}
                            <div class="col-md-6 mb-3" id="golongan_wrapper">
                                <label>Golongan</label>
                                @if(auth()->user()->hasRole('Admin'))
                                    <select id="golongan_select" class="form-select shadow-sm">
                                        <option value="">-- Pilih Golongan --</option>
                                        <optgroup label="PNS">
                                            @foreach (['I/a','I/b','I/c','I/d','II/a','II/b','II/c','II/d','III/a','III/b','III/c','III/d','IV/a','IV/b','IV/c','IV/d','IV/e'] as $g)
                                                <option value="{{ $g }}" {{ old('golongan_select', $oldGolongan) === $g ? 'selected' : '' }}>
                                                    {{ $g }}
                                                </option>
                                            @endforeach
                                        </optgroup>
                                        <optgroup label="PPPK">
                                            @foreach (['I','II','III','IV','V','VI','VII','VIII','IX','X','XI','XII'] as $g)
                                                <option value="{{ $g }}" {{ old('golongan_select', $oldGolongan) === $g ? 'selected' : '' }}>
                                                    {{ $g }}
                                                </option>
                                            @endforeach
                                        </optgroup>
                                    </select>
                                @else
                                    <input type="text" class="form-control bg-light" value="{{ $oldGolongan }}" readonly>
                                @endif
                            </div>

                            {{-- kolom gabungan --}}
                            <div class="col-12 mb-3">
                                <label>Pangkat / Gol. Ruang</label>
                                <input type="text" id="pangkat_combined" name="pangkat"
                                    class="form-control"
                                    value="{{ old('pangkat', $pegawai->pangkat ?? '-') }}"
                                    readonly>
                            </div>
                        </div>

                        <script>
                            document.addEventListener('DOMContentLoaded', () => {

                                const statusSelect   = document.getElementById('status_pegawai');
                                const pangkatSelect  = document.getElementById('pangkat_select');
                                const golSelect      = document.getElementById('golongan_select');
                                const combinedInput  = document.getElementById('pangkat_combined');
                                const pangkatWrap    = document.getElementById('pangkat_wrapper');
                                const golWrap        = document.getElementById('golongan_wrapper');

                                /* ---------- Inisialisasi dari nilai lama ---------- */
                                function initFromCombinedValue() {
                                    const combined = (combinedInput.value || '').trim();
                                    if (!combined || combined === '-') return;

                                    if (combined.includes(',')) {                 // PNS
                                        const [p, g] = combined.split(',').map(s => s.trim());
                                        if (p) pangkatSelect.value = p;
                                        if (g) golSelect.value     = g;
                                    } else {                                      // PPPK (hanya golongan)
                                        golSelect.value = combined;
                                    }
                                }

                                /* ---------- Render ulang tampilan + gabungan ---------- */
                                function render() {
                                    const status = (statusSelect?.value || '').toLowerCase();
                                    const p = pangkatSelect.value;
                                    const g = golSelect.value;

                                    if (status === 'pns') {
                                        pangkatWrap.style.display = 'block';
                                        golWrap.style.display     = 'block';
                                        combinedInput.value       = (p && g) ? `${p}, ${g}` : (p || g || '-');
                                    } else if (status === 'pppk') {
                                        pangkatWrap.style.display = 'none';
                                        golWrap.style.display     = 'block';
                                        combinedInput.value       = g || '-';
                                    } else {                                    // Non‑PNS & non‑PPPK
                                        pangkatWrap.style.display = 'none';
                                        golWrap.style.display     = 'none';
                                        combinedInput.value       = '-';
                                    }
                                }

                                /* ---------- Jalankan ---------- */
                                initFromCombinedValue();   // set dropdown dari data lama
                                render();                  // tampilkan sesuai status

                                /* ---------- Event listener ---------- */
                                statusSelect?.addEventListener('change', render);
                                pangkatSelect.addEventListener('change', render);
                                golSelect.addEventListener('change', render);
                            });
                            </script>

                        @php
                            $opsiJenis = ['Struktural','Fungsional Umum','Fungsional Tertentu'];
                        @endphp

                        @if (auth()->user()->hasRole('Admin') || in_array($pegawai->status_pegawai, ['PNS','PPPK']))
                            <div class="mb-3">
                                <label>Jenis Jabatan</label>
                                <select name="jenis_jabatan" class="form-control">
                                    <option value="">-- Pilih Jenis Jabatan --</option>
                                    @foreach ($opsiJenis as $jj)
                                        <option value="{{ $jj }}"
                                            {{ old('jenis_jabatan', $pegawai->jenis_jabatan) === $jj ? 'selected' : '' }}>
                                            {{ $jj }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        @endif

                        <div class="mb-3">
                            <label>Nama Jabatan</label>
                            <input type="text" name="jabatan" class="form-control" value="{{ old('jabatan', $riwayat->jabatan_baru ?? $pegawai->jabatan) }}">
                        </div>

                        <div class="mb-3">
                            <label>TMT</label>
                            <input type="date" name="tmt" class="form-control" value="{{ old('tmt', $pegawai->tmt) }}">
                        </div>

                        <div class="mb-3">
                            <label>Tempat Lahir</label>
                            <input type="text" name="tempat_lahir" class="form-control" value="{{ old('tempat_lahir', $pegawai->tempat_lahir) }}">
                        </div>

                        <div class="mb-3">
                            <label>Tanggal Lahir</label>
                            <input type="date" name="tanggal_lahir" class="form-control" value="{{ old('tanggal_lahir', $pegawai->tanggal_lahir) }}">
                        </div>

                        <div class="mb-3">
                            <label>Agama</label>
                            <select name="agama" class="form-control">
                                <option value="">-- Pilih Agama --</option>
                                @foreach(['Islam', 'Kristen', 'Katolik', 'Kristen Protestan', 'Hindu', 'Buddha', 'Konghucu'] as $agama)
                                    <option value="{{ $agama }}" {{ old('agama', $pegawai->agama) == $agama ? 'selected' : '' }}>{{ $agama }}</option>
                                @endforeach
                            </select>
                        </div>

                        {{-- tambahkan tepat sebelum #data-keluarga-section atau di mana saja di kolom kiri --}}
                        <div class="mb-3">
                            <label>Status Perkawinan</label>
                            <select name="status_perkawinan" id="status_perkawinan" class="form-control">
                                <option value="">-- Pilih --</option>
                                @foreach (['Belum Kawin','Kawin','Cerai Hidup','Cerai Mati'] as $s)
                                    <option value="{{ $s }}"
                                        {{ old('status_perkawinan',$pegawai->status_perkawinan) == $s ? 'selected' : '' }}>
                                        {{ $s }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                    
                        {{-- Bagian pasangan & anak --}}
                        <div id="data-keluarga-section" style="display: none;">

                            {{-- Data Pasangan --}}
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label>Nama Suami/Istri</label>
                                    <input type="text" name="nama_pasangan" class="form-control" value="{{ old('nama_pasangan', $pegawai->nama_pasangan) }}">
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label>Tempat Lahir Pasangan</label>
                                    <input type="text" name="tempat_lahir_pasangan" class="form-control" value="{{ old('tempat_lahir_pasangan', $pegawai->tempat_lahir_pasangan) }}">
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label>Tanggal Lahir Pasangan</label>
                                    <input type="date" name="tanggal_lahir_pasangan" class="form-control" value="{{ old('tanggal_lahir_pasangan', $pegawai->tanggal_lahir_pasangan) }}">
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label>Tanggal Perkawinan</label>
                                    <input type="date" name="tanggal_perkawinan" class="form-control" value="{{ old('tanggal_perkawinan', $pegawai->tanggal_perkawinan) }}">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label>Alamat Pasangan</label>
                                    <input type="text" name="alamat_pasangan" class="form-control" value="{{ old('alamat_pasangan', $pegawai->alamat_pasangan) }}">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label>Status Tanggungan</label>
                                    <select name="status_tanggungan" class="form-control">
                                        <option value="">-- Pilih Status --</option>
                                        <option value="Ditanggung" {{ old('status_tanggungan', $pegawai->status_tanggungan) == 'Ditanggung' ? 'selected' : '' }}>Ditanggung</option>
                                        <option value="Menanggung" {{ old('status_tanggungan', $pegawai->status_tanggungan) == 'Menanggung' ? 'selected' : '' }}>Menanggung</option>
                                    </select>
                                </div>
                            </div>

                            {{-- Data Anak --}}
                            <div class="mb-3">
                                <label class="form-label fw-bold">Data Anak</label>
                                <div id="anak-wrapper">
                                    @if (old('nama_anak'))
                                        @foreach (old('nama_anak') as $i => $nama)
                                            <div class="row mb-2 anak-row">
                                                <div class="col-md-4"><input name="nama_anak[]" class="form-control" placeholder="Nama Anak" value="{{ $nama }}"></div>
                                                <div class="col-md-4"><input name="tempat_lahir_anak[]" class="form-control" placeholder="Tempat Lahir" value="{{ old('tempat_lahir_anak')[$i] }}"></div>
                                                <div class="col-md-3"><input name="tanggal_lahir_anak[]" type="date" class="form-control" value="{{ old('tanggal_lahir_anak')[$i] }}"></div>
                                                <div class="col-md-1 d-flex align-items-center">
                                                    <button type="button" class="btn btn-danger btn-sm" onclick="this.closest('.anak-row').remove()">×</button>
                                                </div>
                                            </div>
                                        @endforeach
                                    @elseif(isset($pegawai) && $pegawai->anak)
                                        @foreach ($pegawai->anak as $anak)
                                            <div class="row mb-2 anak-row">
                                                <div class="col-md-4"><input name="nama_anak[]" class="form-control" placeholder="Nama Anak" value="{{ $anak->nama }}"></div>
                                                <div class="col-md-4"><input name="tempat_lahir_anak[]" class="form-control" placeholder="Tempat Lahir" value="{{ $anak->tempat_lahir }}"></div>
                                                <div class="col-md-3"><input name="tanggal_lahir_anak[]" type="date" class="form-control" value="{{ $anak->tanggal_lahir }}"></div>
                                                <div class="col-md-1 d-flex align-items-center">
                                                    <button type="button" class="btn btn-danger btn-sm" onclick="this.closest('.anak-row').remove()">×</button>
                                                </div>
                                            </div>
                                        @endforeach
                                    @endif
                                </div>
                                <button type="button" class="btn btn-sm btn-outline-primary mt-2" onclick="tambahAnak()">+ Tambah Anak</button>
                            </div>
                        </div>

                        {{-- JS: Toggle tampil data pasangan & anak --}}
                        <script>
                            function toggleKeluargaSection() {
                                const selected = document.getElementById('status_perkawinan').value;
                                const section = document.getElementById('data-keluarga-section');

                                if (selected === 'Kawin' || selected === 'Cerai Hidup' || selected === 'Cerai Mati') {
                                    section.style.display = 'block';
                                } else {
                                    section.style.display = 'none';
                                }
                            }

                            document.addEventListener('DOMContentLoaded', function () {
                                toggleKeluargaSection(); // initial check saat load
                                document.getElementById('status_perkawinan').addEventListener('change', toggleKeluargaSection);
                            });

                            function tambahAnak() {
                                const html = `
                                <div class="row mb-2 anak-row">
                                    <div class="col-md-4"><input name="nama_anak[]" class="form-control" placeholder="Nama Anak"></div>
                                    <div class="col-md-4"><input name="tempat_lahir_anak[]" class="form-control" placeholder="Tempat Lahir"></div>
                                    <div class="col-md-3"><input name="tanggal_lahir_anak[]" type="date" class="form-control"></div>
                                    <div class="col-md-1 d-flex align-items-center">
                                        <button type="button" class="btn btn-danger btn-sm" onclick="this.closest('.anak-row').remove()">×</button>
                                    </div>
                                </div>`;
                                document.getElementById('anak-wrapper').insertAdjacentHTML('beforeend', html);
                            }
                        </script>



                        <script>
                            function tambahAnak() {
                                const wrapper = document.getElementById('anak-wrapper');
                                const html = `
                                <div class="row mb-2">
                                    <div class="col-md-4"><input name="nama_anak[]" class="form-control" placeholder="Nama Anak"></div>
                                    <div class="col-md-4"><input name="tempat_lahir_anak[]" class="form-control" placeholder="Tempat Lahir"></div>
                                    <div class="col-md-4"><input name="tanggal_lahir_anak[]" type="date" class="form-control"></div>
                                </div>`;
                                wrapper.insertAdjacentHTML('beforeend', html);
                            }
                        </script>




                        <div class="mb-3">
                            <label>Alamat</label>
                            <input type="text" name="alamat" class="form-control" value="{{ old('alamat', $pegawai->alamat) }}">
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label>RT</label>
                                <input type="text" name="alamat_rt" class="form-control" value="{{ old('alamat_rt', $pegawai->alamat_rt) }}">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>RW</label>
                                <input type="text" name="alamat_rw" class="form-control" value="{{ old('alamat_rw', $pegawai->alamat_rw) }}">
                            </div>
                        </div>

                        @foreach([
                            ['alamat_kel', 'Kelurahan / Desa'],
                            ['alamat_kec', 'Kecamatan'],
                            ['alamat_kab', 'Kabupaten'],
                            ['alamat_prov', 'Provinsi']
                        ] as [$field, $label])
                        <div class="mb-3">
                            <label>{{ $label }}</label>
                            <input type="text" name="{{ $field }}" class="form-control" value="{{ old($field, $pegawai->$field) }}">
                        </div>
                        @endforeach

                        <div class="mb-3">
                            <label>Lama Kerja (otomatis)</label>
                            <input type="text" class="form-control bg-gray" value="{{ $pegawai->lama_kerja ?? '-' }}" disabled>
                        </div>

                        <div class="mb-3">
                            <label>Umur (otomatis)</label>
                            <input type="text" class="form-control bg-gray" value="{{ $pegawai->umur ? $pegawai->umur . ' Tahun' : '-' }}" disabled>
                        </div>
                    </div>

                    <!-- Kolom Kanan -->
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label>Jenis Kelamin</label>
                            <select name="jenis_kelamin" class="form-control">
                                <option value="">-- Pilih --</option>
                                <option value="Laki-laki" {{ old('jenis_kelamin', $pegawai->jenis_kelamin) == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                                <option value="Perempuan" {{ old('jenis_kelamin', $pegawai->jenis_kelamin) == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label>NIK</label>
                            <input type="text" name="nik" class="form-control" value="{{ old('nik', $pegawai->nik) }}">
                        </div>
                        <div class="mb-3">
                            <label>Status Pegawai</label>

                            @if(auth()->user()->hasRole('Admin'))
                                <select name="status_pegawai" id="status_pegawai" class="form-control">
                                <option value="">-- Pilih Status --</option>
                                @foreach (['PNS','PPPK','TK APBD','TK BLUD','PENISUN','KELUAR','MENINGGAL DUNIA'] as $status)
                                    <option value="{{ $status }}" {{ old('status_pegawai', $pegawai->status_pegawai) == $status ? 'selected' : '' }}>
                                        {{ $status }}
                                    </option>
                                @endforeach

                                @role('Admin') {{-- hanya untuk role admin --}}
                                    <option value="PEGAWAI LUAR" {{ old('status_pegawai', $pegawai->status_pegawai) == 'PEGAWAI LUAR' ? 'selected' : '' }}>
                                        PEGAWAI LUAR
                                    </option>
                                @endrole

                                </select>
                            @else
                                <input type="text" class="form-control" value="{{ $pegawai->status_pegawai }}" disabled>
                                <input type="hidden" name="status_pegawai" value="{{ $pegawai->status_pegawai }}">
                            @endif
                        </div>

                        <div class="mb-3">
                            <label>Pendidikan Terakhir</label>
                            <input type="text" name="pendidikan_terakhir" class="form-control" value="{{ old('pendidikan_terakhir', $pegawai->pendidikan_terakhir) }}">
                        </div>

                      <!-- Bidang -->
                        <div class="mb-3">
                            <label for="bidang" class="form-label">Bagian/Bidang</label><br>
                            <select name="bidang" id="bidang" class="form-select">
                                <option value="">- Pilih Bidang -</option>
                                <option value="Bagian Tata Usaha" {{ $pegawai->bidang == 'Bagian Tata Usaha' ? 'selected' : '' }}>Bagian Tata Usaha</option>
                                <option value="Bidang Pelayanan" {{ $pegawai->bidang == 'Bidang Pelayanan' ? 'selected' : '' }}>Bidang Pelayanan</option>
                                <option value="Bidang Penunjang" {{ $pegawai->bidang == 'Bidang Penunjang' ? 'selected' : '' }}>Bidang Penunjang</option>
                                <option value="Bidang Pengembangan & Humas" {{ $pegawai->bidang == 'Bidang Pengembangan & Humas' ? 'selected' : '' }}>Bidang Pengembangan & Humas</option>
                            </select>
                        </div>

                       <!-- Sub Bidang -->
                        <div class="mb-3">
                            <label for="sub_bidang" class="form-label">Sub Bagian/Bidang</label><br>
                            <select name="sub_bidang" id="sub_bidang" class="form-select">
                                <option value="">- Pilih Sub Bidang -</option>
                                <!-- Diisi via JavaScript -->
                            </select>
                        </div>

                        @php
                            $bidangLama = old('bidang', $pegawai->bidang ?? '');
                            $subBidangLama = old('sub_bidang', $pegawai->sub_bidang ?? '');
                        @endphp

                        <script>
                            const subBidangOptions = {
                                "Bagian Tata Usaha": [
                                    "Sub Bagian Perecanaan",
                                    "Sub Bagian Keuangan",
                                    "Sub Bagian Umum & Kepegawaian"
                                ],
                                "Bidang Pelayanan": [
                                    "Seksi Pelayanan Medis",
                                    "Seksi Keperawatan & Kebidanan"
                                ],
                                "Bidang Penunjang": [
                                    "Seksi Penunjang Klinik",
                                    "Seksi Penunjang Non Klinik"
                                ],
                                "Bidang Pengembangan & Humas": [
                                    "Seksi Pengembangan Rumah Sakit",
                                    "Seksi Humas & Hukum"
                                ]
                            };

                            function updateSubBidang(selectedBidang, selectedSub = '') {
                                const subSelect = document.getElementById('sub_bidang');
                                subSelect.innerHTML = '<option value="">- Pilih Sub Bidang -</option>';
                                if (selectedBidang && subBidangOptions[selectedBidang]) {
                                    subBidangOptions[selectedBidang].forEach(sub => {
                                        const option = document.createElement('option');
                                        option.value = sub;
                                        option.text = sub;
                                        if (sub === selectedSub) {
                                            option.selected = true;
                                        }
                                        subSelect.appendChild(option);
                                    });
                                }
                            }

                            document.addEventListener('DOMContentLoaded', function () {
                                const bidangElement = document.getElementById('bidang');
                                const bidangLama = @json($bidangLama);
                                const subBidangLama = @json($subBidangLama);

                                if (bidangElement) {
                                    // Set nilai bidang dari server (jika belum diatur)
                                    if (!bidangElement.value && bidangLama) {
                                        bidangElement.value = bidangLama;
                                    }

                                    // Isi sub bidang sesuai bidang
                                    updateSubBidang(bidangElement.value, subBidangLama);

                                    // Update sub bidang setiap kali bidang berubah
                                    bidangElement.addEventListener('change', function () {
                                        updateSubBidang(this.value, '');
                                    });
                                }
                            });
                        </script>



                        <!-- Atasan Langsung -->
                        <div class="mb-3">
                            <label for="atasan_id" class="form-label">Atasan Langsung</label>
                            <select name="atasan_id" class="form-select">
                                <option value="">- Pilih Atasan -</option>
                                @foreach($listPegawai as $p)
                                    @if($p->roles->contains('name', 'Staf Direksi'))
                                        <option value="{{ $p->id }}" {{ $pegawai->atasan_id == $p->id ? 'selected' : '' }}>
                                            {{ $p->name }} - {{ $p->jabatan }}
                                        </option>
                                    @endif
                                @endforeach
                            </select>
                        </div>


                        <div class="mb-3">
                            <label for="kepala_ruangan_id" class="form-label">Kepala Ruangan</label>
                            <select name="kepala_ruangan_id" id="kepala_ruangan_id" class="form-select">
                                <option value="">— Tidak Ada Kepala Ruangan —</option>
                                <option value="{{ $pegawai->id }}" 
                                    {{ old('kepala_ruangan_id', $pegawai->kepala_ruangan_id) == $pegawai->id ? 'selected' : '' }}>
                                    Saya Sendiri Kepala Ruangan
                                </option>
                                @foreach($listPegawai->where('status_pegawai', 'PNS') as $p)
                                    @if ($p->id != $pegawai->id)
                                        <option value="{{ $p->id }}" 
                                            {{ old('kepala_ruangan_id', $pegawai->kepala_ruangan_id) == $p->id ? 'selected' : '' }}>
                                            {{ $p->name }} - {{ $p->jabatan }}
                                        </option>
                                    @endif
                                @endforeach
                            </select>
                        </div>


                        <div class="mb-3">
                            <label for="ruangan" class="form-label">Ruangan</label>
                            <select name="ruangan" id="ruangan" class="form-control">
                                @php
                                    $daftarRuangan = [
                                        'Direktur',
                                        'VK',
                                        'HD',
                                        'Anggrek',
                                        'VIP',
                                        'Anyelir',
                                        'IGD',
                                        'Laboratorium',
                                        'Bougenville',
                                        'Daisy',
                                        'Perinatologi',
                                        'Flamboyan B',
                                        'Radiologi',
                                        'Gizi',
                                        'Ponek',
                                        'Mawar',
                                        'Kamar Operasi',
                                        'Supir',
                                        'ICU',
                                        'CSSD',
                                        'Pendaftaran',
                                        'Rekam Medik',
                                        'Fisioterapi',
                                        'Lab Patologi Anotomi',
                                        'Kasir',
                                        'IPRS',
                                        'Laundry',
                                        'Casemix',
                                        'Perencanaan',
                                        'Keuangan',
                                        'Umum & Kepegawaian',
                                        'Bidang Pelayanan',
                                        'Komite Medik',
                                        'Komite Mutu',
                                        'Bidang Penunjang',
                                        'Bidang Pengembangan dan Humas',
                                        'K3RS',
                                        'PPI',
                                        'Satpam',
                                        'Apotek Rawat Jalan',
                                        'Apotek Rawat Inap',
                                        'Gudang Farmasi',
                                        'Poli Dalam',
                                        'Poli Jiwa',
                                        'Poli Anak',
                                        'Poli Gigi',
                                        'Poli Mata',
                                        'Poli THT',
                                        'Poli Bedah',
                                        'Poli Geriatri',
                                        'Poli Paruh',
                                        'Poli Jantung',
                                        'Poli Saraf',
                                        'Poli Kulit',
                                        'Poli Kandungan',
                                        'Poli Neonatologi'
                                    ];
                                @endphp

                                @foreach($daftarRuangan as $ruangan)
                                    <option value="{{ $ruangan }}" {{ old('ruangan', $pegawai->ruangan) == $ruangan ? 'selected' : '' }}>
                                        {{ $ruangan }}
                                    </option>
                                @endforeach
                            </select>
                        </div>


                        <div class="mb-3">
                            <label>Keterangan Pensiun / Keluar</label>
                            <input type="text" name="keterangan_pensiun" class="form-control" value="{{ old('keterangan_pensiun', $pegawai->keterangan_pensiun) }}">
                        </div>

                        <div class="mb-3">
                            <label>Foto (kosongkan jika tidak diganti)</label>
                            <input type="file" name="foto" class="form-control" accept="image/*">
                            @if ($pegawai->foto)
                                <small class="text-muted">Lihat: <a href="{{ asset('storage/' . $pegawai->foto) }}" target="_blank">Foto Saat Ini</a></small>
                            @endif
                        </div>

                        <div class="mb-3">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control" required value="{{ old('email', $pegawai->email) }}">
                        </div>

                        <div class="mb-3">
                            <label for="no_hp" class="form-label">Nomor HP</label>
                            <input type="text" name="no_hp" id="no_hp"
                                class="form-control"
                                value="{{ old('no_hp', $pegawai->no_hp ?? '') }}"
                                autocomplete="tel">
                        </div>

                        @role('Admin')
                            <div class="mb-3">
                                <label>Password Baru (opsional)</label>
                                <input type="password" name="password"
                                    class="form-control"
                                    autocomplete="new-password"
                                    placeholder="Kosongkan jika tidak diganti">
                                <small class="text-muted">Kosongkan jika tidak ingin mengganti password.</small>
                            </div>
                        {{-- ⛔ Hapus field konfirmasi password --}}
                        <div class="mb-3">
                            <label>Role</label>
                            <select name="role" class="form-control" required>
                                <option value="">-- Pilih Role --</option>
                                @foreach ($roles ?? [] as $role)
                                    <option value="{{ $role }}" {{ $pegawai->hasRole($role) ? 'selected' : '' }}>{{ $role }}</option>
                                @endforeach
                            </select>
                        </div>
                        @endrole

                    </div>
                </div>

                <div class="mt-4 text-end">
                    <button class="btn btn-success">
                        <i class="fas fa-save"></i> Simpan Perubahan
                    </button>
                    <a href="{{ auth()->user()->hasRole('Admin') ? route('pegawai.index') : route('pegawai.profile') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Batal
                    </a>
                </div>
            </form>
            @push('scripts')
            <script>
                function tambahAnak() {
                    const wrapper = document.getElementById('anak-wrapper');
                    const row = document.createElement('div');
                    row.className = 'row mb-2 anak-row';
                    row.innerHTML = `
                        <div class="col-md-3"><input name="nama_anak[]" class="form-control" placeholder="Nama Anak"></div>
                        <div class="col-md-3"><input name="tempat_lahir_anak[]" class="form-control" placeholder="Tempat Lahir"></div>
                        <div class="col-md-3"><input name="tanggal_lahir_anak[]" type="date" class="form-control"></div>
                                               <div class="col-md-1 d-flex align-items-center">
                            <button type="button" class="btn btn-danger btn-sm" onclick="this.closest('.anak-row').remove()">&times;</button>
                        </div>`;
                    wrapper.appendChild(row);
                }
            </script>
            @endpush

        </div>
    </div>
</div>
@endsection
