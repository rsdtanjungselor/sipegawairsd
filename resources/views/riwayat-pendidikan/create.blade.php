@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <h4>Tambah Riwayat Pendidikan - {{ $pegawai->name }}</h4>
    <form action="{{ route('riwayat-pendidikan.store', $pegawai->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="form-group">
            <label>Jenjang</label>
            <select name="jenjang" class="form-control" required>
                <option value="">-- Pilih Jenjang --</option>
                <option>SD</option>
                <option>SMP</option>
                <option>SMA</option>
                <option>D-III</option>
                <option>D-IV</option>
                <option>S1</option>
                <option>S2</option>
                <option>S3</option>
            </select>
        </div>

        <div class="form-group">
            <label>Nama Instansi</label>
            <input type="text" name="nama_instansi" class="form-control" required>
        </div>

        <div class="form-group">
            <label>Jurusan</label>
            <input type="text" name="jurusan" class="form-control" required>
        </div>

        <div class="form-group">
            <label>Tahun Mulai</label>
            <input type="number" name="tahun_mulai" class="form-control" required>
        </div>

        <div class="form-group">
            <label>Tahun Selesai</label>
            <input type="number" name="tahun_selesai" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="file_ijazah">Upload Ijazah (PDF/JPG/PNG)</label>
            <input type="file" name="file_ijazah" class="form-control">
        </div>


        <div class="form-group">
            <label>Keterangan</label>
            <textarea name="keterangan" class="form-control"></textarea>
        </div>

        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('pegawai.show', $pegawai->id) }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
