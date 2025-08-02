<?php

namespace App\Http\Controllers;

use App\Models\RiwayatMutasi;
use App\Models\User;
use Illuminate\Http\Request;

class RiwayatMutasiController extends Controller
{
    /* ─────────────────────────────────────────────────────────────
       Sinkron kolom “aktif” di tabel users sesudah ADD / EDIT / DELETE
    ─────────────────────────────────────────────────────────────── */
    private function syncAfterChange(User $user, ?RiwayatMutasi $fallback = null): void
    {
        /* muat ulang relasi supaya data fresh, bukan cache Eloquent */
        $user->unsetRelation('riwayatMutasi');

        $latest = $user->riwayatMutasi()
                       ->latest('tanggal_mutasi')
                       ->first();                           // record terbaru, kalau ada

        /* helper: ambil nilai pertama yang tidak kosong / bukan “-” */
        $pick = fn ($primary, $secondary, $default = null) =>
            ($primary && $primary !== '-')     ? $primary  :
            (($secondary && $secondary !== '-')? $secondary: $default);

        $user->forceFill([
            'ruangan'       => $pick($latest?->ke_ruangan ,
                                     $fallback?->dari_ruangan ,
                                     $user->ruangan),

            'jabatan'       => $pick($latest?->ke_jabatan ,
                                     $fallback?->dari_jabatan ,
                                     $user->jabatan),

            'jenis_jabatan' => $pick($latest?->jenis_jabatan ,
                                     /* pakai kolom *_sebelumnya* saat rollback */
                                     $fallback?->jenis_jabatan_sebelumnya ,
                                     $user->jenis_jabatan),
        ])->saveQuietly();
    }

    /* ─────────────────────────  FORM TAMBAH  ───────────────────────── */
    public function create($userId)
    {
        $pegawai = User::findOrFail($userId);

        $lastMutasi           = $pegawai->riwayatMutasi()->latest('tanggal_mutasi')->first();
        $jenisJabatanDefault  = $lastMutasi->jenis_jabatan ?? $pegawai->jenis_jabatan ?? '-';

        return view('riwayat-mutasi.create', compact('pegawai', 'jenisJabatanDefault'));
    }

    /* ─────────────────────────  SIMPAN BARU  ───────────────────────── */
    public function store(Request $request, $userId)
    {
        $user = User::findOrFail($userId);

        $request->validate([
            'dari_ruangan'   => 'required',
            'ke_ruangan'     => 'required',
            'dari_jabatan'   => 'required',
            'ke_jabatan'     => 'required',
            'tanggal_mutasi' => 'required|date',
            'jenis_jabatan'  => 'nullable|string|max:100',
        ]);

        /* nilai jenis jabatan baru; kalau dikosongkan pakai nilai lama */
        $jenisBaru  = $request->jenis_jabatan ?: $user->jenis_jabatan;

        $mutasi = RiwayatMutasi::create([
            'user_id'                     => $userId,
            'dari_ruangan'                => $request->dari_ruangan,
            'ke_ruangan'                  => $request->ke_ruangan,
            'dari_jabatan'                => $request->dari_jabatan,
            'ke_jabatan'                  => $request->ke_jabatan,

            'jenis_jabatan_sebelumnya'    => $user->jenis_jabatan ?: '-', // ⬅︎ simpan yg lama
            'jenis_jabatan'               => $jenisBaru,                  // ⬅︎ yg baru

            'tanggal_mutasi'              => $request->tanggal_mutasi,
        ]);

        /* perbarui data aktif */
        $user->update([
            'ruangan'       => $mutasi->ke_ruangan,
            'jabatan'       => $mutasi->ke_jabatan,
            'jenis_jabatan' => $jenisBaru,
        ]);

        return redirect()->route('pegawai.show', $userId)
                         ->with('success', 'Data mutasi berhasil ditambahkan.');
    }

    /* ─────────────────────────  EDIT  ───────────────────────── */
    public function edit($id)
    {
        $mutasi = RiwayatMutasi::findOrFail($id);
        return view('riwayat-mutasi.edit', compact('mutasi'));
    }

    /* ─────────────────────────  UPDATE  ───────────────────────── */
    public function update(Request $request, $id)
    {
        $mutasi = RiwayatMutasi::findOrFail($id);

        $request->validate([
            'dari_ruangan'   => 'required',
            'ke_ruangan'     => 'required',
            'dari_jabatan'   => 'required',
            'ke_jabatan'     => 'required',
            'tanggal_mutasi' => 'required|date',
            'jenis_jabatan'  => 'nullable|string|max:100',
        ]);

        $mutasi->update($request->only([
            'dari_ruangan', 'ke_ruangan',
            'dari_jabatan', 'ke_jabatan',
            'tanggal_mutasi', 'jenis_jabatan',
        ]));

        /* sinkronkan kolom aktif user */
        $this->syncAfterChange($mutasi->user);

        return redirect()->route('pegawai.show', $mutasi->user_id)
                         ->with('success', 'Data mutasi berhasil diperbarui.');
    }

    /* ─────────────────────────  DELETE  ───────────────────────── */
    public function destroy($id)
    {
        $mutasi = RiwayatMutasi::findOrFail($id);
        $user   = $mutasi->user;

        /* simpan salinan utk fallback */
        $rollbackSource = $mutasi->replicate(['id']);

        $mutasi->delete();      // hapus

        $user->refresh();       // hindari cache

        /* rollback kolom aktif */
        $this->syncAfterChange($user, $rollbackSource);

        return redirect()->route('pegawai.show', $user->id)
                         ->with('success', 'Data mutasi berhasil dihapus.');
    }
}
