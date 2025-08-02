@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <h4 class="mb-3">Pengajuan SIP</h4>

    {{-- Tombol kembali --}}
    <div class="mb-3">
        <a href="{{ route('pengajuan-sip.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left"></i> Kembali ke Daftar Pengajuan
        </a>
    </div>

    {{-- ====== ALERT BILA STR BELUM ADA ====== --}}
    @if(!$str)
        <div class="alert alert-warning">
            <strong>Anda belum memiliki STR aktif.</strong><br>
            Silakan lengkapi data STR terlebih dahulu.
            <a href="{{ route('str-sip.create') }}" class="btn btn-sm btn-primary mt-2">
                Isi STR Sekarang
            </a>
        </div>
    @endif

    {{-- ========= FORM PENGAJUAN SIP ========= --}}
    <form method="POST" action="{{ route('pengajuan-sip.store') }}" enctype="multipart/form-data">
        @csrf

        {{-- blok fieldset supaya semua kontrol ter‑disable bila $str = null --}}
        <fieldset {{ !$str ? 'disabled' : '' }}>

            {{-- Info STR jika ada --}}
            @if($str)
                <div class="alert alert-info">
                    Nomor STR Anda: <strong>{{ $str->nomor }}</strong><br>
                    Berlaku s/d: {{ $str->tanggal_berlaku ?? 'Seumur Hidup' }}
                </div>
            @endif

            <div class="mb-3">
                <label class="form-label fw-semibold">🏥 Tempat Praktik</label>
                <input type="text" name="tempat_praktik" class="form-control shadow-sm" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">📎 Dokumen Pendukung (PDF, max 2 MB)</label>
                <input type="file" name="dokumen_pendukung" class="form-control shadow-sm"
                       accept="application/pdf" required>
            </div>

            <button type="submit" class="btn btn-success shadow-sm">
                <i class="fas fa-paper-plane"></i> Kirim Pengajuan
            </button>
        </fieldset>
    </form>
</div>
@endsection
