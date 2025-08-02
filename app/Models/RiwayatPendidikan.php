<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RiwayatPendidikan extends Model
{
    protected $table = 'riwayat_pendidikan';

    protected $fillable = [
        'user_id',
        'jenjang',
        'nama_instansi',
        'jurusan',
        'tahun_mulai',
        'tahun_selesai',
        'keterangan',
        'file_ijazah',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
