<?php

namespace App\Http\Controllers;

use App\Models\PengajuanSIP;
use App\Models\StrSip;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;

class PengajuanSIPController extends Controller
{

    private function hasUnfinishedRequest(int $userId): bool
    {
        return PengajuanSIP::where('user_id', $userId)
            ->where(function ($q) {
                $q->where('status', 'menunggu')
                ->orWhere(function ($q2) {
                    $q2->where('status', 'disetujui')
                        ->whereNull('file_sip');
                });
            })
            ->exists();
    }
    /* ───────────────────────────────────────────────────────────────── */
    /*  1. INDEX – daftar pengajuan                                     */
    /* ───────────────────────────────────────────────────────────────── */
    public function index()
    {
        // ────── BUILD QUERY ──────
        $query = PengajuanSIP::with('user')
            ->when(!auth()->user()->hasRole('Admin'), fn($q) =>
                $q->where('user_id', auth()->id())
            );
    
        // ❶ Kata kunci (nama, STR, tempat praktik)
        if ($q = request('q')) {
            $query->where(function ($x) use ($q) {
                $x->whereHas('user', fn($u) => $u->where('name', 'like', "%$q%"))
                  ->orWhere('nomor_str', 'like', "%$q%")
                  ->orWhere('tempat_praktik', 'like', "%$q%");
            });
        }
    
        // ❷ Filter status
        if ($st = request('status')) {
            $query->where('status', $st);
        }
    
        // ❸ Filter rentang bulan–tahun
        if (request('tanggal_dari') || request('tanggal_sampai')) {
            $dari   = request('tanggal_dari') ?: '1900-01';
            $sampai = request('tanggal_sampai') ?: now()->format('Y-m');
    
            $query->whereBetween('tanggal_pengajuan', [
                \Carbon\Carbon::createFromFormat('Y-m', $dari)->startOfMonth(),
                \Carbon\Carbon::createFromFormat('Y-m', $sampai)->endOfMonth()
            ]);
        }
    
        $pengajuan = $query->latest()->get();
    
        return view('pengajuan-sip.index', compact('pengajuan'));
    }
    

    /* ───────────────────────────────────────────────────────────────── */
    /*  2. CREATE – form pengajuan                                      */
    /* ───────────────────────────────────────────────────────────────── */
    public function create()
    {

        if ($this->hasUnfinishedRequest(auth()->id())) {
            return redirect()->route('pengajuan-sip.index')
                   ->with('warning', 'Masih ada pengajuan yang belum selesai.');
        }
        $user = auth()->user();

        $str = StrSip::where('user_id', $user->id)
            ->where('jenis', 'STR')
            ->where(fn($q) =>
                $q->whereNull('tanggal_berlaku')
                  ->orWhere('tanggal_berlaku', '>=', now()))
            ->latest()
            ->first();

        return view('pengajuan-sip.create', compact('str'));
    }

    /* ───────────────────────────────────────────────────────────────── */
    /*  3. STORE – simpan pengajuan                                     */
    /* ───────────────────────────────────────────────────────────────── */
    public function store(Request $request)
    {
        if ($this->hasUnfinishedRequest(auth()->id())) {
            return back()->with('warning', 'Selesaikan pengajuan sebelumnya dulu.');
        }

        $request->validate([
            'tempat_praktik'     => 'required|string|max:255',
            'dokumen_pendukung'  => 'required|mimes:pdf|max:2048',
        ]);

        $user = $request->user();

        /* Cek STR aktif */
        $str = StrSip::where('user_id', $user->id)
            ->where('jenis', 'STR')
            ->where(fn($q) =>
                $q->whereNull('tanggal_berlaku')
                  ->orWhere('tanggal_berlaku', '>=', now()))
            ->latest()
            ->first();

        if (!$str) {
            return back()->with('warning', 'STR tidak ditemukan atau sudah tidak aktif.');
        }

        /* Simpan file */
        $path = $request->file('dokumen_pendukung')
                ->store('sip_dokumen', 'public');

        /* Simpan record */
        PengajuanSIP::create([
            'user_id'           => $user->id,
            'nomor_str'         => $str->nomor,
            'tempat_praktik'    => $request->tempat_praktik,
            'dokumen_pendukung' => $path,
            'status'            => 'menunggu',
            'tanggal_pengajuan' => now(),
        ]);

        return redirect()->route('pengajuan-sip.index')
            ->with('success', 'Pengajuan SIP berhasil dikirim.');
    }

    /* ───────────────────────────────────────────────────────────────── */
    /*  4. APPROVE & REJECT                                             */
    /* ───────────────────────────────────────────────────────────────── */
    public function approve($id)
    {
        $pengajuan = PengajuanSIP::findOrFail($id);
    
        // hanya ubah status & catatan; PDF dibuat nanti setelah TTE
        $pengajuan->update([
            'status'        => 'disetujui',
            'catatan_admin' => 'Menunggu surat terbit',
        ]);
    
        return back()->with('success', 'Pengajuan disetujui – menunggu surat terbit.');
    }
    
    

    public function reject(Request $request, $id)
    {
        $request->validate(['catatan_admin' => 'required|string']);

        $pengajuan = PengajuanSIP::findOrFail($id);
        $pengajuan->update([
            'status'         => 'ditolak',
            'catatan_admin'  => $request->catatan_admin,
        ]);

        return back()->with('success', 'Pengajuan ditolak.');
    }

    /* ───────────────────────────────────────────────────────────────── */
    /*  5. CETAK – generate PDF surat keterangan SIP                    */
    /* ───────────────────────────────────────────────────────────────── */
    public function cetak($id)
    {
        $pengajuan = PengajuanSIP::with('user')
            ->where('status', 'disetujui')
            ->findOrFail($id);

        $pdf = Pdf::loadView('pengajuan-sip.surat', ['pengajuan' => $pengajuan])
                  ->setPaper('A4', 'portrait');

        return $pdf->stream('Surat_Keterangan_SIP_'.$pengajuan->user->name.'.pdf');
    }

    public function terbit(Request $request, $id)
    {
        $request->validate([
            'file_sip' => 'required|mimes:pdf|max:2048',
        ]);
    
        $pengajuan = PengajuanSIP::findOrFail($id);
    
        // Simpan file PDF TTE
        $path = $request->file('file_sip')->store('sip_pdf', 'public');
    
        $pengajuan->update([
            'status'        => 'selesai',               // ⬅️  status FINAL
            'file_sip'      => $path,
            'catatan_admin' => 'SIP dapat diunduh.',
        ]);
    
        return back()->with('success', 'SIP terbit & siap diunduh.');
    }
    

    public function template($id)
    {
        $pengajuan = PengajuanSIP::with('user')->findOrFail($id);

        // nomor SIP sementara (boleh kosong/draft)
        $noSIP = 'DRAFT/SIP/'.$pengajuan->id.'/'.now()->format('m-Y');

        // tambahkan watermark "DRAFT" (opsional) lewat view
        $pdf = Pdf::loadView('pengajuan-sip.surat', [
                    'pengajuan' => $pengajuan,
                    'noSIP'     => $noSIP,
                    'draft'     => true              // flag untuk watermark
                ])
                ->setPaper('A4','portrait');

        return $pdf->stream('Template_SIP_'.$pengajuan->id.'.pdf');
    }

  /* ─── PengajuanSIPController ─── */
    public function templateDownload(Request $request, $id)
    {
        $pengajuan = PengajuanSIP::findOrFail($id);

        /* ====== rakit nomor surat ====== */
        $nomorManual = trim($request->nomor_surat);
        $bulanRomawi = ['01'=>'I','02'=>'II','03'=>'III','04'=>'IV','05'=>'V','06'=>'VI',
                        '07'=>'VII','08'=>'VIII','09'=>'IX','10'=>'X','11'=>'XI','12'=>'XII'];
        $bulan = $bulanRomawi[now()->format('m')];
        $tahun = now()->format('Y');

        $noUrut = $nomorManual ?: sprintf('%03d', $pengajuan->id);
        $noSIP  = "B.800.1.13/ {$noUrut} /RSD-I/{$bulan}/{$tahun}";

        /* ====== simpan nomor & tanda download ====== */
        $pengajuan->update([
            'nomor_surat'           => $noUrut,          // ← kolom yg sudah Anda buat
            'template_downloaded_at'=> now(),
            'catatan_admin'         => 'Template di‑download, menunggu TTE'
        ]);

        $pdf = \Pdf::loadView('pengajuan-sip.surat', [
                    'pengajuan' => $pengajuan,
                    'noSIP'     => $noSIP,
                    'draft'     => true
                ])->setPaper('A4','portrait');

        return $pdf->stream("Template_SIP_{$pengajuan->id}.pdf");
    }

    public function destroy($id)
    {
        $pengajuan = PengajuanSIP::findOrFail($id);
        // hapus file pendukung jika perlu
        if ($pengajuan->dokumen_pendukung) {
            Storage::disk('public')->delete($pengajuan->dokumen_pendukung);
        }
        if ($pengajuan->file_sip) {
            Storage::disk('public')->delete($pengajuan->file_sip);
        }
        $pengajuan->delete();

        return back()->with('success', 'Pengajuan berhasil dihapus.');
    }


}
