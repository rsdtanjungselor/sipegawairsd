@extends('layouts.app')

@section('content')
<div class="container">
    <h4 class="mb-3">Edit Pejabat Mengetahui</h4>

    <form action="{{ route('cuti.pejabat.update', $pejabat->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Nama Pegawai</label>
            <select name="user_id" id="userSelect" class="form-select" required>
                <option value="">-- Pilih Nama --</option>
                @foreach ($users as $user)
                    <option value="{{ $user->id }}"
                        data-nip="{{ $user->nip }}"
                        data-pangkat="{{ $user->pangkat }}"
                        data-jabatan="{{ $user->jabatan }}"
                        {{ $user->id == $pejabat->user_id ? 'selected' : '' }}>
                        {{ $user->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Jabatan</label>
            <input type="text" name="jabatan" id="jabatanInput" class="form-control" value="{{ $pejabat->jabatan }}" required>
        </div>

        <div class="mb-3">
            <label>Pangkat</label>
            <input type="text" name="pangkat" id="pangkatInput" class="form-control" value="{{ $pejabat->pangkat }}" readonly required>
        </div>

        <div class="mb-3">
            <label>NIP</label>
            <input type="text" name="nip" id="nipInput" class="form-control" value="{{ $pejabat->nip }}" readonly required>
        </div>

        <div class="mb-3">
            <label>Status Aktif</label>
            <select name="aktif" class="form-select" required>
                <option value="1" {{ $pejabat->aktif == 1 ? 'selected' : '' }}>Aktif</option>
                <option value="0" {{ $pejabat->aktif == 0 ? 'selected' : '' }}>Tidak Aktif</option>
            </select>
        </div>

        <button class="btn btn-success">Update</button>
        <a href="{{ route('cuti.pejabat.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left me-1"></i> Kembali</a>
    </form>
</div>

{{-- JS untuk autofill --}}
<script>
    document.getElementById('userSelect').addEventListener('change', function () {
        const selectedOption = this.options[this.selectedIndex];
        const jabatan = selectedOption.getAttribute('data-jabatan') || '';
        const pangkat = selectedOption.getAttribute('data-pangkat') || '';
        const nip = selectedOption.getAttribute('data-nip') || '';

        document.getElementById('jabatanInput').value = jabatan;
        document.getElementById('pangkatInput').value = pangkat;
        document.getElementById('nipInput').value = nip;
    });
</script>

<style>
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

    .table-daftar-pegawai td,
    .table-daftar-pegawai th {
        font-size: .80rem;
    }
</style>
@endsection
