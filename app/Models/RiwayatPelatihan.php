<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RiwayatPelatihan extends Model
{
    protected $table = 'riwayat_pelatihan';

    protected $fillable = [
        'user_id',
        'nama',
        'institusi',
        'tanggal_mulai',
        'tanggal_selesai',
        'keterangan',
        'file_sertifikat',
    ];

    protected $casts = [
        'tanggal_mulai' => 'datetime',
        'tanggal_selesai' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
