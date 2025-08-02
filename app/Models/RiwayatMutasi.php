<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RiwayatMutasi extends Model
{
    protected $table = 'riwayat_mutasi'; // ⬅️ tambahkan ini

    protected $fillable = [
        'user_id',
        'dari_ruangan', 'ke_ruangan',
        'dari_jabatan', 'ke_jabatan',
        'jenis_jabatan_sebelumnya',   // ⬅︎ tambahkan
        'jenis_jabatan',              // (baru)
        'tanggal_mutasi',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
