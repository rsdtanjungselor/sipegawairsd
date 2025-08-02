<?php

namespace App\Http\Controllers;

use App\Models\StrukturOrganisasi;
use App\Models\User;
use Illuminate\Http\Request;

class OrganisasiController extends Controller
{
    public function index()
    {
        $struktur = StrukturOrganisasi::with('user')->get();
        return view('organisasi.index', compact('struktur'));
    }

    public function edit()
    {
        $struktur = StrukturOrganisasi::with('children')->whereNull('parent_id')->get();
        $users = User::orderBy('name')->get();
    
        return view('organisasi.edit', compact('struktur', 'users'));
    }

    public function update(Request $request)
    {
        foreach ($request->input('struktur') as $id => $user_id) {
            StrukturOrganisasi::where('id', $id)->update(['user_id' => $user_id]);
        }
    
        return redirect()->route('organisasi.index')->with('success', 'Struktur organisasi berhasil diperbarui.');
    }
    
    
}
