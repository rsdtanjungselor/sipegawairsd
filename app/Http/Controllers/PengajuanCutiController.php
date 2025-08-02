<?php

namespace App\Http\Controllers;

use App\Models\PengajuanCuti;
use App\Models\CutiMengetahui;
use App\Models\SisaCuti;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\User;
use App\Helpers\CutiHelper;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use App\Models\PejabatMengetahui;
use App\Models\HariLibur;




class PengajuanCutiController extends Controller
{
    
    private function ambilTanggalMerah()
    {
        try {
            $response = Http::timeout(3) // timeout 3 detik
                            ->retry(2, 500) // coba ulang 2x jika gagal
                            ->get('https://api-harilibur.vercel.app/api');

            if ($response->successful()) {
                return collect($response->json())->pluck('holiday_date')->toArray();
            }
        } catch (\Exception $e) {
            // Log agar tahu kenapa error
            \Log::error('Gagal ambil tanggal merah: ' . $e->getMessage());
        }

        // Fallback ke array kosong (tidak ada tanggal merah)
        return [];
    }

    public function index(Request $request)
    {
        $user = auth()->user();
    
        // Jika user hanya Pegawai, arahkan ke halaman riwayat pribadi
        if ($user->hasRole(['Pegawai','Staf Direksi','Direktur','Plh','Plt','Kepala'])) {
            return redirect()->route('cuti.show.byuser', $user->id);
        }
    
        // Ambil semua data pengajuan cuti (dengan relasi user)
        $cutis = PengajuanCuti::with('user')->latest();
        
    
        // Filter berdasarkan nama pegawai
        if ($request->filled('cari')) {
            $cutis->whereHas('user', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->cari . '%');
            });
        }
    
        // Filter berdasarkan tahun pengajuan cuti
        if ($request->filled('tahun')) {
            $cutis->whereYear('tanggal_mulai', $request->tahun);
        }
    
        // Filter berdasarkan bulan pengajuan cuti
        if ($request->filled('bulan')) {
            $cutis->whereMonth('tanggal_mulai', $request->bulan);
        }
        // ✅ Filter berdasarkan status pegawai (PNS, PPPK, atau PTT = TK BLUD & TK APBD)
        if ($request->filled('status_pegawai')) {
            $status = $request->status_pegawai;

            $cutis->whereHas('user', function ($q) use ($status) {
                if ($status === 'PTT') {
                    $q->whereIn('status_pegawai', ['TK BLUD', 'TK APBD']);
                } else {
                    $q->where('status_pegawai', $status);
                }
            });
        }
    
        $cutis = $cutis->get();
    
        // Hitung jumlah pengajuan cuti yang perlu diverifikasi
        if ($user->hasRole('Operator Cuti')) {
            // Operator melihat semua yang status_operator = 'menunggu'
            $jumlahMenunggu = PengajuanCuti::where('status_operator', 'menunggu')->count();
        } elseif ($user->hasRole('Staf Direksi|Direktur|Kepala|Plh|Plt|')) {
            // Staf Direksi dan Kepala hanya lihat jika sudah disetujui operator
            $jumlahMenunggu = PengajuanCuti::where('status_operator', 'disetujui')
                ->where('status', 'menunggu')
                ->count();
        } else {
            // Role lain tidak perlu badge
            $jumlahMenunggu = 0;
        }
    
        return view('cuti.index', compact('cutis', 'jumlahMenunggu'));
    }
        
    
    
    public function create()
    {
        $pegawai = auth()->user();
    
        $daftarPejabat = \App\Models\PejabatMengetahui::with('user')
            ->where('aktif', true)
            ->get();

    
        $tahunSekarang = now()->year;
    
        // Ambil sisa cuti 3 tahun terakhir
        $sisaCuti = SisaCuti::where('user_id', $pegawai->id)
            ->whereIn('tahun', [$tahunSekarang, $tahunSekarang - 1, $tahunSekarang - 2])
            ->get()
            ->keyBy('tahun');
    
            return view('cuti.create', compact('pegawai', 'sisaCuti', 'tahunSekarang', 'daftarPejabat'));
    }
    

    public function store(Request $request)
    {
        // Cek masa kerja pegawai
        $user = auth()->user();
        $tmt = Carbon::parse($user->tmt ?? now()); // fallback agar tidak error
        $lamaKerjaBulan = $tmt->diffInMonths(now());
    
        if ($lamaKerjaBulan < 12) {
            return redirect()->back()->with('error', 'Anda belum memenuhi syarat masa kerja minimal 1 tahun untuk mengajukan cuti.');
        }
        $tahunHak = $request->input('tahun_cuti_diambil');
    
        $validated = $request->validate([
            'jenis_cuti' => 'required|string',
            'tahun_cuti_diambil' => 'required|digits:4',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'alasan' => 'required|string',
            'alamat' => 'nullable|string',
            'atasan_id' => 'required|array|max:4',
            'atasan_id.*' => 'exists:pejabat_mengetahui,user_id',
            'file_pendukung' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
            
            
        ]);
    
        $tanggalMulai = Carbon::parse($request->tanggal_mulai);
        $tanggalSelesai = Carbon::parse($request->tanggal_selesai);
    
        // Ambil hari libur nasional dari API
        $hariLibur = HariLibur::pluck('tanggal')->toArray();
    
        $periode = CarbonPeriod::create($tanggalMulai, $tanggalSelesai);
        $lamaHari = 0;
    
        foreach ($periode as $tanggal) {
            $isSunday = $tanggal->dayOfWeekIso == 7; // Minggu
            $isHoliday = in_array($tanggal->format('Y-m-d'), $hariLibur);
    
            if ($isSunday || $isHoliday) {
                continue;
            }
    
            $lamaHari++;
        }
    
        // Simpan file pendukung jika ada
        $filePath = null;
        if ($request->hasFile('file_pendukung')) {
            $filePath = $request->file('file_pendukung')->store('bukti_cuti', 'public');
        }
    
        $cuti = PengajuanCuti::create([
            'user_id' => Auth::id(),
            'tanggal_pengajuan' => now(),
            'tanggal_mulai' => $tanggalMulai,
            'tanggal_selesai' => $tanggalSelesai,
            'jenis_cuti' => $request->jenis_cuti,
            'alasan' => $request->alasan,
            'alamat' => $request->alamat,
            'lama_hari' => $lamaHari,
            'status' => 'menunggu-operator',
            'status_operator' => 'menunggu',
            'file_pendukung' => $filePath,
            'tahun_cuti_diambil' => $request->tahun_cuti_diambil,
        ]);
    
        foreach ($request->atasan_id as $index => $userId) {
            CutiMengetahui::create([
                'pengajuan_cuti_id' => $cuti->id,
                'user_id' => $userId,
                'urutan' => $index + 1,
                'status' => 'menunggu',
            ]);
        }
    
        return redirect()->route('cuti.index')->with('success', 'Pengajuan cuti berhasil disimpan.');
    }
    

    public function verifikasi()
    {
        $user = auth()->user();
    
        if ($user->hasRole('Operator Cuti')) {
            // Role Operator melihat pengajuan cuti yang menunggu verifikasi dari operator
            $cutis = PengajuanCuti::where('status_operator', 'menunggu')
                ->with(['user', 'cutiMengetahuis'])
                ->latest()
                ->get();
    
        } elseif (
            $user->hasRole('Staf Direksi') ||
            $user->hasRole('Kepala') ||
            $user->hasRole('Direktur') ||
            $user->hasRole('Plh') ||
            $user->hasRole('Plt')
        ) {
            // Role atasan/pejabat mengetahui melihat yang sudah diverifikasi operator dan menunggu persetujuan mereka
            $cutis = PengajuanCuti::where('status_operator', 'disetujui')
                ->where('status', '!=', 'ditolak') // <<== Tambahan ini
                ->whereHas('cutiMengetahuis', function ($query) use ($user) {
                    $query->where('user_id', $user->id)
                        ->where('status', 'menunggu');
                })
                ->with(['user', 'cutiMengetahuis'])
                ->latest()
                ->get();
        
    
        } else {
            abort(403, 'Anda tidak memiliki akses ke halaman ini.');
        }
    
        return view('cuti.verifikasi', compact('cutis', 'user'));
    }


    public function approveByOperator($id)
    {
        $cuti = PengajuanCuti::with('cutiMengetahuis')->findOrFail($id);
    
        // Setujui oleh operator
        $cuti->status_operator = 'disetujui';
        $cuti->status = 'menunggu';
        $cuti->save();
    
        // Ambil daftar mengetahui dari form sebelumnya (pastikan data sudah disimpan)
        $mengetahuis = session('cuti_mengetahuis_' . $cuti->id) ?? []; // atau ambil dari input
    
        foreach ($mengetahuis as $index => $mengetahui) {
            DB::table('cuti_mengetahuis')->insert([
                'pengajuan_cuti_id' => $cuti->id,
                'user_id' => $mengetahui['user_id'],
                'jabatan' => $mengetahui['jabatan'],
                'status' => $index === 0 ? 'menunggu' : 'pending', // ✅ hanya urutan pertama yg aktif
                'urutan' => $index + 1,
                'created_at' => now(),
                'updated_at' => now()
            ]);
        }
        
    
        return back()->with('success', 'Pengajuan disetujui dan diteruskan ke pejabat yang mengetahui.');
    }
    
    public function approveByAtasan($cutiId, $mengetahuiId)
    {
        $cuti = PengajuanCuti::findOrFail($cutiId);

        $pivot = DB::table('cuti_mengetahuis')
            ->where('id', $mengetahuiId)
            ->where('pengajuan_cuti_id', $cutiId)
            ->first();

        if (!$pivot) {
            return redirect()->back()->with('error', 'Data persetujuan tidak ditemukan.');
        }

        DB::table('cuti_mengetahuis')
            ->where('id', $mengetahuiId)
            ->update([
                'status' => 'disetujui',
                'disetujui_pada' => now(),
            ]);

        // Cek apakah semua atasan sudah menyetujui
        $sisa = DB::table('cuti_mengetahuis')
            ->where('pengajuan_cuti_id', $cutiId)
            ->where('status', 'menunggu')
            ->count();

       if ($sisa === 0) {
            $cuti->update([
                'status' => 'disetujui-semua',
                'final_status' => 'disetujui',
            ]);

            // ✅ Tambahkan ini agar cuti berkurang
            $this->kurangiSisaCuti($cuti);
        } else {
            $cuti->update([
                'status' => 'menunggu',
            ]);
        }


        return redirect()->back()->with('success', 'Pengajuan cuti disetujui.');
    }


    public function approveByMengetahui($cutiId, $mengetahuiId)
    {
        
        $cuti = PengajuanCuti::with('cutiMengetahuis')->findOrFail($cutiId);
        $mengetahui = CutiMengetahui::where('id', $mengetahuiId)
            ->where('pengajuan_cuti_id', $cutiId)
            ->firstOrFail();

        $mengetahui->update([
            'status' => 'disetujui',
            'disetujui_pada' => now(),
        ]);

      // Cari mengetahui selanjutnya berdasarkan urutan
        $next = $cuti->cutiMengetahuis()->where('urutan', $mengetahui->urutan + 1)->first();

        if ($next) {
            $next->update(['status' => 'menunggu']);
        } else {
            $cuti->update([
                'status_atasan' => 'disetujui',
                'status' => 'disetujui',
                'final_status' => 'disetujui',
            ]);
            $this->kurangiSisaCuti($cuti);
        }


        return redirect()->route('cuti.verifikasi')->with('success', 'Persetujuan berhasil dikirim.');
    }

    protected function kurangiSisaCuti($cuti)
    {
        $tanggalMulai = Carbon::parse($cuti->tanggal_mulai);
        $tanggalSelesai = Carbon::parse($cuti->tanggal_selesai);
    
        // Ambil hari libur nasional
        $hariLibur = HariLibur::pluck('tanggal')->toArray();

    
        $periode = CarbonPeriod::create($tanggalMulai, $tanggalSelesai);
        $lamaHari = 0;
    
        foreach ($periode as $tanggal) {
            $isSunday = $tanggal->dayOfWeekIso == 7;
            $isHoliday = in_array($tanggal->format('Y-m-d'), $hariLibur);
    
            if ($isSunday || $isHoliday) continue;
            $lamaHari++;
        }
    
        // FIX: Ambil tahun dari form pengajuan, bukan dari tanggal mulai
        $tahun = $cuti->tahun_cuti_diambil ?? $tanggalMulai->format('Y');
    
        $sisa = SisaCuti::firstOrCreate(
            ['user_id' => $cuti->user_id, 'tahun' => $tahun],
            ['jumlah' => 12]
        );
    
        $sisa->jumlah = max(0, $sisa->jumlah - $lamaHari);
        $sisa->save();
    }
    

    public function tolak($id)
    {
        $cuti = PengajuanCuti::findOrFail($id);

        $cuti->update([
            'status' => 'ditolak',
            'status_operator' => 'ditolak',
            'final_status' => 'ditolak',
        ]);

        return redirect()->route('cuti.verifikasi')->with('success', 'Pengajuan cuti telah ditolak.');
    }

    public function tolakByMengetahui($cutiId, $mengetahuiId)
    {
        $cuti = PengajuanCuti::findOrFail($cutiId);
    
        $mengetahui = \DB::table('cuti_mengetahuis')
            ->where('id', $mengetahuiId)
            ->where('pengajuan_cuti_id', $cutiId)
            ->first();
    
        if (!$mengetahui) {
            return back()->with('error', 'Data pejabat tidak ditemukan.');
        }
    
        // Update hanya status mengetahui ini yang menolak
        \DB::table('cuti_mengetahuis')
            ->where('id', $mengetahuiId)
            ->update([
                'status' => 'ditolak',
                'disetujui_pada' => now(),
            ]);
    
        // Jangan ubah status_operator!
        // Cukup ubah status utama pengajuan cuti
        $cuti->update([
            'status' => 'ditolak',
            'final_status' => 'ditolak',
        ]);
        
    
        return redirect()->route('cuti.verifikasi')->with('success', 'Pengajuan cuti telah ditolak oleh pejabat.');
    }
    

    public function cetakPermohonan($id)
    {
        Carbon::setLocale('id');
    
        $cuti = PengajuanCuti::with([
            'cutiMengetahuis.pejabatMengetahui'
        ])->findOrFail($id);
        
    
        $pdf = Pdf::loadView('cuti.pdf.permohonan', compact('cuti'))->setPaper('A4');
        return $pdf->stream('permohonan-cuti.pdf');
    }
    
    
    
    public function cetakBlanko($id, Request $request)
    {
        Carbon::setLocale('id');
    
        $cuti = PengajuanCuti::with('cutiMengetahuis', 'user')->findOrFail($id);
    
        // Ambil data user-nya (nama, NIP, pangkat)
        $atasanLangsungUser = User::select('id', 'name', 'nip', 'pangkat')->find($request->atasan_langsung_id);
        $pejabatBerwenangUser = User::select('id', 'name', 'nip', 'pangkat')->find($request->pejabat_berwenang_id);
    
        // Ambil jabatan dari tabel pejabat_mengetahuis
        $atasanLangsungJabatan = PejabatMengetahui::where('user_id', $request->atasan_langsung_id)->value('jabatan');
        $pejabatBerwenangJabatan = PejabatMengetahui::where('user_id', $request->pejabat_berwenang_id)->value('jabatan');
    
        if (!$atasanLangsungUser || !$pejabatBerwenangUser) {
            return redirect()->back()->with('error', 'Pejabat tidak ditemukan.');
        }
    
        $sisaCuti = SisaCuti::where('user_id', $cuti->user_id)->get();
    
        $pdf = Pdf::loadView('cuti.pdf.blanko', [
            'cuti' => $cuti,
            'sisaCuti' => $sisaCuti,
            'atasanLangsungUser' => $atasanLangsungUser,
            'atasanLangsungJabatan' => $atasanLangsungJabatan,
            'pejabatBerwenangUser' => $pejabatBerwenangUser,
            'pejabatBerwenangJabatan' => $pejabatBerwenangJabatan,
        ])->setPaper('A4');
    
        return $pdf->stream('blanko-cuti.pdf');
    }
    

    public function cetak(Request $request)
    {
        $bulan = $request->bulan;
        $tahun = $request->tahun;
        $jenis = $request->jenis_cuti;
        $status = $request->status_pegawai;
    
        $query = PengajuanCuti::with('user')
            ->where('status', '!=', 'ditolak');;
    
        if ($bulan) {
            $query->whereMonth('tanggal_mulai', $bulan);
        }
    
        if ($tahun) {
            $query->whereYear('tanggal_mulai', $tahun);
        }
    
        if ($jenis) {
            $query->where('jenis_cuti', $jenis);
        }
    
        if ($status) {
            $query->whereHas('user', function ($q) use ($status) {
                if ($status === 'PTT') {
                    $q->whereIn('status_pegawai', ['TK BLUD', 'TK APBD']);
                } else {
                    $q->where('status_pegawai', $status);
                }
            });
        }
        
    
        $cutis = $query->get();
        $penandatangan = auth()->user(); // ambil user login
        $kepalaRuangan = \App\Models\User::find($penandatangan->kepala_ruangan_id);
    
        $pdf = PDF::loadView('cuti.pdf.daftar_cuti', compact('cutis', 'bulan', 'tahun', 'jenis', 'status','penandatangan','kepalaRuangan'));
        return $pdf->setPaper('a4', 'portrait')->stream('daftar_cuti.pdf');
        
    }    
    

    public function showByUser($id)
    {
        $pegawai = User::findOrFail($id);
    
        $cutis = PengajuanCuti::with('cutiMengetahuis')
                    ->where('user_id', $id)
                    ->latest()
                    ->get();
    
        // Ambil data penandatangan hanya yang user-nya punya role "Staf Direksi"
        $penandatangans = PejabatMengetahui::with('user.roles')
                    ->where('aktif', true)
                    ->join('users', 'pejabat_mengetahui.user_id', '=', 'users.id')
                    ->orderBy('users.name')
                    ->select('pejabat_mengetahui.*')
                    ->get();
                       
        return view('cuti.show_by_user', compact('pegawai', 'cutis', 'penandatangans'));
    }
    
    public function destroy($id)
    {
        $cuti = \App\Models\PengajuanCuti::findOrFail($id);
        $cuti->delete();
    
        return redirect()->back()->with('success', 'Pengajuan cuti berhasil dihapus.');
    }
    
    
    
    
    
}
