@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <h5 class="mb-3">✏️ Edit STR / SIP</h5>

    <form action="{{ route('str-sip.update', $strSip->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Jenis Dokumen</label>
            <select name="jenis" id="jenis" class="form-control" required>
                <option value="STR" {{ $strSip->jenis == 'STR' ? 'selected' : '' }}>STR</option>
                <option value="SIP" {{ $strSip->jenis == 'SIP' ? 'selected' : '' }}>SIP</option>
            </select>
        </div>

        <div class="mb-3">
            <label>Nomor STR / SIP</label>
            <input type="text" name="nomor" class="form-control" value="{{ $strSip->nomor }}" required>
        </div>

        <div class="mb-3">
            <label>Tanggal Terbit</label>
            <input type="date" name="tanggal_terbit" class="form-control"
                value="{{ $strSip->tanggal_terbit ? \Carbon\Carbon::parse($strSip->tanggal_terbit)->format('Y-m-d') : '' }}">
        </div>

        <div class="mb-3">
            <label>Tanggal Berlaku Sampai</label>
            <input type="date" name="tanggal_berlaku" id="tanggal_berlaku" class="form-control"
                value="{{ $strSip->tanggal_berlaku ? \Carbon\Carbon::parse($strSip->tanggal_berlaku)->format('Y-m-d') : '' }}"
                {{ $strSip->jenis === 'STR' && is_null($strSip->tanggal_berlaku) ? 'disabled' : '' }}>
        </div>

        <div class="mb-3 form-check">
            <input type="checkbox" class="form-check-input" id="seumur_hidup" name="seumur_hidup"
                {{ $strSip->jenis === 'STR' && is_null($strSip->tanggal_berlaku) ? 'checked' : '' }}>
            <label class="form-check-label" for="seumur_hidup">STR Seumur Hidup</label>
        </div>

        <div class="mb-3">
            <label>Upload File (PDF)</label>
            <input type="file" name="file_path" class="form-control" accept=".pdf">
            @if ($strSip->file_path)
                <small class="d-block mt-1">
                    File saat ini:
                    <a href="{{ asset('storage/' . $strSip->file_path) }}" target="_blank" class="text-primary">
                        Lihat File
                    </a>
                </small>
            @endif
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('str-sip.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>

{{-- SCRIPT: Enable/Disable tanggal_berlaku berdasarkan checkbox --}}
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
        toggleTanggalBerlaku(); // initial call
    });
</script>

    @if ($strSip->logs->count())
        <div class="container-fluid mt-4">
            <h5 class="mb-3">📜 Riwayat Perubahan STR/SIP</h5>
            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle">
                    <thead class="table-dark text-center">
                        <tr>
                            <th>🧑‍💼 Diubah Oleh</th>
                            <th>📆 Tanggal</th>
                            <th>🔁 Data Lama</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($strSip->logs as $log)
                            <tr>
                                <td>{{ $log->editor->name }}</td>
                                <td>{{ $log->created_at->translatedFormat('d F Y H:i') }}</td>
                                <td>
                                    <table class="table table-sm table-borderless mb-0">
                                        @foreach ($log->data_lama as $field => $value)
                                            <tr>
                                                <td class="text-muted" width="30%">{{ \Str::headline($field) }}</td>
                                                <td>: {{ $value ?: '-' }}</td>
                                            </tr>
                                        @endforeach
                                    </table>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif


    <style>
    .timeline {
        border-left: 3px solid #0d6efd;
        padding-left: 1rem;
    }

    .timeline-item {
        position: relative;
        padding-left: 1rem;
    }

    .timeline-item::before {
        content: '';
        position: absolute;
        left: -0.65rem;
        top: 0.3rem;
        width: 1rem;
        height: 1rem;
        background-color: #0d6efd;
        border-radius: 50%;
        border: 2px solid white;
    }

    pre {
        background-color: #f8f9fa;
        border-left: 4px solid #0d6efd;
        padding: 1rem;
        border-radius: 0.4rem;
    }
</style>



@endsection
