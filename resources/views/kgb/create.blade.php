@extends('layouts.app')

@section('content')
<div class="container-fluid">
  <h4>Tambah Kenaikan Gaji Berkala</h4>
  <form action="{{ route('kgb.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="mb-3">
      <label>Pegawai</label>
      <select name="user_id" class="form-control">
        @foreach($users as $u)
          <option value="{{ $u->id }}">{{ $u->name }} ({{ $u->nip }})</option>
        @endforeach
      </select>
    </div>
    <div class="mb-3">
      <label>TMT KGB Lama</label>
      <input type="date" name="tmt_kgb_lama" class="form-control">
    </div>
    <div class="mb-3">
      <label>Golongan</label>
      <input type="text" name="golongan" class="form-control">
    </div>
    <div class="mb-3">
      <label>Masa Kerja Golongan (tahun)</label>
      <input type="number" name="masa_kerja_golongan" class="form-control">
    </div>
    <div class="mb-3">
      <label>Upload SK (PDF)</label>
      <input type="file" name="sk_kgb" class="form-control">
    </div>
    <div class="mb-3">
      <label>Keterangan</label>
      <textarea name="keterangan" class="form-control"></textarea>
    </div>
    <button class="btn btn-success">Simpan</button>
  </form>
</div>
@endsection
