<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CutiAtasan extends Model
{
    protected $table = 'cuti_atasans';

    protected $fillable = [
        'pengajuan_cuti_id',
        'user_id',
        'status',
        'disetujui_pada',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function cuti()
    {
        return $this->belongsTo(PengajuanCuti::class, 'pengajuan_cuti_id');
    }
}
