@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-6">
    <div class="flex justify-between items-center mb-4">
        <h2 class="text-2xl font-semibold text-gray-800">
            Detail Pengajuan Cuti - {{ $user->name }}
        </h2>
        <a href="{{ route('cuti.index_operator') }}" class="text-blue-600 hover:underline">
            <i class="fas fa-arrow-left mr-1"></i> Kembali
        </a>
    </div>

    @forelse ($cutis as $cuti)
        <div class="bg-white shadow rounded-lg p-6 mb-6 border-l-4 border-blue-500">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <h3 class="text-lg font-semibold text-gray-700">{{ $cuti->jenis_cuti }}</h3>
                    <p class="text-sm text-gray-500">
                        Tanggal: 
                        <span class="font-medium">{{ $cuti->tanggal_mulai->format('d M Y') }}</span> s/d 
                        <span class="font-medium">{{ $cuti->tanggal_selesai->format('d M Y') }}</span>
                        ({{ $cuti->lama_hari }} hari)
                    </p>
                </div>
                <div class="text-right">
                    <span class="inline-block px-3 py-1 text-sm rounded-full 
                        {{ $cuti->final_status === 'disetujui' ? 'bg-green-100 text-green-700' : 
                           ($cuti->final_status === 'ditolak' ? 'bg-red-100 text-red-700' : 'bg-yellow-100 text-yellow-700') }}">
                        Status: {{ ucfirst($cuti->final_status ?? 'Menunggu') }}
                    </span>
                </div>
            </div>

            <div class="mt-3">
                <p class="text-sm text-gray-600"><strong>Alasan:</strong> {{ $cuti->alasan }}</p>
                <p class="text-sm text-gray-600"><strong>Tanggal Pengajuan:</strong> {{ $cuti->tanggal_pengajuan->format('d M Y') }}</p>
            </div>

            <div class="mt-4 text-sm text-gray-700">
                <strong>Status Persetujuan:</strong><br>
                <div class="flex flex-col sm:flex-row sm:gap-6 mt-1">
                    <div>
                        Operator: 
                        <span class="font-semibold 
                            {{ $cuti->status_operator === 'disetujui' ? 'text-green-600' : 'text-yellow-600' }}">
                            {{ ucfirst($cuti->status_operator ?? 'Menunggu') }}
                        </span>
                    </div>
                    <div>
                        Atasan: 
                        <span class="font-semibold 
                            {{ $cuti->status_atasan === 'disetujui' ? 'text-green-600' : 'text-yellow-600' }}">
                            {{ ucfirst($cuti->status_atasan ?? 'Menunggu') }}
                        </span>
                    </div>
                </div>
            </div>

            @if ($cuti->final_status === 'disetujui')
                <div class="mt-4 flex gap-2">
                    <a href="{{ route('cuti.cetak.permohonan', $cuti->id) }}" target="_blank"
                       class="inline-flex items-center px-3 py-2 text-sm bg-blue-600 text-white rounded hover:bg-blue-700">
                        <i class="fas fa-file-pdf mr-2"></i> Cetak Permohonan
                    </a>
                    <a href="{{ route('cuti.cetak.blanko', $cuti->id) }}" target="_blank"
                       class="inline-flex items-center px-3 py-2 text-sm bg-gray-600 text-white rounded hover:bg-gray-700">
                        <i class="fas fa-file-signature mr-2"></i> Cetak Blanko
                    </a>
                </div>
            @endif
        </div>
    @empty
        <div class="bg-yellow-100 text-yellow-800 px-4 py-3 rounded">
            Tidak ada pengajuan cuti untuk pegawai ini.
        </div>
    @endforelse
</div>
@endsection
