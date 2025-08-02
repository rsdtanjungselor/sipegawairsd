<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PejabatMengetahui;
use App\Models\User;

class PejabatMengetahuiController extends Controller
{
    public function index()
    {
        $data = PejabatMengetahui::with('user')->get();
        return view('cuti.pejabat.index', compact('data'));
    }

    public function create()
    {
        $users = User::select('id', 'name', 'pangkat', 'jabatan', 'nip')->orderBy('name')->get();
        return view('cuti.pejabat.create', compact('users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'jabatan' => 'required|string|max:255',
            'nip' => 'required|string|max:25',
            'pangkat' => 'required|string|max:100',
            'aktif' => 'required|boolean',
        ]);

        PejabatMengetahui::create([
            'user_id' => $request->user_id,
            'jabatan' => $request->jabatan,
            'nip' => $request->nip,
            'pangkat' => $request->pangkat,
            'aktif' => $request->aktif,
        ]);

        return redirect()->route('cuti.pejabat.index')->with('success', 'Data pejabat berhasil disimpan.');
    }

    public function edit($id)
    {
        $pejabat = PejabatMengetahui::findOrFail($id);
        $users = User::select('id', 'name')->orderBy('name')->get();

        return view('cuti.pejabat.edit', compact('pejabat', 'users'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'jabatan' => 'required|string|max:255',
            'nip' => 'required|string|max:25',
            'pangkat' => 'required|string|max:100',
            'aktif' => 'required|boolean',
        ]);

        $pejabat = PejabatMengetahui::findOrFail($id);
        $pejabat->update([
            'user_id' => $request->user_id,
            'jabatan' => $request->jabatan,
            'nip' => $request->nip,
            'pangkat' => $request->pangkat,
            'aktif' => $request->aktif,
        ]);

        return redirect()->route('cuti.pejabat.index')->with('success', 'Data pejabat berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $pejabat = PejabatMengetahui::findOrFail($id);
        $pejabat->delete();

        return redirect()->route('cuti.pejabat.index')->with('success', 'Data pejabat berhasil dihapus.');
    }
}
