@extends('layouts.app')

@section('content')
<div class="container">
  <h4>Edit KGB</h4>

  <form action="{{ route('kgb.update', $kgb->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="mb-3">
      <label for="user_id" class="form-label">Pegawai</label>
      <select name="user_id" class="form-control" required>
        @foreach($users as $user)
          <option value="{{ $user->id }}" {{ $kgb->user_id == $user->id ? 'selected' : '' }}>
            {{ $user->name }}
          </option>
        @endforeach
      </select>
    </div>

    <div class="mb-3">
      <label for="golongan" class="form-label">Golongan</label>
      <input type="text" name="golongan" value="{{ $kgb->golongan }}" class="form-control" required>
    </div>

    <div class="mb-3">
      <label for="masa_kerja_golongan" class="form-label">Masa Kerja Golongan</label>
      <input type="text" name="masa_kerja_golongan" value="{{ $kgb->masa_kerja_golongan }}" class="form-control">
    </div>

    <div class="mb-3">
      <label for="gaji_lama" class="form-label">Gaji Lama</label>
      <input type="number" name="gaji_lama" value="{{ $kgb->gaji_lama }}" class="form-control" required>
    </div>

    <div class="mb-3">
      <label for="gaji_baru" class="form-label">Gaji Baru</label>
      <input type="number" name="gaji_baru" value="{{ $kgb->gaji_baru }}" class="form-control" required>
    </div>

    <div class="mb-3">
      <label for="tmt_kgb_lama" class="form-label">TMT KGB Lama</label>
      <input type="date" name="tmt_kgb_lama" value="{{ $kgb->tmt_kgb_lama }}" class="form-control">
    </div>

    <div class="mb-3">
      <label for="tmt_kgb_baru" class="form-label">TMT KGB Baru</label>
      <input type="date" name="tmt_kgb_baru" value="{{ $kgb->tmt_kgb_baru }}" class="form-control" required>
    </div>

    <div class="mb-3">
      <label for="sk_kgb" class="form-label">File SK KGB (PDF)</label>
      <input type="file" name="sk_kgb" class="form-control">
      @if($kgb->sk_kgb)
        <p><a href="{{ asset('storage/'.$kgb->sk_kgb) }}" target="_blank">Lihat SK Lama</a></p>
      @endif
    </div>

    <div class="mb-3">
      <label for="keterangan" class="form-label">Keterangan</label>
      <textarea name="keterangan" class="form-control">{{ $kgb->keterangan }}</textarea>
    </div>

    <button type="submit" class="btn btn-primary">Update</button>
  </form>
</div>
@endsection
