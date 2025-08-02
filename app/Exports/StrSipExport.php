<?php

namespace App\Exports;

use App\Models\StrSip;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class StrSipExport implements FromCollection, WithHeadings
{
    protected $request;

    public function __construct(Request $request)
    {
        $this->request = $request;
    }

    public function collection()
    {
        $query = StrSip::with('user');

        if ($this->request->filled('search')) {
            $query->whereHas('user', function ($q) {
                $q->where('name', 'like', '%' . $this->request->search . '%');
            })->orWhere('nomor', 'like', '%' . $this->request->search . '%');
        }

        if ($this->request->filled('jenis')) {
            $query->where('jenis', $this->request->jenis);
        }

        if ($this->request->filled('status')) {
            if ($this->request->status === 'aktif') {
                $query->whereNotNull('tanggal_berlaku')->where('tanggal_berlaku', '>=', now());
            } elseif ($this->request->status === 'kadaluarsa') {
                $query->whereNotNull('tanggal_berlaku')->where('tanggal_berlaku', '<', now());
            } elseif ($this->request->status === 'seumur_hidup') {
                $query->whereNull('tanggal_berlaku');
            }
        }

        return $query->get()->map(function ($item) {
            return [
                'Nama Pegawai' => $item->user->name ?? '-',
                'Jenis' => $item->jenis,
                'Nomor' => $item->nomor,
                'Tanggal Terbit' => $item->tanggal_terbit,
                'Berlaku Sampai' => $item->tanggal_berlaku ?? 'Seumur Hidup',
                'Status' => is_null($item->tanggal_berlaku)
                    ? 'Seumur Hidup'
                    : (now()->gt($item->tanggal_berlaku) ? 'Kadaluarsa' : 'Aktif'),
            ];
        });
    }

    public function headings(): array
    {
        return [
            'Nama Pegawai',
            'Jenis',
            'Nomor',
            'Tanggal Terbit',
            'Berlaku Sampai',
            'Status',
        ];
    }
}
