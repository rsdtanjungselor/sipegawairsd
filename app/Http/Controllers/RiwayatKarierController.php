<?php

namespace App\Http\Controllers;

use App\Models\RiwayatKarier;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class RiwayatKarierController extends Controller
{

    private function syncAfterChange(User $user, ?RiwayatKarier $fallback = null): void
    {
        $latest = $user->riwayatKarier()->latest('tanggal_perubahan')->first();
    
        if ($latest) {
            $gabungan = null;
    
            if ($user->status_pegawai === 'PPPK') {
                $gabungan = $latest->golongan_baru;
            } else {
                $gabungan = $latest->pangkat_baru;
                if (!empty($latest->golongan_baru)) {
                    $gabungan .= ', ' . $latest->golongan_baru;
                }
            }
    
            $user->forceFill([
                'pangkat' => $gabungan,
                'jabatan' => $latest->jabatan_baru,
            ])->saveQuietly();
    
        } elseif ($fallback) {
            $gabungan = null;
    
            if ($user->status_pegawai === 'PPPK') {
                $gabungan = $fallback->golongan_sebelumnya;
            } else {
                $gabungan = $fallback->pangkat_sebelumnya;
                if (!empty($fallback->golongan_sebelumnya)) {
                    $gabungan .= ', ' . $fallback->golongan_sebelumnya;
                }
            }
    
            $user->forceFill([
                'pangkat' => $gabungan,
                'jabatan' => $fallback->jabatan_sebelumnya,
            ])->saveQuietly();
        }
    }
    
    
    public function create(User $user)
    {
        return view('riwayat-karier.create', compact('user'));
    }

    public function store(Request $request, User $user)
    {
        $validated = $request->validate([
            'pangkat_baru'         => 'required|string|max:100',
            'golongan_baru'        => 'nullable|string|max:50',
            'jabatan_baru'         => 'required|string|max:100',
            'tanggal_perubahan'    => 'required|date',
            'sk_dasar'             => 'required|string|max:255',
            'file_sk'              => 'nullable|mimes:pdf|max:2048',
        ]);
    
        // Ambil pangkat dan golongan sebelumnya dari user.pangkat
        if ($user->status_pegawai === 'PPPK') {
            // PPPK hanya memiliki golongan
            $validated['pangkat_sebelumnya'] = null;
            $validated['golongan_sebelumnya'] = $user->pangkat;
        } else {
            // PNS: parsing pangkat dan golongan dari format "Penata, III/c"
            if ($user->pangkat) {
                $parts = array_map('trim', explode(',', $user->pangkat));
                $validated['pangkat_sebelumnya']  = $parts[0] ?? null;
                $validated['golongan_sebelumnya'] = $parts[1] ?? null;
            }
        }
    
        $validated['jabatan_sebelumnya'] = $user->jabatan;
        $validated['user_id'] = $user->id;
    
        if ($request->hasFile('file_sk')) {
            $validated['file_sk'] = $request->file('file_sk')->store('sk', 'public');
        }
    
        // Simpan riwayat karier
        RiwayatKarier::create($validated);
    
        // Gabungkan pangkat + golongan untuk disimpan ke tabel user
        $gabungan = $user->status_pegawai === 'PPPK'
            ? $validated['golongan_baru']
            : $validated['pangkat_baru'] . (empty($validated['golongan_baru']) ? '' : ', ' . $validated['golongan_baru']);
    
        // Simpan ke kolom user.pangkat dan jabatan
        $user->update([
            'pangkat' => $gabungan,
            'jabatan' => $validated['jabatan_baru'],
        ]);
    
        return redirect()->route('pegawai.show', $user->id)
            ->with('success', 'Riwayat karier berhasil ditambahkan.');
    }
    
    
    public function edit(RiwayatKarier $riwayat)
    {
        if (auth()->id() !== $riwayat->user_id && !auth()->user()->hasRole('Admin')) {
            abort(403);
        }

        $user = $riwayat->user;
        return view('riwayat-karier.edit', compact('riwayat', 'user'));
    }

    public function update(Request $request, RiwayatKarier $riwayat)
    {
        if (auth()->id() !== $riwayat->user_id && !auth()->user()->hasRole('Admin')) {
            abort(403);
        }

        $validated = $request->validate([
            'pangkat_sebelumnya'   => 'nullable|string|max:100',
            'golongan_sebelumnya'  => 'nullable|string|max:50',
            'jabatan_sebelumnya'   => 'nullable|string|max:100',
            'pangkat_baru'         => 'required|string|max:100',
            'golongan_baru'        => 'nullable|string|max:50',
            'jabatan_baru'         => 'required|string|max:100',
            'tanggal_perubahan'    => 'required|date',
            'sk_dasar'             => 'required|string|max:255',
            'file_sk'              => 'nullable|mimes:pdf|max:2048',
        ]);

        if ($request->hasFile('file_sk')) {
            if ($riwayat->file_sk && Storage::disk('public')->exists($riwayat->file_sk)) {
                Storage::disk('public')->delete($riwayat->file_sk);
            }
            $validated['file_sk'] = $request->file('file_sk')->store('sk', 'public');
        }

        $riwayat->update($validated);

        // Update data user jika admin atau sedang mengedit milik sendiri
        $user = $riwayat->user;

        $gabungan = $validated['pangkat_baru'];
        if (!empty($validated['golongan_baru'])) {
            $gabungan .= ', ' . $validated['golongan_baru'];
        }

        $user->update([
            'pangkat' => $gabungan,
            'jabatan' => $validated['jabatan_baru'],
        ]);

        return redirect()->route(auth()->user()->hasRole('Admin') ? 'pegawai.show' : 'pegawai.profile', $user->id)
            ->with('success', 'Riwayat karier berhasil diperbarui.');
    }

    public function destroy(RiwayatKarier $riwayat)
    {
        $user = $riwayat->user;
    
        if (auth()->id() !== $user->id && !auth()->user()->hasRole('Admin')) {
            abort(403);
        }
    
        // hapus file SK fisik
        if ($riwayat->file_sk && Storage::disk('public')->exists($riwayat->file_sk)) {
            Storage::disk('public')->delete($riwayat->file_sk);
        }
    
        // simpan data "sebelum" untuk fallback
        $rollbackSource = $riwayat->replicate(['id']); // clone tanpa PK
        $riwayat->delete();
    
        // 🔑 Sinkron user.pangkat & user.jabatan
        $this->syncAfterChange($user, $rollbackSource);
    
        return redirect()->route('pegawai.show', $user->id)
             ->with('success', 'Riwayat karier berhasil dihapus.');
    }
    
}
