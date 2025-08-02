@extends('layouts.app')

@section('content')
<div class="container-fluid">
  <h4>Histori Kenaikan Gaji Berkala</h4>
  @role('Admin')
    <a href="{{ route('kgb.create') }}" class="btn btn-primary mb-3">+ Tambah KGB</a>
  @endrole  

  @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif

  <table class="table table-bordered">
    <thead>
      <tr>
        <th>Nama</th>
        <th>Golongan</th>
        <th>Masa Kerja</th>
        <th>Gaji Lama</th>
        <th>Gaji Baru</th>
        <th>TMT Baru</th>
        <th>SK</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      @foreach($kgb as $row)
        <tr>
          <td>{{ $row->user->name }}</td>
          <td>{{ $row->golongan }}</td>
          <td>{{ $row->masa_kerja_golongan }}</td>
          <td>{{ number_format($row->gaji_lama, 0, ',', '.') }}</td>
          <td>{{ number_format($row->gaji_baru, 0, ',', '.') }}</td>
          <td>{{ $row->tmt_kgb_baru }}</td>
          <td>
            @if($row->sk_kgb)
              <a href="{{ asset('storage/'.$row->sk_kgb) }}" target="_blank">Lihat SK</a>
            @endif
          </td>
          <td>
            <a href="{{ route('kgb.edit', $row->id) }}" class="btn btn-sm btn-warning">Edit</a>
            <form action="{{ route('kgb.destroy', $row->id) }}" method="POST" style="display:inline-block">
              @csrf @method('DELETE')
              <button class="btn btn-sm btn-danger" onclick="return confirm('Yakin?')">Hapus</button>
            </form>
          </td>
        </tr>
      @endforeach
    </tbody>
  </table>
</div>
@endsection
