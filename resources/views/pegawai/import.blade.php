@extends('layouts.app')

@section('content')
<div class="container">
    <h4>Import Data Pegawai</h4>
    <form action="{{ route('pegawai.import') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label for="file">Pilih File Excel (.xlsx / .csv)</label>
            <input type="file" name="file" class="form-control" required accept=".xls,.xlsx,.csv">
        </div>
        <button type="submit" class="btn btn-success">Import</button>
    </form>
</div>
@endsection
