@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <h5 class="mb-3">➕ Tambah STR / SIP</h5>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('str-sip.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label>Jenis Dokumen</label>
            <select name="jenis" id="jenis" class="form-control" required>
                <option value="STR" {{ old('jenis') == 'STR' ? 'selected' : '' }}>STR</option>
                <option value="SIP" {{ old('jenis') == 'SIP' ? 'selected' : '' }}>SIP</option>
            </select>
        </div>

        <div class="mb-3">
            <label>Nomor STR / SIP</label>
            <input type="text" name="nomor" class="form-control" value="{{ old('nomor') }}" required>
        </div>

        <div class="mb-3">
            <label>Tanggal Terbit</label>
            <input type="date" name="tanggal_terbit" class="form-control" value="{{ old('tanggal_terbit') }}">
        </div>

        <div class="mb-3">
            <label>Tanggal Berlaku Sampai</label>
            <input type="date" name="tanggal_berlaku" id="tanggal_berlaku" class="form-control" value="{{ old('tanggal_berlaku') }}">
        </div>

        <div class="mb-3 form-check">
            <input type="checkbox" class="form-check-input" id="seumur_hidup" name="seumur_hidup" {{ old('seumur_hidup') ? 'checked' : '' }}>
            <label class="form-check-label" for="seumur_hidup">STR Seumur Hidup</label>
        </div>

        <div class="mb-3">
            <label>Upload File (PDF)</label>
            <input type="file" name="file_path" class="form-control" accept=".pdf">
        </div>

        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="{{ route('str-sip.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>

{{-- JS: Toggle disable tanggal_berlaku jika checkbox "seumur hidup" aktif --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const checkbox = document.getElementById('seumur_hidup');
        const tanggalInput = document.getElementById('tanggal_berlaku');
        const jenisSelect = document.getElementById('jenis');

        function toggleTanggalBerlaku() {
            const isStr = jenisSelect.value === 'STR';
            checkbox.parentElement.style.display = isStr ? 'block' : 'none';
            tanggalInput.disabled = isStr && checkbox.checked;

            if (checkbox.checked && isStr) {
                tanggalInput.value = '';
            }
        }

        checkbox.addEventListener('change', toggleTanggalBerlaku);
        jenisSelect.addEventListener('change', toggleTanggalBerlaku);
        toggleTanggalBerlaku(); // initial
    });
</script>
@endsection
