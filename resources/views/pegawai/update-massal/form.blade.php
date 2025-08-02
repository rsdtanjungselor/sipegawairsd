@extends('layouts.app')

@section('content')
<div class="container-fluid">

    <h1 class="h4 mb-4">
        <i class="fas fa-file-upload me-1"></i> Update Massal Pegawai
    </h1>
    @if ($errors->any())
        <div class="alert alert-danger small">
            <ul class="mb-0">
                @foreach ($errors->all() as $e)
                    <li>{{ $e }}</li>
                @endforeach
            </ul>
        </div>
    @endif


    <div class="card shadow-sm">
        <div class="card-body">

            <p class="small text-muted mb-4">
                <span class="fw-semibold">Alur:</span>
                ① Unduh template ⟶ ② Isi di Excel ⟶ ③ Upload &amp; Preview ⟶ ④ Commit.
            </p>

            <div class="d-flex flex-wrap gap-2 mb-4">
                {{-- download template --}}
                <a  href="{{ route('pegawai.update-massal.template') }}"
                    class="btn btn-success shadow-sm">
                    <i class="fas fa-download me-1"></i> Download Template
                </a>

                {{-- contoh file (opsional) --}}
                <a  href="{{ asset('sample/Template_Update_Pegawai_filled.xlsx') }}"
                    class="btn btn-outline-secondary shadow-sm">
                    <i class="far fa-eye me-1"></i> Lihat Contoh
                </a>
            </div>

            {{-- upload form --}}
            <form  action="{{ route('pegawai.update-massal.preview') }}"
                   method="POST" enctype="multipart/form-data"
                   class="row gy-3 gx-3">
                @csrf

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Upload File Excel</label>
                    <input  type="file"  name="file"
                            class="form-control @error('file') is-invalid @enderror"
                            accept=".xlsx,.xls" required>
                    @error('file')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 d-flex align-items-end gap-2">
                    <button class="btn btn-primary flex-grow-1 shadow-sm">
                        <i class="fas fa-search me-1"></i> Preview
                    </button>

                    {{-- reset input --}}
                    <button type="reset" class="btn btn-light shadow-sm">
                        <i class="fas fa-undo me-1"></i>
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>
@endsection
