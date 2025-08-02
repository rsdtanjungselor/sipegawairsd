<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pegawai extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'email', 'password', 'nip', 'pangkat', 'jabatan', 'tmt', 'lama_kerja',
        'tempat_lahir', 'tanggal_lahir', 'umur', 'agama', 'jenis_kelamin', 'nik',
        'status_pegawai', 'pendidikan_terakhir', 'ruangan', 'keterangan_pensiun', 'foto',
        'alamat', 'alamat_rt', 'alamat_rw', 'alamat_kel', 'alamat_kec', 'alamat_kab', 'alamat_prov',
        'status_perkawinan',
    ];
    

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
