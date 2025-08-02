{{-- resources/views/riwayat-karier/edit.blade.php --}}
@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <h3 class="mb-4">
        <i class="fas fa-edit me-2"></i> Edit Riwayat Kenaikan Pangkat/Gol.Ruang &amp; Jabatan
    </h3>

    <form action="{{ route('riwayat-karier.update', [$riwayat->id, $user->id]) }}"
          method="POST" enctype="multipart/form-data"
          class="card shadow-lg p-4">
        @csrf
        @method('PUT')

        @php
            // Penanda status pegawai
            $status = $user->status_pegawai ?? '';

            // --- data “sebelumnya” ― langsung pakai field riwayat
            $pangkatPrev  = $riwayat->pangkat_sebelumnya  ?? '-';
            $golonganPrev = $riwayat->golongan_sebelumnya ?? '-';
            $jabatanPrev  = $riwayat->jabatan_sebelumnya  ?? '-';

            // --- data “baru” yg akan diedit
            $pangkatNow  = $riwayat->pangkat_baru;
            $golonganNow = $riwayat->golongan_baru;
            $gabunganNow = trim($pangkatNow . ($golonganNow ? ', '.$golonganNow : ''));
        @endphp

        <div class="row g-3">

            {{-- ========== SEBELUMNYA ========== --}}
            <div class="col-12">
                <h5 class="mb-2 border-bottom pb-1 text-muted">🕒 Sebelumnya</h5>
            </div>

            @if ($status === 'PNS')
                {{-- Pangkat sebelumnya (readonly) --}}
                <div class="col-md-4">
                    <label class="form-label"><i class="fas fa-award me-1"></i> Pangkat Sebelumnya</label>
                    <input type="text" class="form-control" value="{{ $pangkatPrev }}" readonly>
                </div>
            @endif

            {{-- Golongan sebelumnya (readonly) --}}
            <div class="col-md-4">
                <label class="form-label"><i class="fas fa-layer-group me-1"></i> Golongan Sebelumnya</label>
                <input type="text" class="form-control" value="{{ $golonganPrev }}" readonly>
            </div>

            {{-- Jabatan sebelumnya (readonly) --}}
            <div class="{{ $status === 'PNS' ? 'col-md-4' : 'col-md-8' }}">
                <label class="form-label"><i class="fas fa-briefcase me-1"></i> Jabatan Sebelumnya</label>
                <input type="text" class="form-control" value="{{ $jabatanPrev }}" readonly>
            </div>


            {{-- ========== SETELAH PERUBAHAN ========== --}}
            <div class="col-12 mt-4">
                <h5 class="mb-2 border-bottom pb-1 text-muted">📈 Setelah Perubahan</h5>
            </div>

            {{-- Kolom gabungan readonly --}}
            <div class="col-md-12">
                <label class="form-label">Pangkat / Gol. Ruang</label>
                <input type="text" id="pangkat_combined" name="pangkat"
                       class="form-control"
                       value="{{ old('pangkat', $gabunganNow ?: '-') }}" readonly>
            </div>

            {{-- Dropdown PANGKAT (hanya PNS) --}}
            @if ($status === 'PNS')
                <div class="col-md-2 mb-3">
                    <label for="pangkat_select" class="form-label">Pangkat</label>
                    <select id="pangkat_select" name="pangkat_baru"
                            class="form-select shadow-sm @error('pangkat_baru') is-invalid @enderror">
                        <option value="">-- Pilih Pangkat --</option>
                        @foreach ([
                            'Juru Muda','Juru Muda TK I','Juru','Juru Tk.I',
                            'Pengatur Muda','Pengatur Muda Tk.I','Pengatur','Pengatur Tk.I',
                            'Penata Muda','Penata Muda Tk.I','Penata','Penata Tk.I',
                            'Pembina','Pembina Tk.I','Pembina Utama Muda',
                            'Pembina Utama Madya','Pembina Utama'
                        ] as $p)
                            <option value="{{ $p }}"
                                {{ old('pangkat_baru', $pangkatNow) === $p ? 'selected' : '' }}>
                                {{ $p }}
                            </option>
                        @endforeach
                    </select>
                    @error('pangkat_baru')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            @else
                <input type="hidden" name="pangkat_baru" value="-">
            @endif

            {{-- Dropdown GOLONGAN --}}
            <div class="col-md-2 mb-3">
                <label for="golongan_select" class="form-label">Golongan</label>
                <select id="golongan_select" name="golongan_baru"
                        class="form-select shadow-sm @error('golongan_baru') is-invalid @enderror">
                    <option value="">-- Pilih Golongan --</option>
                    <optgroup label="PNS">
                        @foreach (['I/a','I/b','I/c','I/d','II/a','II/b','II/c','II/d',
                                   'III/a','III/b','III/c','III/d','IV/a','IV/b','IV/c','IV/d','IV/e'] as $g)
                            <option value="{{ $g }}"
                                {{ old('golongan_baru', $golonganNow) === $g ? 'selected' : '' }}>
                                {{ $g }}
                            </option>
                        @endforeach
                    </optgroup>
                    <optgroup label="PPPK">
                        @foreach (['I','II','III','IV','V','VI','VII','VIII','IX','X','XI','XII'] as $g)
                            <option value="{{ $g }}"
                                {{ old('golongan_baru', $golonganNow) === $g ? 'selected' : '' }}>
                                {{ $g }}
                            </option>
                        @endforeach
                    </optgroup>
                </select>
                @error('golongan_baru')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            {{-- JS pembentuk gabungan --}}
            @push('scripts')
            <script>
                const pangkatSel  = document.getElementById('pangkat_select');
                const golSel      = document.getElementById('golongan_select');
                const gabInp      = document.getElementById('pangkat_combined');

                function updateCombo(){
                    const p = pangkatSel ? pangkatSel.value.trim() : '';
                    const g = golSel.value.trim();
                    gabInp.value = p && g ? `${p}, ${g}` : (p || g);
                }
                if (pangkatSel) pangkatSel.addEventListener('change',updateCombo);
                golSel.addEventListener('change',updateCombo);
                window.addEventListener('DOMContentLoaded',updateCombo);
            </script>
            @endpush


            {{-- Jabatan baru + toggle “Tetap” --}}
            <div class="col-md-12 mt-4">
                <label class="form-label"><i class="fas fa-briefcase me-1"></i> Jabatan</label>
                <div class="input-group">
                    <input type="text" id="jabatan_baru" name="jabatan_baru"
                           class="form-control @error('jabatan_baru') is-invalid @enderror"
                           value="{{ old('jabatan_baru', $riwayat->jabatan_baru) }}" required>
                    <span class="input-group-text bg-white border-start-0">
                        <div class="form-switch m-0">
                            <input class="form-check-input toggle-tetap" type="checkbox"
                                   id="jabatan_tetap" name="jabatan_tetap" value="1"
                                   {{ old('jabatan_tetap') ? 'checked' : '' }}>
                            <label class="form-check-label ms-2 small fw-semibold" for="jabatan_tetap">
                                <i class="fas fa-thumbtack me-1"></i>Tetap
                            </label>
                        </div>
                    </span>
                </div>
                @error('jabatan_baru')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            {{-- Toggle styling --}}
            @push('styles')
            <style>
            .toggle-tetap.form-check-input{
                width:2.5rem;height:1.3rem;cursor:pointer;background:#e9ecef;border-color:#ced4da;
                transition:background-color .25s,border-color .25s;
            }
            .toggle-tetap.form-check-input:focus{box-shadow:none;}
            .toggle-tetap.form-check-input:checked{
                background:#198754;border-color:#198754;
                background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='white' viewBox='0 0 16 16'%3E%3Cpath d='M13.854 3.146a.5.5 0 0 1 0 .708l-7.5 7.5a.5.5 0 0 1-.708 0l-3-3a.5.5 0 1 1 .708-.708L6 10.293l7.146-7.147a.5.5 0 0 1 .708 0z'/%3E%3C/svg%3E");
                background-size:.65rem;background-position:center;
            }
            </style>
            @endpush

            {{-- Sinkron toggle jabatan --}}
            @push('scripts')
            <script>
                const prevJab  = @json($user->jabatan);
                const jabInp   = document.getElementById('jabatan_baru');
                const chkJab   = document.getElementById('jabatan_tetap');
                function syncJab(){
                    if(chkJab.checked){
                        jabInp.value = prevJab ?? '';
                        jabInp.readOnly = true;
                        jabInp.classList.add('bg-light');
                    }else{
                        jabInp.readOnly = false;
                        jabInp.classList.remove('bg-light');
                    }
                }
                chkJab.addEventListener('change',syncJab);
                window.addEventListener('DOMContentLoaded',syncJab);
            </script>
            @endpush


            {{-- Tanggal & SK --}}
            <div class="col-md-4 mt-4">
                <label class="form-label"><i class="fas fa-calendar-alt me-1"></i> Tanggal Perubahan</label>
                <input type="date" name="tanggal_perubahan"
                       class="form-control @error('tanggal_perubahan') is-invalid @enderror"
                       value="{{ old('tanggal_perubahan', $riwayat->tanggal_perubahan ? \Illuminate\Support\Carbon::parse($riwayat->tanggal_perubahan)->format('Y-m-d') : '') }}"
                       required>
                @error('tanggal_perubahan')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="col-md-4 mt-4">
                <label class="form-label"><i class="fas fa-file-signature me-1"></i> Nomor / Dasar SK</label>
                <input type="text" name="sk_dasar"
                       class="form-control @error('sk_dasar') is-invalid @enderror"
                       value="{{ old('sk_dasar', $riwayat->sk_dasar) }}" required>
                @error('sk_dasar')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="col-md-4 mt-4">
                <label class="form-label"><i class="fas fa-upload me-1"></i> Upload File SK (PDF)</label>
                <input type="file" name="file_sk"
                       class="form-control @error('file_sk') is-invalid @enderror" accept=".pdf">
                <small class="text-muted">Ukuran maksimal 2MB</small>
                @error('file_sk')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror

                @if ($riwayat->file_sk)
                    <small class="d-block mt-2">
                        File saat ini:
                        <a href="{{ asset('storage/'.$riwayat->file_sk) }}" target="_blank">
                            <i class="fas fa-file-pdf"></i> Lihat SK
                        </a>
                    </small>
                @endif
            </div>

        </div>

        {{-- Tombol aksi --}}
        <div class="d-flex justify-content-between mt-4">
            <a href="{{ auth()->user()->hasRole('Admin') ? route('pegawai.show',$user->id) : route('pegawai.profile') }}"
               class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection
