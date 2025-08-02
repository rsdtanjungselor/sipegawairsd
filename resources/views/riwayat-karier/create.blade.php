@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <h3 class="mb-4">
        <i class="fas fa-plus-circle me-2"></i> Tambah Riwayat Kenaikan Pangkat/Gol.Ruang & Jabatan
    </h3>

    <form action="{{ route('riwayat-karier.store', $user->id) }}" method="POST" enctype="multipart/form-data" class="card shadow-lg p-4">
        @csrf
    
        <div class="row g-3">
            {{-- Pangkat & Jabatan Sebelumnya --}}
            <div class="col-12">
                <h5 class="mb-2 border-bottom pb-1 text-muted">🕒 Sebelumnya</h5>
            </div>
            @php
                use Illuminate\Support\Str;

                $gabungan = trim($user->pangkat ?? '');
                $status = $user->status_pegawai ?? '';
                $pangkatClean  = $gabungan;
                $golonganClean = '';

                if ($status === 'PPPK') {
                    $pangkatClean = '-';
                    $golonganClean = $gabungan; // PPPK hanya golongan, contoh: "V"
                } else {
                    if (Str::contains($gabungan, '(') && Str::contains($gabungan, ')')) {
                        $pangkatClean  = trim(Str::before($gabungan, '('));
                        $golonganClean = trim(Str::between($gabungan, '(', ')'));
                    } elseif (Str::contains($gabungan, ',')) {
                        [$pangkatClean, $golonganClean] = array_map('trim', explode(',', $gabungan, 2));
                    } elseif (preg_match('/(IV|III|II|I)\/[A-Da-d]/', $gabungan, $m)) {
                        $golonganClean = $m[0];
                        $pangkatClean  = trim(Str::replaceLast($m[0], '', $gabungan));
                    }
                }
            @endphp




            @if ($user->status_pegawai === 'PNS')
            {{-- Pangkat Sebelumnya --}}
            <div class="col-md-4">
                <label class="form-label"><i class="fas fa-award me-1"></i> Pangkat Sebelumnya</label>
                <input type="text" name="pangkat_sebelumnya"
                    class="form-control @error('pangkat_sebelumnya') is-invalid @enderror"
                    value="{{ old('pangkat_sebelumnya', $pangkatClean) }}" readonly>
                @error('pangkat_sebelumnya') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        @endif

        {{-- Golongan Sebelumnya --}}
        <div class="col-md-4">
            <label class="form-label"><i class="fas fa-layer-group me-1"></i> Golongan Sebelumnya</label>
            <input type="text" name="golongan_sebelumnya"
                class="form-control @error('golongan_sebelumnya') is-invalid @enderror"
                value="{{ old('golongan_sebelumnya', $golonganClean) }}" readonly>
            @error('golongan_sebelumnya') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>



            {{-- Jabatan Sebelumnya --}}
            <div class="col-md-4">
                <label for="jabatan_sebelumnya" class="form-label">
                    <i class="fas fa-briefcase me-1"></i> Jabatan Sebelumnya
                </label>
                <input type="text" name="jabatan_sebelumnya"
                    class="form-control @error('jabatan_sebelumnya') is-invalid @enderror"
                    value="{{ old('jabatan_sebelumnya', $user->jabatan) }}" readonly>
                @error('jabatan_sebelumnya')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>


            {{-- Pangkat & Jabatan Baru --}}
            <div class="col-12 mt-4">
                <h5 class="mb-2 border-bottom pb-1 text-muted">📈 Setelah Perubahan</h5>
            </div>

            {{-- 1. Field Gabungan (Readonly, hasil dari dropdown) --}}
            <div class="col-md-12">
                <label for="pangkat_combined" class="form-label">Pangkat / Gol. Ruang</label>
                <input type="text" id="pangkat_combined" name="pangkat" class="form-control" 
                    value="{{ old('pangkat', '-') }}" readonly>
            </div>

            @if ($user->status_pegawai === 'PNS')
                {{-- 2. Dropdown Pangkat --}}
                <div class="col-md-2 mb-3" id="pangkat_wrapper">
                    <label for="pangkat_select" class="form-label">Pangkat</label>
                    <select id="pangkat_select" name="pangkat_baru" class="form-select shadow-sm @error('pangkat_baru') is-invalid @enderror">
                        <option value="">-- Pilih Pangkat --</option>
                        @foreach ([ 'Juru Muda','Juru Muda TK I','Juru','Juru Tk.I','Pengatur Muda','Pengatur Muda Tk.I','Pengatur','Pengatur Tk.I','Penata Muda','Penata Muda Tk.I','Penata','Penata Tk.I','Pembina','Pembina Tk.I','Pembina Utama Muda','Pembina Utama Madya','Pembina Utama' ] as $p)
                            <option value="{{ $p }}" {{ old('pangkat_baru') === $p ? 'selected' : '' }}>{{ $p }}</option>
                        @endforeach
                    </select>
                    @error('pangkat_baru') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            @else
                <input type="hidden" name="pangkat_baru" value="-">
            @endif


            {{-- 3. Dropdown Golongan --}}
            <div class="col-md-2 mb-3" id="golongan_wrapper">
                <label for="golongan_select" class="form-label">Golongan</label>
                <select id="golongan_select" name="golongan_baru" class="form-select shadow-sm @error('golongan_baru') is-invalid @enderror">
                    <option value="">-- Pilih Golongan --</option>
                    <optgroup label="PNS">
                        @foreach (['I/a','I/b','I/c','I/d','II/a','II/b','II/c','II/d','III/a','III/b','III/c','III/d','IV/a','IV/b','IV/c','IV/d','IV/e'] as $g)
                            <option value="{{ $g }}" {{ old('golongan_baru') === $g ? 'selected' : '' }}>
                                {{ $g }}
                            </option>
                        @endforeach
                    </optgroup>
                    <optgroup label="PPPK">
                        @foreach (['I','II','III','IV','V','VI','VII','VIII','IX','X','XI','XII'] as $g)
                            <option value="{{ $g }}" {{ old('golongan_baru') === $g ? 'selected' : '' }}>
                                {{ $g }}
                            </option>
                        @endforeach
                    </optgroup>
                </select>
                @error('golongan_baru') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            @push('scripts')
            <script>
                const pangkatSelect = document.getElementById('pangkat_select');
                const golonganSelect = document.getElementById('golongan_select');
                const combinedField = document.getElementById('pangkat_combined');

                function updateGabungan() {
                    const pangkat = pangkatSelect.value.trim();
                    const golongan = golonganSelect.value.trim();
                    let result = '';

                    if (pangkat && golongan) {
                        result = `${pangkat}, ${golongan}`;
                    } else if (pangkat) {
                        result = pangkat;
                    } else if (golongan) {
                        result = golongan;
                    }

                    combinedField.value = result;
                }

                pangkatSelect.addEventListener('change', updateGabungan);
                golonganSelect.addEventListener('change', updateGabungan);

                window.addEventListener('DOMContentLoaded', updateGabungan);
            </script>
            @endpush




            {{-- ✅ Jabatan Baru + Toggle “Tetap” --}}
            <div class="col-md-12 mt-4">
                <label class="form-label">
                    <i class="fas fa-briefcase me-1"></i> Jabatan
                </label>

                <div class="input-group">
                    {{-- input jabatan --}}
                    <input type="text"
                        name="jabatan_baru"
                        id="jabatan_baru"
                        class="form-control @error('jabatan_baru') is-invalid @enderror"
                        value="{{ old('jabatan_baru') }}"
                        required>

                    {{-- toggle switch --}}
                    <span class="input-group-text bg-white border-start-0">
                        <div class="form-switch m-0">
                            <input class="form-check-input toggle-tetap" type="checkbox"
                                id="jabatan_tetap"
                                name="jabatan_tetap"
                                value="1"
                                {{ old('jabatan_tetap') ? 'checked' : '' }}>
                            <label class="form-check-label ms-2 fw-semibold small" for="jabatan_tetap">
                                <i class="fas fa-thumbtack me-1"></i>Tetap
                            </label>
                        </div>
                    </span>
                </div>

                @error('jabatan_baru') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            @push('styles')
            <style>
            /* --- Custom toggle style --- */
            .toggle-tetap.form-check-input {
                width: 2.5rem;            /* panjang */
                height: 1.3rem;           /* tinggi  */
                cursor: pointer;
                background-color: #e9ecef;
                border-color: #ced4da;
                transition: background-color .25s, border-color .25s;
            }
            .toggle-tetap.form-check-input:focus {
                box-shadow: none;
            }
            .toggle-tetap.form-check-input:checked {
                background-color: #198754;   /* bootstrap “success” */
                border-color: #198754;
                background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='white' class='bi bi-check' viewBox='0 0 16 16'%3E%3Cpath d='M13.854 3.146a.5.5 0 0 1 0 .708l-7.5 7.5a.5.5 0 0 1-.708 0l-3-3a.5.5 0 1 1 .708-.708L6 10.293l7.146-7.147a.5.5 0 0 1 .708 0z'/%3E%3C/svg%3E");
                background-size: 0.65rem;
                background-position: center;
            }
            </style>
            @endpush

            @push('scripts')
            <script>
                const prevJabatan   = @json($user->jabatan);
                const jabatanInput  = document.getElementById('jabatan_baru');
                const jabatanTetap  = document.getElementById('jabatan_tetap');

                function syncJabatan() {
                    if (jabatanTetap.checked) {
                        jabatanInput.value    = prevJabatan ?? '';
                        jabatanInput.readOnly = true;
                        jabatanInput.classList.add('bg-light');
                    } else {
                        jabatanInput.readOnly = false;
                        jabatanInput.classList.remove('bg-light');
                        if (!@json(old('jabatan_baru'))) jabatanInput.value = '';
                    }
                }

                jabatanTetap.addEventListener('change', syncJabatan);
                window.addEventListener('DOMContentLoaded', syncJabatan);
            </script>
            @endpush




            {{-- Tanggal & SK --}}
            <div class="col-md-4 mt-4">
                <label for="tanggal_perubahan" class="form-label"><i class="fas fa-calendar-alt me-1"></i> Tanggal Perubahan</label>
                <input type="date" name="tanggal_perubahan" class="form-control @error('tanggal_perubahan') is-invalid @enderror" value="{{ old('tanggal_perubahan') }}" required>
                @error('tanggal_perubahan') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-4 mt-4">
                <label for="sk_dasar" class="form-label"><i class="fas fa-file-signature me-1"></i> Nomor / Dasar SK</label>
                <input type="text" name="sk_dasar" class="form-control @error('sk_dasar') is-invalid @enderror" value="{{ old('sk_dasar') }}" required>
                @error('sk_dasar') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            {{-- Upload SK --}}
            <div class="col-md-4 mt-4">
                <label for="file_sk" class="form-label"><i class="fas fa-upload me-1"></i> Upload File SK (PDF)</label>
                <input type="file" name="file_sk" class="form-control @error('file_sk') is-invalid @enderror" accept=".pdf">
                <small class="text-muted">Ukuran maksimal 2MB</small>
                @error('file_sk') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
            </div>
        </div>

        {{-- Tombol Aksi --}}
        <div class="d-flex justify-content-between mt-4">
            <a href="{{ auth()->user()->hasRole('Admin') ? route('pegawai.show', $user->id) : route('pegawai.profile') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
            <button type="submit" class="btn btn-success">
                <i class="fas fa-save"></i> Simpan Riwayat
            </button>
        </div>
    </form>
</div>
@endsection
