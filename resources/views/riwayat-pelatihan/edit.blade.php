@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <h4 class="mb-4">Edit Riwayat Pelatihan / Sertifikasi</h4>

    <form action="{{ route('riwayat-pelatihan.update', $pelatihan->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        {{-- Nama Pelatihan --}}
        <div class="mb-3">
            <label for="nama">Nama Pelatihan / Sertifikasi</label>
            <input type="text" name="nama" id="nama" class="form-control" value="{{ old('nama', $pelatihan->nama) }}" required>
        </div>

        {{-- Institusi --}}
        <div class="mb-3">
            <label for="institusi">Penyelenggara / Institusi</label>
            <input type="text" name="institusi" id="institusi" class="form-control" value="{{ old('institusi', $pelatihan->institusi) }}">
        </div>

        {{-- Tanggal Mulai & Selesai --}}
        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="tanggal_mulai">Tanggal Mulai</label>
                <input type="date" name="tanggal_mulai" id="tanggal_mulai" class="form-control"
                    value="{{ old('tanggal_mulai', $pelatihan->tanggal_mulai ? $pelatihan->tanggal_mulai->format('Y-m-d') : '') }}">
            </div>
            <div class="col-md-6 mb-3">
                <label for="tanggal_selesai">Tanggal Selesai</label>
                <input type="date" name="tanggal_selesai" id="tanggal_selesai" class="form-control"
                    value="{{ old('tanggal_selesai', $pelatihan->tanggal_selesai ? $pelatihan->tanggal_selesai->format('Y-m-d') : '') }}">
            </div>
        </div>

        <div class="mb-3">
            <label for="file_sertifikat">Upload Sertifikat (PDF/JPG/PNG)</label>
            <input type="file" name="file_sertifikat" class="form-control">
        </div>


        {{-- Keterangan --}}
        <div class="mb-3">
            <label for="keterangan">Keterangan</label>
            <textarea name="keterangan" id="keterangan" class="form-control" rows="3">{{ old('keterangan', $pelatihan->keterangan) }}</textarea>
        </div>

        {{-- Tombol --}}
        <div class="mt-4">
            <button class="btn btn-success">
                <i class="fas fa-save me-1"></i> Update
            </button>
            <a href="{{ route('pegawai.show', $pelatihan->user_id) }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-1"></i> Kembali
            </a>
        </div>
    </form>
</div>
@endsection
