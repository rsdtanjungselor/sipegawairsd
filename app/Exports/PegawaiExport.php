<?php

namespace App\Exports;

use App\Models\User;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Illuminate\Http\Request;

class PegawaiExport implements FromView
{
    protected $request;

    public function __construct(Request $request)
    {
        $this->request = $request;
    }

    public function view(): View
    {
        $query = User::whereDoesntHave('roles', function ($q) {
            $q->where('name', 'Admin');
        });
        

        // Filter sesuai request (sama seperti index)
        if ($this->request->filled('search')) {
            $search = $this->request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('nip', 'like', '%' . $search . '%')
                  ->orWhere('jabatan', 'like', '%' . $search . '%')
                  ->orWhere('ruangan', 'like', '%' . $search . '%');
            });
        }

        if ($this->request->filled('status')) {
            $query->where('status_pegawai', $this->request->status);
        }

        if ($this->request->filled('tmt')) {
            $tmt = $this->request->tmt;
            if (preg_match('/^\d{4}$/', $tmt)) {
                $query->whereYear('tmt', $tmt);
            } elseif (preg_match('/^\d{4}-\d{2}$/', $tmt)) {
                $query->where('tmt', 'like', $tmt . '%');
            } else {
                $query->whereDate('tmt', $tmt);
            }
        }

        if ($this->request->filled('lama_kerja')) {
            [$tahun, $bulan] = sscanf($this->request->lama_kerja, '%d Tahun %d Bulan');
            $targetDateStart = now()->subYears($tahun)->subMonths($bulan)->startOfMonth();
            $targetDateEnd = $targetDateStart->copy()->endOfMonth();
            $query->whereBetween('tmt', [$targetDateStart, $targetDateEnd]);
        }

        return view('exports.pegawai', [
            'pegawais' => $query->orderBy('name')->get()
        ]);
    }

    public function columnFormats(): array
    {
        return [
            'L' => NumberFormat::FORMAT_TEXT, // misal kolom NIK ada di kolom ke-12 (L)
        ];
    }
}
