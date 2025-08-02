@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <h4 class="mb-4">Edit Riwayat Pendidikan</h4>

    <form action="{{ route('riwayat-pendidikan.update', $data->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="jenjang">Tingkat Pendidikan</label>
            <select name="jenjang" id="jenjang" class="form-control" required>
                <option value="">-- Pilih --</option>
                @foreach (['SD','SMP','SMA', 'D-III', 'D-IV','S1', 'S2', 'S3'] as $jenjang)
                    <option value="{{ $jenjang }}" {{ $data->jenjang == $jenjang ? 'selected' : '' }}>
                        {{ $jenjang }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="nama_instansi">Nama Sekolah / Universitas</label>
            <input type="text" name="nama_instansi" class="form-control" value="{{ $data->nama_instansi }}" required>
        </div>

        <div class="mb-3">
            <label for="jurusan">Jurusan</label>
            <input type="text" name="jurusan" class="form-control" value="{{ $data->jurusan }}">
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="tahun_mulai">Tahun Masuk</label>
                <input type="text" name="tahun_mulai" class="form-control" value="{{ $data->tahun_mulai }}">
            </div>
            <div class="col-md-6 mb-3">
                <label for="tahun_selesai">Tahun Lulus</label>
                <input type="text" name="tahun_selesai" class="form-control" value="{{ $data->tahun_selesai }}">
            </div>
        </div>

        <div class="mb-3">
            <label for="file_ijazah">Upload Ijazah (PDF/JPG/PNG)</label>
            <input type="file" name="file_ijazah" class="form-control">
        </div>


        <div class="mb-3">
            <label for="keterangan">Keterangan</label>
            <textarea name="keterangan" class="form-control" rows="2">{{ $data->keterangan }}</textarea>
        </div>

        <div class="mt-4">
            <button class="btn btn-success">
                <i class="fas fa-save me-1"></i> Perbarui
            </button>
            <a href="{{ route('pegawai.show', $data->user_id) }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-1"></i> Kembali
            </a>
        </div>
    </form>
</div>
@endsection
