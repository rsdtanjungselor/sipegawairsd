<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\TemplateUpdatePegawaiExport;
use App\Imports\GenericArrayImport;
use App\Models\User;
use Carbon\Carbon;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;   // ⬅️ ad

class PegawaiMassUpdateController extends Controller
{
    public function downloadTemplate()
    {
        return Excel::download(
            new TemplateUpdatePegawaiExport,
            'Template_Update_Pegawai.xlsx'
        );
    }

    public function form()
    {
        return view('pegawai.update-massal.form');
    }

    public function preview(Request $r)
    {
        $r->validate(['file' => 'required|file|mimes:xlsx,xls']);
    
        try {
            // Ambil langsung dari uploaded file, BUKAN dari storage
            $rows = Excel::toCollection(new GenericArrayImport, $r->file('file'))->first();
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal membaca file Excel: ' . $e->getMessage());
        }
    
        if (!$rows || count($rows) == 0) {
            return back()->with('error', 'Data Excel kosong atau tidak valid.');
        }
    
        $data = collect($rows)->map(function ($row) {
            return [
                'id'                     => $row['id'] ?? null,
                'name'                   => $row['name'] ?? null,
                'nip'                    => $row['nip'] ?? null,
                'pangkat'                => $row['pangkat'] ?? null,
                'jabatan'                => $row['jabatan'] ?? null,
                'jenis_jabatan'          => $row['jenis_jabatan'] ?? null,
                'tmt'                    => $row['tmt'] ?? null,
                'lama_kerja'             => $row['lama_kerja'] ?? null,
                'tempat_lahir'           => $row['tempat_lahir'] ?? null,
                'tanggal_lahir'          => $row['tanggal_lahir'] ?? null,
                'umur'                   => $row['umur'] ?? null,
                'agama'                  => $row['agama'] ?? null,
                'jenis_kelamin'          => $row['jenis_kelamin'] ?? null,
                'nik'                    => $row['nik'] ?? null,
                'status_pegawai'         => $row['status_pegawai'] ?? null,
                'pendidikan_terakhir'    => $row['pendidikan_terakhir'] ?? null,
                'ruangan'                => $row['ruangan'] ?? null,
                'keterangan_pensiun'     => $row['keterangan_pensiun'] ?? null,
                'alamat'                 => $row['alamat'] ?? null,
                'no_hp'                  => $row['no_hp'] ?? null,
                'alamat_rt'              => $row['alamat_rt'] ?? null,
                'alamat_rw'              => $row['alamat_rw'] ?? null,
                'alamat_kel'             => $row['alamat_kel'] ?? null,
                'alamat_kec'             => $row['alamat_kec'] ?? null,
                'alamat_kab'             => $row['alamat_kab'] ?? null,
                'alamat_prov'            => $row['alamat_prov'] ?? null,
                'status_perkawinan'      => $row['status_perkawinan'] ?? null,
                'nama_pasangan'          => $row['nama_pasangan'] ?? null,
                'jumlah_anak'            => $row['jumlah_anak'] ?? null,
                'jumlah_tanggungan'      => $row['jumlah_tanggungan'] ?? null,
                'status_tanggungan'      => $row['status_tanggungan'] ?? null,
                'tempat_lahir_pasangan'  => $row['tempat_lahir_pasangan'] ?? null,
                'tanggal_lahir_pasangan' => $row['tanggal_lahir_pasangan'] ?? null,
                'tanggal_perkawinan'     => $row['tanggal_perkawinan'] ?? null,
                'alamat_pasangan'        => $row['alamat_pasangan'] ?? null,
            ];
        })->filter(fn ($r) => !empty($r['id']));
    
        if ($data->isEmpty()) {
            return back()->with('error', 'Tidak ada data dengan kolom ID valid.');
        }
    
        // Simpan ke session
        session(['data_massal_update' => $data]);
    
        return view('pegawai.update-massal.preview', [
            'rows' => $data
        ]);
    }
    
    
    

    public function commit()
    {
        $data = session('data_massal_update');
    
        if (!$data || count($data) === 0) {
            return back()->with('error', 'Data update kosong atau sesi habis. Upload ulang file.');
        }
    
        DB::transaction(function () use ($data) {
            foreach ($data as $row) {
                if (empty($row['id'])) continue;
    
                User::whereKey($row['id'])->update([
                    'name'                   => $row['name'],
                    'nip'                    => $row['nip'],
                    'pangkat'                => $row['pangkat'],
                    'jabatan'                => $row['jabatan'],
                    'jenis_jabatan'          => $row['jenis_jabatan'],
                    'tmt'                    => $row['tmt'],
                    'lama_kerja'             => $row['lama_kerja'],
                    'tempat_lahir'           => $row['tempat_lahir'],
                    'tanggal_lahir'          => $row['tanggal_lahir'],
                    'umur'                   => $row['umur'],
                    'agama'                  => $row['agama'],
                    'jenis_kelamin'          => $row['jenis_kelamin'],
                    'nik'                    => $row['nik'],
                    'status_pegawai'         => $row['status_pegawai'],
                    'pendidikan_terakhir'    => $row['pendidikan_terakhir'],
                    'ruangan'                => $row['ruangan'],
                    'keterangan_pensiun'     => $row['keterangan_pensiun'],
                    'alamat'                 => $row['alamat'],
                    'no_hp'                  => $row['no_hp'],
                    'alamat_rt'              => $row['alamat_rt'],
                    'alamat_rw'              => $row['alamat_rw'],
                    'alamat_kel'             => $row['alamat_kel'],
                    'alamat_kec'             => $row['alamat_kec'],
                    'alamat_kab'             => $row['alamat_kab'],
                    'alamat_prov'            => $row['alamat_prov'],
                    'status_perkawinan'      => $row['status_perkawinan'],
                    'nama_pasangan'          => $row['nama_pasangan'],
                    'jumlah_anak'            => $row['jumlah_anak'],
                    'jumlah_tanggungan'      => $row['jumlah_tanggungan'],
                    'status_tanggungan'      => $row['status_tanggungan'],
                    'tempat_lahir_pasangan'  => $row['tempat_lahir_pasangan'],
                    'tanggal_lahir_pasangan' => $row['tanggal_lahir_pasangan'],
                    'tanggal_perkawinan'     => $row['tanggal_perkawinan'],
                    'alamat_pasangan'        => $row['alamat_pasangan'],
                ]);
            }
        });
    
        session()->forget('data_massal_update');
    
        return redirect()->route('pegawai.index')
                         ->with('success', 'Update massal berhasil!');
    }
    
    
    
}
