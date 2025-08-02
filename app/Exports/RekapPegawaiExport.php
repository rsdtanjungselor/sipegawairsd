<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class RekapPegawaiExport implements FromView
{
    public function __construct(public $bulan, public $tahun, public $ruangan)
    {}

    public function view(): View
    {
        // Reuse controller logic
        $ctrl = new \App\Http\Controllers\LaporanRekapController;
        $request = request()->merge([
            'bulan'=>$this->bulan, 'tahun'=>$this->tahun,'ruangan'=>$this->ruangan
        ]);
        return $ctrl->index($request)->getData()['__env']
                     ->make('laporan.rekap.excel', $ctrl->index($request)->getData())
                     ->render();
    }
}
