<?php

use Maatwebsite\Excel\Row;
use Maatwebsite\Excel\Concerns\OnEachRow;
use App\Models\User;
use Carbon\Carbon;

class PegawaiUpdateProses implements OnEachRow
{
    private int $ok = 0;
    private int $fail = 0;

    public function onRow(Row $row)
    {
        $r = $row->toArray();
        $user = User::find($r['id'] ?? null);

        if (!$user) { $this->fail++; return; }

        try {
            $user->update([
                'name'                   => $r['name'] ?? $user->name,
                'nip'                    => $r['nip'] ?? $user->nip,
                'pangkat'                => $r['pangkat'] ?? $user->pangkat,
                'jabatan'                => $r['jabatan'] ?? $user->jabatan,
                'jenis_jabatan'          => $r['jenis_jabatan'] ?? $user->jenis_jabatan,
                'tmt'                    => isset($r['tmt']) ? Carbon::parse($r['tmt'])->format('Y-m-d') : $user->tmt,
                'lama_kerja'             => $r['lama_kerja'] ?? $user->lama_kerja,
                'tempat_lahir'           => $r['tempat_lahir'] ?? $user->tempat_lahir,
                'tanggal_lahir'          => isset($r['tanggal_lahir']) ? Carbon::parse($r['tanggal_lahir'])->format('Y-m-d') : $user->tanggal_lahir,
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
                'tanggal_lahir_pasangan' => isset($r['tanggal_lahir_pasangan']) ? Carbon::parse($r['tanggal_lahir_pasangan'])->format('Y-m-d') : $user->tanggal_lahir_pasangan,
                'tanggal_perkawinan'     => isset($r['tanggal_perkawinan']) ? Carbon::parse($r['tanggal_perkawinan'])->format('Y-m-d') : $user->tanggal_perkawinan,
                'alamat_pasangan'        => $r['alamat_pasangan'] ?? $user->alamat_pasangan,
            ]);
            $this->ok++;
        } catch (\Throwable $e) {
            $this->fail++;
        }
    }

    public function successCount() { return $this->ok; }
    public function failCount()    { return $this->fail; }
}

