<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\RekapPegawaiExport;   // kita buat di langkah 5
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanRekapController extends Controller
{
    /** ── Tampilan dashboard rekap ───────────────────────────── */
    public function index(Request $r)
    {
        // Ambil filter input, default: bulan & tahun sekarang
        $bulan  = $r->bulan   ?? now()->month;
        $tahun  = $r->tahun   ?? now()->year;
        $ruang  = $r->ruangan ?? null;
    
        // Daftar status pegawai yang dianggap aktif
        $STATUS_AKTIF = ['PNS', 'PPPK', 'TK BLUD', 'TK APBD'];
    
        // Query dasar
        $users = User::query()
            ->when($ruang, fn($q) => $q->where('ruangan', $ruang))
            ->get();
    
        // Kelompokkan per ruangan
        $rekap = $users->groupBy('ruangan')->map(function ($group) use ($bulan, $tahun, $STATUS_AKTIF) {
    
            return [
                'aktif'   => $group->whereIn('status_pegawai', $STATUS_AKTIF)->count(),
    
                'pensiun' => $group->where('status_pegawai', 'PENSIUN')
                                   ->filter(fn($p) => $p->updated_at?->month == $bulan
                                                   && $p->updated_at?->year  == $tahun)->count(),
    
                'keluar'  => $group->where('status_pegawai', 'KELUAR')
                                   ->filter(fn($p) => $p->updated_at?->month == $bulan
                                                   && $p->updated_at?->year  == $tahun)->count(),
    
                'masuk'   => $group->filter(fn($p) => $p->created_at?->month == $bulan
                                                 && $p->created_at?->year  == $tahun)->count(),
            ];
        });
    
        // Total keseluruhan
        $total = [
            'aktif'   => $rekap->sum('aktif'),
            'pensiun' => $rekap->sum('pensiun'),
            'keluar'  => $rekap->sum('keluar'),
            'masuk'   => $rekap->sum('masuk'),
        ];
    
        // Data ruangan list untuk dropdown
        $daftarRuangan = User::whereNotNull('ruangan')
                             ->pluck('ruangan')->unique()->sort()->values();
    
        return view('laporan.rekap.index', compact(
            'rekap', 'total', 'bulan', 'tahun', 'ruang', 'daftarRuangan'
        ));
    }
    

    /** ── Export Excel ───────────────────────────────────────── */
    public function exportExcel(Request $r)
    {
        $fileName = "RekapPegawai_{$r->bulan}-{$r->tahun}.xlsx";
        return Excel::download(new RekapPegawaiExport($r->bulan,$r->tahun,$r->ruangan), $fileName);
        
    }

    /** ── Export PDF ─────────────────────────────────────────── */
    public function exportPdf(Request $r)
    {
        // guna kan fungsi index() utk ambil data sama persis
        $request = new Request($r->all());
        $view = $this->index($request)->getData();

        $pdf = Pdf::loadView('laporan.rekap.pdf', (array) $view)
                  ->setPaper('a4','landscape');

        return $pdf->stream("RekapPegawai_{$r->bulan}-{$r->tahun}.pdf");
    }
}
