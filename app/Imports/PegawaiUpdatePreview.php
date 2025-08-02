<?php

namespace App\Imports;

use Maatwebsite\Excel\Row;
use Maatwebsite\Excel\Concerns\OnEachRow;
use App\Models\User;
use Carbon\Carbon;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;

class PegawaiUpdatePreview implements OnEachRow
{
    public array $rows   = [];   // baris data valid utk ditampilkan
    public array $errors = [];   // pesan error / baris yang dilewati

    /** Helper: convert Excel date serial → Y‑m‑d  */
    private function parseExcelDate($value): ?string
    {
        if (!$value) return null;

        // Jika user sudah menulis yyyy-mm-dd, biarkan Carbon parse biasa
        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', trim($value))) {
            return Carbon::parse($value)->format('Y-m-d');
        }

        // Jika value numerik (serial date)
        if (is_numeric($value)) {
            return Carbon::instance(ExcelDate::excelToDateTimeObject($value))
                         ->format('Y-m-d');
        }

        // Fallback: coba parse string lain (dd/mm/yy, dsb.)
        return Carbon::parse($value)->format('Y-m-d');
    }

    public function onRow(Row $row): void
    {
        $r = $row->toArray();
        $index = $row->getIndex();

        /* ── Validasi minimal: harus ada id ─────────────────── */
        $user = User::find($r['id'] ?? null);
        if (!$user) {
            $this->errors[] = "Baris {$index}: ID pengguna tidak ditemukan.";
            return;
        }

        /* ── Susun data baru (preview) ─────────────────────── */
        $newData = [
            'name'                   => $r['name']    ?? $user->name,
            'nip'                    => $r['nip']     ?? $user->nip,
            'pangkat'                => $r['pangkat'] ?? $user->pangkat,
            'jabatan'                => $r['jabatan'] ?? $user->jabatan,
            'jenis_jabatan'          => $r['jenis_jabatan'] ?? $user->jenis_jabatan,
            'tmt'                    => $this->parseExcelDate($r['tmt'] ?? $user->tmt),
            'lama_kerja'             => $r['lama_kerja'] ?? $user->lama_kerja,
            'tempat_lahir'           => $r['tempat_lahir'] ?? $user->tempat_lahir,
            'tanggal_lahir'          => $this->parseExcelDate($r['tanggal_lahir'] ?? $user->tanggal_lahir),
            'umur'                   => $r['umur'] ?? $user->umur,
            'agama'                  => $r['agama'] ?? $user->agama,
            'jenis_kelamin'          => $r['jenis_kelamin'] ?? $user->jenis_kelamin,
            'nik'                    => $r['nik'] ?? $user->nik,
            'status_pegawai'         => $r['status_pegawai'] ?? $user->status_pegawai,
            'pendidikan_terakhir'    => $r['pendidikan_terakhir'] ?? $user->pendidikan_terakhir,
            'ruangan'                => $r['ruangan'] ?? $user->ruangan,
            'keterangan_pensiun'     => $r['keterangan_pensiun'] ?? $user->keterangan_pensiun,
            'alamat'                 => $r['alamat'] ?? $user->alamat,
            'no_hp'                  => $r['no_hp'] ?? $user->no_hp,
            'alamat_rt'              => $r['alamat_rt'] ?? $user->alamat_rt,
            'alamat_rw'              => $r['alamat_rw'] ?? $user->alamat_rw,
            'alamat_kel'             => $r['alamat_kel'] ?? $user->alamat_kel,
            'alamat_kec'             => $r['alamat_kec'] ?? $user->alamat_kec,
            'alamat_kab'             => $r['alamat_kab'] ?? $user->alamat_kab,
            'alamat_prov'            => $r['alamat_prov'] ?? $user->alamat_prov,
            'status_perkawinan'      => $r['status_perkawinan'] ?? $user->status_perkawinan,
            'nama_pasangan'          => $r['nama_pasangan'] ?? $user->nama_pasangan,
            'jumlah_anak'            => $r['jumlah_anak'] ?? $user->jumlah_anak,
            'jumlah_tanggungan'      => $r['jumlah_tanggungan'] ?? $user->jumlah_tanggungan,
            'status_tanggungan'      => $r['status_tanggungan'] ?? $user->status_tanggungan,
            'tempat_lahir_pasangan'  => $r['tempat_lahir_pasangan'] ?? $user->tempat_lahir_pasangan,
            'tanggal_lahir_pasangan' => $this->parseExcelDate($r['tanggal_lahir_pasangan'] ?? $user->tanggal_lahir_pasangan),
            'tanggal_perkawinan'     => $this->parseExcelDate($r['tanggal_perkawinan'] ?? $user->tanggal_perkawinan),
            'alamat_pasangan'        => $r['alamat_pasangan'] ?? $user->alamat_pasangan,
        ];

        $this->rows[] = [
            'baris' => $index,
            'user'  => $user,
            'new'   => $newData,
        ];
    }

    public function result(): array
    {
        return [
            'rows'   => $this->rows,
            'errors' => $this->errors,
        ];
    }
}
