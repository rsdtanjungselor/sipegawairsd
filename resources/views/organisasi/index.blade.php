@extends('layouts.app')

@section('content')
<style>
  .struktur-container {
    max-width: 1200px;
    margin: auto;
    padding: 20px;
    position: relative;
  }

  .struktur-header {
    font-size: 26px;
    font-weight: bold;
    text-align: center;
    margin-bottom: 40px;
    color: #2c3e50;
  }

  .btn-edit-struktur {
    position: absolute;
    top: 0;
    right: 0;
    z-index: 2;
  }

  .struktur-card {
    background: #fff;
    border-left: 5px solid #007bff;
    border-radius: 12px;
    padding: 20px;
    margin-bottom: 25px;
    box-shadow: 0 6px 15px rgba(0, 0, 0, 0.08);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    animation: fadeIn 0.6s ease-in-out;
    text-align: center;
  }

  .struktur-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.12);
  }

  .struktur-photo {
    width: 80px;
    height: 80px;
    object-fit: cover;
    border-radius: 50%;
    border: 2px solid #007bff;
    margin-bottom: 10px;
  }

  .struktur-jabatan {
    font-weight: bold;
    color: #0d6efd;
    font-size: 18px;
    margin-bottom: 6px;
  }

  .struktur-nama a {
    color: #2d3436;
    text-decoration: none;
    font-weight: 600;
  }

  .struktur-nama a:hover {
    color: #007bff;
  }

  .struktur-nip {
    font-size: 13px;
    color: #6c757d;
  }

  .struktur-sub {
    background: #f0f2f5;
    padding: 10px 15px;
    border-left: 3px solid #6c757d;
    margin-top: 12px;
    border-radius: 6px;
    text-align: left;
  }

  .struktur-sub img {
    width: 40px;
    height: 40px;
    object-fit: cover;
    border-radius: 50%;
    margin-right: 10px;
  }

  .struktur-sub:hover {
    background: #e9ecef;
  }

  @keyframes fadeIn {
    from { opacity: 0; transform: translateY(20px); }
    to   { opacity: 1; transform: translateY(0); }
  }

  @media (max-width: 768px) {
    .btn-edit-struktur {
      position: static;
      margin-bottom: 10px;
      float: right;
    }
  }
</style>

<div class="struktur-container">
  @if (auth()->user()->hasRole('Admin'))
    <a href="{{ route('organisasi.edit') }}" class="btn btn-primary btn-edit-struktur">
      <i class="fas fa-edit"></i> Edit Struktur
    </a>
  @endif

  <div class="struktur-header">Struktur Organisasi UPTD RSD dr. H. Soemarno Sosroatmodjo</div>

  {{-- Direktur --}}
  @php $direktur = $struktur->firstWhere('jabatan', 'Direktur'); @endphp
  @if ($direktur)
    <div class="struktur-card">
      <div class="struktur-jabatan"><i class="fas fa-user-tie me-1"></i> {{ $direktur->jabatan }}</div>
      @if ($direktur->user)
        <img src="{{ $direktur->user->foto ? asset('storage/' . $direktur->user->foto) : asset('images/default-user.png') }}" class="struktur-photo">
        <div class="struktur-nama">
          <a href="{{ route('pegawai.show', $direktur->user->id) }}">
            {{ $direktur->user->name }}
          </a>
        </div>
        <div class="struktur-nip">NIP: {{ $direktur->user->nip }}</div>
      @else
        <div class="text-muted fst-italic">Belum diisi</div>
      @endif
    </div>
  @endif

  {{-- Kepala Bagian TU --}}
  @php $tu = $struktur->firstWhere('jabatan', 'Kepala Bagian Tata Usaha'); @endphp
  @if ($tu)
    <div class="struktur-card">
      <div class="struktur-jabatan"><i class="fas fa-user-shield me-1"></i> {{ $tu->jabatan }}</div>
      @if ($tu->user)
        <img src="{{ $tu->user->foto ? asset('storage/' . $tu->user->foto) : asset('images/default-user.png') }}" class="struktur-photo">
        <div class="struktur-nama">
          <a href="{{ route('pegawai.show', $tu->user->id) }}">
            {{ $tu->user->name }}
          </a>
        </div>
        <div class="struktur-nip">NIP: {{ $tu->user->nip }}</div>
      @else
        <div class="text-muted fst-italic">Belum diisi</div>
      @endif

      {{-- Sub bagian TU --}}
      @foreach ($tu->children as $child)
        <div class="struktur-sub d-flex align-items-center">
          @if ($child->user)
            <img src="{{ $child->user->foto ? asset('storage/' . $child->user->foto) : asset('images/default-user.png') }}">
          @endif
          <div>
            <strong><i class="fas fa-chevron-right text-secondary me-1"></i> {{ $child->jabatan }}</strong><br>
            @if ($child->user)
              <a href="{{ route('pegawai.show', $child->user->id) }}">{{ $child->user->name }}</a><br>
              <small class="text-muted">NIP: {{ $child->user->nip }}</small>
            @else
              <em class="text-muted">Belum diisi</em>
            @endif
          </div>
        </div>
      @endforeach
    </div>
  @endif

  {{-- Kepala Bidang --}}
  <div class="row row-cols-1 row-cols-md-3 g-4">
    @foreach ($struktur->whereIn('jabatan', [
      'Kepala Bidang Penunjang',
      'Kepala Bidang Pelayanan',
      'Kepala Bidang Pengembangan & Humas'
    ]) as $bidang)
      <div class="col">
        <div class="struktur-card h-100">
          <div class="struktur-jabatan"><i class="fas fa-user-cog me-1"></i> {{ $bidang->jabatan }}</div>
          @if ($bidang->user)
            <img src="{{ $bidang->user->foto ? asset('storage/' . $bidang->user->foto) : asset('images/default-user.png') }}" class="struktur-photo">
            <div class="struktur-nama">
              <a href="{{ route('pegawai.show', $bidang->user->id) }}">{{ $bidang->user->name }}</a>
            </div>
            <div class="struktur-nip">NIP: {{ $bidang->user->nip }}</div>
          @else
            <div class="text-muted fst-italic">Belum diisi</div>
          @endif

          {{-- Sub-bagian --}}
          @foreach ($bidang->children as $child)
            <div class="struktur-sub d-flex align-items-center">
              @if ($child->user)
                <img src="{{ $child->user->foto ? asset('storage/' . $child->user->foto) : asset('images/default-user.png') }}">
              @endif
              <div>
                <strong><i class="fas fa-chevron-right text-secondary me-1"></i> {{ $child->jabatan }}</strong><br>
                @if ($child->user)
                  <a href="{{ route('pegawai.show', $child->user->id) }}">{{ $child->user->name }}</a><br>
                  <small class="text-muted">NIP: {{ $child->user->nip }}</small>
                @else
                  <em class="text-muted">Belum diisi</em>
                @endif
              </div>
            </div>
          @endforeach
        </div>
      </div>
    @endforeach
  </div>

  {{-- Kelompok Fungsional --}}
  @php $fungsional = $struktur->firstWhere('jabatan', 'Kelompok Jabatan Fungsional'); @endphp
  @if ($fungsional)
    <div class="struktur-card mt-4">
      <div class="struktur-jabatan"><i class="fas fa-people-arrows me-1"></i> {{ $fungsional->jabatan }}</div>
      @if ($fungsional->user)
        <img src="{{ $fungsional->user->foto ? asset('storage/' . $fungsional->user->foto) : asset('images/default-user.png') }}" class="struktur-photo">
        <div class="struktur-nama">
          <a href="{{ route('pegawai.show', $fungsional->user->id) }}">
            {{ $fungsional->user->name }}
          </a>
        </div>
        <div class="struktur-nip">NIP: {{ $fungsional->user->nip }}</div>
      @else
        <!-- <div class="text-muted fst-italic">Belum diisi</div> -->
      @endif
    </div>
  @endif
</div>
@endsection
