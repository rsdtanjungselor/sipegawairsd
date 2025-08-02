<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SisaCuti;
use App\Models\User;

class SisaCutiController extends Controller
{
    public function index()
    {
        $users = User::with('sisaCuti')
            ->whereIn('status_pegawai', ['PNS', 'PPPK', 'TK BLUD', 'TK APBD'])
            ->orderByRaw("FIELD(status_pegawai, 'PNS', 'PPPK', 'TK BLUD', 'TK APBD')")
            ->orderBy('name')
            ->get();
    
        return view('cuti.sisa', compact('users'));
    }  
    

    public function update(Request $request, $id)
    {
        $request->validate([
            'jumlah' => 'required|integer|min:0|max:100',  // sisa cuti (jumlah tersisa)
            'diambil' => 'nullable|integer|min:0|max:100', // jumlah cuti yang diambil
            'tahun' => 'required|digits:4'
        ]);

        // Ambil data atau buat baru jika belum ada
        $cuti = SisaCuti::updateOrCreate(
            ['user_id' => $id, 'tahun' => $request->tahun],
            [
                'jumlah' => $request->jumlah,
                'diambil' => $request->diambil ?? 0, // default 0 jika tidak diisi
            ]
        );

        return back()->with('success', 'Sisa cuti tahun ' . $request->tahun . ' berhasil diperbarui.');
    }
    
    public function updateAll(Request $request, $id)
    {
        $request->validate([
            'tahun' => 'required|array',
            'jumlah' => 'required|array',
        ]);

        foreach ($request->tahun as $i => $tahun) {
            $jumlah = $request->jumlah[$i];

            SisaCuti::updateOrCreate(
                ['user_id' => $id, 'tahun' => $tahun],
                ['jumlah' => $jumlah]
            );
        }

        return back()->with('success', 'Semua sisa cuti pegawai berhasil diperbarui.');
    }

}
