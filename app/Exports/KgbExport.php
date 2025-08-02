<?php

namespace App\Exports;

use App\Models\Kgb;
use Maatwebsite\Excel\Concerns\FromCollection;

class KgbExport implements FromCollection
{
    public function collection()
    {
        return Kgb::with('user')->get()->map(function ($item) {
            return [
                'Nama' => $item->user->name,
                'NIP' => $item->user->nip,
                'Golongan' => $item->golongan,
                'Gaji Lama' => $item->gaji_lama,
                'Gaji Baru' => $item->gaji_baru,
                'TMT KGB Baru' => $item->tmt_kgb_baru,
            ];
        });
    }
}
