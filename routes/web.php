<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PegawaiController;
use App\Http\Controllers\PengaturanController;
use App\Http\Controllers\RiwayatKarierController;
use App\Http\Controllers\RiwayatPendidikanController;
use App\Http\Controllers\RiwayatPelatihanController;
use App\Http\Controllers\RiwayatMutasiController;
use App\Http\Controllers\LaporanRekapController;
use App\Http\Controllers\PegawaiMassUpdateController;
use App\Exports\PegawaiExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\StrSipController;
use App\Http\Controllers\PengajuanSIPController;
use App\Http\Middleware\CheckStrExists;
use App\Http\Controllers\OrganisasiController;
use App\Exports\KgbExport;
use App\Http\Controllers\KgbController;
use App\Models\User;
use App\Http\Controllers\PengajuanCutiController;
use App\Http\Controllers\SisaCutiController;
use App\Http\Controllers\PejabatMengetahuiController;
use Illuminate\Support\Facades\Artisan;

Route::post('/sync-hari-libur', function () {
    $tahun = now()->year;
    Artisan::call('sync:harilibur', ['tahun' => $tahun]);

    return back()->with('success', "Hari libur tahun $tahun berhasil disinkronkan.");
})->name('sync.harilibur')->middleware('role:Admin|Operator Cuti');


Route::prefix('riwayat-mutasi')->middleware(['auth'])->group(function () {
    Route::get('/{user}/create', [RiwayatMutasiController::class, 'create'])->name('riwayat-mutasi.create');
    Route::post('/{user}', [RiwayatMutasiController::class, 'store'])->name('riwayat-mutasi.store');
    Route::get('/{id}/edit', [RiwayatMutasiController::class, 'edit'])->name('riwayat-mutasi.edit');
    Route::put('/{id}', [RiwayatMutasiController::class, 'update'])->name('riwayat-mutasi.update');
    Route::delete('/{id}', [RiwayatMutasiController::class, 'destroy'])->name('riwayat-mutasi.destroy');
});

Route::prefix('laporan-rekap')->middleware('auth')->group(function () {
    Route::get('/', [LaporanRekapController::class, 'index'])->name('laporan.rekap');
    Route::get('/export/excel', [LaporanRekapController::class, 'exportExcel'])->name('laporan.rekap.excel');
    Route::get('/export/pdf', [LaporanRekapController::class, 'exportPdf'])->name('laporan.rekap.pdf');
});

Route::get('/pegawai/{id}/cetak-kp4', [PegawaiController::class, 'cetakKp4'])->name('pegawai.cetakKp4');
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');
Route::get('/pegawai/{id}/cetak-pdf', [PegawaiController::class, 'cetakPdf'])->name('pegawai.cetakPdf');

Route::get('/pegawai/export', function (Request $request) {
    return Excel::download(new PegawaiExport($request), 'pegawai.xlsx');
})->name('pegawai.export');

Route::get('/', fn () => redirect()->route('dashboard'));

Route::middleware(['auth'])->group(function () {
    Route::get('/kgb', [KgbController::class, 'index'])->name('kgb.index');
    Route::get('/get-pegawai/{id}', function ($id) {
        $user = \App\Models\User::findOrFail($id);
        return response()->json([
            'golongan' => $user->golongan ?? '',
            'masa_kerja_golongan' => $user->lama_kerja ?? ''
        ]);
    });

    Route::get('/cuti', [PengajuanCutiController::class, 'index'])->name('cuti.index');
    Route::get('/cuti/create', [PengajuanCutiController::class, 'create'])->name('cuti.create');
    Route::post('/cuti', [PengajuanCutiController::class, 'store'])->name('cuti.store');
    Route::get('/cuti/{id}/permohonan', [PengajuanCutiController::class, 'cetakPermohonan'])->name('cuti.cetak.permohonan');
    Route::get('/cuti/{id}/blanko', [PengajuanCutiController::class, 'cetakBlanko'])->name('cuti.cetak.blanko');
    Route::get('/cuti/verifikasi', [PengajuanCutiController::class, 'verifikasi'])->name('cuti.verifikasi');
    Route::patch('/cuti/{id}/approve-operator', [PengajuanCutiController::class, 'approveByOperator'])->name('cuti.approve.operator');
    Route::patch('/cuti/approve/atasan/{cutiId}/{mengetahuiId}', [PengajuanCutiController::class, 'approveByAtasan'])->name('cuti.approve.atasan');
    Route::patch('/cuti/{id}/tolak', [PengajuanCutiController::class, 'tolak'])->name('cuti.tolak');
    Route::patch('/cuti/{cutiId}/tolak-mengetahui/{mengetahuiId}', [PengajuanCutiController::class, 'tolakByMengetahui'])->name('cuti.tolak.mengetahui');
    Route::get('/cuti/pegawai/{id}', [PengajuanCutiController::class, 'showByUser'])->name('cuti.show.byuser');
    Route::delete('/cuti/{id}', [PengajuanCutiController::class, 'destroy'])->name('cuti.destroy');

    

    Route::resource('str-sip', StrSipController::class)->except(['show']);
    Route::get('/str-sip/export', [StrSipController::class, 'export'])->name('str-sip.export');

    Route::get('/update-massal/template', [PegawaiMassUpdateController::class, 'downloadTemplate'])->name('pegawai.update-massal.template');
    Route::get('/update-massal/form', [PegawaiMassUpdateController::class, 'form'])->name('pegawai.update-massal.form');
    Route::post('/update-massal/preview', [PegawaiMassUpdateController::class, 'preview'])->name('pegawai.update-massal.preview');
    Route::post('/update-massal/commit', [PegawaiMassUpdateController::class, 'commit'])->name('pegawai.update-massal.commit');

    /* ───── Form & Simpan Pengajuan (pegawai) ───── */
    Route::get('pengajuan-sip/create', [PengajuanSIPController::class, 'create'])->name('pengajuan-sip.create');
    Route::post('pengajuan-sip', [PengajuanSIPController::class, 'store'])->name('pengajuan-sip.store');

    /* ───── Daftar Pengajuan (semua role) ───── */
    Route::get('pengajuan-sip', [PengajuanSIPController::class, 'index'])->name('pengajuan-sip.index');

    /* ───── Aksi ADMIN ───── */
    Route::patch('pengajuan-sip/{id}/approve', [PengajuanSIPController::class, 'approve'])->name('pengajuan-sip.approve');
    Route::patch('pengajuan-sip/{id}/reject', [PengajuanSIPController::class, 'reject'])->name('pengajuan-sip.reject');

    /* Cetak PDF hanya setelah disetujui */
    Route::get('pengajuan-sip/{id}/cetak', [PengajuanSIPController::class, 'cetak'])->name('pengajuan-sip.cetak');

    Route::post('pengajuan-sip/{id}/terbit', [PengajuanSIPController::class, 'terbit'])
        ->middleware('role:Admin')->name('pengajuan-sip.terbit');

    // routes/web.php  (di dalam group auth, TETAP role:admin)
    Route::get('pengajuan-sip/{id}/template', [PengajuanSIPController::class, 'template'])
        ->middleware('role:Admin')->name('pengajuan-sip.template');

    // halaman form pilih nomor
    Route::get('pengajuan-sip/{id}/template', [PengajuanSIPController::class, 'templateForm'])
        ->name('pengajuan-sip.template.form');

    // proses download template
    Route::post('pengajuan-sip/{id}/template-download', [PengajuanSIPController::class, 'templateDownload'])
        ->name('pengajuan-sip.template.download');

    Route::delete('pengajuan-sip/{id}', [PengajuanSIPController::class, 'destroy'])->name('pengajuan-sip.destroy');

    Route::get('/organisasi', [OrganisasiController::class, 'index'])->name('organisasi.index');
    Route::get('/organisasi/edit', [OrganisasiController::class, 'edit'])->middleware('auth')->name('organisasi.edit');
    Route::post('/organisasi/update', [OrganisasiController::class, 'update'])->middleware('auth')->name('organisasi.update');

    Route::get('/pengaturan', [PengaturanController::class, 'index'])->name('pengaturan.index');
    Route::put('/pengaturan/password', [PengaturanController::class, 'updatePassword'])->name('pengaturan.updatePassword');
    Route::get('/profil', [PegawaiController::class, 'profil'])->name('pegawai.profile');
    Route::get('/profil/edit', [PegawaiController::class, 'edit'])->name('pegawai.editProfil');
    Route::put('/profil/update', [PegawaiController::class, 'update'])->name('pegawai.updateProfil');

    // =========================
    // 📌 Riwayat Karier
    // =========================
    Route::prefix('riwayat-karier')->name('riwayat-karier.')->group(function () {
        Route::get('/create/{user}', [RiwayatKarierController::class, 'create'])->name('create');
        Route::post('/store/{user}', [RiwayatKarierController::class, 'store'])->name('store');
        Route::get('/{riwayat}/edit/{user}', [RiwayatKarierController::class, 'edit'])->name('edit');
        Route::put('/{riwayat}/update/{user}', [RiwayatKarierController::class, 'update'])->name('update');
        Route::delete('/{riwayat}', [RiwayatKarierController::class, 'destroy'])->name('destroy');
    });

    // =======================
    // 🎓 Riwayat Pendidikan
    // =======================
    Route::prefix('riwayat-pendidikan')->name('riwayat-pendidikan.')->group(function () {
        Route::get('/create/{user}', [RiwayatPendidikanController::class, 'create'])->name('create');
        Route::post('/store/{user}', [RiwayatPendidikanController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [RiwayatPendidikanController::class, 'edit'])->name('edit');
        Route::put('/{id}', [RiwayatPendidikanController::class, 'update'])->name('update');
        Route::delete('/{id}', [RiwayatPendidikanController::class, 'destroy'])->name('destroy');
    });

    // =======================
    // 🏅 Riwayat Pelatihan
    // =======================
    Route::prefix('riwayat-pelatihan')->name('riwayat-pelatihan.')->group(function () {
        Route::get('/create/{user}', [RiwayatPelatihanController::class, 'create'])->name('create');
        Route::post('/store/{user}', [RiwayatPelatihanController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [RiwayatPelatihanController::class, 'edit'])->name('edit');
        Route::put('/{id}', [RiwayatPelatihanController::class, 'update'])->name('update');
        Route::delete('/{id}', [RiwayatPelatihanController::class, 'destroy'])->name('destroy');
    });

    // =========================
    // 👨‍⚕️ Manajemen Pegawai
    // =========================
    Route::get('/pegawai', [PegawaiController::class, 'index'])->name('pegawai.index');

    Route::get('/pegawai/import', [PegawaiController::class, 'showImportForm'])->name('pegawai.importForm')->middleware('role:Admin');
    Route::post('/pegawai/import', [PegawaiController::class, 'import'])->name('pegawai.import')->middleware('role:Admin');

    Route::get('/kgb/export', function () {
        return Excel::download(new KgbExport, 'data-kgb.xlsx');
    })->middleware('role:Admin');

    Route::middleware('role:Admin')->prefix('pegawai')->name('pegawai.')->group(function () {
        Route::get('/create', [PegawaiController::class, 'create'])->name('create');
        Route::post('/', [PegawaiController::class, 'store'])->name('store');
        Route::delete('/{id}', [PegawaiController::class, 'destroy'])->name('destroy');       
    });

    Route::get('/pegawai/{id}/edit', [PegawaiController::class, 'edit'])->name('pegawai.edit');
    Route::put('/pegawai/{id}', [PegawaiController::class, 'update'])->name('pegawai.update');

    // ⛔ PENTING: taruh paling BAWAH untuk hindari konflik dengan /create
    Route::get('/pegawai/{id}', [PegawaiController::class, 'show'])->name('pegawai.show');
});

Route::middleware(['auth', 'role:Admin'])->prefix('kgb')->name('kgb.')->group(function () {
    Route::get('/create', [KgbController::class, 'create'])->name('create');
    Route::post('/', [KgbController::class, 'store'])->name('store');
    Route::get('/{kgb}/edit', [KgbController::class, 'edit'])->name('edit');
    Route::put('/{kgb}', [KgbController::class, 'update'])->name('update');
    Route::delete('/{kgb}', [KgbController::class, 'destroy'])->name('destroy');

    // Optional: export
    Route::get('/export', [KgbController::class, 'export'])->name('export');

   
    
});

Route::prefix('cuti')->middleware('auth')->group(function () {
    Route::get('/pejabat', [PejabatMengetahuiController::class, 'index'])->name('cuti.pejabat.index');
    Route::get('/pejabat/create', [PejabatMengetahuiController::class, 'create'])->name('cuti.pejabat.create');
    Route::post('/pejabat/store', [PejabatMengetahuiController::class, 'store'])->name('cuti.pejabat.store');
    Route::get('/pejabat/{id}/edit', [PejabatMengetahuiController::class, 'edit'])->name('cuti.pejabat.edit');
    Route::put('/pejabat/{id}/update', [PejabatMengetahuiController::class, 'update'])->name('cuti.pejabat.update');
    Route::delete('/pejabat/{id}/delete', [PejabatMengetahuiController::class, 'destroy'])->name('cuti.pejabat.destroy');
});

Route::prefix('cuti')->middleware('auth')->group(function () {
    Route::get('/sisa', [SisaCutiController::class, 'index'])->name('cuti.sisa.index');
    Route::put('/sisa/{id}', [SisaCutiController::class, 'update'])->name('cuti.sisa.update');
    Route::put('/cuti/sisa/update-all/{id}', [SisaCutiController::class, 'updateAll'])->name('cuti.sisa.updateAll');
    Route::get('/cuti/cetak', [PengajuanCutiController::class, 'cetak'])->name('cuti.cetak');

});

require __DIR__.'/auth.php';
