<?php

namespace App\Http\Controllers;

use App\Models\RiwayatPelatihan;
use App\Models\User;
use Illuminate\Http\Request;

class RiwayatPelatihanController extends Controller
{
    public function create($userId)
    {
        $pegawai = User::findOrFail($userId);
        return view('riwayat-pelatihan.create', compact('pegawai'));
    }

    public function store(Request $request, $userId)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'institusi' => 'nullable|string|max:100',
            'tanggal_mulai' => 'nullable|date',
            'tanggal_selesai' => 'nullable|date',
            'keterangan' => 'nullable|string',
            'file_sertifikat' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ]);
    
        $path = null;
        if ($request->hasFile('file_sertifikat')) {
            $path = $request->file('file_sertifikat')->store('sertifikat', 'public');
        }
    
        RiwayatPelatihan::create([
            'user_id' => $userId,
            'nama' => $request->nama,
            'institusi' => $request->institusi,
            'tanggal_mulai' => $request->tanggal_mulai,
            'tanggal_selesai' => $request->tanggal_selesai,
            'keterangan' => $request->keterangan,
            'file_sertifikat' => $path,
        ]);
    
        return redirect()->route('pegawai.show', $userId)->with('success', 'Data pelatihan berhasil disimpan.');
    }

    public function edit($id)
    {
        $pelatihan = RiwayatPelatihan::findOrFail($id);
        $pegawai = $pelatihan->pegawai; // relasi ke user
        return view('riwayat-pelatihan.edit', compact('pelatihan', 'pegawai'));
    }


    public function update(Request $request, $id)
    {
        $data = RiwayatPelatihan::findOrFail($id);
    
        $request->validate([
            'nama' => 'required|string|max:100',
            'institusi' => 'nullable|string|max:100',
            'tanggal_mulai' => 'nullable|date',
            'tanggal_selesai' => 'nullable|date',
            'keterangan' => 'nullable|string',
            'file_sertifikat' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ]);
    
        if ($request->hasFile('file_sertifikat')) {
            $path = $request->file('file_sertifikat')->store('sertifikat', 'public');
            $data->file_sertifikat = $path;
        }
    
        $data->update([
            'nama' => $request->nama,
            'institusi' => $request->institusi,
            'tanggal_mulai' => $request->tanggal_mulai,
            'tanggal_selesai' => $request->tanggal_selesai,
            'keterangan' => $request->keterangan,
            'file_sertifikat' => $data->file_sertifikat,
        ]);
    
        return redirect()->route('pegawai.show', $data->user_id)->with('success', 'Data pelatihan berhasil diperbarui.');
    }
}
