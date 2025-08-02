<?php

namespace App\Http\Controllers;

use App\Models\Kgb;
use App\Models\User;
use App\Models\MasterGajiPokok;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class KgbController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $kgb = $user->hasRole('Admin') ? Kgb::with('user')->latest()->get() : $user->kgb()->latest()->get();

        return view('kgb.index', compact('kgb'));
    }

    public function create()
    {
        $users = User::orderBy('name')->get();
        return view('kgb.create', compact('users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'tmt_kgb_lama' => 'nullable|date',
            'masa_kerja_golongan' => 'required',
            'golongan' => 'required',
            'sk_kgb' => 'nullable|file|mimes:pdf|max:2048',
        ]);

        $gaji_lama = $this->getGaji($request->golongan, $request->masa_kerja_golongan);
        $gaji_baru = $this->getGaji($request->golongan, $request->masa_kerja_golongan + 2);

        $skPath = null;
        if ($request->hasFile('sk_kgb')) {
            $skPath = $request->file('sk_kgb')->store('kgb_sk', 'public');
        }

        Kgb::create([
            'user_id' => $request->user_id,
            'tmt_kgb_lama' => $request->tmt_kgb_lama,
            'tmt_kgb_baru' => now()->addYears(2)->format('Y-m-d'),
            'masa_kerja_golongan' => $request->masa_kerja_golongan . ' tahun',
            'golongan' => $request->golongan,
            'gaji_lama' => $gaji_lama,
            'gaji_baru' => $gaji_baru,
            'sk_kgb' => $skPath,
            'keterangan' => $request->keterangan,
        ]);

        return redirect()->route('kgb.index')->with('success', 'KGB berhasil disimpan.');
    }

    public function edit(Kgb $kgb)
    {
        $users = User::orderBy('name')->get();
        return view('kgb.edit', compact('kgb', 'users'));
    }

    public function update(Request $request, Kgb $kgb)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'masa_kerja_golongan' => 'required',
            'golongan' => 'required',
        ]);

        $gaji_lama = $this->getGaji($request->golongan, $request->masa_kerja_golongan);
        $gaji_baru = $this->getGaji($request->golongan, $request->masa_kerja_golongan + 2);

        if ($request->hasFile('sk_kgb')) {
            if ($kgb->sk_kgb) {
                Storage::disk('public')->delete($kgb->sk_kgb);
            }
            $kgb->sk_kgb = $request->file('sk_kgb')->store('kgb_sk', 'public');
        }

        $kgb->update([
            'user_id' => $request->user_id,
            'masa_kerja_golongan' => $request->masa_kerja_golongan . ' tahun',
            'golongan' => $request->golongan,
            'gaji_lama' => $gaji_lama,
            'gaji_baru' => $gaji_baru,
            'keterangan' => $request->keterangan,
        ]);

        return redirect()->route('kgb.index')->with('success', 'KGB berhasil diperbarui.');
    }

    public function destroy(Kgb $kgb)
    {
        if ($kgb->sk_kgb) {
            Storage::disk('public')->delete($kgb->sk_kgb);
        }

        $kgb->delete();

        return back()->with('success', 'Data KGB dihapus.');
    }

    private function getGaji($golongan, $masa_kerja)
    {
        $data = MasterGajiPokok::where('golongan', $golongan)
            ->where('masa_kerja_tahun', '<=', $masa_kerja)
            ->orderByDesc('masa_kerja_tahun')
            ->first();

        return $data ? $data->gaji : 0;
    }

    public function getPegawai($id)
    {
        $user = \App\Models\User::findOrFail($id);
        return response()->json([
            'golongan' => $user->pangkat ?? '',
            'masa_kerja_golongan' => $user->lama_kerja ?? ''
        ]);
    }

}

