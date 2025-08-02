@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Edit Struktur Organisasi</h1>

    <form action="{{ route('organisasi.update') }}" method="POST">
        @csrf
        <div class="row">
            @foreach ($struktur as $item)
            <div class="col-lg-6 mb-4">
                <div class="card shadow mb-4">
                    <div class="card-header py-3 bg-primary text-white">
                        <h6 class="m-0 font-weight-bold">{{ $item->jabatan }}</h6>
                    </div>
                    <div class="card-body">
                        <div class="form-group">
                            <label class="font-weight-bold">Pilih Pegawai</label>
                            <select name="struktur[{{ $item->id }}]" class="form-control">
                                <option value="">-- Pilih Pegawai --</option>
                                @foreach ($users as $user)
                                    <option value="{{ $user->id }}" {{ $item->user_id == $user->id ? 'selected' : '' }}>
                                        {{ $user->name }} ({{ $user->nip }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Sub-jabatan --}}
                        @if ($item->children->count())
                        <hr>
                        <h6 class="text-primary mb-2">Sub-Bagian:</h6>
                        @foreach ($item->children as $child)
                            <div class="mb-3 pl-3 border-left">
                                <strong>{{ $child->jabatan }}</strong>
                                <select name="struktur[{{ $child->id }}]" class="form-control mt-2">
                                    <option value="">-- Pilih Pegawai --</option>
                                    @foreach ($users as $user)
                                        <option value="{{ $user->id }}" {{ $child->user_id == $user->id ? 'selected' : '' }}>
                                            {{ $user->name }} ({{ $user->nip }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        @endforeach
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <div class="text-right">
            <button type="submit" class="btn btn-success btn-lg">
                <i class="fas fa-save"></i> Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection
