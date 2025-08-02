<?php

namespace App\Http\Controllers;

use App\Models\RiwayatPendidikan;
use App\Models\User;
use Illuminate\Http\Request;

class RiwayatPendidikanController extends Controller
{
    public function create($userId)
    {
        $pegawai = User::findOrFail($userId);
        return view('riwayat-pendidikan.create', compact('pegawai'));
    }

    public function store(Request $request, $userId)
    {
        $request->validate([
            'jenjang' => 'required|string|max:50',
            'nama_instansi' => 'required|string|max:100',
            'jurusan' => 'required|string|max:100',
            'tahun_mulai' => 'required|integer',
            'tahun_selesai' => 'required|integer',
            'keterangan' => 'nullable|string',
            'file_ijazah' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ]);
    
        $filePath = null;
        if ($request->hasFile('file_ijazah')) {
            $filePath = $request->file('file_ijazah')->store('ijazah', 'public');
        }
    
        RiwayatPendidikan::create([
            'user_id' => $userId,
            'jenjang' => $request->jenjang,
            'nama_instansi' => $request->nama_instansi,
            'jurusan' => $request->jurusan,
            'tahun_mulai' => $request->tahun_mulai,
            'tahun_selesai' => $request->tahun_selesai,
            'keterangan' => $request->keterangan,
            'file_ijazah' => $filePath,
        ]);
    
        return redirect()->route('pegawai.show', $userId)->with('success', 'Riwayat pendidikan berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $data = RiwayatPendidikan::findOrFail($id);
        $pegawai = $data->user;
        return view('riwayat-pendidikan.edit', compact('data', 'pegawai'));
    }

    public function update(Request $request, $id)
    {
        $data = RiwayatPendidikan::findOrFail($id);
    
        $request->validate([
            'jenjang' => 'required|string|max:50',
            'nama_instansi' => 'required|string|max:100',
            'jurusan' => 'required|string|max:100',
            'tahun_mulai' => 'required|integer',
            'tahun_selesai' => 'required|integer',
            'keterangan' => 'nullable|string',
            'file_ijazah' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ]);
    
        if ($request->hasFile('file_ijazah')) {
            $path = $request->file('file_ijazah')->store('ijazah', 'public');
            $data->file_ijazah = $path;
        }
    
        $data->update([
            'jenjang' => $request->jenjang,
            'nama_instansi' => $request->nama_instansi,
            'jurusan' => $request->jurusan,
            'tahun_mulai' => $request->tahun_mulai,
            'tahun_selesai' => $request->tahun_selesai,
            'keterangan' => $request->keterangan,
            'file_ijazah' => $data->file_ijazah,
        ]);
    
        return redirect()->route('pegawai.show', $data->user_id)->with('success', 'Riwayat pendidikan berhasil diperbarui.');
    }
}
