<?php

// app/Models/RiwayatKarier.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RiwayatKarier extends Model
{
    protected $table = 'riwayat_karier';

    protected $fillable = [
        'user_id',
        'pangkat_sebelumnya', 'golongan_sebelumnya',
        'jabatan_sebelumnya',
        'pangkat_baru', 'golongan_baru',
        'jabatan_baru',
        'tanggal_perubahan',
        'sk_dasar',
        'file_sk',
    ];
    

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
