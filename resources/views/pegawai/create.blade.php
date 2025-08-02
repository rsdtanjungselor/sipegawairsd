@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Tambah Akun Pegawai</h1>

    <div class="card shadow mb-4">
        <div class="card-header bg-primary text-white">
            <strong>Formulir Tambah Data Pegawai</strong>

            @role('Admin')
                <a href="{{ route('pegawai.importForm') }}" class="btn btn-sm btn-success">
                    <i class="fas fa-file-import"></i> Import Excel
                </a>
            @endrole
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

            <form action="{{ route('pegawai.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="row">
                    <!-- Kolom Kiri -->
                    <div class="col-md-6">
                    @foreach([
                        ['name', 'Nama Lengkap', 'text'],
                        ['nip', 'NIP / NRTK', 'text'],
                        ['pangkat', 'Pangkat, Gol. Ruang', 'text'],
                        ['jabatan', 'Jabatan', 'text'],
                        ['tmt', 'TMT', 'date'],
                        ['tempat_lahir', 'Tempat Lahir', 'text'],
                        ['tanggal_lahir', 'Tanggal Lahir', 'date'],
                        ['agama', 'Agama', 'select']
                    ] as [$field, $label, $type])
                        <div class="mb-3">
                            <label>{{ $label }}</label>

                            @if ($field === 'agama')
                                <select name="{{ $field }}" class="form-control">
                                    <option value="">-- Pilih Agama --</option>
                                    @foreach(['Islam', 'Kristen', 'Katolik','Kristen Protestan', 'Hindu', 'Buddha', 'Konghucu'] as $agama)
                                        <option value="{{ $agama }}" {{ old($field) == $agama ? 'selected' : '' }}>{{ $agama }}</option>
                                    @endforeach
                                </select>
                            @else
                                <input type="{{ $type }}" name="{{ $field }}" class="form-control" value="{{ old($field) }}">
                            @endif
                        </div>
                    @endforeach
               


                        <div class="mb-3">
                            <label>Status Perkawinan</label>
                            <select name="status_perkawinan" id="status_perkawinan" class="form-control">
                                <option value="">-- Pilih --</option>
                                @foreach (['Belum Kawin', 'Kawin', 'Cerai Hidup', 'Cerai Mati'] as $status)
                                    <option value="{{ $status }}" {{ old('status_perkawinan') == $status ? 'selected' : '' }}>{{ $status }}</option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Bagian pasangan dan anak --}}
                        <div id="data-keluarga-section" style="display: none;">

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label>Nama Suami/Istri</label>
                                    <input type="text" name="nama_pasangan" class="form-control" value="{{ old('nama_pasangan') }}">
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label>Tempat Lahir Pasangan</label>
                                    <input type="text" name="tempat_lahir_pasangan" class="form-control" value="{{ old('tempat_lahir_pasangan') }}">
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label>Tanggal Lahir Pasangan</label>
                                    <input type="date" name="tanggal_lahir_pasangan" class="form-control" value="{{ old('tanggal_lahir_pasangan') }}">
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label>Tanggal Perkawinan</label>
                                    <input type="date" name="tanggal_perkawinan" class="form-control" value="{{ old('tanggal_perkawinan') }}">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label>Alamat Pasangan</label>
                                    <input type="text" name="alamat_pasangan" class="form-control" value="{{ old('alamat_pasangan') }}">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label>Status Tanggungan</label>
                                    <select name="status_tanggungan" class="form-control">
                                        <option value="">Status</option>
                                        <option value="Ditanggung" {{ old('status_tanggungan') == 'Ditanggung' ? 'selected' : '' }}>Ditanggung</option>
                                        <option value="Menanggung" {{ old('status_tanggungan') == 'Menanggung' ? 'selected' : '' }}>Menanggung</option>
                                    </select>
                                </div>
                            </div>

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
                                    @endif
                                </div>
                                <button type="button" class="btn btn-sm btn-outline-primary mt-2" onclick="tambahAnak()">+ Tambah Anak</button>
                            </div>

                        </div>

                        {{-- JS --}}
                        <script>
                            function toggleKeluargaSection() {
                                const status = document.getElementById('status_perkawinan').value;
                                const section = document.getElementById('data-keluarga-section');

                                if (status === 'Kawin' || status === 'Cerai Hidup' || status === 'Cerai Mati') {
                                    section.style.display = 'block';
                                } else {
                                    section.style.display = 'none';
                                }
                            }

                            function tambahAnak() {
                                const html = `
                                    <div class="row mb-2 anak-row">
                                        <div class="col-md-4"><input name="nama_anak[]" class="form-control" placeholder="Nama Anak"></div>
                                        <div class="col-md-4"><input name="tempat_lahir_anak[]" class="form-control" placeholder="Tempat Lahir"></div>
                                        <div class="col-md-3"><input name="tanggal_lahir_anak[]" type="date" class="form-control"></div>
                                        <div class="col-md-1 d-flex align-items-center">
                                            <button type="button" class="btn btn-danger btn-sm" onclick="this.closest('.anak-row').remove()">×</button>
                                        </div>
                                    </div>
                                `;
                                document.getElementById('anak-wrapper').insertAdjacentHTML('beforeend', html);
                            }

                            document.addEventListener('DOMContentLoaded', function () {
                                toggleKeluargaSection(); // saat pertama kali load
                                document.getElementById('status_perkawinan').addEventListener('change', toggleKeluargaSection);
                            });
                        </script>


                        <div class="mb-3">
                            <label>Alamat</label>
                            <input type="text" name="alamat" class="form-control" value="{{ old('alamat') }}">
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label>RT</label>
                                <input type="text" name="alamat_rt" class="form-control" value="{{ old('alamat_rt') }}">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>RW</label>
                                <input type="text" name="alamat_rw" class="form-control" value="{{ old('alamat_rw') }}">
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
                            <input type="text" name="{{ $field }}" class="form-control" value="{{ old($field) }}">
                        </div>
                        @endforeach
                    </div>

                    <!-- Kolom Kanan -->
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label>Jenis Kelamin</label>
                            <select name="jenis_kelamin" class="form-control">
                                <option value="">-- Pilih --</option>
                                <option value="Laki-laki" {{ old('jenis_kelamin') == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                                <option value="Perempuan" {{ old('jenis_kelamin') == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label>NIK</label>
                            <input type="text" name="nik" class="form-control" value="{{ old('nik') }}">
                        </div>

                        <div class="mb-3">
                            <label>Status Pegawai</label>
                            <select name="status_pegawai" class="form-control" required>
                                <option value="">-- Pilih Status --</option>
                                @foreach (['PNS','PPPK','TK APBD','TK BLUD','PENSIUN','KELUAR','MENINGGAL DUNIA','PEGAWAI LUAR'] as $status)
                                    <option value="{{ $status }}" {{ old('status_pegawai') == $status ? 'selected' : '' }}>{{ $status }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label>Pendidikan Terakhir</label>
                            <input type="text" name="pendidikan_terakhir" class="form-control" value="{{ old('pendidikan_terakhir') }}">
                        </div>

                        <div class="mb-3">
                            <label for="ruangan" class="form-label">Ruangan</label>
                            <select name="ruangan" id="ruangan" class="form-control">
                                @php
                                    $daftarRuangan = [
                                        'VK', 'HD', 'Anggrek', 'VIP', 'Anyelir', 'IGD', 'Laboratorium',
                                        'Bougenville', 'Daisy', 'Perinatologi', 'Flamboyan B', 'Radiologi',
                                        'Gizi', 'Ponek', 'Mawar', 'Kamar Operasi', 'Supir', 'ICU', 'CSSD',
                                        'Pendaftaran', 'Kasir', 'IPRS', 'Laundry', 'Casemix', 'Prencanaan',
                                        'Keuangan', 'Umum & Kepegawaian', 'Bidang Pelayanan', 'Komite Medik',
                                        'Komite Mutu', 'Bidang Penunjang', 'Bidang Pengembangan dan Humas',
                                        'K3RS', 'PPI', 'Satpam', 'Apotek Rawat Jalan', 'Apotek Rawat Inap',
                                        'Gudang Farmasi',
                                    ];
                                @endphp

                                <option value="">-- Pilih Ruangan --</option>
                                @foreach($daftarRuangan as $ruangan)
                                    <option value="{{ $ruangan }}" {{ old('ruangan') == $ruangan ? 'selected' : '' }}>
                                        {{ $ruangan }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label>Keterangan Pensiun / Keluar</label>
                            <input type="text" name="keterangan_pensiun" class="form-control" value="{{ old('keterangan_pensiun') }}">
                        </div>

                        <div class="mb-3">
                            <label>Foto (opsional)</label>
                            <input type="file" name="foto" class="form-control" accept="image/*">
                        </div>

                        <div class="mb-3">
                            <label>Email Login</label>
                            <input type="email" name="email" class="form-control" required value="{{ old('email') }}">
                        </div>

                        <div class="mb-3">
                            <label>Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label>Konfirmasi Password</label>
                            <input type="password" name="password_confirmation" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label>Role</label>
                            <select name="role" class="form-control" required>
                                <option value="">-- Pilih Role --</option>
                                @foreach ($roles ?? [] as $role)
                                    <option value="{{ $role }}" {{ old('role') == $role ? 'selected' : '' }}>{{ $role }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <div class="mt-4 text-end">
                    <button class="btn btn-success">
                        <i class="fas fa-save"></i> Simpan
                    </button>
                    <a href="{{ route('pegawai.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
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


@endsection